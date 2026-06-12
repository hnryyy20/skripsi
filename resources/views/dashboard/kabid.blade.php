@extends('layouts.app')

@section('title', 'Dashboard Kepala Bidang')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0">
                <i class="bi bi-diagram-3 me-2"></i>Dashboard Kepala Bidang {{ $bidang }}
            </h2>
            <p class="text-muted mb-0">Monitoring & evaluasi kegiatan {{ Auth::user()->nama_bidang_lengkap }}</p>
        </div>
    </div>

    <!-- Statistics Cards Row 1 -->
    <div class="row g-3 mb-4">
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
                            <h4 class="fw-bold mb-0">{{ $stats['kegiatan_aktif'] }}</h4>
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
                            <i class="bi bi-graph-up-arrow fs-3 text-info"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">{{ number_format($stats['avg_progress'], 1) }}%</h4>
                            <small class="text-muted">Rata-rata Progress</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Budget Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                            <i class="bi bi-wallet2 fs-3 text-primary"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">Rp {{ number_format($stats['total_anggaran'], 0, ',', '.') }}</h6>
                            <small class="text-muted">Total Anggaran</small>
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
                            <i class="bi bi-cash-coin fs-3 text-success"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">Rp {{ number_format($stats['total_realisasi'], 0, ',', '.') }}</h6>
                            <small class="text-muted">Realisasi Anggaran</small>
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
                            <i class="bi bi-piggy-bank fs-3 text-warning"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">Rp {{ number_format($stats['sisa_anggaran'], 0, ',', '.') }}</h6>
                            <small class="text-muted">Sisa Anggaran</small>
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
                            <i class="bi bi-percent fs-3 text-info"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="fw-bold mb-0">{{ number_format($stats['persen_penyerapan'], 1) }}%</h6>
                            <small class="text-muted">Penyerapan Anggaran</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ EVM BIDANG SUMMARY ════════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mb-4 border-start border-4 border-primary">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>
                    Analisis EVM — Bidang {{ $bidang }}
                </h5>
                <small class="text-muted">Kinerja biaya & jadwal seluruh kegiatan bidang ini</small>
            </div>
            <a href="{{ route('evm.dashboard') }}?bidang={{ $bidang }}" class="btn btn-sm btn-outline-primary">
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
                <small><i class="bi bi-info-circle me-1"></i>Tambahkan <code>$evmSummary</code> ke DashboardKabidController untuk menampilkan EVM.</small>
            </div>
            @endif
        </div>
    </div>
    {{-- ═══ END EVM CARD ════════════════════════════════════════════════ --}}

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <!-- Status Distribution Chart -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-pie-chart me-2"></i>Status Kegiatan
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Monthly Progress Chart -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-graph-up me-2"></i>Progress Kegiatan (6 Bulan Terakhir)
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="monthlyProgressChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Staff Performance and Critical Tasks -->
    <div class="row g-3 mb-4">
        <!-- Staff Performance -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-people me-2"></i>Kinerja Staff {{ $bidang }}
                    </h6>
                    <span class="badge bg-primary">{{ $stats['total_staff'] }} Staff</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Staff</th>
                                    <th class="text-center">Kegiatan</th>
                                    <th class="text-center">Selesai</th>
                                    <th class="text-center">Avg Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($staffPerformance as $staff)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <img src="{{ $staff->foto_url }}" 
                                                 alt="{{ $staff->nama }}" 
                                                 class="rounded-circle me-2" 
                                                 width="32" height="32">
                                            <div>
                                                <div class="fw-semibold">{{ $staff->nama }}</div>
                                                <small class="text-muted">{{ $staff->jabatan }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-light text-dark">{{ $staff->total_kegiatan }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-success">{{ $staff->kegiatan_selesai }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="progress me-2" style="width: 60px; height: 8px;">
                                                <div class="progress-bar bg-info" 
                                                     style="width: {{ $staff->avg_progress }}%">
                                                </div>
                                            </div>
                                            <small class="fw-semibold">{{ number_format($staff->avg_progress, 0) }}%</small>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Belum ada data staff
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Critical Tasks -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-exclamation-triangle me-2"></i>Kegiatan Perlu Perhatian
                    </h6>
                    <span class="badge bg-danger">{{ $criticalKegiatan->count() }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kegiatan</th>
                                    <th class="text-center">PJ</th>
                                    <th class="text-center">Progress</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($criticalKegiatan as $kegiatan)
                                <tr>
                                    <td>
                                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                                           class="text-decoration-none text-dark">
                                            <div class="fw-semibold">{{ Str::limit($kegiatan->nama_kegiatan, 40) }}</div>
                                            <small class="text-muted">{{ $kegiatan->kode_kegiatan }}</small>
                                        </a>
                                    </td>
                                    <td class="text-center">
                                        <small>{{ $kegiatan->penanggungJawab->nama ?? '-' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge bg-danger">{{ $kegiatan->progress }}%</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="bi bi-check-circle fs-3 d-block mb-2 text-success"></i>
                                        Tidak ada kegiatan yang perlu perhatian khusus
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

    <!-- Recent Activities -->
    <div class="row g-3 mb-4">
        <!-- Recent Kegiatan -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history me-2"></i>Kegiatan Terbaru
                    </h6>
                    <a href="{{ route('kegiatan.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentKegiatan as $kegiatan)
                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($kegiatan->nama_kegiatan, 50) }}</h6>
                                    <small class="text-muted">{{ $kegiatan->kode_kegiatan }}</small>
                                </div>
                                <div class="text-end ms-2">
                                    @if($kegiatan->status == 'selesai')
                                        <span class="badge bg-success">Selesai</span>
                                    @elseif($kegiatan->status == 'pelaksanaan')
                                        <span class="badge bg-warning">Pelaksanaan</span>
                                    @else
                                        <span class="badge bg-info">{{ ucfirst($kegiatan->status) }}</span>
                                    @endif
                                    <div class="small text-muted mt-1">{{ $kegiatan->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="list-group-item text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada kegiatan
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Laporan -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-file-text me-2"></i>Laporan Terbaru
                    </h6>
                    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentLaporan as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($laporan->kegiatan->nama_kegiatan, 40) }}</h6>
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $laporan->pelapor->nama }}
                                    </small>
                                </div>
                                <div class="text-end ms-2">
                                    <div class="badge bg-primary">{{ $laporan->progress_fisik }}%</div>
                                    <div class="small text-muted mt-1">{{ $laporan->created_at->diffForHumans() }}</div>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="list-group-item text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada laporan
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Kegiatan List -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-list-ul me-2"></i>Semua Kegiatan {{ $bidang }}
                    </h6>
                    <a href="{{ route('kegiatan.create') }}" class="btn btn-sm btn-primary">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Kegiatan
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kode</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Penanggung Jawab</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Progress</th>
                                    <th class="text-end">Anggaran</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($kegiatanList as $kegiatan)
                                <tr>
                                    <td><small class="font-monospace">{{ $kegiatan->kode_kegiatan }}</small></td>
                                    <td>
                                        <div class="fw-semibold">{{ Str::limit($kegiatan->nama_kegiatan, 40) }}</div>
                                        <small class="text-muted">{{ $kegiatan->lokasi }}</small>
                                    </td>
                                    <td><small>{{ $kegiatan->penanggungJawab->nama ?? '-' }}</small></td>
                                    <td class="text-center">
                                        @if($kegiatan->status == 'selesai')
                                            <span class="badge bg-success">Selesai</span>
                                        @elseif($kegiatan->status == 'pelaksanaan')
                                            <span class="badge bg-warning text-dark">Pelaksanaan</span>
                                        @elseif($kegiatan->status == 'perencanaan')
                                            <span class="badge bg-info">Perencanaan</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($kegiatan->status) }}</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex align-items-center justify-content-center">
                                            <div class="progress me-2" style="width: 60px; height: 8px;">
                                                <div class="progress-bar 
                                                    @if($kegiatan->progress >= 75) bg-success
                                                    @elseif($kegiatan->progress >= 50) bg-info
                                                    @elseif($kegiatan->progress >= 25) bg-warning
                                                    @else bg-danger
                                                    @endif" 
                                                    style="width: {{ $kegiatan->progress }}%">
                                                </div>
                                            </div>
                                            <small class="fw-semibold">{{ $kegiatan->progress }}%</small>
                                        </div>
                                    </td>
                                    <td class="text-end">
                                        <small>Rp {{ number_format($kegiatan->anggaran, 0, ',', '.') }}</small>
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                                           class="btn btn-sm btn-outline-primary">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Belum ada kegiatan di bidang ini
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($kegiatanList->hasPages())
                <div class="card-footer bg-white">
                    {{ $kegiatanList->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Status Distribution Chart
    const statusCtx = document.getElementById('statusChart');
    if (statusCtx) {
        const statusData = @json($statusDistribution);
        new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(statusData).map(key => key.charAt(0).toUpperCase() + key.slice(1)),
                datasets: [{
                    data: Object.values(statusData),
                    backgroundColor: [
                        'rgba(13, 110, 253, 0.8)',
                        'rgba(255, 193, 7, 0.8)',
                        'rgba(25, 135, 84, 0.8)',
                        'rgba(220, 53, 69, 0.8)'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Monthly Progress Chart
    const monthlyCtx = document.getElementById('monthlyProgressChart');
    if (monthlyCtx) {
        const monthlyData = @json($monthlyProgress);
        const months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        
        new Chart(monthlyCtx, {
            type: 'line',
            data: {
                labels: monthlyData.map(item => months[item.bulan - 1] + ' ' + item.tahun),
                datasets: [{
                    label: 'Rata-rata Progress',
                    data: monthlyData.map(item => item.avg_progress),
                    borderColor: 'rgba(13, 110, 253, 1)',
                    backgroundColor: 'rgba(13, 110, 253, 0.1)',
                    tension: 0.4,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        max: 100,
                        ticks: {
                            callback: function(value) {
                                return value + '%';
                            }
                        }
                    }
                },
                plugins: {
                    legend: {
                        display: false
                    }
                }
            }
        });
    }
});
</script>
@endpush
@endsection