@extends('layouts.dashboard')

@section('title', 'Buat Laporan')
@section('page-title', 'Buat Laporan')

@section('sidebar')
    @include('admin.partials.sidebar')
@endsection

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Generate Laporan Baru</h5>
                <a href="{{ route('admin.report.index') }}" class="btn btn-sm btn-outline-secondary">Kembali</a>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.report.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="title" class="form-label">Judul Laporan <span class="text-danger">*</span></label>
                        <input type="text" id="title" name="title" class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title') }}" placeholder="Laporan Bulanan Kutkatha" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="report_type" class="form-label">Jenis Laporan <span class="text-danger">*</span></label>
                            <select id="report_type" name="report_type" class="form-select @error('report_type') is-invalid @enderror" required>
                                <option value="monthly" {{ old('report_type') == 'monthly' ? 'selected' : '' }}>Bulanan</option>
                                <option value="quarterly" {{ old('report_type') == 'quarterly' ? 'selected' : '' }}>Triwulan</option>
                                <option value="annual" {{ old('report_type') == 'annual' ? 'selected' : '' }}>Tahunan</option>
                            </select>
                            @error('report_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="period_start" class="form-label">Dari Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="period_start" name="period_start" class="form-control @error('period_start') is-invalid @enderror"
                                   value="{{ old('period_start') }}" required>
                            @error('period_start')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="period_end" class="form-label">Sampai Tanggal <span class="text-danger">*</span></label>
                            <input type="date" id="period_end" name="period_end" class="form-control @error('period_end') is-invalid @enderror"
                                   value="{{ old('period_end') }}" required>
                            @error('period_end')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="summary" class="form-label">Ringkasan (Opsional)</label>
                        <textarea id="summary" name="summary" rows="4" class="form-control">{{ old('summary') }}</textarea>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-file-export me-1"></i>Generate Laporan
                        </button>
                        <a href="{{ route('admin.report.index') }}" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
