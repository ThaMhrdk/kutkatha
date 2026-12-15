@extends('layouts.dashboard')

@section('title', 'Dashboard User')
@section('page-title', 'Dashboard')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Booking Aktif</h6>
                    <h2 class="mb-0">{{ $upcomingBookings->count() }}</h2>
                </div>
                <i class="fas fa-calendar-check fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Konsultasi Selesai</h6>
                    <h2 class="mb-0">{{ $completedConsultations }}</h2>
                </div>
                <i class="fas fa-check-circle fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Artikel Baru</h6>
                    <h2 class="mb-0">{{ $latestArticles->count() }}</h2>
                </div>
                <i class="fas fa-newspaper fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Booking Mendatang</h5>
                <a href="{{ route('user.booking.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                @if($upcomingBookings->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Kode</th>
                                    <th>Psikolog</th>
                                    <th>Tanggal</th>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($upcomingBookings as $booking)
                                <tr>
                                    <td><code>{{ $booking->booking_code }}</code></td>
                                    <td>{{ $booking->schedule->psikolog->user->name }}</td>
                                    <td>{{ $booking->schedule->date->format('d M Y') }}</td>
                                    <td>{{ $booking->schedule->formatted_time }}</td>
                                    <td>{!! $booking->status_badge !!}</td>
                                    <td>
                                        <a href="{{ route('user.booking.show', $booking) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada booking</p>
                        <a href="{{ route('user.psikolog.index') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Cari Psikolog
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="card" id="dashboard-forum-conversations">
            <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">
                        <i class="fas fa-comments text-primary-custom me-2"></i>Percakapan Forum Terbaru
                    </h5>
                    <small class="text-muted">Diskusi aman dan suportif bersama komunitas Kutkatha</small>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('forum.create') }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>Buat Topik
                    </a>
                    <a href="{{ route('forum.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
            </div>
            <div class="card-body p-0">
                @if(isset($recentTopics) && $recentTopics->count() > 0)
                    @foreach($recentTopics as $topic)
                    <div class="p-3 border-bottom position-relative article-row-clickable">
                        <div class="d-flex justify-content-between align-items-start gap-2">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                                    @if($topic->is_pinned)
                                        <span class="badge bg-primary">Pinned</span>
                                    @endif
                                    <span class="badge bg-secondary">{{ $topic->category }}</span>
                                    @if($topic->is_closed)
                                        <span class="badge bg-danger">Ditutup</span>
                                    @endif
                                </div>
                                <h6 class="mb-1">
                                    <a href="{{ route('forum.topic', $topic) }}" class="text-decoration-none text-dark stretched-link article-card-title fw-semibold">
                                        {{ $topic->title }}
                                    </a>
                                </h6>
                                <p class="text-muted small mb-2">{{ Str::limit($topic->description, 110) }}</p>
                                <div class="d-flex align-items-center flex-wrap gap-3 text-muted small">
                                    <span>
                                        <i class="fas fa-user me-1"></i>{{ $topic->author_name }}
                                        @if(!$topic->is_anonymous && $topic->user && $topic->user->role === 'psikolog')
                                            <span class="badge bg-success ms-1">Psikolog</span>
                                        @endif
                                    </span>
                                    <span><i class="fas fa-comment me-1"></i>{{ $topic->posts_count }} balasan</span>
                                    <span><i class="fas fa-clock me-1"></i>{{ $topic->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-users fa-3x text-muted mb-2"></i>
                        <p class="text-muted mb-2">Belum ada percakapan di forum.</p>
                        <a href="{{ route('forum.create') }}" class="btn btn-sm btn-primary">Mulai Topik Pertama</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        @if(isset($recommendation) && $recommendation['articles']->count() > 0)
        <div class="card mb-4 border-primary border-opacity-25" style="border-top: 3px solid var(--primary-color);" id="dashboard-recommended-articles">
            <div class="card-header bg-white py-3">
                <h4 class="mb-1 fw-bold" style="font-size: 1.18rem; letter-spacing: -0.01em;">
                    Rekomendasi Artikel Untuk Anda
                </h4>
                <small class="text-muted d-block lh-sm">{{ $recommendation['reason'] }}</small>
            </div>
            <div class="card-body">
                @foreach($recommendation['articles'] as $recArticle)
                <div class="d-flex align-items-start position-relative article-row-clickable rounded-3 p-2 mb-2 border-bottom">
                    @if($recArticle->featured_image)
                    <img src="{{ $recArticle->image_url }}" alt="{{ $recArticle->title }}" class="rounded me-3 flex-shrink-0"
                         style="width: 60px; height: 60px; object-fit: cover;">
                    @else
                    <div class="rounded article-placeholder me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                         style="width: 60px; height: 60px;">
                        <i class="fas fa-newspaper text-primary-custom opacity-75"></i>
                    </div>
                    @endif
                    <div class="flex-grow-1 min-w-0">
                        <span class="badge bg-secondary mb-1">{{ $recArticle->category }}</span>
                        <h6 class="mb-1 fw-semibold">
                            <a href="{{ route('articles.show', $recArticle->slug) }}" class="text-decoration-none text-dark stretched-link article-card-title">
                                {{ Str::limit($recArticle->title, 48) }}
                            </a>
                        </h6>
                    </div>
                </div>
                @endforeach
                <a href="{{ route('articles.index') }}" class="btn btn-primary btn-sm w-100 mt-2">
                    Jelajahi Rekomendasi Artikel
                </a>
            </div>
        </div>
        @endif

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0 fw-bold">Artikel Terbaru</h5>
            </div>
            <div class="card-body">
                @if($latestArticles->count() > 0)
                    @foreach($latestArticles as $article)
                    <div class="d-flex align-items-start position-relative article-row-clickable rounded-3 p-2 mb-2 border-bottom">
                        @if($article->featured_image)
                        <img src="{{ $article->image_url }}" alt="{{ $article->title }}" class="rounded me-3 flex-shrink-0"
                             style="width: 60px; height: 60px; object-fit: cover;">
                        @else
                        <div class="rounded article-placeholder me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                             style="width: 60px; height: 60px;">
                            <i class="fas fa-newspaper text-primary-custom opacity-75"></i>
                        </div>
                        @endif
                        <div class="flex-grow-1 min-w-0">
                            <h6 class="mb-1 fw-semibold">
                                <a href="{{ route('articles.show', $article->slug) }}" class="text-decoration-none text-dark stretched-link article-card-title">
                                    {{ Str::limit($article->title, 44) }}
                                </a>
                            </h6>
                            <small class="text-muted">{{ $article->published_at?->diffForHumans() ?? $article->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                    @endforeach
                    <a href="{{ route('articles.index') }}" class="btn btn-outline-primary btn-sm w-100 mt-2">
                        Lihat Semua Artikel
                    </a>
                @else
                    <p class="text-muted text-center">Belum ada artikel</p>
                @endif
            </div>
        </div>

        <div class="card mt-4">
            <div class="card-body text-center">
                <i class="fas fa-headset fa-3x text-primary-custom mb-3"></i>
                <h5 class="fw-bold">Butuh Bantuan?</h5>
                <p class="text-muted small">Hubungi tim support kami jika ada pertanyaan</p>
                <a href="{{ route('contact') }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-envelope me-2"></i>Hubungi Kami
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
