@extends('layouts.dashboard')

@section('title', 'Kelola Forum')
@section('page-title', 'Kelola Forum')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card border-primary">
            <div class="card-body text-center">
                <h3 class="text-primary mb-0">{{ $totalTopics }}</h3>
                <small class="text-muted">Total Topik</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-success">
            <div class="card-body text-center">
                <h3 class="text-success mb-0">{{ $totalPosts }}</h3>
                <small class="text-muted">Total Post</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-warning">
            <div class="card-body text-center">
                <h3 class="text-warning mb-0">{{ $reportedPosts }}</h3>
                <small class="text-muted">Dilaporkan</small>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-info">
            <div class="card-body text-center">
                <h3 class="text-info mb-0">{{ $activeUsers }}</h3>
                <small class="text-muted">User Aktif</small>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Kelola Topik Forum</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.forum.create-topic') }}" class="btn btn-sm btn-primary">
                <i class="fas fa-plus me-1"></i>Buat Topik
            </a>
            <a href="{{ route('admin.forum.posts') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-list me-1"></i>Kelola Post
            </a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('admin.forum.index') }}" method="GET" class="row g-3 mb-4">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari topik..."
                       value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>
                    @foreach(($categories ?? ['Kecemasan', 'Hubungan', 'Karir', 'Keluarga', 'Tips & Motivasi']) as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                    <option value="pinned" {{ request('status') == 'pinned' ? 'selected' : '' }}>Pinned</option>
                    <option value="closed" {{ request('status') == 'closed' ? 'selected' : '' }}>Ditutup</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-outline-primary">
                    <i class="fas fa-filter me-2"></i>Filter
                </button>
            </div>
        </form>

        @if($topics->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Topik</th>
                            <th>Kategori</th>
                            <th>Pembuat</th>
                            <th>Posts</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th>Aksi Moderasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topics as $topic)
                        <tr>
                            <td>
                                <a href="{{ route('forum.topic', $topic) }}" class="text-decoration-none fw-semibold text-dark">
                                    {{ Str::limit($topic->title, 45) }}
                                </a>
                            </td>
                            <td>
                                <span class="badge bg-info">{{ $topic->category }}</span>
                            </td>
                            <td>{{ $topic->is_anonymous ? 'Anonim' : ($topic->user?->name ?? 'Pengguna') }}</td>
                            <td>{{ $topic->posts_count }}</td>
                            <td>
                                @if($topic->is_closed)
                                    <span class="badge bg-secondary">Ditutup</span>
                                @elseif($topic->is_pinned)
                                    <span class="badge bg-primary">Pinned</span>
                                @else
                                    <span class="badge bg-success">Aktif</span>
                                @endif
                            </td>
                            <td>{{ $topic->created_at->format('d M Y') }}</td>
                            <td>
                                <div class="d-flex gap-1 flex-wrap text-nowrap">
                                    <a href="{{ route('forum.topic', $topic) }}" class="btn btn-sm btn-outline-primary" title="Lihat">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <form action="{{ route('admin.forum.reclassify', $topic) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-outline-info" title="Klasifikasi Ulang (Naive Bayes)">
                                            <i class="fas fa-sync-alt"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.forum.toggle-pin', $topic) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $topic->is_pinned ? 'btn-primary' : 'btn-outline-secondary' }}"
                                                title="{{ $topic->is_pinned ? 'Lepas Pin' : 'Sematkan (Pin)' }}">
                                            <i class="fas fa-thumbtack"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.forum.toggle-close', $topic) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $topic->is_closed ? 'btn-outline-success' : 'btn-outline-warning' }}"
                                                title="{{ $topic->is_closed ? 'Buka Topik' : 'Tutup Topik' }}">
                                            <i class="fas {{ $topic->is_closed ? 'fa-lock-open' : 'fa-lock' }}"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.forum.delete-topic', $topic) }}" method="POST" class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus topik ini? Semua post dan komentar terkait juga akan dihapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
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
                {{ $topics->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                <h5>Tidak ada topik</h5>
            </div>
        @endif
    </div>
</div>

<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0">Log Audit Moderasi Admin Terbaru</h5>
    </div>
    <div class="card-body">
        @if(($moderationLogs ?? collect())->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm table-hover">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Admin</th>
                            <th>Aksi</th>
                            <th>Target</th>
                            <th>Perubahan</th>
                            <th>Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($moderationLogs as $log)
                        <tr>
                            <td>{{ $log->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $log->admin->name ?? '-' }}</td>
                            <td><span class="badge bg-primary">{{ $log->action }}</span></td>
                            <td>{{ $log->target_type }} #{{ $log->target_id }}</td>
                            <td>{{ $log->old_value ?? '-' }} &rarr; {{ $log->new_value ?? '-' }}</td>
                            <td>{{ Str::limit($log->reason ?? '-', 60) }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">Belum ada catatan log moderasi.</p>
        @endif
    </div>
</div>
@endsection
