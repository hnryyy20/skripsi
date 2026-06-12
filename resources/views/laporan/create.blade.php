@extends('layouts.app')

@section('title', 'Tambah Laporan Progress')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('laporan.index') }}">Laporan Progress</a></li>
                    <li class="breadcrumb-item active">Tambah Laporan</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0">Tambah Laporan Progress</h2>
            <p class="text-muted mb-0">Input laporan progress dan dokumentasi kegiatan</p>
        </div>
    </div>

    <div class="row">
        <!-- Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Form Laporan Progress</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- Kegiatan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kegiatan <span class="text-danger">*</span></label>
                            <select name="kegiatan_id" 
                                    class="form-select @error('kegiatan_id') is-invalid @enderror" 
                                    id="selectKegiatan"
                                    required>
                                <option value="">-- Pilih Kegiatan --</option>
                                @foreach($kegiatanList as $kegiatan)
                                    <option value="{{ $kegiatan->id }}" 
                                            data-kode="{{ $kegiatan->kode_kegiatan }}"
                                            data-bidang="{{ $kegiatan->bidang }}"
                                            data-anggaran="{{ $kegiatan->anggaran }}"
                                            data-progress="{{ $kegiatan->progress }}"
                                            {{ old('kegiatan_id', $selectedKegiatan?->id) == $kegiatan->id ? 'selected' : '' }}>
                                        {{ $kegiatan->kode_kegiatan }} - {{ $kegiatan->nama_kegiatan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kegiatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Info Kegiatan (Dynamic) -->
                        <div id="infoKegiatan" class="alert alert-info d-none mb-3">
                            <div class="row">
                                <div class="col-md-4">
                                    <strong>Kode:</strong> <span id="infoKode">-</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Bidang:</strong> <span id="infoBidang">-</span>
                                </div>
                                <div class="col-md-4">
                                    <strong>Progress Saat Ini:</strong> <span id="infoProgress">-</span>%
                                </div>
                            </div>
                        </div>

                        <!-- Tanggal Laporan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Laporan <span class="text-danger">*</span></label>
                            <input type="date" 
                                   name="tanggal_laporan" 
                                   class="form-control @error('tanggal_laporan') is-invalid @enderror" 
                                   value="{{ old('tanggal_laporan', now()->format('Y-m-d')) }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('tanggal_laporan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Maksimal hari ini</small>
                        </div>

                        <!-- Progress & Realisasi -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Progress Fisik (%) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="progress_fisik" 
                                       class="form-control @error('progress_fisik') is-invalid @enderror" 
                                       value="{{ old('progress_fisik') }}"
                                       min="0"
                                       max="100"
                                       required>
                                @error('progress_fisik')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Realisasi Anggaran (Rp) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="realisasi_anggaran" 
                                       class="form-control @error('realisasi_anggaran') is-invalid @enderror" 
                                       value="{{ old('realisasi_anggaran') }}"
                                       min="0"
                                       step="1000"
                                       required>
                                @error('realisasi_anggaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Nominal tanpa tanda baca</small>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan Progress</label>
                            <textarea name="keterangan" 
                                      rows="3" 
                                      class="form-control @error('keterangan') is-invalid @enderror" 
                                      placeholder="Jelaskan perkembangan dan pencapaian periode ini...">{{ old('keterangan') }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Kendala -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kendala/Hambatan</label>
                            <textarea name="kendala" 
                                      rows="3" 
                                      class="form-control @error('kendala') is-invalid @enderror" 
                                      placeholder="Kendala yang dihadapi (jika ada)...">{{ old('kendala') }}</textarea>
                            @error('kendala')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Solusi -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Solusi</label>
                            <textarea name="solusi" 
                                      rows="3" 
                                      class="form-control @error('solusi') is-invalid @enderror" 
                                      placeholder="Solusi yang diterapkan...">{{ old('solusi') }}</textarea>
                            @error('solusi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Upload Foto Dokumentasi - FIXED! -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Dokumentasi</label>
                            <input type="file" 
                                   name="dokumentasi_foto" 
                                   class="form-control @error('dokumentasi_foto') is-invalid @enderror" 
                                   accept="image/*"
                                   id="fotoInput">
                            @error('dokumentasi_foto')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Format: JPG, PNG. Maksimal 5MB per foto.</small>
                            
                            <!-- Preview Container -->
                            <div id="previewContainer" class="mt-2"></div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Simpan Laporan
                            </button>
                            <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <!-- Petunjuk Pengisian -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        Petunjuk Pengisian
                    </h6>
                    <ul class="small text-muted mb-0" style="line-height: 1.8;">
                        <li>Pilih kegiatan yang akan dilaporkan</li>
                        <li>Progress fisik diisi sesuai persentase penyelesaian</li>
                        <li>Realisasi anggaran dalam format angka (tanpa titik/koma)</li>
                        <li>Upload foto dokumentasi minimal 1 foto</li>
                        <li>Progress kegiatan akan ter-update otomatis</li>
                    </ul>
                </div>
            </div>

            <!-- Tips -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-lightbulb text-warning me-2"></i>
                        Tips Dokumentasi
                    </h6>
                    <ul class="small text-muted mb-0" style="line-height: 1.8;">
                        <li>Foto jelas dan terang</li>
                        <li>Tampilkan progress pekerjaan</li>
                        <li>Ambil dari berbagai sudut</li>
                        <li>Sertakan tanggal jika ada</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Show kegiatan info when selected
document.getElementById('selectKegiatan').addEventListener('change', function() {
    const selected = this.options[this.selectedIndex];
    const infoDiv = document.getElementById('infoKegiatan');
    
    if (this.value) {
        document.getElementById('infoKode').textContent = selected.dataset.kode;
        document.getElementById('infoBidang').textContent = selected.dataset.bidang;
        document.getElementById('infoProgress').textContent = selected.dataset.progress;
        infoDiv.classList.remove('d-none');
    } else {
        infoDiv.classList.add('d-none');
    }
});

// Preview uploaded image (single file) - FIXED!
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('previewContainer');
    previewContainer.innerHTML = '';
    
    const file = e.target.files[0];  // Get first file only
    
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-fluid rounded shadow-sm';
            img.style.maxHeight = '200px';
            img.style.objectFit = 'cover';
            
            const label = document.createElement('small');
            label.className = 'd-block text-muted mt-1 mb-2';
            label.textContent = 'Preview:';
            
            previewContainer.appendChild(label);
            previewContainer.appendChild(img);
        };
        
        reader.readAsDataURL(file);
    }
});

// Trigger change if kegiatan already selected (for selectedKegiatan case)
@if($selectedKegiatan)
    document.getElementById('selectKegiatan').dispatchEvent(new Event('change'));
@endif
</script>
@endpush
@endsection