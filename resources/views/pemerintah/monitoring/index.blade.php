@extends('layouts.dashboard')

@section('title', 'Monitoring Lingkungan Pemerintah')
@section('page-title', 'Ringkasan Monitoring Lingkungan Ruang Konseling (DHT22)')

@section('sidebar')
    @include('pemerintah.partials.sidebar')
@endsection

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Suhu Terkini</h6>
                    <h2 class="mb-0">{{ $latestLog ? number_format($latestLog->temperature_c, 1) . ' °C' : '-' }}</h2>
                </div>
                <i class="fas fa-temperature-high fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Kelembapan Terkini</h6>
                    <h2 class="mb-0">{{ $latestLog ? number_format($latestLog->humidity_rh, 1) . ' %' : '-' }}</h2>
                </div>
                <i class="fas fa-tint fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Pembacaan Normal</h6>
                    <h2 class="mb-0">{{ $normalCount }}</h2>
                </div>
                <i class="fas fa-check-circle fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Total Peringatan Ambang Batas</h6>
                    <h2 class="mb-0">{{ $warningCount + $alertCount }}</h2>
                </div>
                <i class="fas fa-exclamation-triangle fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0">Log Kualitas Lingkungan Klinik</h5>
        <span class="badge bg-info">Rata-rata: {{ $avgTemp }}°C / {{ $avgHumidity }}% RH</span>
    </div>
    <div class="card-body">
        @if($logs->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover table-sm">
                    <thead>
                        <tr>
                            <th>Waktu Rekam</th>
                            <th>ID Perangkat</th>
                            <th>Lokasi</th>
                            <th>Suhu (°C)</th>
                            <th>Kelembapan (%)</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                        <tr>
                            <td>{{ $log->recorded_at->format('d M Y H:i') }}</td>
                            <td>{{ $log->device_id }}</td>
                            <td>{{ $log->location }}</td>
                            <td>{{ number_format($log->temperature_c, 1) }}</td>
                            <td>{{ number_format($log->humidity_rh, 1) }}</td>
                            <td>
                                <span class="badge bg-{{ $log->status === 'normal' ? 'success' : ($log->status === 'warning' ? 'warning' : 'danger') }}">
                                    {{ strtoupper($log->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-3">
                {{ $logs->links() }}
            </div>
        @else
            <p class="text-muted text-center py-4 mb-0">Belum ada data sensor IoT yang tersedia.</p>
        @endif
    </div>
</div>
@endsection
