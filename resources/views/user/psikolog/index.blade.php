@extends('layouts.dashboard')

@section('title', 'Cari Psikolog')
@section('page-title', 'Cari Psikolog')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
@php
    $selectedPrefSpec = old('pref_specialization', request('pref_specialization', ''));
    $selectedPrefType = old('pref_consultation_type', request('pref_consultation_type', ''));
    $selectedK = (int) request('k', $recommendationMeta['default_k'] ?? 3);
@endphp

<!-- Rekomendasi Psikolog (K-Nearest Neighbors) -->
<div class="card mb-4 border-primary border-opacity-25">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="mb-0">
                <i class="fas fa-magic text-primary me-2"></i>Rekomendasi Psikolog Untuk Anda
            </h5>
            <small class="text-muted">
                Pemeringkatan kedekatan profil berbasis <strong>K-Nearest Neighbors (KNN)</strong>
                (bobot spesialisasi {{ (int) round(($recommendationMeta['weights']['specialization'] ?? 0.65) * 100) }}%,
                tipe konsultasi {{ (int) round(($recommendationMeta['weights']['consultation_type'] ?? 0.35) * 100) }}%).
            </small>
        </div>
        @if($isRecommendationActive ?? false)
            <a href="{{ route('user.psikolog.index') }}" class="btn btn-sm btn-outline-secondary">
                <i class="fas fa-rotate-left me-1"></i>Reset Rekomendasi
            </a>
        @endif
    </div>
    <div class="card-body">
        <form action="{{ route('user.psikolog.recommendations') }}" method="GET" class="row g-3">
            <div class="col-md-5">
                <label for="pref_specialization" class="form-label">Preferensi Spesialisasi</label>
                <select id="pref_specialization" name="pref_specialization" class="form-select">
                    <option value="">Semua / Bebas</option>
                    @foreach($specializations as $spec)
                        <option value="{{ $spec }}" {{ $selectedPrefSpec === $spec ? 'selected' : '' }}>
                            {{ $spec }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label for="pref_consultation_type" class="form-label">Preferensi Tipe Konsultasi</label>
                <select id="pref_consultation_type" name="pref_consultation_type" class="form-select">
                    <option value="">Semua / Bebas</option>
                    <option value="online" {{ $selectedPrefType === 'online' ? 'selected' : '' }}>Online (Video Call)</option>
                    <option value="offline" {{ $selectedPrefType === 'offline' ? 'selected' : '' }}>Offline (Tatap Muka)</option>
                    <option value="chat" {{ $selectedPrefType === 'chat' ? 'selected' : '' }}>Chat</option>
                </select>
            </div>
            <div class="col-md-2">
                <label for="k" class="form-label">Jumlah Top-K</label>
                <select id="k" name="k" class="form-select">
                    @for($i = 1; $i <= 5; $i++)
                        <option value="{{ $i }}" {{ $selectedK === $i ? 'selected' : '' }}>Top {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-wand-magic-sparkles me-1"></i>Rekomendasikan
                </button>
            </div>
        </form>

        @if(($isRecommendationActive ?? false))
            <hr class="my-4">
            @if(($recommendations ?? collect())->count() > 0)
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h6 class="mb-0 fw-semibold">
                        Hasil Top-{{ $recommendations->count() }} Psikolog Terdekat
                    </h6>
                    <span class="badge bg-light text-dark border">
                        KNN Distance: semakin kecil D(q,p), semakin sesuai
                    </span>
                </div>
                <div class="row g-3">
                    @foreach($recommendations as $rec)
                        @php
                            $recPsikolog = $rec['psikolog'];
                            $matchBadgeClass = match($rec['match_label']) {
                                'Sangat Cocok' => 'bg-success',
                                'Cukup Cocok' => 'bg-info text-dark',
                                default => 'bg-secondary',
                            };
                        @endphp
                        <div class="col-md-6 col-lg-4">
                            <div class="card h-100 border {{ $rec['rank'] === 1 ? 'border-success shadow-sm' : 'border-light-subtle' }}">
                                <div class="card-body d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <span class="badge bg-primary">#{{ $rec['rank'] }} Rekomendasi</span>
                                        <span class="badge {{ $matchBadgeClass }}">{{ $rec['match_label'] }}</span>
                                    </div>

                                    <div class="d-flex align-items-center gap-3 mb-2">
                                        <img src="{{ $recPsikolog->user->photo_url }}" alt="{{ $recPsikolog->user->name }}"
                                             class="rounded-circle" style="width: 56px; height: 56px; object-fit: cover;">
                                        <div>
                                            <h6 class="mb-0">{{ $recPsikolog->user->name }}</h6>
                                            <small class="text-primary-custom fw-medium">{{ $recPsikolog->specialization }}</small>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center small bg-light rounded px-2 py-1 mb-2">
                                        <span>Kecocokan: <strong>{{ number_format($rec['similarity_score'], 0) }}%</strong></span>
                                        <span class="text-muted">Jarak D = {{ number_format($rec['distance'], 2) }}</span>
                                    </div>

                                    @if($recPsikolog->education)
                                        <div class="small text-muted mb-2">
                                            <i class="fas fa-graduation-cap me-1"></i>{{ $recPsikolog->education }}
                                        </div>
                                    @endif

                                    <div class="small text-muted mb-2">
                                        <span class="me-2"><i class="fas fa-briefcase me-1"></i>{{ $recPsikolog->experience_years }} thn</span>
                                        <span class="me-2"><i class="fas fa-star text-warning me-1"></i>{{ $recPsikolog->average_rating }}</span>
                                        <span><i class="fas fa-calendar-check me-1"></i>{{ $rec['available_slots_count'] }} slot</span>
                                    </div>

                                    <ul class="small text-muted ps-3 mb-3">
                                        @foreach($rec['match_reasons'] as $reason)
                                            <li>{{ $reason }}</li>
                                        @endforeach
                                    </ul>

                                    <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                                        <span class="fw-semibold text-primary-custom small">
                                            Rp {{ number_format($recPsikolog->consultation_fee, 0, ',', '.') }}
                                        </span>
                                        <a href="{{ route('user.psikolog.show', $recPsikolog) }}" class="btn btn-sm btn-primary">
                                            Lihat Profil & Jadwal
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="alert alert-warning mb-0">
                    Belum ada psikolog terverifikasi yang dapat direkomendasikan saat ini.
                </div>
            @endif
        @endif
    </div>
</div>

<!-- Pencarian & Filter Katalog Psikolog -->
<div class="card mb-4">
    <div class="card-body">
        <form action="{{ route('user.psikolog.index') }}" method="GET" class="row g-3">
            <div class="col-md-4">
                <label class="form-label">Cari Nama</label>
                <input type="text" name="search" class="form-control" placeholder="Nama psikolog..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <label class="form-label">Spesialisasi</label>
                <select name="specialization" class="form-select">
                    <option value="">Semua Spesialisasi</option>
                    @foreach($specializations as $spec)
                        <option value="{{ $spec }}" {{ request('specialization') == $spec ? 'selected' : '' }}>
                            {{ $spec }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Tipe Konsultasi</label>
                <select name="consultation_type" class="form-select">
                    <option value="">Semua Tipe</option>
                    <option value="online" {{ request('consultation_type') == 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ request('consultation_type') == 'offline' ? 'selected' : '' }}>Offline</option>
                    <option value="chat" {{ request('consultation_type') == 'chat' ? 'selected' : '' }}>Chat</option>
                </select>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100">
                    <i class="fas fa-search me-2"></i>Cari
                </button>
            </div>
        </form>
    </div>
</div>

@if($psikologs->count() > 0)
    <div class="row g-4">
        @foreach($psikologs as $psikolog)
        <div class="col-md-6 col-lg-4">
            <div class="card h-100">
                <div class="card-body text-center">
                    <img src="{{ $psikolog->user->photo_url }}" alt="{{ $psikolog->user->name }}"
                         class="rounded-circle mb-3" style="width: 100px; height: 100px; object-fit: cover;">
                    <h5 class="card-title mb-1">{{ $psikolog->user->name }}</h5>
                    <p class="text-primary-custom mb-2">{{ $psikolog->specialization }}</p>

                    <div class="d-flex justify-content-center gap-3 mb-3 small text-muted">
                        <span><i class="fas fa-briefcase me-1"></i>{{ $psikolog->experience_years }} thn</span>
                        <span><i class="fas fa-star text-warning me-1"></i>{{ $psikolog->average_rating }}</span>
                        <span><i class="fas fa-users me-1"></i>{{ $psikolog->total_consultations }}</span>
                    </div>

                    <p class="text-muted small mb-3">{{ Str::limit($psikolog->bio, 80) }}</p>

                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-primary-custom">
                            Rp {{ number_format($psikolog->consultation_fee, 0, ',', '.') }}
                        </span>
                        <a href="{{ route('user.psikolog.show', $psikolog) }}" class="btn btn-primary btn-sm">
                            Lihat Profil
                        </a>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <x-pagination :paginator="$psikologs" entityName="psikologs" />
@else
    <div class="card">
        <div class="card-body text-center py-5">
            <i class="fas fa-user-md fa-4x text-muted mb-3"></i>
            <h5>Tidak ada psikolog ditemukan</h5>
            <p class="text-muted">Coba ubah filter pencarian Anda</p>
        </div>
    </div>
@endif
@endsection
