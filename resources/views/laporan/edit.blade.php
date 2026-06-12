@extends('layouts.app')

@section('title', 'Edit Laporan Progress')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('laporan.index') }}">Laporan Progress</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('laporan.show', $laporan->id) }}">Detail</a></li>
                    <li class="breadcrumb-item active">Edit Laporan</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0">Edit Laporan Progress</h2>
            <p class="text-muted mb-0">Update laporan untuk {{ $laporan->kegiatan->kode_kegiatan }}</p>
        </div>
    </div>

    <div class="row">
        <!-- Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Form Edit Laporan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('laporan.update', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Kegiatan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kegiatan <span class="text-danger">*</span></label>
                            <select name="kegiatan_id" 
                                    class="form-select @error('kegiatan_id') is-invalid @enderror" 
                                    required>
                                <option value="">-- Pilih Kegiatan --</option>
                                @foreach($kegiatanList as $kegiatan)
                                    <option value="{{ $kegiatan->id }}" 
                                            {{ old('kegiatan_id', $laporan->kegiatan_id) == $kegiatan->id ? 'selected' : '' }}>
                                        {{ $kegiatan->kode_kegiatan }} - {{ $kegiatan->nama_kegiatan }}
                                    </option>
                                @endforeach
                            </select>
                            @error('kegiatan_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggal Laporan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Tanggal Laporan <span class="text-danger">*</span></label>
                            <input type="date" 
                                   name="tanggal_laporan" 
                                   class="form-control @error('tanggal_laporan') is-invalid @enderror" 
                                   value="{{ old('tanggal_laporan', $laporan->tanggal_laporan->format('Y-m-d')) }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   required>
                            @error('tanggal_laporan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Progress & Realisasi -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Progress Fisik (%) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="progress_fisik" 
                                       class="form-control @error('progress_fisik') is-invalid @enderror" 
                                       value="{{ old('progress_fisik', $laporan->progress_fisik) }}"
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
                                       value="{{ old('realisasi_anggaran', $laporan->realisasi_anggaran) }}"
                                       min="0"
                                       step="1000"
                                       required>
                                @error('realisasi_anggaran')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Keterangan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Keterangan Progress</label>
                            <textarea name="keterangan" 
                                      rows="3" 
                                      class="form-control @error('keterangan') is-invalid @enderror" 
                                      placeholder="Jelaskan perkembangan...">{{ old('keterangan', $laporan->keterangan) }}</textarea>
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
                                      placeholder="Kendala yang dihadapi...">{{ old('kendala', $laporan->kendala) }}</textarea>
                            @error('kendala')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>



                        <!-- Foto Dokumentasi Saat Ini -->
                        @if(count($fotoDokumentasi) > 0)
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Dokumentasi Saat Ini</label>
                            <div class="row g-2">
                                @foreach($fotoDokumentasi as $foto)
                                <div class="col-md-4">
                                    <div class="position-relative">
                                        <img src="/storage/dokumentasi/{{ $foto }}" 
                                             class="img-fluid rounded" 
                                             alt="Dokumentasi"
                                             style="height: 150px; object-fit: cover; width: 100%;">
                                        <div class="position-absolute top-0 end-0 p-2">
                                            <div class="form-check">
                                                <input class="form-check-input bg-danger" 
                                                       type="checkbox" 
                                                       name="hapus_foto" 
                                                       value="1"
                                                       id="hapusFoto">
                                                <label class="form-check-label text-white small fw-bold" 
                                                       for="hapusFoto"
                                                       style="text-shadow: 0 0 3px black;">
                                                    Hapus
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endforeach
                            </div>
                            <small class="text-muted">Centang "Hapus" untuk menghapus foto</small>
                        </div>
                        @endif

                        <!-- Upload Foto Baru -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">
                                @if(count($fotoDokumentasi) > 0)
                                    Upload Foto Baru (Opsional)
                                @else
                                    Upload Foto Dokumentasi
                                @endif
                            </label>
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
                                <i class="bi bi-save me-2"></i>Update Laporan
                            </button>
                            <a href="{{ route('laporan.show', $laporan->id) }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <!-- Info Laporan -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        Info Laporan
                    </h6>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Dibuat:</span>
                            <span>{{ $laporan->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Terakhir Update:</span>
                            <span>{{ $laporan->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Pelapor:</span>
                            <span>{{ $laporan->pelapor->nama }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Perhatian -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-exclamation-triangle text-warning me-2"></i>
                        Perhatian
                    </h6>
                    <ul class="small text-muted mb-0" style="line-height: 1.8;">
                        <li>Update progress akan mengubah progress kegiatan</li>
                        <li>Foto yang dicentang "Hapus" akan dihapus permanen</li>
                        <li>Upload foto baru akan mengganti foto lama</li>
                        <li>Pastikan data yang diubah sudah benar</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Preview new uploaded image
document.getElementById('fotoInput').addEventListener('change', function(e) {
    const previewContainer = document.getElementById('previewContainer');
    previewContainer.innerHTML = '';
    
    const file = e.target.files[0];
    
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.className = 'img-fluid rounded mt-2';
            img.style.maxHeight = '200px';
            img.style.objectFit = 'cover';
            
            const label = document.createElement('small');
            label.className = 'd-block text-muted mt-1';
            label.textContent = 'Preview foto baru:';
            
            previewContainer.appendChild(label);
            previewContainer.appendChild(img);
        };
        
        reader.readAsDataURL(file);
    }
});
</script>
@endpush
@endsection