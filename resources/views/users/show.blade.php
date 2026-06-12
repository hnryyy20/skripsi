@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Detail User</h2>
                    <p class="text-muted mb-0">Informasi lengkap pengguna</p>
                </div>
                <div>
                    <a href="{{ route('users.edit', $user->id) }}" class="btn btn-warning me-2">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Profile Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center py-5">
                    @if($user->foto && file_exists(public_path('storage/foto_user/' . $user->foto)))
                        <img src="{{ asset('storage/foto_user/' . $user->foto) }}"
                             class="rounded-circle mb-3"
                             width="150"
                             height="150"
                             style="object-fit: cover;">
                    @else
                        <div class="rounded-circle bg-primary bg-opacity-10 d-inline-flex align-items-center justify-content-center mb-3"
                             style="width: 150px; height: 150px;">
                            <span class="display-3 fw-bold text-primary">{{ $user->initials }}</span>
                        </div>
                    @endif

                    <h4 class="fw-bold mb-1">{{ $user->nama }}</h4>
                    <p class="text-muted mb-2">{{ $user->jabatan }}</p>

                    <div class="mb-3">
                        @if($user->role == 'admin')
                            <span class="badge bg-danger">Admin</span>
                        @elseif($user->role == 'kabid')
                            <span class="badge bg-warning">Kepala Bidang</span>
                        @elseif($user->role == 'pimpinan')
                            <span class="badge bg-info">Pimpinan</span>
                        @else
                            <span class="badge bg-success">Staff</span>
                        @endif

                        <span class="badge
                            @if($user->bidang == 'PTR') bg-primary
                            @elseif($user->bidang == 'BM') bg-warning
                            @elseif($user->bidang == 'CK') bg-success
                            @elseif($user->bidang == 'SDA') bg-info
                            @else bg-secondary
                            @endif">
                            {{ $user->bidang }}
                        </span>

                        @if($user->status == 'aktif')
                            <span class="badge bg-success">Aktif</span>
                        @else
                            <span class="badge bg-secondary">Nonaktif</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold">Informasi Kontak</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">NIP</small>
                        <p class="mb-0 fw-semibold">{{ $user->nip }}</p>
                    </div>
                    <div class="mb-3">
                        <small class="text-muted d-block mb-1">Email</small>
                        <p class="mb-0">{{ $user->email }}</p>
                    </div>
                    <div>
                        <small class="text-muted d-block mb-1">Terdaftar Sejak</small>
                        <p class="mb-0">{{ $user->created_at->format('d F Y') }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics & Activity -->
        <div class="col-lg-8">
            <!-- Statistics Cards -->
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-clipboard-data fs-2 text-primary mb-2"></i>
                            <h4 class="fw-bold mb-0">{{ $totalKegiatan }}</h4>
                            <small class="text-muted">Total Kegiatan</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-lightning-charge fs-2 text-warning mb-2"></i>
                            <h4 class="fw-bold mb-0">{{ $kegiatanAktif }}</h4>
                            <small class="text-muted">Kegiatan Aktif</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-check-circle fs-2 text-success mb-2"></i>
                            <h4 class="fw-bold mb-0">{{ $kegiatanSelesai }}</h4>
                            <small class="text-muted">Kegiatan Selesai</small>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body text-center">
                            <i class="bi bi-file-earmark-text fs-2 text-info mb-2"></i>
                            <h4 class="fw-bold mb-0">{{ $totalLaporan }}</h4>
                            <small class="text-muted">Total Laporan</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Detail Information -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold">Detail Informasi</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Nama Lengkap</small>
                            <p class="mb-0 fw-semibold">{{ $user->nama }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">NIP</small>
                            <p class="mb-0">{{ $user->nip }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Email</small>
                            <p class="mb-0">{{ $user->email }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Role</small>
                            <p class="mb-0">{{ $user->nama_role_lengkap }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Bidang</small>
                            <p class="mb-0">{{ $user->nama_bidang_lengkap }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Jabatan</small>
                            <p class="mb-0">{{ $user->jabatan }}</p>
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Status</small>
                            @if($user->status == 'aktif')
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </div>

                        <div class="col-md-6 mb-3">
                            <small class="text-muted d-block mb-1">Terdaftar</small>
                            <p class="mb-0">{{ $user->created_at->format('d F Y, H:i') }} WIT</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="card border-0 shadow-sm mt-3">
                <div class="card-header bg-white border-0">
                    <h6 class="mb-0 fw-bold">Aktivitas Terakhir</h6>
                </div>
                <div class="card-body">
                    @if($user->kegiatanDitangani()->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode Kegiatan</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($user->kegiatanDitangani()->limit(5)->get() as $kegiatan)
                                <tr>
                                    <td><code>{{ $kegiatan->kode_kegiatan }}</code></td>
                                    <td>{{ Str::limit($kegiatan->nama_kegiatan, 50) }}</td>
                                    <td>
                                        <span class="badge
                                            @if($kegiatan->status == 'perencanaan') bg-secondary
                                            @elseif($kegiatan->status == 'pelaksanaan') bg-warning
                                            @elseif($kegiatan->status == 'selesai') bg-success
                                            @else bg-danger
                                            @endif">
                                            {{ ucfirst($kegiatan->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px; width: 80px;">
                                                <div class="progress-bar bg-primary"
                                                     style="width: {{ $kegiatan->progress }}%"></div>
                                            </div>
                                            <small>{{ $kegiatan->progress }}%</small>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <p class="text-muted text-center py-4 mb-0">
                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                        Belum ada kegiatan yang ditangani
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
