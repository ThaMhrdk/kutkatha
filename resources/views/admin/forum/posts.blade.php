@extends('layouts.dashboard')

@section('title', 'Kelola Post Forum')
@section('page-title', 'Kelola Post Forum')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Semua Balasan Forum</h5>
        <a href="{{ route('admin.forum.index') }}" class="btn btn-sm btn-outline-primary">
            <i class="fas fa-arrow-left me-1"></i>Kembali ke Topik Forum
        </a>
    </div>
    <div class="card-body">
        @if($posts->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Penulis</th>
                            <th>Topik</th>
                            <th>Isi Balasan</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($posts as $post)
                        <tr>
                            <td>
                                {{ $post->user->name ?? '-' }}
                                @if($post->is_anonymous)
                                    <span class="badge bg-secondary ms-1">Anonim</span>
                                @endif
                            </td>
                            <td>
                                @if($post->topic)
                                    <a href="{{ route('forum.topic', $post->topic) }}">{{ Str::limit($post->topic->title, 40) }}</a>
                                @else
                                    <span class="text-muted">Topik dihapus</span>
                                @endif
                            </td>
                            <td>{{ Str::limit($post->content, 80) }}</td>
                            <td>{{ $post->created_at->format('d M Y H:i') }}</td>
                            <td>
                                <form action="{{ route('admin.forum.delete-post', $post) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus post ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Post">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $posts->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-comments fa-4x text-muted mb-3"></i>
                <h5>Belum ada balasan forum</h5>
            </div>
        @endif
    </div>
</div>
@endsection
