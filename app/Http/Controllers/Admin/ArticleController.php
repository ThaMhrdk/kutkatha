<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ModerationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleController extends Controller
{
    public function index(Request $request)
    {
        $query = Article::with('author');

        if ($request->filled('search')) {
            $search = trim((string) $request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('category', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $articles = $query->latest()->paginate(15)->withQueryString();
        $categories = Article::select('category')->distinct()->orderBy('category')->pluck('category');

        $totalArticles = Article::count();
        $publishedCount = Article::where('status', 'published')->count();
        $draftCount = Article::where('status', 'draft')->count();
        $totalViews = (int) Article::sum('views_count');

        return view('admin.article.index', compact(
            'articles',
            'categories',
            'totalArticles',
            'publishedCount',
            'draftCount',
            'totalViews'
        ));
    }

    public function updateStatus(Request $request, Article $article)
    {
        $validated = $request->validate([
            'status' => 'required|in:published,draft',
        ]);

        $oldStatus = $article->status;
        $data = ['status' => $validated['status']];
        if ($validated['status'] === 'published' && !$article->published_at) {
            $data['published_at'] = now();
        }

        $article->update($data);

        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'article',
            'target_id' => $article->id,
            'action' => 'update_article_status',
            'old_value' => $oldStatus,
            'new_value' => $validated['status'],
            'reason' => 'Status publikasi artikel diperbarui oleh admin: ' . Str::limit($article->title, 80),
        ]);

        return back()->with('success', 'Status artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        ModerationLog::create([
            'admin_id' => Auth::id(),
            'target_type' => 'article',
            'target_id' => $article->id,
            'action' => 'delete_article',
            'old_value' => Str::limit($article->title, 120),
            'reason' => 'Artikel dihapus oleh admin',
        ]);

        $path = $article->featured_image;
        if ($path && !str_starts_with($path, 'images/') && !str_starts_with($path, 'http://') && !str_starts_with($path, 'https://')) {
            Storage::disk('public')->delete($path);
        }

        $article->delete();

        return redirect()->route('admin.article.index')->with('success', 'Artikel berhasil dihapus.');
    }
}
