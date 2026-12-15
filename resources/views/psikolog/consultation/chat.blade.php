@extends('layouts.dashboard')

@section('title', 'Chat Konsultasi')
@section('page-title', 'Chat Konsultasi')

@section('sidebar')
    @include('psikolog.partials.sidebar')
@endsection

@push('styles')
<style>
.chat-container {
    height: calc(100vh - 350px);
    min-height: 400px;
    display: flex;
    flex-direction: column;
}

.chat-messages {
    flex: 1;
    overflow-y: auto;
    padding: 1rem;
    background: #f8f9fa;
}

.message {
    max-width: 70%;
    margin-bottom: 1rem;
    padding: 0.75rem 1rem;
    border-radius: 15px;
}

.message-sent {
    background: var(--primary-color);
    color: white;
    margin-left: auto;
    border-bottom-right-radius: 5px;
}

.message-received {
    background: white;
    border: 1px solid #dee2e6;
    margin-right: auto;
    border-bottom-left-radius: 5px;
}

.message-time {
    font-size: 0.75rem;
    opacity: 0.7;
}

.chat-input {
    border-top: 1px solid #dee2e6;
    padding: 1rem;
    background: white;
}

[data-theme="dark"] .chat-messages {
    background: #0F172A;
}

[data-theme="dark"] .message-received {
    background: #1E293B;
    border-color: #334155;
    color: #E2E8F0;
}

[data-theme="dark"] .chat-input {
    background: #1E293B;
    border-top-color: #334155;
}
</style>
@endpush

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

{{-- Back button --}}
<div class="mb-3">
    <a href="{{ route('psikolog.consultation.show', $consultation) }}" class="btn btn-outline-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Detail
    </a>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center">
                    <img src="{{ $consultation->booking->user->photo_url }}" alt=""
                         class="rounded-circle me-2" style="width: 40px; height: 40px; object-fit: cover;">
                    <div>
                        <h6 class="mb-0">{{ $consultation->booking->user->name }}</h6>
                        <small class="text-muted">{{ $consultation->booking->schedule->formatted_time }}</small>
                    </div>
                </div>
                @if(!$consultation->isCompleted())
                    <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#completeModal">
                        <i class="fas fa-check me-2"></i>Selesaikan
                    </button>
                @else
                    <span class="badge bg-success">Selesai</span>
                @endif
            </div>
            <div class="chat-container">
                <div class="chat-messages" id="chatMessages">
                    @forelse($messages as $message)
                    <div class="message {{ $message->sender_id == Auth::id() ? 'message-sent' : 'message-received' }}">
                        <p class="mb-1">{{ $message->message }}</p>
                        <span class="message-time">{{ $message->created_at->format('H:i') }}</span>
                    </div>
                    @empty
                    <div class="text-center text-muted py-5">
                        <i class="fas fa-comments fa-3x mb-3"></i>
                        <p>Belum ada pesan. Mulai percakapan dengan pasien.</p>
                    </div>
                    @endforelse
                </div>

                @if(!$consultation->isCompleted())
                <div class="chat-input">
                    <form action="{{ route('psikolog.consultation.send-message', $consultation) }}" method="POST" id="chatForm">
                        @csrf
                        <div class="input-group">
                            <input type="text" name="message" id="chatMessageInput" class="form-control" maxlength="1000"
                                   placeholder="Ketik pesan (maksimal 1.000 karakter)..." required>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-paper-plane"></i>
                            </button>
                        </div>
                    </form>
                </div>
                @else
                <div class="chat-input text-center text-muted py-3">
                    <i class="fas fa-lock me-2"></i>Konsultasi telah selesai
                </div>
                @endif
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Info Pasien</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-1">Nama</p>
                <p class="mb-3">{{ $consultation->booking->user->name }}</p>

                <p class="text-muted mb-1">Email</p>
                <p class="mb-3">{{ $consultation->booking->user->email }}</p>

                <p class="text-muted mb-1">Keluhan</p>
                <p class="mb-3">{{ $consultation->booking->complaint }}</p>

                <p class="text-muted mb-1">Prioritas Keluhan</p>
                <div class="mb-0">{!! $consultation->booking->sentiment_badge !!}</div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Quick Notes</h5>
            </div>
            <div class="card-body">
                <textarea id="quickNotesInput" class="form-control" rows="5" placeholder="Catatan untuk konsultasi ini..."></textarea>
            </div>
        </div>
    </div>
