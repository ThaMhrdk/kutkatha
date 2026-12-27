@extends('layouts.dashboard')

@section('title', 'Kelola Artikel')
@section('page-title', 'Kelola Artikel')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Total Artikel</h6>
                    <h2 class="mb-0">{{ $totalArticles }}</h2>
                </div>
                <i class="fas fa-newspaper fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Dipublikasikan</h6>
                    <h2 class="mb-0">{{ $publishedCount }}</h2>
                </div>
                <i class="fas fa-check-circle fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Draft / Tersembunyi</h6>
                    <h2 class="mb-0">{{ $draftCount }}</h2>
                </div>
                <i class="fas fa-eye-slash fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Total Tayangan</h6>
                    <h2 class="mb-0">{{ $totalViews }}</h2>
                </div>
                <i class="fas fa-chart-line fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Moderasi Seluruh Artikel</h5>
        <a href="{{ route('articles.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-book-open me-1"></i>Lihat Halaman Artikel
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.article.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari judul atau kategori..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $category)
                    <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                        {{ $category }}
                    </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft / Disembunyikan</option>
                </select>
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn btn-outline-primary w-100">
                    <i class="fas fa-filter me-1"></i>Filter
                </button>
            </div>
        </form>

        @if($articles->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Judul Artikel</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Views</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($articles as $article)
                        <tr>
                            <td>
                                <a href="{{ route('articles.show', $article) }}" class="text-decoration-none fw-semibold text-dark">
                                    {{ Str::limit($article->title, 50) }}
                                </a>
                            </td>
                            <td>{{ $article->author->name ?? '-' }}</td>
                            <td><span class="badge bg-secondary">{{ $article->category }}</span></td>
                            <td>
                                @if($article->status === 'published')
                                    <span class="badge bg-success">Published</span>
                                @else
                                    <span class="badge bg-warning">Draft</span>
                                @endif
                            </td>
                            <td>{{ $article->views_count }}</td>
                            <td>{{ $article->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap">
                                    <a href="{{ route('articles.show', $article) }}" class="btn btn-sm btn-outline-primary" title="Lihat Artikel">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    @if($article->status !== 'published')
                                    <form action="{{ route('admin.article.update-status', $article) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="published">
                                        <button type="submit" class="btn btn-sm btn-outline-success" title="Publikasikan">
                                            <i class="fas fa-check"></i>
                                        </button>
                                    </form>
                                    @endif
                                    @if($article->status === 'published')
                                    <form action="{{ route('admin.article.update-status', $article) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="draft">
                                        <button type="submit" class="btn btn-sm btn-outline-warning" title="Sembunyikan (Jadikan Draft)">
                                            <i class="fas fa-eye-slash"></i>
                                        </button>
                                    </form>
                                    @endif
                                    <form action="{{ route('admin.article.destroy', $article) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus artikel ini secara permanen?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Artikel">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $articles->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-newspaper fa-4x text-muted mb-3"></i>
                <h5>Tidak ada artikel ditemukan</h5>
            </div>
        @endif
    </div>
</div>
@endsection
