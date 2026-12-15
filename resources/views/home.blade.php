@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
<!-- Hero Section -->
<section class="hero-section text-white py-5">
    <div class="container">
        <div class="row align-items-center min-vh-50">
            <div class="col-lg-6 py-5">
                <h1 class="display-4 fw-bold mb-4">Kesehatan Mental Anda, Prioritas Kami</h1>
                <p class="lead mb-4">
                    Kutkatha menyediakan layanan konseling psikologis profesional untuk masyarakat
                    Kutai Kartanegara. Konsultasi online, offline, atau melalui chat dengan psikolog berpengalaman.
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    @guest
                        <a href="{{ route('register.role') }}" class="btn btn-light btn-lg px-4">
                            <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-sign-in-alt me-2"></i>Masuk
                        </a>
                    @else
                        @if(Auth::user()->isUser())
                            <a href="{{ route('user.psikolog.index') }}" class="btn btn-light btn-lg px-4">
                                <i class="fas fa-search me-2"></i>Cari Psikolog
                            </a>
                        @endif
                        <a href="{{ route('forum.index') }}" class="btn btn-outline-light btn-lg px-4">
                            <i class="fas fa-comments me-2"></i>Forum Komunitas
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6 text-center py-4">
                <img src="{{ asset('images/hero-kutkatha-hd.png') }}" alt="Ilustrasi Layanan Konseling Kesehatan Mental Kutkatha" class="img-fluid" style="max-height: 410px;">
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Layanan Kami</h2>
            <p class="text-muted">Berbagai pilihan konsultasi sesuai kebutuhan Anda</p>
        </div>
        <div class="row g-4">
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="rounded-circle bg-primary-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-video fa-2x text-primary-custom"></i>
                        </div>
                        <h5 class="card-title">Konsultasi Online</h5>
                        <p class="card-text text-muted">
                            Konsultasi melalui video call dari rumah Anda. Praktis dan nyaman tanpa perlu keluar rumah.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="rounded-circle bg-secondary-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-hospital fa-2x text-success"></i>
                        </div>
                        <h5 class="card-title">Konsultasi Tatap Muka</h5>
                        <p class="card-text text-muted">
                            Bertemu langsung dengan psikolog di lokasi yang telah ditentukan untuk konsultasi mendalam.
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card h-100 text-center p-4">
                    <div class="card-body">
                        <div class="rounded-circle bg-warning-light d-inline-flex align-items-center justify-content-center mb-3" style="width: 80px; height: 80px;">
                            <i class="fas fa-comments fa-2x text-warning"></i>
                        </div>
                        <h5 class="card-title">Chat Konseling</h5>
                        <p class="card-text text-muted">
                            Curhat melalui chat dengan psikolog. Cocok untuk Anda yang lebih nyaman berkomunikasi via teks.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="fw-bold">Cara Kerja</h2>
            <p class="text-muted">Langkah mudah untuk memulai konsultasi</p>
        </div>
        <div class="row g-4">
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary-custom text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">1</span>
                </div>
                <h5>Daftar Akun</h5>
                <p class="text-muted small">Buat akun gratis untuk mengakses layanan</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary-custom text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">2</span>
                </div>
                <h5>Pilih Psikolog</h5>
                <p class="text-muted small">Cari psikolog sesuai kebutuhan Anda</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary-custom text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">3</span>
                </div>
                <h5>Booking Jadwal</h5>
                <p class="text-muted small">Pilih jadwal dan tipe konsultasi</p>
            </div>
            <div class="col-md-3 text-center">
                <div class="rounded-circle bg-primary-custom text-white d-inline-flex align-items-center justify-content-center mb-3" style="width: 60px; height: 60px;">
                    <span class="fw-bold fs-4">4</span>
                </div>
                <h5>Mulai Konsultasi</h5>
                <p class="text-muted small">Lakukan konsultasi dengan psikolog</p>
            </div>
        </div>
    </div>
</section>

