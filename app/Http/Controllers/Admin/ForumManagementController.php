<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\ForumTopic;
use App\Models\ModerationLog;
use App\Services\ForumTopicClassifierService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ForumManagementController extends Controller
{
    public function index(Request $request)
    {
        $topicsQuery = ForumTopic::with(['user'])->withCount('posts');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $topicsQuery->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->status === 'active') {
            $topicsQuery->where('is_closed', false);
        } elseif ($request->status === 'closed') {
            $topicsQuery->where('is_closed', true);
        } elseif ($request->status === 'pinned') {
            $topicsQuery->where('is_pinned', true);
        }

        if ($request->filled('category')) {
            $topicsQuery->where('category', $request->category);
        }

        $topics = $topicsQuery->orderByDesc('is_pinned')->latest()->paginate(15)->withQueryString();
        $recentPosts = ForumPost::with(['user', 'topic'])
            ->latest()
            ->paginate(15);

        $totalTopics = ForumTopic::count();
        $totalPosts = ForumPost::count();
        $reportedPosts = ModerationLog::whereIn('action', ['delete_topic', 'delete_post', 'delete_comment'])->count();
        $activeUsers = \App\Models\User::whereHas('forumTopics')->orWhereHas('forumPosts')->count();
        $categoryCounts = ForumTopic::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();
        $moderationLogs = ModerationLog::with('admin')->latest()->take(10)->get();
        $categories = ForumTopicClassifierService::CATEGORIES;

        return view('admin.forum.index', compact(
            'topics',
            'recentPosts',
            'totalTopics',
            'totalPosts',
            'reportedPosts',
            'activeUsers',
            'categoryCounts',
            'moderationLogs',
            'categories'
        ));
    }

    public function posts(Request $request)
    {
        $query = ForumPost::with(['user', 'topic']);

        $posts = $query->latest()->paginate(20);

        return view('admin.forum.posts', compact('posts'));
    }

    public function deletePost(ForumPost $post)
    {
        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'forum_post',
            'target_id' => $post->id,
            'action' => 'delete_post',
            'old_value' => Str::limit($post->content, 120),
            'reason' => 'Dihapus oleh admin melalui manajemen forum',
        ]);

        $post->delete();

        return back()->with('success', 'Post berhasil dihapus.');
    }

    public function deleteTopic(ForumTopic $topic)
    {
        $topicId = $topic->id;

        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'forum_topic',
            'target_id' => $topic->id,
            'action' => 'delete_topic',
            'old_value' => $topic->category . ': ' . Str::limit($topic->title, 100),
            'reason' => 'Topik dan seluruh balasan dihapus oleh admin',
        ]);

        // Delete all posts and comments associated with the topic
        $topic->posts()->each(function ($post) {
            $post->comments()->delete();
        });
        $topic->posts()->delete();
        $topic->delete();

        $prev = url()->previous();
        if (str_contains($prev, "/forum/topic/{$topicId}")) {
            return redirect()->route('admin.forum.index')
                ->with('success', 'Topik dan semua post terkait berhasil dihapus.');
        }

        return back()->with('success', 'Topik dan semua post terkait berhasil dihapus.');
    }

    public function togglePin(ForumTopic $topic)
    {
        $newState = !$topic->is_pinned;
        $topic->update(['is_pinned' => $newState]);

        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'forum_topic',
            'target_id' => $topic->id,
            'action' => $newState ? 'pin' : 'unpin',
            'old_value' => $newState ? 'unpinned' : 'pinned',
            'new_value' => $newState ? 'pinned' : 'unpinned',
            'reason' => $newState ? 'Topik disematkan oleh admin' : 'Sematkan topik dilepas oleh admin',
        ]);

        return back()->with('success', $newState ? 'Topik berhasil disematkan (Pinned).' : 'Pin topik berhasil dilepas.');
    }

    public function toggleClose(ForumTopic $topic)
    {
        $newState = !$topic->is_closed;
        $topic->update(['is_closed' => $newState]);

        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'forum_topic',
            'target_id' => $topic->id,
            'action' => $newState ? 'close' : 'reopen',
            'old_value' => $newState ? 'open' : 'closed',
            'new_value' => $newState ? 'closed' : 'open',
            'reason' => $newState ? 'Diskusi topik ditutup oleh admin' : 'Diskusi topik dibuka kembali oleh admin',
        ]);

        return back()->with('success', $newState ? 'Topik berhasil ditutup.' : 'Topik berhasil dibuka kembali.');
    }

    public function deleteComment(ForumComment $comment)
    {
        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'forum_comment',
            'target_id' => $comment->id,
            'action' => 'delete_comment',
            'old_value' => Str::limit($comment->content, 120),
            'reason' => 'Komentar dihapus oleh admin',
        ]);

        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }

    public function reclassifyTopic(Request $request, ForumTopic $topic, ForumTopicClassifierService $classifier)
    {
        $oldCategory = $topic->category;
        $allowedCategories = array_merge(ForumTopicClassifierService::CATEGORIES, ['Lainnya']);

        if ($request->filled('category')) {
            $request->validate([
                'category' => 'required|string|in:' . implode(',', $allowedCategories),
                'reason' => 'nullable|string|max:500',
            ]);
            $newCategory = $request->category;
            $reason = $request->reason ?? 'Koreksi kategori manual oleh admin';
        } else {
            $prediction = $classifier->classify($topic->title, $topic->description);
            $newCategory = $prediction['predicted_category'];
            $confidencePct = round($prediction['confidence'] * 100, 1);
            $reason = "Klasifikasi otomatis Multinomial Naive Bayes (confidence {$confidencePct}%)";
        }

        $topic->update(['category' => $newCategory]);

        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'forum_topic',
            'target_id' => $topic->id,
            'action' => 'reclassify',
            'old_value' => $oldCategory,
            'new_value' => $newCategory,
            'reason' => $reason,
        ]);

        return back()->with('success', "Kategori topik diperbarui dari {$oldCategory} menjadi {$newCategory}.");
    }

    public function createTopic()
    {
        $categories = array_merge(ForumTopicClassifierService::CATEGORIES, ['Lainnya']);
        return view('admin.forum.create-topic', compact('categories'));
    }

    public function storeTopic(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'required|string',
        ]);

        ForumTopic::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'category' => $request->category,
            'description' => $request->description,
            'is_pinned' => $request->boolean('is_pinned'),
        ]);

        return redirect()->route('admin.forum.index')
            ->with('success', 'Topik berhasil dibuat.');
    }
}
