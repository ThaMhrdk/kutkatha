@extends('layouts.dashboard')

@section('title', 'Buat Booking')
@section('page-title', 'Booking Konsultasi')

@section('sidebar')
    @include('user.partials.sidebar')
@endsection

@section('content')
<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Form Booking</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('user.booking.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="schedule_id" value="{{ $schedule->id }}">

                    <div class="mb-4">
                        <label class="form-label">Keluhan/Masalah yang Ingin Dikonsultasikan <span class="text-danger">*</span></label>
                        <textarea name="complaint" id="bookingComplaint" class="form-control @error('complaint') is-invalid @enderror"
                                  rows="5" minlength="10" maxlength="1000" required
                                  placeholder="Ceritakan keluhan atau masalah yang ingin Anda konsultasikan...">{{ old('complaint') }}</textarea>
                        @error('complaint')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Minimal 10 karakter, maksimal 1.000 karakter</small>
                            <small class="text-muted"><span id="bookingComplaintCount">{{ strlen(old('complaint', '')) }}</span>/1000 karakter</small>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Catatan Tambahan</label>
                        <textarea name="notes" id="bookingNotes" class="form-control @error('notes') is-invalid @enderror"
                                  rows="3" maxlength="500" placeholder="Catatan tambahan (opsional)">{{ old('notes') }}</textarea>
                        @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="d-flex justify-content-between mt-1">
                            <small class="text-muted">Opsional, maksimal 500 karakter</small>
                            <small class="text-muted"><span id="bookingNotesCount">{{ strlen(old('notes', '')) }}</span>/500 karakter</small>
                        </div>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-calendar-check me-2"></i>Buat Booking
                        </button>
                        <a href="{{ route('user.psikolog.show', $schedule->psikolog) }}" class="btn btn-outline-secondary">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white">
                <h5 class="mb-0">Detail Booking</h5>
            </div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <img src="{{ $schedule->psikolog->user->photo_url }}" alt=""
                         class="rounded-circle mb-2" style="width: 80px; height: 80px; object-fit: cover;">
                    <h6 class="mb-0">{{ $schedule->psikolog->user->name }}</h6>
                    <small class="text-muted">{{ $schedule->psikolog->specialization }}</small>
                </div>

                <hr>

                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tanggal</span>
                        <span class="fw-semibold">{{ $schedule->date->format('d M Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Waktu</span>
                        <span class="fw-semibold">{{ $schedule->formatted_time }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Tipe</span>
                        <span class="fw-semibold">{{ $schedule->consultation_type_name }}</span>
                    </div>
                    @if($schedule->location)
                    <div class="d-flex justify-content-between gap-3 mb-2">
                        <span class="text-muted">Lokasi</span>
                        <span class="fw-semibold text-end">{{ $schedule->location }}</span>
                    </div>
                    @endif
                </div>

                <hr>

                <div class="d-flex justify-content-between">
                    <span class="text-muted">Biaya</span>
                    <span class="fw-bold text-primary-custom fs-5">
                        Rp {{ number_format($schedule->psikolog->consultation_fee, 0, ',', '.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    [
        ['bookingComplaint', 'bookingComplaintCount'],
        ['bookingNotes', 'bookingNotesCount']
    ].forEach(function(pair) {
        const el = document.getElementById(pair[0]);
        const cnt = document.getElementById(pair[1]);
        if (el && cnt) {
            const update = () => { cnt.textContent = el.value.length; };
            el.addEventListener('input', update);
            update();
        }
    });
});
</script>
@endpush
@endsection
