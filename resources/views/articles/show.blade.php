@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.app')

@section('title', $article->title)
@section('page-title', 'Detail Artikel')

@auth
@section('sidebar')
    @include('partials.role-sidebar')
@endsection
@endauth

@section('content')
<div class="@auth container-fluid px-0 @else container py-5 @endauth">
    <div class="row">
        <div class="col-lg-8">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('articles.index') }}">Artikel</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($article->title, 50) }}</li>
                </ol>
            </nav>

            @if(auth()->check() && auth()->user()->isAdmin())
            <div class="alert alert-info d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
                <div>
                    <i class="fas fa-shield-alt me-2"></i><strong>Moderasi Admin:</strong>
                    Status artikel saat ini <span class="badge bg-secondary ms-1">{{ ucfirst($article->status) }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ (\Illuminate\Support\Facades\Route::has('admin.article.index') ? route('admin.article.index') : '#') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-list me-1"></i>Kelola Artikel
                    </a>
                    <form action="{{ route('admin.article.destroy', $article) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus artikel ini secara permanen?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger">
                            <i class="fas fa-trash me-1"></i>Hapus Artikel
                        </button>
                    </form>
                </div>
            </div>
            @endif

            <article>
                <header class="mb-4">
                    <span class="badge bg-primary mb-3">{{ $article->category }}</span>
                    <h1 class="mb-3">{{ $article->title }}</h1>

                    <div class="d-flex align-items-center mb-4">
                        <img src="{{ $article->author->photo_url ?? asset('images/default-avatar.svg') }}" alt="" class="rounded-circle flex-shrink-0 me-3"
                             style="width: 48px; height: 48px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';">
                        <div>
                            <p class="mb-0 fw-bold">
                                {{ $article->author->name ?? 'Unknown Author' }}
                                @if($article->author && $article->author->role == 'psikolog')
                                    <span class="badge bg-success">Psikolog</span>
                                @endif
                            </p>
                            <small class="text-muted">
                                @if($article->author && $article->author->psikolog)
                                    {{ $article->author->psikolog->specialization }} •
                                @endif
                                {{ $article->created_at->format('d M Y') }}
                            </small>
                        </div>
                    </div>

                    @if($article->featured_image)
                    <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="img-fluid rounded mb-4"
                         style="width: 100%; max-height: 420px; object-fit: cover; object-position: center 25%;">
                    @endif
                </header>

                <div class="article-content">
                    {!! \Illuminate\Support\Str::markdown($article->content ?? '', [
                        'html_input' => 'escape',
                        'allow_unsafe_links' => false,
                        'renderer' => ['soft_break' => "<br />\n"],
                    ]) !!}
                </div>

                @if($article->tags)
                <div class="mt-4">
                    <strong>Tags:</strong>
                    @foreach(explode(',', $article->tags) as $tag)
                    <span class="badge bg-light text-dark">{{ trim($tag) }}</span>
                    @endforeach
                </div>
                @endif

                <hr class="my-4">

                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">
                            <i class="fas fa-eye me-1"></i>{{ $article->views_count }} views
                        </small>
                    </div>
                    <div>
                        <span class="text-muted me-2">Bagikan:</span>
                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->url()) }}"
                           target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-primary">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->url()) }}&text={{ urlencode($article->title) }}"
                           target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-info">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . request()->url()) }}"
                           target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-success">
                            <i class="fab fa-whatsapp"></i>
                        </a>
                    </div>
                </div>
            </article>

            <!-- Author Box -->
            @if($article->author)
            <div class="card mt-4">
                <div class="card-body">
                    <div class="d-flex">
                        <img src="{{ $article->author->photo_url ?? asset('images/default-avatar.svg') }}" alt="" class="rounded-circle flex-shrink-0 me-3"
                             style="width: 80px; height: 80px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';">
                        <div>
                            <h5 class="mb-1">{{ $article->author->name }}</h5>
                            @if($article->author->psikolog)
                            <p class="text-primary-custom mb-2">{{ $article->author->psikolog->specialization }}</p>
                            <p class="text-muted small mb-2">{{ Str::limit($article->author->psikolog->bio, 150) }}</p>
                            @guest
                            <a href="{{ route('login') }}" class="btn btn-sm btn-outline-primary">
                                Masuk untuk Lihat Profil
                            </a>
                            @elseif(Auth::user()->isUser())
                            <a href="{{ route('user.psikolog.show', $article->author->psikolog) }}" class="btn btn-sm btn-outline-primary">
                                Lihat Profil
                            </a>
                            @endguest
                            @else
                            <p class="text-muted small mb-2">Penulis</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Related Articles -->
            @if($relatedArticles->count() > 0)
            <div class="mt-5">
                <h4 class="mb-4">Artikel Terkait</h4>
                <div class="row g-4">
                    @foreach($relatedArticles as $related)
                    <div class="col-md-4">
                        <div class="card h-100 position-relative article-card-clickable">
                            <div class="article-thumb-wrap rounded-top">
                                @if($related->featured_image)
                                <img src="{{ $related->image_url }}" class="card-img-top" alt="{{ $related->title }}"
                                     style="height: 120px; object-fit: cover;">
                                @else
                                <div class="card-img-top article-placeholder d-flex align-items-center justify-content-center"
                                     style="height: 120px;">
                                    <i class="fas fa-newspaper fa-2x text-primary-custom opacity-75"></i>
                                </div>
                                @endif
                            </div>
                            <div class="card-body">
                                <h6 class="card-title article-card-title">
                                    <a href="{{ route('articles.show', $related) }}" class="text-decoration-none text-dark stretched-link article-card-title">
                                        {{ Str::limit($related->title, 50) }}
                                    </a>
                                </h6>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Artikel Populer</h5>
                </div>
                <div class="card-body">
                    @foreach($popularArticles as $popular)
                    <div class="d-flex align-items-start position-relative article-row-clickable rounded-3 p-2 mb-2">
                        @if($popular->featured_image)
                        <img src="{{ $popular->image_url }}" alt="{{ $popular->title }}" class="rounded me-3 flex-shrink-0"
                             style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                        <div class="rounded article-placeholder me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-newspaper text-primary-custom opacity-75"></i>
                        </div>
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <a href="{{ route('articles.show', $popular) }}" class="text-decoration-none text-dark stretched-link article-card-title">
                                <h6 class="mb-1">{{ Str::limit($popular->title, 50) }}</h6>
                            </a>
                            <small class="text-muted">{{ $popular->views_count }} views</small>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Butuh Konsultasi?</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Konsultasikan masalah kesehatan mental Anda dengan psikolog profesional.</p>
                    @guest
                    <a href="{{ route('login') }}" class="btn btn-primary w-100">
                        <i class="fas fa-sign-in-alt me-2"></i>Masuk untuk Booking
                    </a>
                    @elseif(Auth::user()->isUser())
                    <a href="{{ route('user.psikolog.index') }}" class="btn btn-primary w-100">
                        <i class="fas fa-calendar-check me-2"></i>Booking Sekarang
                    </a>
                    @else
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-tachometer-alt me-2"></i>Ke Dashboard
                    </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.article-content {
    font-size: 1.1rem;
    line-height: 1.8;
}

.article-content p {
    margin-bottom: 1.25rem;
}

.article-content ol,
.article-content ul {
    margin-bottom: 1.25rem;
    padding-left: 1.5rem;
}

.article-content li + li {
    margin-top: 0.65rem;
}

.article-content h2,
.article-content h3,
.article-content h4 {
    margin-top: 1.5rem;
    margin-bottom: 0.75rem;
    font-weight: 700;
}
</style>
@endsection
