@extends('layouts.dashboard')

@section('title', 'Notifikasi')
@section('page-title', 'Pusat Notifikasi')

@section('sidebar')
    @include('partials.role-sidebar')
@endsection

@section('content')
<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h5 class="mb-0">Notifikasi Saya</h5>
            <small class="text-muted">{{ $unreadCount }} belum dibaca</small>
        </div>
        @if($unreadCount > 0)
            <form action="{{ route('notifications.read-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-primary">
                    <i class="fas fa-check-double me-1"></i>Tandai Semua Dibaca
                </button>
            </form>
        @endif
    </div>
    <div class="card-body">
        @if($notifications->count() > 0)
            <div class="list-group list-group-flush">
                @foreach($notifications as $notification)
                    @php
                        $data = $notification->data ?? [];
                        $actionUrl = $data['action_url'] ?? null;
                        $isUnread = $notification->read_at === null;
                    @endphp
                    <div class="list-group-item d-flex justify-content-between align-items-start gap-3 py-3 {{ $isUnread ? 'bg-light' : '' }}">
                        <div class="flex-grow-1">
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <h6 class="mb-0">{{ $data['title'] ?? 'Notifikasi Sistem' }}</h6>
                                @if($isUnread)
                                    <span class="badge bg-primary">Baru</span>
                                @endif
                            </div>
                            <p class="mb-1 text-muted small">{{ $data['message'] ?? '-' }}</p>
                            <small class="text-muted">
                                <i class="far fa-clock me-1"></i>{{ $notification->created_at->diffForHumans() }}
                            </small>
                        </div>
                        <div class="d-flex gap-2 align-items-center flex-shrink-0">
                            @if($actionUrl)
                                <a href="{{ url($actionUrl) }}" class="btn btn-sm btn-outline-primary">
                                    Buka
                                </a>
                            @endif
                            @if($isUnread)
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-secondary" title="Tandai Sudah Dibaca">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-3">
                {{ $notifications->links() }}
            </div>
        @else
            <div class="text-center py-5">
                <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                <h5>Belum Ada Notifikasi</h5>
                <p class="text-muted mb-0">Pembaruan status booking, konsultasi, verifikasi, dan laporan akan tampil di sini.</p>
            </div>
        @endif
    </div>
</div>
@endsection
