@extends('layouts.dashboard')

@section('title', 'Dashboard Pemerintah')
@section('page-title', 'Dashboard Pemerintah')

@section('sidebar')
    @include('pemerintah.partials.sidebar')
@endsection

@section('content')
<div class="alert alert-info mb-4">
    <i class="fas fa-info-circle me-2"></i>
    Selamat datang di Dashboard Pemantauan Kesehatan Mental Kabupaten Kutai Kartanegara
</div>

<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card primary">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Total Layanan</h6>
                    <h2 class="mb-0">{{ $totalConsultations }}</h2>
                </div>
                <i class="fas fa-handshake fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Psikolog Aktif</h6>
                    <h2 class="mb-0">{{ $activePsikologs }}</h2>
                </div>
                <i class="fas fa-user-md fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Warga Terlayani</h6>
                    <h2 class="mb-0">{{ $totalUsers }}</h2>
                </div>
                <i class="fas fa-users fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card danger">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-1 opacity-75">Tingkat Kepuasan</h6>
                    <h2 class="mb-0">{{ $satisfactionRate }}%</h2>
                </div>
                <i class="fas fa-smile fa-2x opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Tren Layanan Kesehatan Mental (6 Bulan Terakhir)</h5>
            </div>
            <div class="card-body">
                <canvas id="trendChart" height="100"></canvas>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Distribusi Jenis Layanan</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-video fa-2x text-primary mb-2"></i>
                            <h4 class="mb-0">{{ $onlineConsultations }}</h4>
                            <small class="text-muted">Konsultasi Online</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-user-friends fa-2x text-success mb-2"></i>
                            <h4 class="mb-0">{{ $offlineConsultations }}</h4>
                            <small class="text-muted">Konsultasi Offline</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="text-center p-3 bg-light rounded">
                            <i class="fas fa-comments fa-2x text-info mb-2"></i>
                            <h4 class="mb-0">{{ $chatConsultations }}</h4>
                            <small class="text-muted">Konsultasi Chat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Distribusi Masalah</h5>
            </div>
            <div class="card-body">
                <canvas id="issueChart" height="200"></canvas>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Quick Links</h5>
            </div>
            <div class="card-body">
                <a href="{{ route('pemerintah.reports') }}" class="btn btn-outline-primary w-100 mb-2">
                    <i class="fas fa-file-alt me-2"></i>Lihat Laporan Lengkap
                </a>
                <a href="{{ route('pemerintah.statistics') }}" class="btn btn-outline-success w-100 mb-2">
                    <i class="fas fa-chart-pie me-2"></i>Statistik Detail
                </a>
                <a href="{{ route('pemerintah.campaigns.index') }}" class="btn btn-outline-warning w-100 mb-2">
                    <i class="fas fa-bullhorn me-2"></i>Kampanye Edukasi
                </a>
                <a href="{{ (\Illuminate\Support\Facades\Route::has('pemerintah.monitoring.index') ? route('pemerintah.monitoring.index') : '#') }}" class="btn btn-outline-info w-100">
                    <i class="fas fa-thermometer-half me-2"></i>Monitoring Lingkungan DHT22
                </a>
            </div>
        </div>

        @if(!empty($topicDistribution ?? []))
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0">Distribusi Kategori Forum Komunitas</h6>
            </div>
            <div class="card-body small">
                @foreach($topicDistribution as $cat => $cnt)
                <div class="d-flex justify-content-between mb-1">
                    <span>{{ $cat }}</span>
                    <span class="badge bg-primary">{{ $cnt }} topik</span>
                </div>
                @endforeach
            </div>
        </div>
        @endif
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
// Trend Chart with Real Data
const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const monthlyData = @json($monthlyConsultations);

// Get last 6 months data
const currentMonth = new Date().getMonth(); // 0-11
const last6MonthsLabels = [];
const last6MonthsData = [];

for (let i = 5; i >= 0; i--) {
    let monthIndex = currentMonth - i;
    if (monthIndex < 0) monthIndex += 12;
    last6MonthsLabels.push(monthNames[monthIndex]);
    last6MonthsData.push(monthlyData[monthIndex + 1] ?? 0);
}

new Chart(document.getElementById('trendChart'), {
    type: 'line',
    data: {
        labels: last6MonthsLabels,
        datasets: [{
            label: 'Jumlah Layanan',
            data: last6MonthsData,
            borderColor: '#4A90A4',
            backgroundColor: 'rgba(74, 144, 164, 0.1)',
            fill: true,
            tension: 0.4
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true } }
    }
});

// Issue Distribution Chart with Real Data
const consultationsByType = @json($consultationsByType);
const typeLabels = Object.keys(consultationsByType).length > 0 ? Object.keys(consultationsByType).map(t => t.charAt(0).toUpperCase() + t.slice(1)) : ['Belum ada data'];
const typeData = Object.keys(consultationsByType).length > 0 ? Object.values(consultationsByType) : [1];
const typeColors = ['#4A90A4', '#6BB5A2', '#F4A261', '#E76F51', '#9CA3AF'];

new Chart(document.getElementById('issueChart'), {
    type: 'doughnut',
    data: {
        labels: typeLabels,
        datasets: [{
            data: typeData,
            backgroundColor: typeColors.slice(0, typeLabels.length)
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom', labels: { boxWidth: 12 } } }
    }
});
</script>
@endpush
@endsection
