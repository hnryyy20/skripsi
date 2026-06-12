@extends('layouts.app')

@section('title', 'Dashboard Admin - Monev PUPRD Tomohon')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">Dashboard Monitoring & Evaluasi</h2>
                    <p class="text-muted mb-0">Dinas PUPRD Kota Tomohon</p>
                </div>
                <div>
                    <span class="badge bg-success fs-6">{{ now()->isoFormat('dddd, D MMMM Y') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-3 mb-4">
        <!-- Total Kegiatan -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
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

        <!-- Kegiatan Aktif -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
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

        <!-- Kegiatan Selesai -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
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

        <!-- Total Pengguna -->
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Pengguna</p>
                            <h3 class="fw-bold mb-0">{{ $totalPengguna }}</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-people fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ EVM PORTFOLIO SUMMARY (ADMIN) ════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4 border-start border-4 border-primary">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>
                    Ringkasan EVM Portfolio
                </h5>
                <small class="text-muted">Analisis Earned Value Management seluruh kegiatan aktif</small>
            </div>
            <a href="{{ route('evm.dashboard') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-fullscreen me-1"></i>Detail EVM
            </a>
        </div>
        <div class="card-body">
            @if(isset($evmSummary))
            <div class="row g-3">
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100"
                         style="background:rgba(var(--bs-{{ $evmSummary['portfolio_CPI'] >= 1 ? 'success':'danger' }}-rgb),0.08)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">PORTFOLIO CPI</p>
                            <h3 class="fw-bold mb-0 {{ $evmSummary['portfolio_CPI'] >= 1 ? 'text-success':'text-danger' }}">
                                {{ $evmSummary['portfolio_CPI'] }}
                            </h3>
                            <small class="text-muted">Cost Performance</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100"
                         style="background:rgba(var(--bs-{{ $evmSummary['portfolio_SPI'] >= 1 ? 'success':'warning' }}-rgb),0.08)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">PORTFOLIO SPI</p>
                            <h3 class="fw-bold mb-0 {{ $evmSummary['portfolio_SPI'] >= 1 ? 'text-success':'text-warning' }}">
                                {{ $evmSummary['portfolio_SPI'] }}
                            </h3>
                            <small class="text-muted">Schedule Performance</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100" style="background:rgba(var(--bs-success-rgb),0.06)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">ON TRACK</p>
                            <h3 class="fw-bold text-success mb-0">{{ $evmSummary['count_on_track'] }}</h3>
                            <small class="text-muted">kegiatan</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100" style="background:rgba(var(--bs-danger-rgb),0.06)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">OVER BUDGET</p>
                            <h3 class="fw-bold text-danger mb-0">{{ $evmSummary['count_over_budget'] }}</h3>
                            <small class="text-muted">kegiatan</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100" style="background:rgba(var(--bs-warning-rgb),0.06)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">BEHIND SCHED.</p>
                            <h3 class="fw-bold text-warning mb-0">{{ $evmSummary['count_behind_sched'] }}</h3>
                            <small class="text-muted">kegiatan</small>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100 bg-light">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">EST. TOTAL BIAYA</p>
                            <h6 class="fw-bold mb-0 {{ $evmSummary['portfolio_EAC'] > $evmSummary['total_BAC'] ? 'text-danger':'text-success' }}">
                                Rp {{ number_format($evmSummary['portfolio_EAC']/1000000, 0) }}jt
                            </h6>
                            <small class="text-muted">BAC: Rp {{ number_format($evmSummary['total_BAC']/1000000, 0) }}jt</small>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-3 pt-3 border-top d-flex gap-2 align-items-center flex-wrap">
                <small class="text-muted fw-semibold">Interpretasi:</small>
                <span class="badge bg-{{ $evmSummary['portfolio_CPI'] >= 1 ? 'success':($evmSummary['portfolio_CPI'] >= 0.9 ? 'warning':'danger') }}">
                    CPI {{ $evmSummary['portfolio_CPI'] >= 1 ? '✓ Under Budget':($evmSummary['portfolio_CPI'] >= 0.9 ? '⚠ Slight Over':'✗ Over Budget') }}
                </span>
                <span class="badge bg-{{ $evmSummary['portfolio_SPI'] >= 1 ? 'success':($evmSummary['portfolio_SPI'] >= 0.9 ? 'warning':'danger') }}">
                    SPI {{ $evmSummary['portfolio_SPI'] >= 1 ? '✓ On Schedule':($evmSummary['portfolio_SPI'] >= 0.9 ? '⚠ Slight Delay':'✗ Behind Schedule') }}
                </span>
                <span class="ms-auto text-muted small">Total: <strong>{{ $evmSummary['count_total'] }}</strong> kegiatan dievaluasi</span>
            </div>
            @else
            <div class="text-center text-muted py-2">
                <small><i class="bi bi-info-circle me-1"></i>Tambahkan <code>$evmSummary</code> ke AdminDashboardController untuk menampilkan EVM.</small>
            </div>
            @endif
        </div>
    </div>
    {{-- ═══ END EVM CARD ════════════════════════════════════════════════ --}}

    <div class="row g-3 mb-4">
        <!-- Grafik Kegiatan Per Bidang -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Kegiatan Per Bidang</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($kegiatanPerBidang as $item)
                        <div class="col-md-6">
                            <div class="d-flex align-items-center mb-2">
                                <div class="flex-shrink-0">
                                    @if($item->bidang == 'PTR')
                                        <div class="bg-primary bg-opacity-10 p-2 rounded">
                                            <i class="bi bi-geo-alt text-primary"></i>
                                        </div>
                                    @elseif($item->bidang == 'BM')
                                        <div class="bg-warning bg-opacity-10 p-2 rounded">
                                            <i class="bi bi-tools text-warning"></i>
                                        </div>
                                    @elseif($item->bidang == 'CK')
                                        <div class="bg-success bg-opacity-10 p-2 rounded">
                                            <i class="bi bi-buildings text-success"></i>
                                        </div>
                                    @else
                                        <div class="bg-info bg-opacity-10 p-2 rounded">
                                            <i class="bi bi-droplet text-info"></i>
                                        </div>
                                    @endif
                                </div>
                                <div class="flex-grow-1 ms-3">
                                    <p class="mb-0 small text-muted">
                                        {{ $item->bidang == 'PTR' ? 'Tata Ruang' :
                                           ($item->bidang == 'BM' ? 'Bina Marga' :
                                           ($item->bidang == 'CK' ? 'Cipta Karya' : 'Sumber Daya Air')) }}
                                    </p>
                                    <h5 class="mb-0 fw-bold">{{ $item->total }} Kegiatan</h5>
                                </div>
                            </div>
                            <div class="progress" style="height: 8px;">
                                <div class="progress-bar
                                    @if($item->bidang == 'PTR') bg-primary
                                    @elseif($item->bidang == 'BM') bg-warning
                                    @elseif($item->bidang == 'CK') bg-success
                                    @else bg-info
                                    @endif"
                                    role="progressbar"
                                    style="width: {{ ($item->total / $totalKegiatan) * 100 }}%"
                                    aria-valuenow="{{ $item->total }}"
                                    aria-valuemin="0"
                                    aria-valuemax="{{ $totalKegiatan }}">
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Status Kegiatan -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Status Kegiatan</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Perencanaan</span>
                            <span class="badge bg-secondary">{{ $statusPerencanaan }}</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-secondary" style="width: {{ $totalKegiatan > 0 ? ($statusPerencanaan/$totalKegiatan)*100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Pelaksanaan</span>
                            <span class="badge bg-warning">{{ $statusPelaksanaan }}</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-warning" style="width: {{ $totalKegiatan > 0 ? ($statusPelaksanaan/$totalKegiatan)*100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Selesai</span>
                            <span class="badge bg-success">{{ $statusSelesai }}</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-success" style="width: {{ $totalKegiatan > 0 ? ($statusSelesai/$totalKegiatan)*100 : 0 }}%"></div>
                        </div>
                    </div>

                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="text-muted small">Dibatalkan</span>
                            <span class="badge bg-danger">{{ $statusDibatalkan }}</span>
                        </div>
                        <div class="progress" style="height: 6px;">
                            <div class="progress-bar bg-danger" style="width: {{ $totalKegiatan > 0 ? ($statusDibatalkan/$totalKegiatan)*100 : 0 }}%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Anggaran & Kegiatan Terbaru -->
    <div class="row g-3 mb-4">
        <!-- Anggaran -->
        <div class="col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Anggaran</h5>
                </div>
                <div class="card-body">
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Total Anggaran</p>
                        <h4 class="fw-bold text-primary mb-0">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h4>
                    </div>
                    <div class="mb-4">
                        <p class="text-muted small mb-1">Total Realisasi</p>
                        <h4 class="fw-bold text-success mb-0">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</h4>
                    </div>
                    <div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="small">Progress Realisasi</span>
                            <span class="small fw-bold">{{ $totalAnggaran > 0 ? number_format(($totalRealisasi/$totalAnggaran)*100, 1) : 0 }}%</span>
                        </div>
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success"
                                 style="width: {{ $totalAnggaran > 0 ? ($totalRealisasi/$totalAnggaran)*100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kegiatan Terbaru -->
        <div class="col-xl-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Kegiatan Terbaru</h5>
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Bidang</th>
                                    <th>Status</th>
                                    <th>Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kegiatanTerbaru as $kegiatan)
                                <tr>
                                    <td><code>{{ $kegiatan->kode_kegiatan }}</code></td>
                                    <td>
                                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="text-decoration-none">
                                            <div class="fw-semibold text-dark">{{ Str::limit($kegiatan->nama_kegiatan, 40) }}</div>
                                        </a>
                                        <small class="text-muted">{{ $kegiatan->penanggungJawab->nama }}</small>
                                    </td>
                                    <td>
                                        <span class="badge
                                            @if($kegiatan->bidang == 'PTR') bg-primary
                                            @elseif($kegiatan->bidang == 'BM') bg-warning
                                            @elseif($kegiatan->bidang == 'CK') bg-success
                                            @else bg-info
                                            @endif">
                                            {{ $kegiatan->bidang }}
                                        </span>
                                    </td>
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
                                            <div class="progress flex-grow-1 me-2" style="height: 6px;">
                                                <div class="progress-bar bg-primary"
                                                     style="width: {{ $kegiatan->progress }}%"></div>
                                            </div>
                                            <small class="text-muted">{{ $kegiatan->progress }}%</small>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada kegiatan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Terbaru -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0 fw-bold">Laporan Progress Terbaru</h5>
                    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kegiatan</th>
                                    <th>Progress Fisik</th>
                                    <th>Realisasi</th>
                                    <th>Pelapor</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($laporanTerbaru as $laporan)
                                <tr>
                                    <td>{{ $laporan->tanggal_laporan->format('d/m/Y') }}</td>
                                    <td>
                                        <a href="{{ route('kegiatan.show', $laporan->kegiatan->id) }}" class="text-decoration-none">
                                            <div class="fw-semibold text-dark">{{ Str::limit($laporan->kegiatan->nama_kegiatan, 50) }}</div>
                                        </a>
                                        <small class="text-muted">{{ $laporan->kegiatan->kode_kegiatan }}</small>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 6px; width: 80px;">
                                                <div class="progress-bar bg-success"
                                                     style="width: {{ $laporan->progress_fisik }}%"></div>
                                            </div>
                                            <small>{{ $laporan->progress_fisik }}%</small>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}</td>
                                    <td>{{ $laporan->pelapor->nama }}</td>
                                    <td>
                                        <a href="{{ route('laporan.show', $laporan->id) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                                        Belum ada laporan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
@endpush