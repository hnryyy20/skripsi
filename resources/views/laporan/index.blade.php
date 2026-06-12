@extends('layouts.app')

@section('title', 'Laporan Progress')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Laporan Progress Kegiatan</h2>
                    <p class="text-muted mb-0">Monitoring progress dan realisasi kegiatan</p>
                </div>
                <div>
                    <a href="{{ route('laporan.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Laporan</p>
                            <h3 class="fw-bold mb-0">{{ $totalLaporan }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-file-earmark-text fs-2 text-primary"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Bulan Ini</p>
                            <h3 class="fw-bold mb-0">{{ $laporanBulanIni }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-calendar-check fs-2 text-success"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Realisasi</p>
                            <h5 class="fw-bold mb-0">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</h5>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cash-stack fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Rata-rata Progress</p>
                            <h3 class="fw-bold mb-0">{{ number_format($avgProgress, 1) }}%</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-graph-up fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('laporan.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Cari Laporan</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Kegiatan, Pelapor..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Kegiatan</label>
                    <select name="kegiatan_id" class="form-select">
                        <option value="">Semua Kegiatan</option>
                        @foreach($kegiatanList as $kegiatan)
                            <option value="{{ $kegiatan->id }}" {{ request('kegiatan_id') == $kegiatan->id ? 'selected' : '' }}>
                                {{ $kegiatan->kode_kegiatan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Bidang</label>
                    <select name="bidang" class="form-select">
                        <option value="">Semua Bidang</option>
                        <option value="PTR" {{ request('bidang') == 'PTR' ? 'selected' : '' }}>PTR</option>
                        <option value="BM" {{ request('bidang') == 'BM' ? 'selected' : '' }}>Bina Marga</option>
                        <option value="CK" {{ request('bidang') == 'CK' ? 'selected' : '' }}>Cipta Karya</option>
                        <option value="SDA" {{ request('bidang') == 'SDA' ? 'selected' : '' }}>SDA</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Dari Tanggal</label>
                    <input type="date" name="tanggal_dari" class="form-control"
                           value="{{ request('tanggal_dari') }}">
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Sampai Tanggal</label>
                    <input type="date" name="tanggal_sampai" class="form-control"
                           value="{{ request('tanggal_sampai') }}">
                </div>

                <div class="col-md-1">
                    <label class="form-label small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search"></i>
                        </button>
                        <a href="{{ route('laporan.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Laporan Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">Daftar Laporan Progress</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">Tanggal</th>
                            <th>Kegiatan</th>
                            <th>Bidang</th>
                            <th>Progress Fisik</th>
                            <th>Realisasi Anggaran</th>
                            <th>Pelapor</th>
                            <th>Foto</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporan as $item)
                        <tr>
                            <td class="px-4">
                                <div class="fw-semibold">{{ $item->tanggal_laporan->format('d/m/Y') }}</div>
                                <small class="text-muted">{{ $item->tanggal_laporan->diffForHumans() }}</small>
                            </td>
                            <td>
                                <a href="{{ route('kegiatan.show', $item->kegiatan->id) }}" class="text-decoration-none">
                                    <div class="fw-semibold text-dark">{{ Str::limit($item->kegiatan->nama_kegiatan, 40) }}</div>
                                </a>
                                <small class="text-muted">{{ $item->kegiatan->kode_kegiatan }}</small>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($item->kegiatan->bidang == 'PTR') bg-primary bg-opacity-10 text-primary
                                    @elseif($item->kegiatan->bidang == 'BM') bg-warning bg-opacity-10 text-warning
                                    @elseif($item->kegiatan->bidang == 'CK') bg-success bg-opacity-10 text-success
                                    @else bg-info bg-opacity-10 text-info
                                    @endif">
                                    {{ $item->kegiatan->bidang }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2" style="min-width: 120px;">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar
                                            @if($item->progress_fisik < 30) bg-danger
                                            @elseif($item->progress_fisik < 70) bg-warning
                                            @else bg-success
                                            @endif"
                                            role="progressbar"
                                            style="width: {{ $item->progress_fisik }}%">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $item->progress_fisik }}%</small>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    Rp {{ number_format($item->realisasi_anggaran, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <i class="bi bi-person-circle"></i>
                                    {{ $item->pelapor->nama }}
                                </div>
                            </td>
                            <td>
                                @if($item->dokumentasi_foto)
                                    <span class="badge bg-success">
                                        <i class="bi bi-image"></i> 1
                                    </span>
                                @else
                                    <span class="badge bg-secondary">
                                        <i class="bi bi-image"></i> 0
                                    </span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('laporan.show', $item->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('laporan.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('laporan.destroy', $item->id) }}" 
                                          method="POST" 
                                          class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                title="Hapus"
                                                onclick="return confirm('Hapus laporan ini?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Belum ada laporan progress
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
        @if($laporan->hasPages())
        <div class="card-footer bg-white border-0 py-3">
            {{ $laporan->links('vendor.pagination.bootstrap-5') }}
        </div>
        @endif
    </div>
</div>

<!-- SweetAlert2 for Success Messages -->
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