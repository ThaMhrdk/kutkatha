@extends('layouts.dashboard')

@section('title', 'Monitoring Lingkungan IoT')
@section('page-title', 'Monitoring Ruang Konseling (ESP32 + DHT22)')

@section('sidebar')
    @include('admin.partials.sidebar')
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
                    <h6 class="mb-1 opacity-75">Warning / Alert</h6>
                    <h2 class="mb-0">{{ $warningCount + $alertCount }}</h2>
                </div>
                <i class="fas fa-exclamation-triangle fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Simulasi / Input Telemetri DHT22</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.monitoring.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="device_id" class="form-label">ID Perangkat ESP32</label>
                        <input type="text" id="device_id" name="device_id" class="form-control" value="ESP32-DHT22-R1" required>
                    </div>
                    <div class="mb-3">
                        <label for="location" class="form-label">Lokasi Ruangan</label>
                        <input type="text" id="location" name="location" class="form-control" value="Ruang Konseling Klinik Kukar" required>
                    </div>
                    <div class="mb-3">
                        <label for="temperature_c" class="form-label">Suhu (°C)</label>
                        <input type="number" id="temperature_c" step="0.1" name="temperature_c" class="form-control" value="24.5" required>
                    </div>
                    <div class="mb-3">
                        <label for="humidity_rh" class="form-label">Kelembapan (% RH)</label>
                        <input type="number" id="humidity_rh" step="0.1" name="humidity_rh" class="form-control" value="55.0" required>
                    </div>
                    <button type="submit" id="submitTelemetryBtn" class="btn btn-primary w-100">
                        <i class="fas fa-save me-1"></i>Catat Telemetri Sensor
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Riwayat Log Sensor DHT22</h5>
                <span class="badge bg-info">Rata-rata: {{ $avgTemp }}°C / {{ $avgHumidity }}%</span>
            </div>
            <div class="card-body">
                @if($logs->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-hover table-sm">
                            <thead>
                                <tr>
                                    <th>Waktu</th>
                                    <th>Perangkat</th>
                                    <th>Lokasi</th>
                                    <th>Suhu</th>
                                    <th>Kelembapan</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($logs as $log)
                                <tr>
                                    <td>{{ $log->recorded_at->format('d M Y H:i') }}</td>
                                    <td>{{ $log->device_id }}</td>
                                    <td>{{ $log->location }}</td>
                                    <td>{{ number_format($log->temperature_c, 1) }} °C</td>
                                    <td>{{ number_format($log->humidity_rh, 1) }} %</td>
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
                    {{ $logs->links() }}
                @else
                    <p class="text-muted text-center py-4 mb-0">Belum ada data telemetri sensor tercatat.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
