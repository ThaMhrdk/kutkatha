@extends('layouts.dashboard')

@section('title', 'Konsultasi')
@section('page-title', 'Detail Konsultasi')

@section('sidebar')
    @include('psikolog.partials.sidebar')
@endsection

@section('content')
@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show" role="alert">
    <strong>Validasi gagal:</strong>
    <ul class="mb-0 mt-1">
        @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
        @endforeach
    </ul>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Konsultasi</h5>
                @if($consultation->isCompleted())
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-warning">Berlangsung</span>
                @endif
            </div>
            <div class="card-body">
                <h6 class="text-muted mb-2">Keluhan Pasien</h6>
                <div class="bg-light p-3 rounded mb-3">
                    {{ $consultation->booking->complaint }}
                </div>

                <div class="mb-4">
                    <small class="text-muted d-block mb-1">Triase Sentimen Keluhan (ML)</small>
                    {!! $consultation->booking->sentiment_badge !!}
                </div>

                {{-- Tombol Chat selalu tersedia (untuk semua tipe konsultasi) --}}
                <div class="d-flex gap-2 mb-4">
                    <a href="{{ route('psikolog.consultation.chat', $consultation) }}" class="btn btn-primary">
                        <i class="fas fa-comments me-2"></i>
                        @if($consultation->isCompleted())
                            Lihat Riwayat Chat
                        @else
                            Buka Chat
                        @endif
                    </a>
                    @if(!$consultation->isCompleted())
                        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#completeModal">
                            <i class="fas fa-check me-2"></i>Selesaikan
                        </button>
                    @endif
                </div>

                @if($consultation->isCompleted())
                <hr>
                <h6 class="text-muted">Ringkasan</h6>
                <p>{{ $consultation->summary }}</p>

                @if($consultation->diagnosis)
                <h6 class="text-muted">Diagnosis</h6>
                <p>{{ $consultation->diagnosis }}</p>
                @endif

                <h6 class="text-muted">Rekomendasi</h6>
                <p>{{ $consultation->recommendation }}</p>

                @if($consultation->feedback)
                <hr>
                <h6 class="text-muted">Feedback dari Pasien</h6>
                <div class="d-flex align-items-center mb-2">
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $consultation->feedback->rating)
                            <i class="fas fa-star text-warning"></i>
                        @else
                            <i class="far fa-star text-warning"></i>
                        @endif
                    @endfor
                    <span class="ms-2">({{ $consultation->feedback->rating }}/5)</span>
                </div>
                @if($consultation->feedback->comment)
                <p class="mb-0">{{ $consultation->feedback->comment }}</p>
                @endif
                @endif
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Info Pasien</h5>
            </div>
            <div class="card-body text-center">
                <img src="{{ $consultation->booking->user->photo_url }}" alt="" class="rounded-circle mb-2"
                     style="width: 80px; height: 80px; object-fit: cover;">
                <h5 class="mb-1">{{ $consultation->booking->user->name }}</h5>
                <p class="text-muted small">{{ $consultation->booking->user->email }}</p>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Info Sesi</h5>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tanggal</span>
                    <span>{{ $consultation->booking->schedule->date->format('d M Y') }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Waktu</span>
                    <span>{{ $consultation->booking->schedule->formatted_time }}</span>
                </div>
                <div class="d-flex justify-content-between mb-2">
                    <span class="text-muted">Tipe</span>
                    <span>{{ $consultation->booking->schedule->consultation_type_name }}</span>
                </div>
                @if($consultation->duration)
                <div class="d-flex justify-content-between">
                    <span class="text-muted">Durasi</span>
                    <span>{{ $consultation->duration }}</span>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Modal Selesaikan Konsultasi --}}
@if(!$consultation->isCompleted())
<div class="modal fade" id="completeModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <form action="{{ route('psikolog.consultation.complete', $consultation) }}" method="POST">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title">Selesaikan Konsultasi</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($errors->hasAny(['summary', 'diagnosis', 'recommendation', 'follow_up_notes', 'next_session_date']))
                    <div class="alert alert-danger small mb-3">
                        <strong>Periksa isian laporan konseling:</strong>
                        <ul class="mb-0 mt-1">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    <div class="mb-3">
                        <label class="form-label">Ringkasan Konsultasi <span class="text-danger">*</span></label>
                        <textarea name="summary" id="showSummaryInput"
                                  class="form-control @error('summary') is-invalid @enderror"
                                  rows="4" minlength="20" maxlength="3000" required
                                  placeholder="Tuliskan ringkasan kondisi pasien dan inti sesi konseling...">{{ old('summary') }}</textarea>
                        @error('summary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Minimal 20 karakter, maksimal 3.000 karakter</small>
                            <small class="text-muted"><span data-char-count="showSummaryInput">{{ strlen(old('summary', '')) }}</span>/3000</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Diagnosis</label>
                        <textarea name="diagnosis" id="showDiagnosisInput"
                                  class="form-control @error('diagnosis') is-invalid @enderror"
                                  rows="3" maxlength="1000"
                                  placeholder="Diagnosis awal atau asesmen psikologis (opsional)...">{{ old('diagnosis') }}</textarea>
                        @error('diagnosis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Opsional, maksimal 1.000 karakter</small>
                            <small class="text-muted"><span data-char-count="showDiagnosisInput">{{ strlen(old('diagnosis', '')) }}</span>/1000</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rekomendasi <span class="text-danger">*</span></label>
                        <textarea name="recommendation" id="showRecommendationInput"
                                  class="form-control @error('recommendation') is-invalid @enderror"
                                  rows="4" minlength="20" maxlength="3000" required
                                  placeholder="Tuliskan saran penanganan dan langkah pemulihan bagi pasien...">{{ old('recommendation') }}</textarea>
                        @error('recommendation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Minimal 20 karakter, maksimal 3.000 karakter</small>
                            <small class="text-muted"><span data-char-count="showRecommendationInput">{{ strlen(old('recommendation', '')) }}</span>/3000</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Tindak Lanjut</label>
                        <textarea name="follow_up_notes" id="showFollowUpInput"
                                  class="form-control @error('follow_up_notes') is-invalid @enderror"
                                  rows="3" maxlength="1000"
                                  placeholder="Catatan tindak lanjut jika diperlukan (opsional)...">{{ old('follow_up_notes') }}</textarea>
                        @error('follow_up_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Opsional, maksimal 1.000 karakter</small>
                            <small class="text-muted"><span data-char-count="showFollowUpInput">{{ strlen(old('follow_up_notes', '')) }}</span>/1000</small>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label class="form-label">Tanggal Sesi Berikutnya (Opsional)</label>
                        <input type="date" name="next_session_date"
                               class="form-control @error('next_session_date') is-invalid @enderror"
                               value="{{ old('next_session_date') }}" min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                        @error('next_session_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check me-2"></i>Selesaikan &amp; Kirim Hasil
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[data-char-count]').forEach(function(counter) {
        const input = document.getElementById(counter.dataset.charCount);
        if (input) {
            const update = () => { counter.textContent = input.value.length; };
            input.addEventListener('input', update);
            update();
        }
    });

    const completeModalEl = document.getElementById('completeModal');
    if (completeModalEl) {
        @if($errors->hasAny(['summary', 'diagnosis', 'recommendation', 'follow_up_notes', 'next_session_date']))
            new bootstrap.Modal(completeModalEl).show();
        @endif
    }
});
</script>
@endpush
@endsection
