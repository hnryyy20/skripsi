@extends('layouts.app')

@section('title', 'Dashboard Kepala Dinas')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0">
                <i class="bi bi-speedometer2 me-2"></i>Dashboard Kepala Dinas
            </h2>
            <p class="text-muted mb-0">Overview monitoring & evaluasi kegiatan PUPRD Kota Tomohon</p>
        </div>
    </div>

    <!-- Overall Statistics Cards -->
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
                            <h5 class="fw-bold mb-0">Rp {{ number_format($stats['total_anggaran'], 0, ',', '.') }}</h5>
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
                            <h5 class="fw-bold mb-0">Rp {{ number_format($stats['total_realisasi'], 0, ',', '.') }}</h5>
                            <small class="text-muted">Total Realisasi</small>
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
                            <h5 class="fw-bold mb-0">Rp {{ number_format($stats['sisa_anggaran'], 0, ',', '.') }}</h5>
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
                        <div>
                            <h4 class="fw-bold mb-0">{{ number_format($stats['persen_penyerapan'], 1) }}%</h4>
                            <small class="text-muted">Penyerapan Anggaran</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="card border-0 shadow-sm mb-4 border-start border-4 border-primary">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>
                    Ringkasan Earned Value Management (EVM) Portfolio
                </h5>
                <small class="text-muted">Analisis kinerja biaya & jadwal seluruh kegiatan aktif</small>
            </div>
            <a href="{{ route('evm.dashboard') }}" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-fullscreen me-1"></i>Detail EVM
            </a>
        </div>
        <div class="card-body">
            <div class="row g-3">

                {{-- Portfolio CPI --}}
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100"
                         style="background: rgba(var(--bs-{{ $evmSummary['portfolio_CPI'] >= 1 ? 'success' : 'danger' }}-rgb), 0.08)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">PORTFOLIO CPI</p>
                            <h3 class="fw-bold mb-0 {{ $evmSummary['portfolio_CPI'] >= 1 ? 'text-success' : 'text-danger' }}">
                                {{ $evmSummary['portfolio_CPI'] }}
                            </h3>
                            <small class="text-muted">Cost Performance</small>
                        </div>
                    </div>
                </div>

                {{-- Portfolio SPI --}}
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100"
                         style="background: rgba(var(--bs-{{ $evmSummary['portfolio_SPI'] >= 1 ? 'success' : 'warning' }}-rgb), 0.08)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">PORTFOLIO SPI</p>
                            <h3 class="fw-bold mb-0 {{ $evmSummary['portfolio_SPI'] >= 1 ? 'text-success' : 'text-warning' }}">
                                {{ $evmSummary['portfolio_SPI'] }}
                            </h3>
                            <small class="text-muted">Schedule Performance</small>
                        </div>
                    </div>
                </div>

                {{-- On Track --}}
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100" style="background:rgba(var(--bs-success-rgb),0.06)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">ON TRACK</p>
                            <h3 class="fw-bold text-success mb-0">{{ $evmSummary['count_on_track'] }}</h3>
                            <small class="text-muted">kegiatan</small>
                        </div>
                    </div>
                </div>

                {{-- Over Budget --}}
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100" style="background:rgba(var(--bs-danger-rgb),0.06)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">OVER BUDGET</p>
                            <h3 class="fw-bold text-danger mb-0">{{ $evmSummary['count_over_budget'] }}</h3>
                            <small class="text-muted">kegiatan</small>
                        </div>
                    </div>
                </div>

                {{-- Behind Schedule --}}
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100" style="background:rgba(var(--bs-warning-rgb),0.06)">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">BEHIND SCHEDULE</p>
                            <h3 class="fw-bold text-warning mb-0">{{ $evmSummary['count_behind_sched'] }}</h3>
                            <small class="text-muted">kegiatan</small>
                        </div>
                    </div>
                </div>

                {{-- EAC vs BAC --}}
                <div class="col-xl-2 col-md-4 col-6">
                    <div class="card border-0 text-center h-100 bg-light">
                        <div class="card-body py-3">
                            <p class="text-muted mb-1" style="font-size:11px;font-weight:600;letter-spacing:.5px">EST. TOTAL BIAYA</p>
                            <h6 class="fw-bold mb-0 {{ $evmSummary['portfolio_EAC'] > $evmSummary['total_BAC'] ? 'text-danger' : 'text-success' }}">
                                Rp {{ number_format($evmSummary['portfolio_EAC']/1000000, 0) }}jt
                            </h6>
                            <small class="text-muted">BAC: Rp {{ number_format($evmSummary['total_BAC']/1000000, 0) }}jt</small>
                        </div>
                    </div>
                </div>

            </div>

            {{-- Mini interpretasi bar --}}
            <div class="mt-3 pt-3 border-top">
                <div class="row g-2 align-items-center">
                    <div class="col-auto">
                        <small class="text-muted fw-semibold">Interpretasi:</small>
                    </div>
                    <div class="col-auto">
                        <span class="badge bg-{{ $evmSummary['portfolio_CPI'] >= 1 ? 'success' : ($evmSummary['portfolio_CPI'] >= 0.9 ? 'warning' : 'danger') }}">
                            CPI {{ $evmSummary['portfolio_CPI'] >= 1 ? '✓ Under Budget' : ($evmSummary['portfolio_CPI'] >= 0.9 ? '⚠ Slight Over' : '✗ Over Budget') }}
                        </span>
                    </div>
                    <div class="col-auto">
                        <span class="badge bg-{{ $evmSummary['portfolio_SPI'] >= 1 ? 'success' : ($evmSummary['portfolio_SPI'] >= 0.9 ? 'warning' : 'danger') }}">
                            SPI {{ $evmSummary['portfolio_SPI'] >= 1 ? '✓ On Schedule' : ($evmSummary['portfolio_SPI'] >= 0.9 ? '⚠ Slight Delay' : '✗ Behind Schedule') }}
                        </span>
                    </div>
                    <div class="col-auto ms-auto">
                        <small class="text-muted">
                            Total kegiatan dievaluasi: <strong>{{ $evmSummary['count_total'] }}</strong>
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
    {{-- ═══ END EVM CARD ════════════════════════════════════════════════ --}}

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <!-- Bar Chart: Kegiatan per Bidang -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Kegiatan per Bidang</h6>
                </div>
                <div class="card-body">
                    <canvas id="bidangChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Doughnut Chart: Status Distribution -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Status Kegiatan</h6>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Line Chart: Monthly Progress -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Tren Progress (6 Bulan)</h6>
                </div>
                <div class="card-body">
                    <canvas id="progressChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance per Bidang -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Performance per Bidang</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3">Bidang</th>
                                    <th>Total Kegiatan</th>
                                    <th>Selesai</th>
                                    <th>Aktif</th>
                                    <th>Avg Progress</th>
                                    <th>Anggaran</th>
                                    <th>Realisasi</th>
                                    <th>Penyerapan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bidangStats as $bidang)
                                <tr>
                                    <td class="px-4">
                                        <span class="badge
                                            @if($bidang->bidang == 'PTR') bg-primary
                                            @elseif($bidang->bidang == 'BM') bg-warning
                                            @elseif($bidang->bidang == 'CK') bg-success
                                            @else bg-info
                                            @endif">
                                            {{ $bidang->bidang }}
                                        </span>
                                    </td>
                                    <td><strong>{{ $bidang->total_kegiatan }}</strong></td>
                                    <td><span class="text-success">{{ $bidang->selesai }}</span></td>
                                    <td><span class="text-warning">{{ $bidang->aktif }}</span></td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 8px; width: 80px;">
                                                <div class="progress-bar bg-primary"
                                                     style="width: {{ $bidang->avg_progress }}%"></div>
                                            </div>
                                            <small>{{ number_format($bidang->avg_progress, 1) }}%</small>
                                        </div>
                                    </td>
                                    <td>Rp {{ number_format($bidang->total_anggaran, 0, ',', '.') }}</td>
                                    <td class="text-success">Rp {{ number_format($bidang->total_realisasi, 0, ',', '.') }}</td>
                                    <td>
                                        <span class="badge
                                            @if($bidang->persen_penyerapan >= 75) bg-success
                                            @elseif($bidang->persen_penyerapan >= 50) bg-warning
                                            @else bg-danger
                                            @endif">
                                            {{ number_format($bidang->persen_penyerapan, 1) }}%
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Performers & Critical Alerts -->
    <div class="row g-3 mb-4">
        <!-- Top 10 by Progress -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-trophy text-warning me-2"></i>Top 10 Progress
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($topProgress as $index => $kegiatan)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <div class="d-flex align-items-center mb-1">
                                        <span class="badge bg-secondary me-2">#{{ $index + 1 }}</span>
                                        <h6 class="mb-0">{{ Str::limit($kegiatan->nama_kegiatan, 40) }}</h6>
                                    </div>
                                    <small class="text-muted">
                                        <span class="badge bg-{{ $kegiatan->bidang == 'PTR' ? 'primary' : ($kegiatan->bidang == 'BM' ? 'warning' : ($kegiatan->bidang == 'CK' ? 'success' : 'info')) }}">
                                            {{ $kegiatan->bidang }}
                                        </span>
                                        {{ $kegiatan->penanggungJawab->nama }}
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <span class="badge bg-success fs-6">{{ $kegiatan->progress }}%</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Critical Kegiatan -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm border-danger">
                <div class="card-header bg-danger bg-opacity-10 border-0 py-3">
                    <h6 class="mb-0 fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Alert: Kegiatan Perlu Perhatian
                    </h6>
                </div>
                <div class="card-body p-0">
                    @if($criticalKegiatan->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($criticalKegiatan as $kegiatan)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($kegiatan->nama_kegiatan, 40) }}</h6>
                                    <small class="text-muted">
                                        <span class="badge bg-{{ $kegiatan->bidang == 'PTR' ? 'primary' : ($kegiatan->bidang == 'BM' ? 'warning' : ($kegiatan->bidang == 'CK' ? 'success' : 'info')) }}">
                                            {{ $kegiatan->bidang }}
                                        </span>
                                        {{ $kegiatan->penanggungJawab->nama }}
                                    </small>
                                </div>
                                <div class="ms-3">
                                    <span class="badge bg-danger">{{ $kegiatan->progress }}%</span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    @else
                    <div class="p-4 text-center text-muted">
                        <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                        Semua kegiatan berjalan lancar!
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row g-3">
        <!-- Recent Kegiatan -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Kegiatan Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($recentKegiatan as $kegiatan)
                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($kegiatan->nama_kegiatan, 45) }}</h6>
                                    <small class="text-muted">
                                        <span class="badge bg-{{ $kegiatan->bidang == 'PTR' ? 'primary' : ($kegiatan->bidang == 'BM' ? 'warning' : ($kegiatan->bidang == 'CK' ? 'success' : 'info')) }}">
                                            {{ $kegiatan->bidang }}
                                        </span>
                                        {{ $kegiatan->penanggungJawab->nama }}
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="bi bi-clock me-1"></i>{{ $kegiatan->created_at->diffForHumans() }}
                                    </small>
                                </div>
                                <span class="badge bg-primary">{{ $kegiatan->progress }}%</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Laporan -->
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Laporan Terbaru</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($recentLaporan as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" class="list-group-item list-group-item-action">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ Str::limit($laporan->kegiatan->nama_kegiatan, 45) }}</h6>
                                    <small class="text-muted">
                                        Progress: <strong>{{ $laporan->progress_fisik }}%</strong>
                                        <span class="ms-2">Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}</span>
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="bi bi-person me-1"></i>{{ $laporan->pelapor->nama }}
                                        <i class="bi bi-clock ms-2 me-1"></i>{{ $laporan->created_at->diffForHumans() }}
                                    </small>
                                </div>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
