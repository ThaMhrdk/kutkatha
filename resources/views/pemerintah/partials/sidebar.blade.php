<div class="nav-section">Menu Utama</div>
<a href="{{ route('pemerintah.dashboard') }}" class="nav-link {{ request()->routeIs('pemerintah.dashboard') ? 'active' : '' }}">
    <i class="fas fa-tachometer-alt"></i> Dashboard
</a>
<a href="{{ route('pemerintah.reports') }}" class="nav-link {{ request()->routeIs('pemerintah.reports') || request()->routeIs('pemerintah.report.*') ? 'active' : '' }}">
    <i class="fas fa-chart-bar"></i> Laporan
</a>
<a href="{{ route('pemerintah.statistics') }}" class="nav-link {{ request()->routeIs('pemerintah.statistics') ? 'active' : '' }}">
    <i class="fas fa-chart-pie"></i> Statistik
</a>
<a href="{{ route('pemerintah.campaigns.index') }}" class="nav-link {{ request()->routeIs('pemerintah.campaigns.*') ? 'active' : '' }}">
    <i class="fas fa-bullhorn"></i> Kampanye Edukasi
</a>
@if(\Illuminate\Support\Facades\Route::has('pemerintah.monitoring.index'))
<a href="{{ route('pemerintah.monitoring.index') }}" class="nav-link {{ request()->routeIs('pemerintah.monitoring.*') ? 'active' : '' }}">
    <i class="fas fa-thermometer-half"></i> Monitoring Lingkungan
</a>
@endif

<div class="nav-section mt-3">Komunitas</div>
<a href="{{ route('forum.index') }}" class="nav-link {{ request()->routeIs('forum.*') ? 'active' : '' }}">
    <i class="fas fa-users"></i> Forum Diskusi
</a>
<a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
    <i class="fas fa-newspaper"></i> Artikel
</a>

<div class="nav-section mt-3">Akun</div>
<a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
    <i class="fas fa-cog"></i> Pengaturan
</a>

<div class="nav-section mt-3">Situs Publik</div>
<a href="{{ route('home') }}" class="nav-link">
    <i class="fas fa-globe"></i> Lihat Halaman Publik
</a>
