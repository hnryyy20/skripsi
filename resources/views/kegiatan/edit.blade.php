@extends('layouts.app')

@section('title', 'Edit Kegiatan')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('kegiatan.index') }}">Kelola Kegiatan</a></li>
                    <li class="breadcrumb-item active">Edit Kegiatan</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0">Edit Kegiatan</h2>
            <p class="text-muted mb-0">Update data kegiatan {{ $kegiatan->kode_kegiatan }}</p>
        </div>
    </div>

    <div class="row">
        <!-- Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Form Edit Kegiatan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('kegiatan.update', $kegiatan->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <!-- Kode Kegiatan (Readonly) -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Kode Kegiatan</label>
                            <input type="text" 
                                   class="form-control bg-light" 
                                   value="{{ $kegiatan->kode_kegiatan }}"
                                   readonly>
                            <small class="text-muted">Kode kegiatan tidak dapat diubah</small>
                        </div>

                        <!-- Nama Kegiatan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="nama_kegiatan" 
                                   class="form-control @error('nama_kegiatan') is-invalid @enderror" 
                                   value="{{ old('nama_kegiatan', $kegiatan->nama_kegiatan) }}"
                                   required>
                            @error('nama_kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Bidang & Lokasi -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Bidang <span class="text-danger">*</span></label>
                                <select name="bidang" 
                                        class="form-select @error('bidang') is-invalid @enderror" 
                                        required>
                                    <option value="">-- Pilih Bidang --</option>
                                    <option value="PTR" {{ old('bidang', $kegiatan->bidang) == 'PTR' ? 'selected' : '' }}>Penataan Ruang & Pertanahan</option>
                                    <option value="BM" {{ old('bidang', $kegiatan->bidang) == 'BM' ? 'selected' : '' }}>Bina Marga</option>
                                    <option value="CK" {{ old('bidang', $kegiatan->bidang) == 'CK' ? 'selected' : '' }}>Cipta Karya</option>
                                    <option value="SDA" {{ old('bidang', $kegiatan->bidang) == 'SDA' ? 'selected' : '' }}>Sumber Daya Air</option>
                                </select>
                                @error('bidang')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Lokasi Kegiatan <span class="text-danger">*</span></label>
                                <input type="text" 
                                       name="lokasi" 
                                       class="form-control @error('lokasi') is-invalid @enderror" 
                                       value="{{ old('lokasi', $kegiatan->lokasi) }}"
                                       required>
                                @error('lokasi')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Deskripsi -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Deskripsi Kegiatan <span class="text-danger">*</span></label>
                            <textarea name="deskripsi" 
                                      rows="4" 
                                      class="form-control @error('deskripsi') is-invalid @enderror" 
                                      required>{{ old('deskripsi', $kegiatan->deskripsi) }}</textarea>
                            @error('deskripsi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Tanggal Mulai & Selesai -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Mulai <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="tanggal_mulai" 
                                       class="form-control @error('tanggal_mulai') is-invalid @enderror" 
                                       value="{{ old('tanggal_mulai', $kegiatan->tanggal_mulai->format('Y-m-d')) }}"
                                       required>
                                @error('tanggal_mulai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Tanggal Selesai <span class="text-danger">*</span></label>
                                <input type="date" 
                                       name="tanggal_selesai" 
                                       class="form-control @error('tanggal_selesai') is-invalid @enderror" 
                                       value="{{ old('tanggal_selesai', $kegiatan->tanggal_selesai->format('Y-m-d')) }}"
                                       required>
                                @error('tanggal_selesai')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Anggaran -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Anggaran (Rp) <span class="text-danger">*</span></label>
                            <input type="number" 
                                   name="anggaran" 
                                   class="form-control @error('anggaran') is-invalid @enderror" 
                                   value="{{ old('anggaran', $kegiatan->anggaran) }}"
                                   min="0"
                                   step="1000"
                                   required>
                            @error('anggaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">Masukkan nominal tanpa tanda baca</small>
                        </div>

                        <!-- Penanggung Jawab -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Penanggung Jawab <span class="text-danger">*</span></label>
                            <select name="penanggung_jawab_id" 
                                    class="form-select @error('penanggung_jawab_id') is-invalid @enderror" 
                                    required>
                                <option value="">-- Pilih Penanggung Jawab --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" 
                                            {{ old('penanggung_jawab_id', $kegiatan->penanggung_jawab_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->nama }} - {{ $user->jabatan }} ({{ $user->bidang }})
                                    </option>
                                @endforeach
                            </select>
                            @error('penanggung_jawab_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status & Progress -->
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                                <select name="status" 
                                        class="form-select @error('status') is-invalid @enderror" 
                                        required>
                                    <option value="perencanaan" {{ old('status', $kegiatan->status) == 'perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                                    <option value="pelaksanaan" {{ old('status', $kegiatan->status) == 'pelaksanaan' ? 'selected' : '' }}>Pelaksanaan</option>
                                    <option value="selesai" {{ old('status', $kegiatan->status) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="dibatalkan" {{ old('status', $kegiatan->status) == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label fw-semibold">Progress (%) <span class="text-danger">*</span></label>
                                <input type="number" 
                                       name="progress" 
                                       class="form-control @error('progress') is-invalid @enderror" 
                                       value="{{ old('progress', $kegiatan->progress) }}"
                                       min="0"
                                       max="100"
                                       required>
                                @error('progress')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Update Kegiatan
                            </button>
                            <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary">
                                <i class="bi bi-x-circle me-2"></i>Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Info Sidebar -->
        <div class="col-lg-4">
            <!-- Info Kegiatan -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        Info Kegiatan
                    </h6>
                    <div class="d-flex flex-column gap-2 small">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Kode:</span>
                            <span class="fw-semibold">{{ $kegiatan->kode_kegiatan }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Dibuat:</span>
                            <span>{{ $kegiatan->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span class="text-muted">Terakhir Update:</span>
                            <span>{{ $kegiatan->updated_at->format('d/m/Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Petunjuk -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-lightbulb text-warning me-2"></i>
                        Perhatian
                    </h6>
                    <ul class="small text-muted mb-0" style="line-height: 1.8;">
                        <li>Kode kegiatan tidak dapat diubah</li>
                        <li>Update progress sesuai perkembangan kegiatan</li>
                        <li>Ubah status kegiatan sesuai tahapan pelaksanaan</li>
                        <li>Pastikan data yang diubah sudah benar sebelum menyimpan</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
