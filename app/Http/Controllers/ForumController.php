<?php

namespace App\Http\Controllers;

use App\Models\ForumTopic;
use App\Models\ForumPost;
use App\Models\ForumComment;
use App\Services\NaiveBayesSentimentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ForumController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        // Get unique categories from topics
        $categories = ForumTopic::distinct()->pluck('category')->filter()->values();
        $canSeeTriage = auth()->check() && in_array(auth()->user()->role, ['psikolog', 'admin']);
        $sentimentClasses = $canSeeTriage ? NaiveBayesSentimentService::classes() : [];

        // Get pinned topics
        $pinnedTopics = ForumTopic::with('user')
            ->withCount('posts')
            ->where('is_pinned', true)
            ->latest()
            ->get();

        // Get regular topics (excluding pinned)
        $query = ForumTopic::with('user')
            ->withCount('posts')
            ->where('is_pinned', false);

        // Filter by search
        if (request('search')) {
            $query->where('title', 'like', '%' . request('search') . '%');
        }

        // Filter by category
        if (request('category')) {
            $query->where('category', request('category'));
        }

        // Filter and sort by sentiment (khusus Psikolog & Admin)
        if ($canSeeTriage && request('sentiment')) {
            $query->where('sentiment_label', request('sentiment'));
        }

        if ($canSeeTriage && request('sort') === 'urgent') {
            $query->orderByRaw(NaiveBayesSentimentService::sentimentOrderSql());
        }

        $topics = $query->latest()->paginate(15);

        // Stats for sidebar
        $totalTopics = ForumTopic::count();
        $totalPosts = ForumPost::count();
        $activeMembers = ForumTopic::distinct('user_id')->count('user_id');

        // Top contributors - get users with most public (non-anonymous) forum posts
        $topContributors = \App\Models\User::select('users.*')
            ->selectRaw('(SELECT COUNT(*) FROM forum_posts WHERE forum_posts.user_id = users.id AND forum_posts.is_anonymous = 0) as posts_count')
            ->whereRaw('(SELECT COUNT(*) FROM forum_posts WHERE forum_posts.user_id = users.id AND forum_posts.is_anonymous = 0) > 0')
            ->orderByDesc('posts_count')
            ->limit(5)
            ->get();

        return view('forum.index', compact(
            'topics',
            'categories',
            'sentimentClasses',
            'canSeeTriage',
            'pinnedTopics',
            'totalTopics',
            'totalPosts',
            'activeMembers',
            'topContributors'
        ));
    }

    public function create()
    {
        return view('forum.create');
    }

    public function store(
        Request $request,
        NaiveBayesSentimentService $sentimentService
    ) {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'description' => 'nullable|string',
        ]);

        if ($validated['category'] === 'auto') {
            $validated['category'] = 'Lainnya';
        }

        $baseSlug = Str::slug($validated['title']);
        $validated['slug'] = ForumTopic::where('slug', $baseSlug)->exists()
            ? $baseSlug . '-' . Str::lower(Str::random(5))
            : $baseSlug;
        $validated['user_id'] = auth()->id();
        $validated['is_anonymous'] = $request->boolean('is_anonymous');
        $validated['sentiment_label'] = $sentimentService->categorizeForumTopic(
            $validated['title'],
            $validated['description'] ?? ''
        );

        ForumTopic::create($validated);

        return redirect()->route('forum.index')
            ->with('success', 'Topik forum berhasil dibuat.');
    }

    public function topic(ForumTopic $topic)
    {
        $topic->load('user');
        $canSeeTriage = auth()->check() && in_array(auth()->user()->role, ['psikolog', 'admin']);

        // Get paginated posts for this topic
        $posts = ForumPost::with(['user', 'comments.user'])
            ->where('topic_id', $topic->id)
            ->latest()
            ->paginate(15);

        // Get related topics (same category, excluding current)
        $relatedTopics = ForumTopic::withCount('posts')
            ->where('category', $topic->category)
            ->where('id', '!=', $topic->id)
            ->latest()
            ->limit(5)
            ->get();

        // Increment views count
        $topic->increment('views_count');

        return view('forum.topic', compact('topic', 'posts', 'relatedTopics', 'canSeeTriage'));
    }

    public function showPost(ForumPost $post)
    {
        return redirect()->route('forum.topic', $post->topic_id);
    }

    public function createPost(ForumTopic $topic)
    {
        return redirect()->route('forum.topic', $topic);
    }

    public function storePost(Request $request, ForumTopic $topic)
    {
        if ($topic->is_closed) {
            return back()->with('error', 'Topik ini sudah ditutup dan tidak menerima balasan baru.');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:5000',
            'is_anonymous' => 'nullable|boolean',
        ]);

        $validated['topic_id'] = $topic->id;
        $validated['user_id'] = auth()->id();
        $validated['is_anonymous'] = $request->boolean('is_anonymous');

        ForumPost::create($validated);

        return redirect()->route('forum.topic', $topic)
            ->with('success', 'Balasan berhasil dibuat');
    }

    public function storeComment(Request $request, ForumPost $post)
    {
        $post->loadMissing('topic');
        if ($post->topic && $post->topic->is_closed) {
            return back()->with('error', 'Topik ini sudah ditutup dan tidak menerima komentar baru.');
        }

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'is_anonymous' => 'nullable|boolean',
        ]);

        $isAnonymous = $request->boolean('is_anonymous');
        $validated['post_id'] = $post->id;
        $validated['user_id'] = auth()->id();
        $validated['is_anonymous'] = $isAnonymous;
        $validated['is_psikolog_answer'] = (auth()->user()?->role === 'psikolog') && !$isAnonymous;

        ForumComment::create($validated);

        return back()->with('success', 'Komentar berhasil ditambahkan');
    }
}
