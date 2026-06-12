@extends('layouts.app')

@section('title', 'Kelola Kegiatan')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Kelola Kegiatan</h2>
                    <p class="text-muted mb-0">Manajemen kegiatan PUPRD Kota Tomohon</p>
                </div>
                <div>
                    <a href="{{ route('kegiatan.create') }}" class="btn btn-primary">
                        <i class="bi bi-plus-circle me-2"></i>Tambah Kegiatan Baru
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
                            <p class="text-muted mb-1 small">Total Kegiatan</p>
                            <h3 class="fw-bold mb-0">{{ $totalKegiatan }}</h3>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-clipboard-data fs-2 text-primary"></i>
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
                            <p class="text-muted mb-1 small">Kegiatan Aktif</p>
                            <h3 class="fw-bold mb-0">{{ $kegiatanAktif }}</h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-lightning-charge fs-2 text-warning"></i>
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
                            <p class="text-muted mb-1 small">Kegiatan Selesai</p>
                            <h3 class="fw-bold mb-0">{{ $kegiatanSelesai }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-check-circle fs-2 text-success"></i>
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
                            <p class="text-muted mb-1 small">Total Anggaran</p>
                            <h5 class="fw-bold mb-0">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h5>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cash-stack fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Kegiatan Per Bidang -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">Distribusi Kegiatan Per Bidang</h5>
        </div>
        <div class="card-body">
            <div class="row g-3">
                @foreach($kegiatanPerBidang as $item)
                <div class="col-md-3">
                    <div class="d-flex align-items-center mb-2">
                        <div class="flex-shrink-0">
                            @if($item->bidang == 'PTR')
                                <div class="bg-primary bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-geo-alt text-primary fs-4"></i>
                                </div>
                            @elseif($item->bidang == 'BM')
                                <div class="bg-warning bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-tools text-warning fs-4"></i>
                                </div>
                            @elseif($item->bidang == 'CK')
                                <div class="bg-success bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-buildings text-success fs-4"></i>
                                </div>
                            @else
                                <div class="bg-info bg-opacity-10 p-2 rounded">
                                    <i class="bi bi-droplet text-info fs-4"></i>
                                </div>
                            @endif
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <p class="mb-0 small text-muted">
                                {{ $item->bidang == 'PTR' ? 'Tata Ruang' :
                                   ($item->bidang == 'BM' ? 'Bina Marga' :
                                   ($item->bidang == 'CK' ? 'Cipta Karya' : 'Sumber Daya Air')) }}
                            </p>
                            <h5 class="mb-0 fw-bold">{{ $item->total }}</h5>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('kegiatan.index') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Cari Kegiatan</label>
                    <input type="text" name="search" class="form-control"
                           placeholder="Kode, Nama, Lokasi..."
                           value="{{ request('search') }}">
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
                    <label class="form-label small text-muted">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="perencanaan" {{ request('status') == 'perencanaan' ? 'selected' : '' }}>Perencanaan</option>
                        <option value="pelaksanaan" {{ request('status') == 'pelaksanaan' ? 'selected' : '' }}>Pelaksanaan</option>
                        <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                    </select>
                </div>

                <div class="col-md-2">
                    <label class="form-label small text-muted">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">Semua Tahun</option>
                        @foreach($availableYears as $year)
                            <option value="{{ $year }}" {{ request('tahun') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Kegiatan Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">Daftar Kegiatan</h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="px-4 py-3">Kode</th>
                            <th>Nama Kegiatan</th>
                            <th>Bidang</th>
                            <th>Lokasi</th>
                            <th>Penanggung Jawab</th>
                            <th>Status</th>
                            <th>Progress</th>
                            <th>Anggaran</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kegiatan as $item)
                        <tr>
                            <td class="px-4">
                                <span class="badge 
                                    @if($item->bidang == 'PTR') bg-primary
                                    @elseif($item->bidang == 'BM') bg-warning
                                    @elseif($item->bidang == 'CK') bg-success
                                    @else bg-info
                                    @endif">
                                    {{ $item->kode_kegiatan }}
                                </span>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $item->nama_kegiatan }}</div>
                                <small class="text-muted">
                                    {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') }} - 
                                    {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') }}
                                </small>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($item->bidang == 'PTR') bg-primary bg-opacity-10 text-primary
                                    @elseif($item->bidang == 'BM') bg-warning bg-opacity-10 text-warning
                                    @elseif($item->bidang == 'CK') bg-success bg-opacity-10 text-success
                                    @else bg-info bg-opacity-10 text-info
                                    @endif">
                                    {{ $item->bidang }}
                                </span>
                            </td>
                            <td>{{ $item->lokasi }}</td>
                            <td>
                                <div class="small">
                                    <i class="bi bi-person-circle"></i>
                                    {{ $item->penanggungJawab->nama ?? '-' }}
                                </div>
                            </td>
                            <td>
                                <span class="badge 
                                    @if($item->status == 'perencanaan') bg-secondary
                                    @elseif($item->status == 'pelaksanaan') bg-warning text-dark
                                    @elseif($item->status == 'selesai') bg-success
                                    @else bg-danger
                                    @endif">
                                    {{ ucfirst($item->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center gap-2" style="min-width: 120px;">
                                    <div class="progress flex-grow-1" style="height: 8px;">
                                        <div class="progress-bar
                                            @if($item->progress < 30) bg-danger
                                            @elseif($item->progress < 70) bg-warning
                                            @else bg-success
                                            @endif"
                                            role="progressbar"
                                            style="width: {{ $item->progress }}%"
                                            aria-valuenow="{{ $item->progress }}"
                                            aria-valuemin="0"
                                            aria-valuemax="100">
                                        </div>
                                    </div>
                                    <small class="text-muted">{{ $item->progress }}%</small>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    Rp {{ number_format($item->anggaran, 0, ',', '.') }}
                                </div>
                            </td>
                            <td>
                                <div class="d-flex gap-1 justify-content-center">
                                    <a href="{{ route('kegiatan.show', $item->id) }}" 
                                       class="btn btn-sm btn-info" 
                                       title="Lihat Detail">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="{{ route('kegiatan.edit', $item->id) }}" 
                                       class="btn btn-sm btn-warning" 
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <form action="{{ route('kegiatan.destroy', $item->id) }}" 
                                          method="POST" 
                                          class="d-inline delete-form">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                class="btn btn-sm btn-danger" 
                                                title="Batalkan"
                                                onclick="return confirm('Batalkan kegiatan ini?')">
                                            <i class="bi bi-x-circle"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-4 text-muted">
                                <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                Tidak ada data kegiatan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        
       @if($kegiatan->hasPages())
<div class="card-footer bg-white border-0 py-3">
    {{ $kegiatan->links('vendor.pagination.bootstrap-5') }}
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
