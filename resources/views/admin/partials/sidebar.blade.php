<div class="nav-section">Menu Utama</div>
<a href="{{ route('admin.dashboard') }}" class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <i class="fas fa-tachometer-alt"></i> Dashboard
</a>
<a href="{{ route('admin.psikolog.index') }}" class="nav-link {{ request()->routeIs('admin.psikolog.*') ? 'active' : '' }}">
    <i class="fas fa-user-check"></i> Verifikasi Psikolog
</a>
<a href="{{ route('admin.users.index') }}" class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
    <i class="fas fa-users-cog"></i> Kelola Pengguna
</a>

<div class="nav-section mt-3">Manajemen</div>
<a href="{{ route('admin.article.index') }}" class="nav-link {{ request()->routeIs('admin.article.*') ? 'active' : '' }}">
    <i class="fas fa-newspaper"></i> Kelola Artikel
</a>
<a href="{{ route('admin.forum.index') }}" class="nav-link {{ request()->routeIs('admin.forum.*') ? 'active' : '' }}">
    <i class="fas fa-comments"></i> Kelola Forum
</a>
<a href="{{ route('admin.monitoring.index') }}" class="nav-link {{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}">
    <i class="fas fa-thermometer-half"></i> Monitoring IoT
</a>
<a href="{{ route('admin.report.index') }}" class="nav-link {{ request()->routeIs('admin.report.*') ? 'active' : '' }}">
    <i class="fas fa-chart-bar"></i> Laporan
</a>

<div class="nav-section mt-3">Komunitas</div>
<a href="{{ route('forum.index') }}" class="nav-link {{ request()->routeIs('forum.*') ? 'active' : '' }}">
    <i class="fas fa-users"></i> Forum Diskusi
</a>
<a href="{{ route('articles.index') }}" class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}">
    <i class="fas fa-book-open"></i> Artikel
</a>

<div class="nav-section mt-3">Akun</div>
<a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
    <i class="fas fa-cog"></i> Pengaturan
</a>

<div class="nav-section mt-3">Situs Publik</div>
<a href="{{ route('home') }}" class="nav-link">
    <i class="fas fa-globe"></i> Lihat Halaman Publik
</a>
