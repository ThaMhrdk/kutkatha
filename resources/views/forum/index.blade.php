@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.app')

@section('title', 'Forum Diskusi')
@section('page-title', 'Forum Diskusi')

@auth
@section('sidebar')
    @include('partials.role-sidebar')
@endsection
@endauth

@section('content')
<div class="@auth container-fluid px-0 @else container py-5 @endauth">
    <div class="row">
        <div class="col-lg-8">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">@auth Percakapan Forum @else Forum Diskusi @endauth</h2>
                @auth
                <a href="{{ route('forum.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Buat Topik Baru
                </a>
                @endauth
            </div>

            <div class="card mb-4">
                <div class="card-body">
                    <form action="{{ route('forum.index') }}" method="GET" class="row g-2 align-items-center">
                        <div class="{{ !empty($canSeeTriage) ? 'col-md-6' : 'col-md-6' }}">
                            <input type="text" name="search" class="form-control" placeholder="Cari topik..."
                                   value="{{ request('search') }}">
                        </div>
                        <div class="{{ !empty($canSeeTriage) ? 'col-md-6' : 'col-md-4' }}">
                            <select name="category" class="form-select">
                                <option value="">Semua Kategori</option>
                                @foreach($categories as $category)
                                <option value="{{ $category }}" {{ request('category') == $category ? 'selected' : '' }}>
                                    {{ $category }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        @if(!empty($canSeeTriage))
                        <div class="col-md-5">
                            <select name="sentiment" class="form-select">
                                <option value="">Semua Prioritas</option>
                                @foreach($sentimentClasses as $sentiment)
                                <option value="{{ $sentiment }}" {{ request('sentiment') == $sentiment ? 'selected' : '' }}>
                                    {{ $sentiment }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <select name="sort" class="form-select">
                                <option value="">Terbaru</option>
                                <option value="urgent" {{ request('sort') == 'urgent' ? 'selected' : '' }}>Prioritas Tertinggi</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100" title="Cari &amp; Saring">
                                <i class="fas fa-search me-1"></i>Cari
                            </button>
                        </div>
                        @else
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-outline-primary w-100" title="Cari Topik">
                                <i class="fas fa-search me-1"></i>Cari
                            </button>
                        </div>
                        @endif
                    </form>
                </div>
            </div>

            @if($pinnedTopics->count() > 0)
            <div class="mb-4">
                <h5 class="text-muted mb-3"><i class="fas fa-thumbtack me-2"></i>Topik Terpin</h5>
                @foreach($pinnedTopics as $topic)
                <div class="card mb-2 border-primary position-relative article-card-clickable">
                    <div class="card-body py-3">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div>
                                <span class="badge bg-primary me-1">Pinned</span>
                                @if(!empty($canSeeTriage))
                                    {!! $topic->sentiment_badge !!}
                                @endif
                                <a href="{{ route('forum.topic', $topic) }}" class="text-decoration-none text-dark fw-semibold ms-1 stretched-link article-card-title">
                                    {{ $topic->title }}
                                </a>
                            </div>
                            <small class="text-muted text-nowrap">{{ $topic->posts_count }} balasan</small>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            @endif

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Topik Terbaru</h5>
                </div>
                <div class="card-body p-0">
                    @if($topics->count() > 0)
                        @foreach($topics as $topic)
                        <div class="p-3 border-bottom {{ $topic->is_closed ? 'bg-light' : '' }}">
                            <div class="d-flex">
                                <img src="{{ $topic->is_anonymous ? asset('images/default-avatar.svg') : ($topic->user->photo_url ?? asset('images/default-avatar.svg')) }}" alt="" class="rounded-circle flex-shrink-0 me-3"
                                     style="width: 48px; height: 48px; object-fit: cover;"
                                     onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';">
                                <div class="flex-grow-1">
                                <div class="d-flex justify-content-between align-items-start gap-2">
                                    <div class="flex-grow-1 min-w-0">
                                        <a href="{{ route('forum.topic', $topic) }}" class="text-decoration-none text-dark article-card-title">
                                            <h6 class="mb-1 fw-semibold">
                                                @if($topic->is_closed)
                                                    <i class="fas fa-lock text-muted me-1"></i>
                                                @endif
                                                {{ $topic->title }}
                                            </h6>
                                        </a>
                                            <small class="text-muted">
                                                oleh <strong>{{ $topic->author_name }}</strong>
                                                @if(!$topic->is_anonymous && $topic->user->role == 'psikolog')
                                                    <span class="badge bg-success">Psikolog</span>
                                                @endif
                                                • {{ $topic->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        <div class="d-flex flex-wrap gap-1 justify-content-end">
                                            <span class="badge bg-secondary">{{ $topic->category }}</span>
                                            @if(!empty($canSeeTriage))
                                                {!! $topic->sentiment_badge !!}
                                            @endif
                                        </div>
                                    </div>
                                    <p class="text-muted small mb-2 mt-2">{{ Str::limit($topic->description, 150) }}</p>
                                    <div class="d-flex text-muted small">
                                        <span class="me-3"><i class="fas fa-comment me-1"></i>{{ $topic->posts_count }} balasan</span>
                                        <span><i class="fas fa-eye me-1"></i>{{ $topic->views_count }} views</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        <div class="p-3">
                            {{ $topics->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                            <h5>Belum ada topik</h5>
                            <p class="text-muted">Jadilah yang pertama memulai diskusi!</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Tentang Forum</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted">Forum diskusi Kutkatha adalah tempat berbagi pengalaman,
                    bertanya, dan mendiskusikan topik seputar kesehatan mental secara anonim dan aman.</p>

                    <h6 class="mt-3">Kategori Populer</h6>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach($categories as $category)
                        <a href="{{ route('forum.index', ['category' => $category]) }}"
                           class="badge bg-light text-dark text-decoration-none">{{ $category }}</a>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Statistik Forum</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Topik</span>
                        <span class="fw-bold">{{ $totalTopics }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Total Post</span>
                        <span class="fw-bold">{{ $totalPosts }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Member Aktif</span>
                        <span class="fw-bold">{{ $activeMembers }}</span>
                    </div>
                </div>
            </div>

            @if($topContributors->count() > 0)
            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Top Kontributor</h5>
                </div>
                <div class="card-body">
                    @foreach($topContributors as $contributor)
                    <div class="d-flex align-items-center mb-3">
                        <img src="{{ $contributor->photo_url ?? asset('images/default-avatar.svg') }}" alt="" class="rounded-circle flex-shrink-0 me-2"
                             style="width: 32px; height: 32px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';">
                        <div>
                            <p class="mb-0 small fw-bold">{{ $contributor->name }}</p>
                            <small class="text-muted">{{ $contributor->posts_count }} posts</small>
                        </div>
                        @if($contributor->role == 'psikolog')
                            <span class="badge bg-success ms-auto">Psikolog</span>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
