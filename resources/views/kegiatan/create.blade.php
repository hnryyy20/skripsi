@extends('layouts.app')

@section('title', 'Tambah Kegiatan Baru')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('kegiatan.index') }}">Kelola Kegiatan</a></li>
                    <li class="breadcrumb-item active">Tambah Kegiatan</li>
                </ol>
            </nav>
            <h2 class="fw-bold mb-0">Tambah Kegiatan Baru</h2>
            <p class="text-muted mb-0">Tambahkan kegiatan baru ke sistem monitoring</p>
        </div>
    </div>

    <div class="row">
        <!-- Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Form Data Kegiatan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('kegiatan.store') }}" method="POST">
                        @csrf

                        <!-- Nama Kegiatan -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Nama Kegiatan <span class="text-danger">*</span></label>
                            <input type="text" 
                                   name="nama_kegiatan" 
                                   class="form-control @error('nama_kegiatan') is-invalid @enderror" 
                                   value="{{ old('nama_kegiatan') }}"
                                   placeholder="Contoh: Pembangunan Jalan Raya Kota Tomohon"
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
                                    <option value="PTR" {{ old('bidang') == 'PTR' ? 'selected' : '' }}>Penataan Ruang & Pertanahan</option>
                                    <option value="BM" {{ old('bidang') == 'BM' ? 'selected' : '' }}>Bina Marga</option>
                                    <option value="CK" {{ old('bidang') == 'CK' ? 'selected' : '' }}>Cipta Karya</option>
                                    <option value="SDA" {{ old('bidang') == 'SDA' ? 'selected' : '' }}>Sumber Daya Air</option>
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
                                       value="{{ old('lokasi') }}"
                                       placeholder="Contoh: Kelurahan Wailan"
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
                                      placeholder="Jelaskan detail kegiatan, tujuan, dan target yang ingin dicapai..."
                                      required>{{ old('deskripsi') }}</textarea>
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
                                       value="{{ old('tanggal_mulai') }}"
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
                                       value="{{ old('tanggal_selesai') }}"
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
                                   value="{{ old('anggaran') }}"
                                   placeholder="Contoh: 500000000"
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
                                    <option value="{{ $user->id }}" {{ old('penanggung_jawab_id') == $user->id ? 'selected' : '' }}>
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
                                    <option value="perencanaan" {{ old('status') == 'perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                                    <option value="pelaksanaan" {{ old('status') == 'pelaksanaan' ? 'selected' : '' }}>Pelaksanaan</option>
                                    <option value="selesai" {{ old('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                    <option value="dibatalkan" {{ old('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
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
                                       value="{{ old('progress', 0) }}"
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
                                <i class="bi bi-save me-2"></i>Simpan Kegiatan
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
            <!-- Petunjuk Pengisian -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-info-circle text-primary me-2"></i>
                        Petunjuk Pengisian
                    </h6>
                    <ul class="small text-muted mb-0" style="line-height: 1.8;">
                        <li>Isi semua field yang bertanda <span class="text-danger">*</span> (wajib)</li>
                        <li>Kode kegiatan akan digenerate otomatis sesuai bidang dan tahun</li>
                        <li>Anggaran dimasukkan dalam format angka tanpa tanda baca</li>
                        <li>Tanggal selesai harus lebih besar dari tanggal mulai</li>
                        <li>Progress diisi 0-100 sesuai persentase penyelesaian</li>
                        <li>Penanggung jawab hanya menampilkan user dengan role Kadis, Kabid, atau Staff</li>
                    </ul>
                </div>
            </div>

            <!-- Info Bidang -->
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <h6 class="fw-bold mb-3">
                        <i class="bi bi-building text-info me-2"></i>
                        Informasi Bidang
                    </h6>
                    <div class="d-flex flex-column gap-2">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-2 rounded me-2">
                                <i class="bi bi-geo-alt text-primary"></i>
                            </div>
                            <div>
                                <div class="fw-semibold small">PTR</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Penataan Ruang & Pertanahan</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-2 rounded me-2">
                                <i class="bi bi-tools text-warning"></i>
                            </div>
                            <div>
                                <div class="fw-semibold small">BM</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Bina Marga</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-2 rounded me-2">
                                <i class="bi bi-buildings text-success"></i>
                            </div>
                            <div>
                                <div class="fw-semibold small">CK</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Cipta Karya</div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 p-2 rounded me-2">
                                <i class="bi bi-droplet text-info"></i>
                            </div>
                            <div>
                                <div class="fw-semibold small">SDA</div>
                                <div class="text-muted" style="font-size: 0.75rem;">Sumber Daya Air</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
