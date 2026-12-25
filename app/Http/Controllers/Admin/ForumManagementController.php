<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ForumComment;
use App\Models\ForumPost;
use App\Models\ForumTopic;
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
        $reportedPosts = 0;
        $activeUsers = \App\Models\User::whereHas('forumTopics')->orWhereHas('forumPosts')->count();
        $categoryCounts = ForumTopic::selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->pluck('count', 'category')
            ->toArray();
        $moderationLogs = collect();
        $categories = ['Kecemasan', 'Hubungan', 'Karir', 'Keluarga', 'Tips & Motivasi'];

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

        $post->delete();

        return back()->with('success', 'Post berhasil dihapus.');
    }

    public function deleteTopic(ForumTopic $topic)
    {
        $topicId = $topic->id;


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


        return back()->with('success', $newState ? 'Topik berhasil disematkan (Pinned).' : 'Pin topik berhasil dilepas.');
    }

    public function toggleClose(ForumTopic $topic)
    {
        $newState = !$topic->is_closed;
        $topic->update(['is_closed' => $newState]);


        return back()->with('success', $newState ? 'Topik berhasil ditutup.' : 'Topik berhasil dibuka kembali.');
    }

    public function deleteComment(ForumComment $comment)
    {

        $comment->delete();

        return back()->with('success', 'Komentar dihapus.');
    }

    public function reclassifyTopic(Request $request, ForumTopic $topic)
    {
        $oldCategory = $topic->category;
        $allowedCategories = ['Kecemasan', 'Hubungan', 'Karir', 'Keluarga', 'Tips & Motivasi', 'Lainnya'];

        if ($request->filled('category')) {
            $request->validate([
                'category' => 'required|string|in:' . implode(',', $allowedCategories),
                'reason' => 'nullable|string|max:500',
            ]);
            $newCategory = $request->category;
            $reason = $request->reason ?? 'Koreksi kategori manual oleh admin';
        } else {
            $newCategory = $topic->category ?: 'Lainnya';
            $reason = 'Pembaruan kategori manual oleh admin';
        }

        $topic->update(['category' => $newCategory]);


        return back()->with('success', "Kategori topik diperbarui dari {$oldCategory} menjadi {$newCategory}.");
    }

    public function createTopic()
    {
        $categories = ['Kecemasan', 'Hubungan', 'Karir', 'Keluarga', 'Tips & Motivasi', 'Lainnya'];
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
