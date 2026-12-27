@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.app')

@section('title', $topic->title)
@section('page-title', 'Detail Topik Forum')

@auth
@section('sidebar')
    @include('partials.role-sidebar')
@endsection
@endauth

@section('content')
<div class="@auth container-fluid px-0 @else container py-5 @endauth">
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forum</a></li>
            <li class="breadcrumb-item active">{{ Str::limit($topic->title, 50) }}</li>
        </ol>
    </nav>

    <div class="row">
        <div class="col-lg-8">
            <!-- Topic -->
            <div class="card mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <div class="d-flex flex-wrap align-items-center gap-1">
                        <span class="badge bg-secondary">{{ $topic->category }}</span>
                        @if(!empty($canSeeTriage))
                            {!! $topic->sentiment_badge !!}
                        @endif
                        @if($topic->is_pinned)
                            <span class="badge bg-primary">Pinned</span>
                        @endif
                        @if($topic->is_closed)
                            <span class="badge bg-danger">Closed</span>
                        @endif
                    </div>
                    <small class="text-muted">{{ $topic->views_count }} views</small>
                </div>
                <div class="card-body">
                    <h4 class="mb-3">{{ $topic->title }}</h4>

                    <div class="d-flex mb-4">
                        <img src="{{ $topic->is_anonymous ? asset('images/default-avatar.svg') : ($topic->user->photo_url ?? asset('images/default-avatar.svg')) }}" alt="" class="rounded-circle flex-shrink-0 me-3"
                             style="width: 48px; height: 48px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';">
                        <div>
                            <p class="mb-0 fw-bold">
                                {{ $topic->author_name }}
                                @if(!$topic->is_anonymous && $topic->user->role == 'psikolog')
                                    <span class="badge bg-success">Psikolog</span>
                                @endif
                            </p>
                            <small class="text-muted">{{ $topic->created_at->format('d M Y, H:i') }}</small>
                        </div>
                    </div>

                    <div class="topic-content">
                        {!! nl2br(e($topic->description)) !!}
                    </div>

                    @if(auth()->check() && auth()->user()->isAdmin())
                    <hr class="my-3">
                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                        <small class="text-muted"><i class="fas fa-shield-alt me-1"></i>Kontrol Moderasi Admin:</small>
                        <div class="d-flex flex-wrap gap-2">
                            <form action="{{ route('admin.forum.toggle-pin', $topic) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-thumbtack me-1"></i>{{ $topic->is_pinned ? 'Lepas Pin' : 'Pin Topik' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.forum.toggle-close', $topic) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-outline-warning">
                                    <i class="fas {{ $topic->is_closed ? 'fa-lock-open' : 'fa-lock' }} me-1"></i>{{ $topic->is_closed ? 'Buka Topik' : 'Tutup Topik' }}
                                </button>
                            </form>
                            <form action="{{ route('admin.forum.delete-topic', $topic) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus topik ini beserta seluruh balasan dan komentar?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">
                                    <i class="fas fa-trash me-1"></i>Hapus Topik
                                </button>
                            </form>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Posts -->
            <h5 class="mb-3">{{ $posts->total() }} Balasan</h5>

            @foreach($posts as $post)
            <div class="card mb-3" id="post-{{ $post->id }}">
                <div class="card-body">
                    <div class="d-flex">
                        <img src="{{ $post->is_anonymous ? asset('images/default-avatar.svg') : ($post->user->photo_url ?? asset('images/default-avatar.svg')) }}" alt="" class="rounded-circle flex-shrink-0 me-3"
                             style="width: 48px; height: 48px; object-fit: cover;"
                             onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';">
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="mb-0 fw-bold">
                                        {{ $post->author_name }}
                                        @if(!$post->is_anonymous && $post->user->role == 'psikolog')
                                            <span class="badge bg-success">Psikolog</span>
                                        @endif
                                    </p>
                                    <small class="text-muted">{{ $post->created_at->format('d M Y, H:i') }}</small>
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    @if($post->is_best_answer)
                                        <span class="badge bg-success"><i class="fas fa-check me-1"></i>Jawaban Terbaik</span>
                                    @endif
                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        <form action="{{ route('admin.forum.delete-post', $post) }}" method="POST" class="d-inline"
                                              onsubmit="return confirm('Hapus balasan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2" title="Hapus Balasan">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            <div class="mt-3">
                                {!! nl2br(e($post->content)) !!}
                            </div>

                            @if($post->comments->count() > 0)
                            <div class="mt-3 ps-3 border-start">
                                @foreach($post->comments as $comment)
                                <div class="mb-2 d-flex justify-content-between align-items-start gap-2">
                                    <small>
                                        <strong>{{ $comment->author_name }}</strong>
                                        @if(!$comment->is_anonymous && ($comment->is_psikolog_answer || ($comment->user->role ?? '') == 'psikolog'))
                                            <span class="badge bg-success badge-sm">Psikolog</span>
                                        @endif
                                        : {{ $comment->content }}
                                        <span class="text-muted">• {{ $comment->created_at->diffForHumans() }}</span>
                                    </small>
                                    @if(auth()->check() && auth()->user()->isAdmin())
                                        <form action="{{ route('admin.forum.delete-comment', $comment) }}" method="POST" class="d-inline flex-shrink-0"
                                              onsubmit="return confirm('Hapus komentar ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link text-danger p-0" style="font-size: 0.78rem;" title="Hapus Komentar">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                            @endif

                            @auth
                            @if(!$topic->is_closed)
                            <div class="mt-3">
                                <button class="btn btn-sm btn-outline-secondary"
                                        onclick="toggleCommentForm({{ $post->id }})">
                                    <i class="fas fa-reply me-1"></i>Balas
                                </button>
                            </div>

                            <div id="comment-form-{{ $post->id }}" class="mt-3" style="display: none;">
                                <form action="{{ route('forum.store-comment', $post) }}" method="POST">
                                    @csrf
                                    <div class="input-group">
                                        <input type="text" name="content" class="form-control" maxlength="2000" placeholder="Tulis komentar..." required>
                                        <button type="submit" class="btn btn-primary">Kirim</button>
                                    </div>
                                    <div class="form-check mt-2">
                                        <input type="checkbox" name="is_anonymous" value="1" id="comment_anon_{{ $post->id }}" class="form-check-input">
                                        <label class="form-check-label small text-muted" for="comment_anon_{{ $post->id }}">
                                            Kirim sebagai anonim
                                        </label>
                                    </div>
                                </form>
                            </div>
                            @endif
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @endforeach

            {{ $posts->links() }}

            <!-- Reply Form -->
            @auth
            @if(!$topic->is_closed)
            <div class="card mt-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Tulis Balasan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('forum.store-post', $topic) }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <textarea name="content" class="form-control @error('content') is-invalid @enderror"
                                      rows="4" placeholder="Tulis balasan Anda..." required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" name="is_anonymous" value="1" id="post_is_anonymous" class="form-check-input" {{ old('is_anonymous') ? 'checked' : '' }}>
                                <label class="form-check-label" for="post_is_anonymous">
                                    Kirim balasan secara anonim (nama Anda akan ditampilkan sebagai "Anonim")
                                </label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-2"></i>Kirim Balasan
                        </button>
                    </form>
                </div>
            </div>
            @else
            <div class="alert alert-secondary mt-4">
                <i class="fas fa-lock me-2"></i>Topik ini sudah ditutup dan tidak menerima balasan baru.
            </div>
            @endif
            @else
            <div class="alert alert-info mt-4">
                <a href="{{ route('login') }}">Login</a> untuk ikut berdiskusi.
            </div>
            @endauth
        </div>

        <div class="col-lg-4">
            <div class="card mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Info Topik</h5>
                </div>
                <div class="card-body">
                    @if(!empty($canSeeTriage))
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Kategori Prioritas</span>
                        <span>{!! $topic->sentiment_badge !!}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Dibuat</span>
                        <span>{{ $topic->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Balasan</span>
                        <span>{{ $posts->total() }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted">Views</span>
                        <span>{{ $topic->views_count }}</span>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Topik Terkait</h5>
                </div>
                <div class="card-body">
                    @if($relatedTopics->count() > 0)
                        @foreach($relatedTopics as $related)
                        <div class="mb-3">
                            <a href="{{ route('forum.topic', $related) }}" class="text-decoration-none">
                                {{ Str::limit($related->title, 50) }}
                            </a>
                            <br>
                            <small class="text-muted">{{ $related->posts_count }} balasan</small>
                        </div>
                        @endforeach
                    @else
                        <p class="text-muted mb-0">Tidak ada topik terkait</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function toggleCommentForm(postId) {
    const form = document.getElementById('comment-form-' + postId);
    form.style.display = form.style.display === 'none' ? 'block' : 'none';
}
</script>
@endpush
@endsection