<!-- Psychologists -->
@if($psikologs->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Psikolog Kami</h2>
                <p class="text-muted mb-0">Psikolog profesional siap membantu Anda</p>
            </div>
            @auth
                @if(Auth::user()->isUser())
                <a href="{{ route('user.psikolog.index') }}" class="btn btn-outline-primary">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
                @endif
            @endauth
        </div>
        <div class="row g-4">
            @foreach($psikologs as $psikolog)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center p-4">
                        <img src="{{ $psikolog->user->photo_url }}" alt="{{ $psikolog->user->name }}"
                             class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                        <h5 class="card-title mb-1">{{ $psikolog->user->name }}</h5>
                        <p class="text-primary-custom mb-2">{{ $psikolog->specialization }}</p>
                        <p class="text-muted small mb-3">
                            <i class="fas fa-briefcase me-1"></i>{{ $psikolog->experience_years }} tahun pengalaman
                        </p>
                        <div class="d-flex justify-content-center gap-2 mb-3">
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-star text-warning me-1"></i>{{ $psikolog->average_rating }}
                            </span>
                            <span class="badge bg-light text-dark">
                                {{ $psikolog->total_consultations }} konsultasi
                            </span>
                        </div>
                        @auth
                            @if(Auth::user()->isUser())
                            <a href="{{ route('user.psikolog.show', $psikolog) }}" class="btn btn-primary btn-sm">
                                Lihat Profil
                            </a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-primary btn-sm">
                                Lihat Profil
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- Articles -->
@if($articles->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-1">Artikel Kesehatan Mental</h2>
                <p class="text-muted mb-0">Tingkatkan pemahaman Anda tentang kesehatan mental</p>
            </div>
            <a href="{{ route('articles.index') }}" class="btn btn-outline-primary">
                Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
            </a>
        </div>
        <div class="row g-4">
            @foreach($articles as $article)
            <div class="col-md-4">
                <div class="card h-100 position-relative article-card-clickable">
                    <div class="article-thumb-wrap rounded-top">
                        @if($article->featured_image)
                        <img src="{{ $article->image_url }}" class="card-img-top" alt="{{ $article->title }}" style="height: 190px; width: 100%; object-fit: cover; object-position: center 25%;">
                        @else
                        <div class="card-img-top article-placeholder d-flex align-items-center justify-content-center" style="height: 190px;">
                            <i class="fas fa-newspaper fa-3x text-primary-custom opacity-75"></i>
                        </div>
                        @endif
                    </div>
                    <div class="card-body">
                        <span class="badge bg-primary-custom mb-2">{{ $article->category }}</span>
                        <h5 class="card-title article-card-title">{{ Str::limit($article->title, 50) }}</h5>
                        <p class="card-text text-muted small">{{ Str::limit($article->excerpt ?? strip_tags($article->content), 100) }}</p>
                    </div>
                    <div class="card-footer bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>{{ $article->published_at?->format('d M Y') ?? $article->created_at->format('d M Y') }}
                            </small>
                            <a href="{{ route('articles.show', $article->slug) }}" class="btn btn-sm btn-outline-primary stretched-link">
                                Baca <i class="fas fa-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- CTA & Mobile App Download Section -->
@php
    $appVersion = $mobileApp['version'] ?? '1.0.0';
    $apkReady = $mobileApp['apk_ready'] ?? false;
    $apkSizeMb = $mobileApp['size_mb'] ?? null;
    $hasExternalUrl = $mobileApp['has_external_url'] ?? false;
@endphp
<section class="app-download-band py-5 text-white">
    <div class="container py-2">
        <div class="row align-items-center g-4">
            <div class="col-lg-7 text-center text-lg-start">
                <span class="badge rounded-pill px-3 py-2 mb-3" style="background-color: rgba(255, 255, 255, 0.14); color: #FFFFFF; border: 1px solid rgba(255, 255, 255, 0.22);">
                    <i class="fab fa-android me-2"></i>Tersedia di Web &amp; Aplikasi Android (Flutter)
                </span>
                <h2 class="fw-bold mb-3">Butuh Bantuan? Akses Kutkatha Kapan Saja</h2>
                <p class="lead opacity-90 mb-4">
                    Jangan ragu untuk berkonsultasi. Kesehatan mental sama pentingnya dengan kesehatan fisik—mulai sesi via portal web atau pasang aplikasi Android resmi Kutkatha.
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start align-items-center mb-3">
                    @guest
                        <a href="{{ route('register.role') }}" class="btn btn-light btn-lg px-4 fw-semibold">
                            Mulai Sekarang <i class="fas fa-arrow-right ms-2"></i>
                        </a>
                    @else
                        @if(Auth::user()->isUser())
                            <a href="{{ route('user.psikolog.index') }}" class="btn btn-light btn-lg px-4 fw-semibold">
                                <i class="fas fa-search me-2"></i>Cari Psikolog
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-light btn-lg px-4 fw-semibold">
                                <i class="fas fa-tachometer-alt me-2"></i>Buka Dashboard
                            </a>
                        @endif
                    @endguest

                    <a href="{{ route('mobile.download') }}" class="btn btn-mobile-download btn-lg px-4">
                        <i class="fab fa-android me-2"></i>Unduh Aplikasi Android (APK)
                    </a>
                </div>
                <div class="small text-white-50 d-flex flex-wrap gap-2 justify-content-center justify-content-lg-start align-items-center">
                    <span><i class="fas fa-mobile-alt me-1"></i>Versi {{ $appVersion }}</span>
                    <span>&bull;</span>
                    <span>Android 7.0+</span>
                    @if($apkReady && $apkSizeMb)
                        <span>&bull;</span>
                        <span>{{ $apkSizeMb }} MB</span>
                    @elseif($hasExternalUrl)
                        <span>&bull;</span>
                        <span>Unduhan Resmi Tersedia</span>
                    @endif
                    <span>&bull;</span>
                    <button type="button" class="btn btn-link btn-sm text-white p-0 text-decoration-underline" data-bs-toggle="modal" data-bs-target="#mobileInstallModal">
                        <i class="fas fa-info-circle me-1"></i>Panduan Instalasi APK
                    </button>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="mobile-preview-card p-4">
                    <div class="d-flex align-items-center justify-content-between mb-3 pb-3" style="border-bottom: 1px solid rgba(255, 255, 255, 0.16);">
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ asset('images/logo-kutkatha.png') }}" alt="Logo Kutkatha Mobile" class="rounded-3 bg-white p-1" style="width: 44px; height: 44px; object-fit: cover;">
                            <div>
                                <h5 class="mb-0 fw-bold">Kutkatha Mobile</h5>
                                <small class="text-white-50">Aplikasi Flutter Terintegrasi API</small>
                            </div>
                        </div>
                        <span class="badge bg-light text-dark">v{{ $appVersion }}</span>
                    </div>

                    <div class="d-flex flex-column gap-3 mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="mobile-feature-icon"><i class="fas fa-comments"></i></span>
                            <div>
                                <div class="fw-semibold small text-white">Konseling &amp; Chat Real-Time</div>
                                <div class="text-white-50" style="font-size: 0.82rem;">Booking jadwal, pembayaran, dan ruang konsultasi sinkron dengan portal web.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="mobile-feature-icon"><i class="fas fa-users"></i></span>
                            <div>
                                <div class="fw-semibold small text-white">Artikel &amp; Forum Komunitas</div>
                                <div class="text-white-50" style="font-size: 0.82rem;">Akses bacaan edukasi kesehatan mental dan diskusi suportif dalam genggaman.</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-start gap-3">
                            <span class="mobile-feature-icon"><i class="fas fa-moon"></i></span>
                            <div>
                                <div class="fw-semibold small text-white">Mode Gelap &amp; Cache Luring</div>
                                <div class="text-white-50" style="font-size: 0.82rem;">Nyaman dipakai siang maupun malam dengan penyimpanan cache lokal.</div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex align-items-center justify-content-between pt-2" style="border-top: 1px solid rgba(255, 255, 255, 0.16);">
                        <small class="text-white-50">
                            <i class="fas fa-shield-alt me-1"></i>Untuk Masyarakat &amp; Psikolog
                        </small>
                        <a href="{{ route('mobile.download') }}" class="btn btn-sm btn-outline-light rounded-pill px-3">
                            <i class="fas fa-download me-1"></i>Unduh APK
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Modal Panduan Instalasi APK Android -->
<div class="modal fade" id="mobileInstallModal" tabindex="-1" aria-labelledby="mobileInstallModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="mobileInstallModalLabel">
                    <i class="fab fa-android text-primary-custom me-2"></i>Panduan Instalasi Kutkatha Mobile
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>
            <div class="modal-body">
                <p class="text-muted small mb-3">
                    Aplikasi Android Kutkatha dibangun menggunakan Flutter dan terhubung langsung ke REST API portal Kutkatha.
                </p>
                <div class="d-flex flex-column gap-3">
                    <div class="d-flex align-items-start gap-3">
                        <span class="mobile-step-badge">1</span>
                        <div>
                            <div class="fw-semibold small">Unduh Berkas APK Resmi</div>
                            <div class="text-muted small">Tekan tombol <strong>Unduh Aplikasi Android (APK)</strong> untuk menyimpan berkas <code>{{ $mobileApp['filename'] ?? 'Kutkatha-Mobile-v1.0.0.apk' }}</code> ke perangkat Android Anda.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="mobile-step-badge">2</span>
                        <div>
                            <div class="fw-semibold small">Izinkan Pemasangan Aplikasi</div>
                            <div class="text-muted small">Buka berkas APK yang telah diunduh lalu aktifkan izin <em>Install unknown apps</em> pada browser atau pengelola berkas Android Anda.</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-start gap-3">
                        <span class="mobile-step-badge">3</span>
                        <div>
                            <div class="fw-semibold small">Masuk Sebagai Masyarakat atau Psikolog</div>
                            <div class="text-muted small">Buka aplikasi <strong>Kutkatha</strong>, masuk dengan akun Anda, atau sesuaikan alamat server pada ikon Server di pojok kanan atas layar Login bila diperlukan.</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <a href="{{ route('mobile.download') }}" class="btn btn-primary">
                    <i class="fas fa-download me-2"></i>Unduh APK Sekarang
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