const bidangStats        = @json($bidangStats);
const statusDistribution = @json($statusDistribution);
const monthlyProgress    = @json($monthlyProgress);

// Chart 1: Kegiatan per Bidang (Bar)
new Chart(document.getElementById('bidangChart').getContext('2d'), {
    type: 'bar',
    data: {
        labels: bidangStats.map(b => b.bidang),
        datasets: [{
            label: 'Total Kegiatan',
            data: bidangStats.map(b => b.total_kegiatan),
            backgroundColor: [
                'rgba(13, 110, 253, 0.7)',
                'rgba(255, 193, 7, 0.7)',
                'rgba(25, 135, 84, 0.7)',
                'rgba(13, 202, 240, 0.7)',
            ],
            borderColor: [
                'rgba(13, 110, 253, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(25, 135, 84, 1)',
                'rgba(13, 202, 240, 1)',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } }
    }
});

// Chart 2: Status Distribution (Doughnut)
new Chart(document.getElementById('statusChart').getContext('2d'), {
    type: 'doughnut',
    data: {
        labels: ['Perencanaan', 'Pelaksanaan', 'Selesai', 'Dibatalkan'],
        datasets: [{
            data: [
                statusDistribution.perencanaan || 0,
                statusDistribution.pelaksanaan || 0,
                statusDistribution.selesai     || 0,
                statusDistribution.dibatalkan  || 0
            ],
            backgroundColor: [
                'rgba(108, 117, 125, 0.7)',
                'rgba(255, 193, 7, 0.7)',
                'rgba(25, 135, 84, 0.7)',
                'rgba(220, 53, 69, 0.7)',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { position: 'bottom' } }
    }
});

// Chart 3: Monthly Progress Trend (Line)
const monthNames = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
new Chart(document.getElementById('progressChart').getContext('2d'), {
    type: 'line',
    data: {
        labels: monthlyProgress.map(m => monthNames[m.bulan - 1]),
        datasets: [{
            label: 'Avg Progress (%)',
            data: monthlyProgress.map(m => m.avg_progress),
            borderColor: 'rgba(13, 110, 253, 1)',
            backgroundColor: 'rgba(13, 110, 253, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                max: 100,
                ticks: { callback: v => v + '%' }
            }
        }
    }
});
</script>
@endsection