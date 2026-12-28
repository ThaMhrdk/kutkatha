@extends(auth()->check() ? 'layouts.dashboard' : 'layouts.app')

@section('title', 'Buat Topik Baru')
@section('page-title', 'Buat Topik Diskusi Baru')

@auth
@section('sidebar')
    @include('partials.role-sidebar')
@endsection
@endauth

@section('content')
<div class="@auth container-fluid px-0 @else container py-5 @endauth">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('forum.index') }}">Forum</a></li>
                    <li class="breadcrumb-item active">Buat Topik Baru</li>
                </ol>
            </nav>

            <div class="card">
                <div class="card-header bg-white">
                    <h5 class="mb-0">Buat Topik Diskusi Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('forum.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="topicTitle" class="form-label">Judul Topik <span class="text-danger">*</span></label>
                            <input type="text" id="topicTitle" name="title" class="form-control @error('title') is-invalid @enderror"
                                   value="{{ old('title') }}" placeholder="Tulis judul yang jelas dan menarik" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-1 flex-wrap gap-2">
                                <label for="topicCategory" class="form-label mb-0">Kategori Topik <span class="text-danger">*</span></label>
                                <button type="button" id="detectCategoryBtn" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-tags me-1"></i>Deteksi Kategori Otomatis
                                </button>
                            </div>
                            <select id="topicCategory" name="category" class="form-select @error('category') is-invalid @enderror" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Kecemasan" {{ old('category') == 'Kecemasan' ? 'selected' : '' }}>Kecemasan</option>
                                <option value="Hubungan" {{ old('category') == 'Hubungan' ? 'selected' : '' }}>Hubungan</option>
                                <option value="Karir" {{ old('category') == 'Karir' ? 'selected' : '' }}>Karir</option>
                                <option value="Keluarga" {{ old('category') == 'Keluarga' ? 'selected' : '' }}>Keluarga</option>
                                <option value="Tips & Motivasi" {{ old('category') == 'Tips & Motivasi' ? 'selected' : '' }}>Tips &amp; Motivasi</option>
                                <option value="Lainnya" {{ old('category') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                            <div id="classifierPredictionBox" class="alert alert-light border mt-2 d-none small mb-0"></div>
                            @error('category')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="topicDescription" class="form-label">Deskripsi <span class="text-danger">*</span></label>
                            <textarea id="topicDescription" name="description" class="form-control @error('description') is-invalid @enderror"
                                      rows="7" placeholder="Jelaskan topik diskusi Anda secara detail..." required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Uraikan permasalahan atau pengalaman dengan jelas agar peserta lain dapat merespons dengan tepat.</small>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input type="checkbox" name="is_anonymous" class="form-check-input" id="is_anonymous" value="1"
                                       {{ old('is_anonymous') ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_anonymous">
                                    Posting secara anonim (nama Anda akan ditampilkan sebagai "Anonim")
                                </label>
                            </div>
                        </div>

                        <div class="alert alert-info small">
                            <h6><i class="fas fa-info-circle me-2"></i>Panduan Forum</h6>
                            <ul class="mb-0">
                                <li>Gunakan bahasa yang sopan dan menghargai sesama</li>
                                <li>Jangan membagikan informasi pribadi sensitif</li>
                                <li>Topik yang melanggar aturan akan dimoderasi oleh admin</li>
                                <li>Jika membutuhkan bantuan profesional segera, silakan booking konsultasi</li>
                            </ul>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" id="submitTopicBtn" class="btn btn-primary">
                                <i class="fas fa-paper-plane me-2"></i>Posting Topik
                            </button>
                            <a href="{{ route('forum.index') }}" class="btn btn-outline-secondary">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@push('scripts')
<script>
document.getElementById('detectCategoryBtn')?.addEventListener('click', async function () {
    const title = document.getElementById('topicTitle').value.trim();
    const description = document.getElementById('topicDescription').value.trim();
    const box = document.getElementById('classifierPredictionBox');
    const select = document.getElementById('topicCategory');

    if (title.length < 3 || description.length < 10) {
        box.className = 'alert alert-warning mt-2 small mb-0';
        box.textContent = 'Isi judul (min. 3 karakter) dan deskripsi (min. 10 karakter) terlebih dahulu untuk deteksi kategori otomatis.';
        return;
    }

    try {
        const res = await fetch('{{ route("forum.classify-topic") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ title, description })
        });
        const payload = await res.json();
        if (payload.success && payload.data) {
            const category = String(payload.data.predicted_category ?? '');
            select.value = category;
            const pct = Math.round((payload.data.confidence || 0) * 100);
            const terms = Array.isArray(payload.data.matched_terms) && payload.data.matched_terms.length > 0
                ? payload.data.matched_terms.map(t => String(t)).join(', ')
                : 'kata umum';
            box.className = 'alert alert-success mt-2 small mb-0';
            box.textContent = '';
            const strong = document.createElement('strong');
            strong.textContent = 'Prediksi Kategori: ';
            box.appendChild(strong);
            box.appendChild(document.createTextNode(`${category} (${pct}%) — kata kunci: ${terms}`));
        }
    } catch (e) {
        box.className = 'alert alert-danger mt-2 small mb-0';
        box.textContent = 'Gagal memanggil klasifikator topik.';
    }
});
</script>
@endpush
@endsection
