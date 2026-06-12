@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0">
                <i class="bi bi-person-circle me-2"></i>Profil Saya
            </h2>
            <p class="text-muted mb-0">Kelola informasi profil dan keamanan akun Anda</p>
        </div>
    </div>

    <!-- Profile Overview Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                <div class="card-body p-4 text-white">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            {{-- Foto profil atau inisial (LOCALHOST) --}}
                            @if($user->foto && file_exists(public_path('storage/foto_user/' . $user->foto)))
                                <img src="{{ asset('storage/foto_user/' . $user->foto) }}"
                                     class="rounded-circle border border-3 border-white"
                                     width="100"
                                     height="100"
                                     style="object-fit: cover;">
                            @else
                                <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center border border-3 border-white"
                                     style="width: 100px; height: 100px;">
                                    <span class="text-white fw-bold" style="font-size: 2.5rem;">
                                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </div>
                        <div class="col">
                            <h3 class="fw-bold mb-1 text-white">{{ $user->nama }}</h3>
                            <p class="mb-2 text-white text-opacity-75">
                                <i class="bi bi-envelope me-2"></i>{{ $user->email }}
                            </p>
                            <div class="d-flex gap-2 flex-wrap">
                                <span class="badge bg-white bg-opacity-25 text-white border border-white">
                                    <i class="bi bi-shield-check me-1"></i>{{ $user->namaRoleLengkap }}
                                </span>
                                <span class="badge bg-white bg-opacity-25 text-white border border-white">
                                    <i class="bi bi-building me-1"></i>{{ $user->bidang }}
                                </span>
                                @if($user->jabatan)
                                <span class="badge bg-white bg-opacity-25 text-white border border-white">
                                    <i class="bi bi-person-badge me-1"></i>{{ $user->jabatan }}
                                </span>
                                @endif
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="text-white text-opacity-75 small">
                                <i class="bi bi-calendar3 me-1"></i>
                                Bergabung {{ $user->created_at->format('d M Y') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        @if($user->isAdmin())
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-people fs-3 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['total_users'] }}</h4>
                                <small class="text-muted">Total Pengguna</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-clipboard-data fs-3 text-success"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['total_kegiatan'] }}</h4>
                                <small class="text-muted">Total Kegiatan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-file-earmark-text fs-3 text-warning"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['total_laporan'] }}</h4>
                                <small class="text-muted">Total Laporan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-lightning fs-3 text-info"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['kegiatan_aktif'] }}</h4>
                                <small class="text-muted">Kegiatan Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @elseif($user->isKadis() || $user->isKabid())
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-clipboard-data fs-3 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['total_kegiatan'] }}</h4>
                                <small class="text-muted">Total Kegiatan</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-check-circle fs-3 text-success"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['kegiatan_selesai'] }}</h4>
                                <small class="text-muted">Kegiatan Selesai</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-lightning fs-3 text-warning"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['kegiatan_aktif'] ?? 0 }}</h4>
                                <small class="text-muted">Kegiatan Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-graph-up fs-3 text-info"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ number_format($stats['avg_progress'] ?? 0, 1) }}%</h4>
                                <small class="text-muted">Rata-rata Progress</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-clipboard-check fs-3 text-primary"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['kegiatan_ditangani'] }}</h4>
                                <small class="text-muted">Kegiatan Ditangani</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-success bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-file-earmark-text fs-3 text-success"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['laporan_dibuat'] }}</h4>
                                <small class="text-muted">Laporan Dibuat</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-warning bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-check-circle fs-3 text-warning"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['kegiatan_selesai'] }}</h4>
                                <small class="text-muted">Kegiatan Selesai</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="bg-info bg-opacity-10 p-3 rounded me-3">
                                <i class="bi bi-lightning fs-3 text-info"></i>
                            </div>
                            <div>
                                <h4 class="fw-bold mb-0">{{ $stats['kegiatan_aktif'] }}</h4>
                                <small class="text-muted">Kegiatan Aktif</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Tabs Navigation -->
    <ul class="nav nav-pills mb-4" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">
                <i class="bi bi-person me-2"></i>Informasi Profil
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="edit-tab" data-bs-toggle="tab" data-bs-target="#edit" type="button" role="tab">
                <i class="bi bi-pencil me-2"></i>Edit Profil
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="foto-tab" data-bs-toggle="tab" data-bs-target="#foto" type="button" role="tab">
                <i class="bi bi-camera me-2"></i>Foto Profil
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">
                <i class="bi bi-lock me-2"></i>Ubah Password
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="activity-tab" data-bs-toggle="tab" data-bs-target="#activity" type="button" role="tab">
                <i class="bi bi-clock-history me-2"></i>Aktivitas Terbaru
            </button>
        </li>
    </ul>

    <!-- Tab Content -->
    <div class="tab-content">
        <!-- Tab 1: Informasi Profil -->
        <div class="tab-pane fade show active" id="info" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Detail Informasi</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">Nama Lengkap</label>
                            <div class="fw-semibold">{{ $user->nama }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">Email</label>
                            <div class="fw-semibold">{{ $user->email }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">NIP</label>
                            <div class="fw-semibold">{{ $user->nip ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">Jabatan</label>
                            <div class="fw-semibold">{{ $user->jabatan ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">No. HP</label>
                            <div class="fw-semibold">{{ $user->no_hp ?? '-' }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">Role</label>
                            <div class="fw-semibold">{{ $user->namaRoleLengkap }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">Bidang</label>
                            <div class="fw-semibold">{{ $user->bidang }}</div>
                        </div>
                        <div class="col-md-6">
                            <label class="text-muted small mb-1">Akun Dibuat</label>
                            <div class="fw-semibold">{{ $user->created_at->format('d F Y H:i') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Edit Profil -->
        <div class="tab-pane fade" id="edit" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Edit Informasi Profil</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update') }}" method="POST">
                        @csrf
                        @method('PATCH')

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror"
                                       value="{{ old('nama', $user->nama) }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">NIP</label>
                                <input type="text" name="nip" class="form-control @error('nip') is-invalid @enderror"
                                       value="{{ old('nip', $user->nip) }}">
                                @error('nip')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Jabatan</label>
                                <input type="text" name="jabatan" class="form-control @error('jabatan') is-invalid @enderror"
                                       value="{{ old('jabatan', $user->jabatan) }}">
                                @error('jabatan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-semibold">No. HP</label>
                                <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                       value="{{ old('no_hp', $user->no_hp) }}">
                                @error('no_hp')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab 3: Foto Profil -->
        <div class="tab-pane fade" id="foto" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Update Foto Profil</h5>
                </div>
                <div class="card-body">
                    <div class="row align-items-start g-4">
                        <!-- Foto saat ini -->
                        <div class="col-md-4 text-center">
                            <p class="text-muted small mb-2">Foto saat ini</p>
                            @if($user->foto && file_exists(public_path('storage/foto_user/' . $user->foto)))
                                <img src="{{ asset('storage/foto_user/' . $user->foto) }}"
                                     class="rounded-circle border border-3 border-primary"
                                     width="150" height="150"
                                     style="object-fit: cover;"
                                     id="fotoPreviewCurrent">
                            @else
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center border border-3 border-primary mx-auto"
                                     style="width: 150px; height: 150px;">
                                    <span class="fw-bold text-primary" style="font-size: 3rem;">
                                        {{ strtoupper(substr($user->nama, 0, 1)) }}
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- Form upload -->
                        <div class="col-md-8">
                            <form action="{{ route('profile.update.foto') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PATCH')

                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Pilih Foto Baru</label>
                                    <input type="file"
                                           name="foto"
                                           class="form-control @error('foto') is-invalid @enderror"
                                           accept="image/jpeg,image/png,image/jpg"
                                           onchange="previewFoto(event)"
                                           required>
                                    @error('foto')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                                </div>

                                <!-- Preview foto baru -->
                                <div id="previewBaru" class="mb-3" style="display: none;">
                                    <p class="text-muted small mb-2">Preview foto baru:</p>
                                    <img id="imgPreviewBaru" src="" class="rounded-circle border border-3 border-success"
                                         width="150" height="150" style="object-fit: cover;">
                                </div>

                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-upload me-2"></i>Upload Foto
                                </button>

                                @if($user->foto && file_exists(public_path('storage/foto_user/' . $user->foto)))
                                <a href="{{ route('profile.hapus.foto') }}"
                                   class="btn btn-outline-danger ms-2"
                                   onclick="return confirm('Hapus foto profil?')">
                                    <i class="bi bi-trash me-2"></i>Hapus Foto
                                </a>
                                @endif
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 4: Ubah Password -->
        <div class="tab-pane fade" id="password" role="tabpanel">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Ubah Password</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('profile.update.password') }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-semibold">Password Saat Ini <span class="text-danger">*</span></label>
                                <input type="password" name="current_password"
                                       class="form-control @error('current_password') is-invalid @enderror" required>
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Password Baru <span class="text-danger">*</span></label>
                                <input type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror" required>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="text-muted">Minimal 8 karakter</small>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-semibold">Konfirmasi Password Baru <span class="text-danger">*</span></label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-shield-lock me-2"></i>Update Password
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tab 5: Aktivitas Terbaru -->
        <div class="tab-pane fade" id="activity" role="tabpanel">
            <div class="row g-3">
                <!-- Recent Kegiatan -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold">Kegiatan Terbaru</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @forelse($recentKegiatan as $kegiatan)
                                <a href="{{ route('kegiatan.show', $kegiatan->id) }}"
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ Str::limit($kegiatan->nama_kegiatan, 40) }}</h6>
                                            <p class="mb-1 small text-muted">
                                                <span class="badge bg-{{ $kegiatan->bidang == 'PTR' ? 'primary' : ($kegiatan->bidang == 'BM' ? 'warning' : ($kegiatan->bidang == 'CK' ? 'success' : 'info')) }}">
                                                    {{ $kegiatan->bidang }}
                                                </span>
                                                <span class="ms-2">{{ $kegiatan->kode_kegiatan }}</span>
                                            </p>
                                            <small class="text-muted">
                                                <i class="bi bi-clock me-1"></i>
                                                {{ $kegiatan->updated_at->diffForHumans() }}
                                            </small>
                                        </div>
                                        <div class="ms-3">
                                            <span class="badge bg-primary">{{ $kegiatan->progress }}%</span>
                                        </div>
                                    </div>
                                </a>
                                @empty
                                <div class="list-group-item text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada kegiatan
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Laporan -->
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm">
                        <div class="card-header bg-white border-0 py-3">
                            <h5 class="mb-0 fw-bold">Laporan Terbaru</h5>
                        </div>
                        <div class="card-body p-0">
                            <div class="list-group list-group-flush">
                                @forelse($recentLaporan as $laporan)
                                <a href="{{ route('laporan.show', $laporan->id) }}"
                                   class="list-group-item list-group-item-action">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1">{{ Str::limit($laporan->kegiatan->nama_kegiatan, 40) }}</h6>
                                            <p class="mb-1 small">
                                                Progress: <span class="fw-bold">{{ $laporan->progress_fisik }}%</span>
                                                <span class="text-muted ms-2">
                                                    Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}
                                                </span>
                                            </p>
                                            <small class="text-muted">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ $laporan->tanggal_laporan->format('d M Y') }}
                                            </small>
                                        </div>
                                    </div>
                                </a>
                                @empty
                                <div class="list-group-item text-center text-muted py-4">
                                    <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                    Belum ada laporan
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        showConfirmButton: false,
        timer: 2000
    });
</script>
@endif
@endsection

@push('scripts')
<script>
function previewFoto(event) {
    const file = event.target.files[0];
    if (file && file.type.startsWith('image/')) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('imgPreviewBaru').src = e.target.result;
            document.getElementById('previewBaru').style.display = 'block';
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush