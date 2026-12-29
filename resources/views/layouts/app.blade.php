<!DOCTYPE html>
<html lang="id" data-theme="{{ (auth()->user()?->preferences['dark_mode'] ?? false) ? 'dark' : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kutkatha') - Layanan Psikologis Kutai Kartanegara</title>

    <!-- Favicon -->
    <link rel="shortcut icon" href="{{ asset('images/logo-kutkatha.png') }}?v=1" type="image/png">
    <link rel="icon" href="{{ asset('images/logo-kutkatha.png') }}?v=1" type="image/png">
    <link rel="apple-touch-icon" href="{{ asset('images/logo-kutkatha.png') }}?v=1">

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @include('partials.theme-tokens')

    <script>
        (function () {
            const defaultAvatar = @json(asset('images/default-avatar.svg'));
            const defaultArticle = @json(asset('images/default-article.svg'));
            document.addEventListener('error', function (e) {
                const el = e.target;
                if (!el || el.tagName !== 'IMG' || el.dataset.fbApplied) return;
                el.dataset.fbApplied = '1';
                const src = el.getAttribute('src') || '';
                if (el.classList.contains('rounded-circle') || src.includes('profile-photos') || src.includes('profiles')) {
                    el.src = defaultAvatar;
                } else if (src.includes('/storage/') || src.includes('/images/articles/')) {
                    el.src = defaultArticle;
                }
            }, true);
        })();
    </script>

    <style>
        html,
        body {
            height: 100%;
        }

        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        main {
            flex: 1 0 auto;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
        }

        .hero-section {
            background-color: #3A7C8E;
            border-bottom: 1px solid rgba(255, 255, 255, 0.14);
            min-height: 480px;
        }

        .card {
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .card:hover {
            border-color: #CBD5E1;
            box-shadow: 0 6px 16px rgba(15, 23, 42, 0.06);
        }

        .footer {
            flex-shrink: 0;
            background-color: var(--dark-surface);
            color: #FFFFFF;
        }

        .nav-link {
            font-weight: 500;
            color: #334155;
            border-radius: 8px;
        }

        .nav-link:hover,
        .nav-link.active,
        .navbar-light .navbar-nav .nav-link.show,
        .navbar-light .navbar-nav .show > .nav-link {
            color: var(--primary-color) !important;
        }

        .navbar-nav .nav-link.active {
            font-weight: 600;
            background-color: var(--primary-soft);
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom sticky-top">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
                <img src="{{ asset('images/logo-kutkatha.png') }}" alt="Kutkatha Logo" style="width: 35px; height: 35px; border-radius: 50%; margin-right: 10px;">
                Kutkatha
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">Artikel</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('campaigns.public*') ? 'active' : '' }}" href="{{ route('campaigns.public') }}">Kampanye</a>
                    </li>
                    @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('forum.*') ? 'active' : '' }}" href="{{ route('forum.index') }}">Forum</a>
                    </li>
                    @endauth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang Kami</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('contact*') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a>
                    </li>
                </ul>
                <ul class="navbar-nav align-items-lg-center gap-2">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">Masuk</a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-primary ms-lg-1" href="{{ route('register.role') }}">Daftar</a>
                        </li>
                    @else
                        @php
                            $isDarkPublic = (auth()->user()?->preferences['dark_mode'] ?? false);
                        @endphp
                        <li class="nav-item">
                            <button type="button" class="btn btn-outline-secondary btn-sm rounded-pill px-2" id="publicThemeToggle"
                                    title="{{ $isDarkPublic ? 'Mode Terang' : 'Mode Gelap' }}" aria-label="Ubah Tema">
                                <i class="fas {{ $isDarkPublic ? 'fa-sun text-warning' : 'fa-moon' }}"></i>
                            </button>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-sm rounded-pill px-3 d-inline-flex align-items-center">
                                <i class="fas fa-arrow-left me-2"></i>Kembali ke Dashboard
                            </a>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user-circle me-1"></i> {{ Auth::user()->name }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->isUser())
                                    <li><a class="dropdown-item" href="{{ route('user.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('user.booking.index') }}"><i class="fas fa-calendar me-2"></i>Booking Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('user.consultation.index') }}"><i class="fas fa-comments me-2"></i>Konsultasi</a></li>
                                @elseif(Auth::user()->isPsikolog())
                                    <li><a class="dropdown-item" href="{{ route('psikolog.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('psikolog.schedule.index') }}"><i class="fas fa-calendar me-2"></i>Jadwal Saya</a></li>
                                    <li><a class="dropdown-item" href="{{ route('psikolog.booking.index') }}"><i class="fas fa-calendar-check me-2"></i>Booking</a></li>
                                @elseif(Auth::user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard Admin</a></li>
                                    <li><a class="dropdown-item" href="{{ route('admin.psikolog.index') }}"><i class="fas fa-user-check me-2"></i>Verifikasi Psikolog</a></li>
                                    <li><a class="dropdown-item" href="{{ (\Illuminate\Support\Facades\Route::has('admin.article.index') ? route('admin.article.index') : '#') }}"><i class="fas fa-newspaper me-2"></i>Kelola Artikel</a></li>
                                @elseif(Auth::user()->isPemerintah())
                                    <li><a class="dropdown-item" href="{{ route('pemerintah.dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a></li>
                                    <li><a class="dropdown-item" href="{{ route('pemerintah.reports') }}"><i class="fas fa-chart-bar me-2"></i>Laporan</a></li>
                                    <li><a class="dropdown-item" href="{{ route('pemerintah.campaigns.index') }}"><i class="fas fa-bullhorn me-2"></i>Kampanye Edukasi</a></li>
                                @endif
                                <li><a class="dropdown-item" href="{{ route('settings.index') }}"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger">
                                            <i class="fas fa-sign-out-alt me-2"></i>Keluar
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show m-0" role="alert">
            <div class="container">
                <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show m-0" role="alert">
            <div class="container">
                <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    @if(session('info'))
        <div class="alert alert-info alert-dismissible fade show m-0" role="alert">
            <div class="container">
                <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer py-5 mt-0">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <h5 class="mb-3 text-white fw-bold"><i class="fas fa-brain me-2"></i>Kutkatha</h5>
                    <p class="text-light opacity-75">
                        Platform digital layanan psikologis untuk masyarakat Kutai Kartanegara.
                        Meningkatkan kesadaran kesehatan mental dan mempermudah akses bantuan psikolog profesional.
                    </p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h6 class="mb-3 text-white fw-semibold">Layanan</h6>
                    <ul class="list-unstyled">
                        @php
                            $serviceHref = auth()->check()
                                ? (auth()->user()->isUser() ? route('user.psikolog.index') : route('dashboard'))
                                : route('login');
                        @endphp
                        <li><a href="{{ $serviceHref }}" class="text-light opacity-75 text-decoration-none footer-link">Konsultasi Online</a></li>
                        <li><a href="{{ $serviceHref }}" class="text-light opacity-75 text-decoration-none footer-link">Konsultasi Offline</a></li>
                        <li><a href="{{ $serviceHref }}" class="text-light opacity-75 text-decoration-none footer-link">Chat Konseling</a></li>
                    </ul>
                </div>
                <div class="col-lg-2 mb-4">
                    <h6 class="mb-3 text-white fw-semibold">Tautan</h6>
                    <ul class="list-unstyled">
                        <li><a href="{{ route('articles.index') }}" class="text-light opacity-75 text-decoration-none footer-link">Artikel</a></li>
                        <li><a href="{{ route('about') }}" class="text-light opacity-75 text-decoration-none footer-link">Tentang Kami</a></li>
                        <li><a href="{{ route('contact') }}" class="text-light opacity-75 text-decoration-none footer-link">Kontak</a></li>
                        <li><a href="{{ route('mobile.download') }}" class="text-light opacity-75 text-decoration-none footer-link"><i class="fab fa-android me-1"></i>Aplikasi Android</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 mb-4">
                    <h6 class="mb-3 text-white fw-semibold">Kontak</h6>
                    <ul class="list-unstyled text-light opacity-75">
                        <li><i class="fas fa-map-marker-alt me-2"></i>Tenggarong, Kutai Kartanegara</li>
                        <li><i class="fas fa-phone me-2"></i>(0541) 123-4567</li>
                        <li><i class="fas fa-envelope me-2"></i>info@kutkatha.id</li>
                    </ul>
                    <div class="mt-3 d-flex align-items-center gap-3">
                        <a href="mailto:info@kutkatha.id" class="text-light opacity-75 footer-link" title="Email Resmi Kutkatha" aria-label="Email Resmi Kutkatha"><i class="fas fa-envelope fa-lg"></i></a>
                        <a href="{{ route('contact') }}" class="text-light opacity-75 footer-link" title="Halaman Kontak Kutkatha" aria-label="Halaman Kontak Kutkatha"><i class="fas fa-headset fa-lg"></i></a>
                        <a href="{{ route('mobile.download') }}" class="text-light opacity-75 footer-link" title="Unduh Aplikasi Android Kutkatha" aria-label="Unduh Aplikasi Android Kutkatha"><i class="fab fa-android fa-lg"></i></a>
                    </div>
                </div>
            </div>
            <hr class="my-4 opacity-25">
            <div class="row">
                <div class="col-md-6">
                    <p class="mb-0 text-light opacity-75">&copy; {{ date('Y') }} Kutkatha. All rights reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="mb-0 text-light opacity-75">
                        Didukung oleh Pemerintah Kabupaten Kutai Kartanegara
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    @auth
    <script>
        (function () {
            const btn = document.getElementById('publicThemeToggle');
            if (!btn) return;
            btn.addEventListener('click', async function () {
                const icon = btn.querySelector('i');
                const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                try {
                    const res = await fetch('{{ route('settings.dark-mode') }}', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrf,
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    });
                    if (res.ok) {
                        const data = await res.json();
                        const dark = Boolean(data.dark_mode);
                        document.documentElement.setAttribute('data-theme', dark ? 'dark' : 'light');
                        btn.title = dark ? 'Mode Terang' : 'Mode Gelap';
                        if (icon) {
                            icon.className = dark ? 'fas fa-sun text-warning' : 'fas fa-moon';
                        }
                    }
                } catch (e) {}
            });
        })();
    </script>
    @endauth

    @stack('scripts')
</body>
</html>
