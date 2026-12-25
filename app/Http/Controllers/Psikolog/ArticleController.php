<?php

namespace App\Http\Controllers\Psikolog;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class ArticleController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $articles = Article::where('author_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('psikolog.article.index', compact('articles'));
    }

    public function create()
    {
        $psikolog = Auth::user()->psikolog;
        if (!$psikolog || !$psikolog->isVerified()) {
            return back()->with('error', 'Hanya psikolog terverifikasi yang dapat membuat artikel.');
        }

        return view('psikolog.article.create');
    }

    public function store(Request $request)
    {
        $psikolog = Auth::user()->psikolog;
        if (!$psikolog || !$psikolog->isVerified()) {
            return back()->with('error', 'Hanya psikolog terverifikasi yang dapat membuat artikel.');
        }
        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string|min:100',
            'category' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:draft,published',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'excerpt.max' => 'Ringkasan artikel maksimal 500 karakter.',
            'content.required' => 'Konten artikel wajib diisi.',
            'content.min' => 'Konten artikel minimal 100 karakter.',
            'category.required' => 'Kategori artikel wajib dipilih.',
            'featured_image.max' => 'Ukuran gambar cover maksimal 2 MB.',
        ]);

        $imagePath = null;
        if ($request->hasFile('featured_image')) {
            $imagePath = $request->file('featured_image')->store('articles', 'public');
        }

        $article = Article::create([
            'author_id' => Auth::id(),
            'title' => $request->title,
            'slug' => Str::slug($request->title) . '-' . Str::random(5),
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category' => $request->category,
            'featured_image' => $imagePath,
            'status' => $request->status,
            'published_at' => $request->status === 'published' ? now() : null,
        ]);

        return redirect()->route('psikolog.article.index')
            ->with('success', 'Artikel berhasil dibuat.');
    }

    public function edit(Article $article)
    {
        $this->authorize('update', $article);

        return view('psikolog.article.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorize('update', $article);

        $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string|min:100',
            'category' => 'required|string',
            'featured_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'status' => 'required|in:draft,published',
        ], [
            'title.required' => 'Judul artikel wajib diisi.',
            'title.max' => 'Judul artikel maksimal 255 karakter.',
            'excerpt.max' => 'Ringkasan artikel maksimal 500 karakter.',
            'content.required' => 'Konten artikel wajib diisi.',
            'content.min' => 'Konten artikel minimal 100 karakter.',
            'category.required' => 'Kategori artikel wajib dipilih.',
            'featured_image.max' => 'Ukuran gambar cover maksimal 2 MB.',
        ]);

        $data = [
            'title' => $request->title,
            'excerpt' => $request->excerpt,
            'content' => $request->content,
            'category' => $request->category,
            'status' => $request->status,
        ];

        if ($request->hasFile('featured_image')) {
            $data['featured_image'] = $request->file('featured_image')->store('articles', 'public');
        }

        if ($request->status === 'published' && !$article->published_at) {
            $data['published_at'] = now();
        }

        $article->update($data);

        return redirect()->route('psikolog.article.index')
            ->with('success', 'Artikel berhasil diperbarui.');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        $path = $article->featured_image;
        if ($path && !str_starts_with($path, 'images/') && !str_starts_with($path, 'http://') && !str_starts_with($path, 'https://')) {
            Storage::disk('public')->delete($path);
        }

        $article->delete();

        return redirect()->route('psikolog.article.index')
            ->with('success', 'Artikel berhasil dihapus.');
    }
}