</div>

<!-- Complete Modal -->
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
                        <textarea name="summary" id="completeSummaryInput"
                                  class="form-control @error('summary') is-invalid @enderror"
                                  rows="4" minlength="20" maxlength="3000" required
                                  placeholder="Tuliskan ringkasan kondisi pasien dan inti sesi konseling...">{{ old('summary') }}</textarea>
                        @error('summary')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Minimal 20 karakter, maksimal 3.000 karakter</small>
                            <small class="text-muted"><span data-char-count="completeSummaryInput">{{ strlen(old('summary', '')) }}</span>/3000</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Diagnosis</label>
                        <textarea name="diagnosis" id="completeDiagnosisInput"
                                  class="form-control @error('diagnosis') is-invalid @enderror"
                                  rows="2" maxlength="1000"
                                  placeholder="Diagnosis awal atau asesmen psikologis (opsional)...">{{ old('diagnosis') }}</textarea>
                        @error('diagnosis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Opsional, maksimal 1.000 karakter</small>
                            <small class="text-muted"><span data-char-count="completeDiagnosisInput">{{ strlen(old('diagnosis', '')) }}</span>/1000</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Rekomendasi <span class="text-danger">*</span></label>
                        <textarea name="recommendation" id="completeRecommendationInput"
                                  class="form-control @error('recommendation') is-invalid @enderror"
                                  rows="4" minlength="20" maxlength="3000" required
                                  placeholder="Tuliskan saran penanganan dan langkah pemulihan bagi pasien...">{{ old('recommendation') }}</textarea>
                        @error('recommendation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Minimal 20 karakter, maksimal 3.000 karakter</small>
                            <small class="text-muted"><span data-char-count="completeRecommendationInput">{{ strlen(old('recommendation', '')) }}</span>/3000</small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Catatan Tindak Lanjut</label>
                        <textarea name="follow_up_notes" id="completeFollowUpInput"
                                  class="form-control @error('follow_up_notes') is-invalid @enderror"
                                  rows="2" maxlength="1000"
                                  placeholder="Catatan tindak lanjut jika diperlukan (opsional)...">{{ old('follow_up_notes') }}</textarea>
                        @error('follow_up_notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Opsional, maksimal 1.000 karakter</small>
                            <small class="text-muted"><span data-char-count="completeFollowUpInput">{{ strlen(old('follow_up_notes', '')) }}</span>/1000</small>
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
    const chatMessages = document.getElementById('chatMessages');
    if (chatMessages) {
        chatMessages.scrollTop = chatMessages.scrollHeight;
    }

    document.querySelectorAll('[data-char-count]').forEach(function(counter) {
        const input = document.getElementById(counter.dataset.charCount);
        if (input) {
            const update = () => { counter.textContent = input.value.length; };
            input.addEventListener('input', update);
            update();
        }
    });

    const completeModalEl = document.getElementById('completeModal');
    let isCompleteModalOpen = false;
    if (completeModalEl) {
        completeModalEl.addEventListener('show.bs.modal', function() {
            isCompleteModalOpen = true;
        });
        completeModalEl.addEventListener('hidden.bs.modal', function() {
            isCompleteModalOpen = false;
        });

        @if($errors->hasAny(['summary', 'diagnosis', 'recommendation', 'follow_up_notes', 'next_session_date']))
            isCompleteModalOpen = true;
            new bootstrap.Modal(completeModalEl).show();
        @endif
    }

    @if(!$consultation->isCompleted())
    const chatInput = document.getElementById('chatMessageInput');
    const quickNotes = document.getElementById('quickNotesInput');
    setInterval(function() {
        if (isCompleteModalOpen || document.hidden) {
            return;
        }
        const active = document.activeElement;
        if (active && (active === chatInput || active === quickNotes || active.closest('#completeModal'))) {
            return;
        }
        if ((chatInput && chatInput.value.trim() !== '') || (quickNotes && quickNotes.value.trim() !== '')) {
            return;
        }
        location.reload();
    }, 10000);
    @endif
});
</script>
@endpush
@endsection
