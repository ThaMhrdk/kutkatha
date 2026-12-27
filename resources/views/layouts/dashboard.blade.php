<!DOCTYPE html>
<html lang="id" data-theme="{{ (auth()->user()?->preferences['dark_mode'] ?? false) ? 'dark' : 'light' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Kutkatha</title>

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
            try {
                if (window.innerWidth >= 768 && localStorage.getItem('kutkatha_sidebar_collapsed') === '1') {
                    document.documentElement.classList.add('sidebar-collapsed');
                }
            } catch (e) {}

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
        :root {
            --sidebar-width: 260px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            width: var(--sidebar-width);
            background-color: var(--dark-surface);
            border-right: 1px solid rgba(255, 255, 255, 0.06);
            z-index: 1030;
            transition: transform 0.25s ease;
        }

        .sidebar-brand {
            padding: 1.35rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        .sidebar-brand a {
            color: #FFFFFF;
            font-size: 1.35rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sidebar-brand img {
            width: 36px;
            height: 36px;
            border-radius: 50%;
        }

        .sidebar-nav {
            padding: 1rem 0;
            overflow-y: auto;
            max-height: calc(100vh - 150px);
        }

        .nav-section {
            padding: 0.45rem 1.4rem;
            color: rgba(255, 255, 255, 0.48);
            font-size: 0.7rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .sidebar-nav .nav-link {
            color: rgba(255, 255, 255, 0.76);
            margin: 2px 12px;
            padding: 0.62rem 1rem;
            border-radius: 10px;
            display: flex;
            align-items: center;
            font-size: 0.92rem;
            transition: background-color 0.2s ease, color 0.2s ease;
        }

        .sidebar-nav .nav-link:hover {
            color: #FFFFFF;
            background-color: rgba(255, 255, 255, 0.08);
        }

        .sidebar-nav .nav-link.active {
            color: #FFFFFF;
            background-color: rgba(107, 181, 162, 0.18);
            font-weight: 600;
        }

        .sidebar-nav .nav-link.active i {
            color: var(--secondary-color);
        }

        .sidebar-nav .nav-link i {
            width: 22px;
            margin-right: 10px;
            text-align: center;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            transition: margin-left 0.25s ease;
        }

        .sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            z-index: 1020;
        }

        @media (min-width: 768px) {
            html.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }
            html.sidebar-collapsed .main-content {
                margin-left: 0;
            }
        }

        .top-navbar {
            background: var(--surface-color);
            padding: 0.9rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        .content-wrapper {
            padding: 1.5rem;
            flex: 1 0 auto;
        }

        .stat-card {
            background-color: var(--surface-color);
            color: var(--text-main);
            border: 1px solid var(--border-color);
            border-top-width: 3px;
            border-radius: 14px;
            padding: 1.3rem 1.45rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .stat-card h6 {
            color: var(--text-muted-custom) !important;
            opacity: 1 !important;
            font-size: 0.78rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.03em;
        }

        .stat-card h2 {
            color: #0F172A;
            font-size: 1.65rem;
            font-weight: 700;
        }

        .stat-card i {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            opacity: 1 !important;
            flex-shrink: 0;
        }

        .stat-card.primary { border-top-color: #4A90A4; }
        .stat-card.primary i { background-color: #EDF5F7; color: #4A90A4; }

        .stat-card.success { border-top-color: #6BB5A2; }
        .stat-card.success i { background-color: #EAF5F2; color: #3D8B78; }

        .stat-card.warning { border-top-color: #F5A962; }
        .stat-card.warning i { background-color: #FEF5EC; color: #C97A2B; }

        .stat-card.danger { border-top-color: #DC4C46; }
        .stat-card.danger i { background-color: #FDECEC; color: #C53030; }

        @media (max-width: 767.98px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .sidebar-backdrop.show {
                display: block;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}">
                <img src="{{ asset('images/logo-kutkatha.png') }}" alt="Kutkatha Logo">
                Kutkatha
            </a>
        </div>

        <nav class="sidebar-nav">
            @yield('sidebar')
        </nav>

        <div class="position-absolute bottom-0 w-100 p-3 border-top border-secondary">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-light btn-sm w-100">
                    <i class="fas fa-sign-out-alt me-2"></i>Keluar
                </button>
            </form>
        </div>
    </aside>
    <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <button type="button" class="btn btn-outline-secondary btn-sm me-3" id="sidebarToggle" title="Buka/Tutup Sidebar" aria-label="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </button>
                <h5 class="mb-0 d-inline">@yield('page-title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-2">
                @php
                    $isDark = (auth()->user()?->preferences['dark_mode'] ?? false);
                    $unreadNotificationsCount = auth()->check() ? auth()->user()->unreadNotifications()->count() : 0;
                @endphp
                <button type="button" class="btn btn-outline-secondary btn-sm" id="quickThemeToggle"
                        title="{{ $isDark ? 'Mode Terang' : 'Mode Gelap' }}" aria-label="Ubah Tema">
                    <i class="fas {{ $isDark ? 'fa-sun text-warning' : 'fa-moon' }}"></i>
                </button>
                <a href="{{ route('notifications.index') }}" class="btn btn-link text-muted px-2 position-relative" title="Notifikasi" aria-label="Notifikasi">
                    <i class="fas fa-bell"></i>
                    @if($unreadNotificationsCount > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size: 0.65rem;">
                            {{ $unreadNotificationsCount > 9 ? '9+' : $unreadNotificationsCount }}
                        </span>
                    @endif
                </a>
                <a href="{{ route('settings.index') }}" class="btn btn-link text-muted px-2" title="Pengaturan">
                    <i class="fas fa-cog"></i>
                </a>
                <span class="me-2 d-none d-sm-inline">{{ Auth::user()->name }}</span>
                <img src="{{ Auth::user()->photo_url ?? asset('images/default-avatar.svg') }}" alt="Profile" class="rounded-circle flex-shrink-0"
                     style="width: 40px; height: 40px; min-width: 40px; min-height: 40px; display: block; object-fit: cover;"
                     onerror="this.onerror=null;this.src='{{ asset('images/default-avatar.svg') }}';">
            </div>
        </nav>

        <!-- Content -->
        <main class="content-wrapper">
            <!-- Flash Messages -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show" role="alert">
                    <i class="fas fa-info-circle me-2"></i>{{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        (function () {
            const toggleBtn = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');
            const backdrop = document.getElementById('sidebarBackdrop');

            if (toggleBtn && sidebar) {
                toggleBtn.addEventListener('click', function () {
                    if (window.innerWidth >= 768) {
                        const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
                        try {
                            localStorage.setItem('kutkatha_sidebar_collapsed', collapsed ? '1' : '0');
                        } catch (e) {}
                    } else {
                        const open = sidebar.classList.toggle('show');
                        if (backdrop) backdrop.classList.toggle('show', open);
                    }
                });
            }

            if (backdrop && sidebar) {
                backdrop.addEventListener('click', function () {
                    sidebar.classList.remove('show');
                    backdrop.classList.remove('show');
                });
            }

            const themeBtn = document.getElementById('quickThemeToggle');
            if (themeBtn) {
                themeBtn.addEventListener('click', async function () {
                    const icon = themeBtn.querySelector('i');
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
                            themeBtn.title = dark ? 'Mode Terang' : 'Mode Gelap';
                            if (icon) {
                                icon.className = dark ? 'fas fa-sun text-warning' : 'fas fa-moon';
                            }
                        }
                    } catch (e) {}
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>
