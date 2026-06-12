@extends('layouts.app')

@section('title', 'Laporan Anggaran')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">
                        <i class="bi bi-cash-stack me-2"></i>Laporan Anggaran
                    </h2>
                    <p class="text-muted mb-0">Laporan realisasi anggaran kegiatan PUPRD Kota Tomohon</p>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-danger" onclick="exportPDF()">
                        <i class="bi bi-file-earmark-pdf me-2"></i>Export PDF
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter -->
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('laporan.anggaran') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small text-muted">Bidang</label>
                    <select name="bidang" class="form-select">
                        <option value="">Semua Bidang</option>
                        <option value="PTR" {{ request('bidang') == 'PTR' ? 'selected' : '' }}>PTR</option>
                        <option value="BM" {{ request('bidang') == 'BM' ? 'selected' : '' }}>Bina Marga</option>
                        <option value="CK" {{ request('bidang') == 'CK' ? 'selected' : '' }}>Cipta Karya</option>
                        <option value="SDA" {{ request('bidang') == 'SDA' ? 'selected' : '' }}>SDA</option>
                    </select>
                </div>

                <div class="col-md-4">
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

                <div class="col-md-4">
                    <label class="form-label small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('laporan.anggaran') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Anggaran</p>
                            <h5 class="fw-bold mb-0">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h5>
                        </div>
                        <div class="bg-primary bg-opacity-10 p-3 rounded">
                            <i class="bi bi-wallet2 fs-2 text-primary"></i>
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
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cash-coin fs-2 text-success"></i>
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
                            <p class="text-muted mb-1 small">Sisa Anggaran</p>
                            <h5 class="fw-bold mb-0">Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}</h5>
                        </div>
                        <div class="bg-warning bg-opacity-10 p-3 rounded">
                            <i class="bi bi-piggy-bank fs-2 text-warning"></i>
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
                            <p class="text-muted mb-1 small">Penyerapan</p>
                            <h3 class="fw-bold mb-0">{{ number_format($persenPenyerapan, 1) }}%</h3>
                        </div>
                        <div class="bg-info bg-opacity-10 p-3 rounded">
                            <i class="bi bi-graph-up-arrow fs-2 text-info"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <!-- Bar Chart: Anggaran vs Realisasi Per Bidang -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Anggaran vs Realisasi Per Bidang</h5>
                </div>
                <div class="card-body">
                    <canvas id="bidangChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Pie Chart: Distribusi Sisa Anggaran -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Distribusi Anggaran</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="sisaChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Line Chart: Monthly Budget vs Realization -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Tren Anggaran & Realisasi Bulanan</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="60"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Breakdown Per Bidang -->
    <div class="row g-3 mb-4">
        @foreach($bidangBreakdown as $item)
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header 
                    @if($item->bidang == 'PTR') bg-primary
                    @elseif($item->bidang == 'BM') bg-warning
                    @elseif($item->bidang == 'CK') bg-success
                    @else bg-info
                    @endif text-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">
                        {{ $item->bidang }} - 
                        {{ $item->bidang == 'PTR' ? 'Penataan Ruang' :
                           ($item->bidang == 'BM' ? 'Bina Marga' :
                           ($item->bidang == 'CK' ? 'Cipta Karya' : 'Sumber Daya Air')) }}
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-6">
                            <small class="text-muted">Total Kegiatan</small>
                            <h6 class="fw-bold mb-0">{{ $item->total_kegiatan }} kegiatan</h6>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Penyerapan</small>
                            <h6 class="fw-bold mb-0">{{ number_format($item->persen_penyerapan, 1) }}%</h6>
                        </div>
                        <div class="col-12">
                            <div class="mb-2">
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Anggaran:</small>
                                    <small class="fw-semibold">Rp {{ number_format($item->total_anggaran, 0, ',', '.') }}</small>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Realisasi:</small>
                                    <small class="fw-semibold text-success">Rp {{ number_format($item->total_realisasi, 0, ',', '.') }}</small>
                                </div>
                                <div class="d-flex justify-content-between">
                                    <small class="text-muted">Sisa:</small>
                                    <small class="fw-semibold text-warning">Rp {{ number_format($item->sisa_anggaran, 0, ',', '.') }}</small>
                                </div>
                            </div>
                            <div class="progress" style="height: 10px;">
                                <div class="progress-bar bg-success" 
                                     style="width: {{ $item->persen_penyerapan }}%"
                                     title="Realisasi: {{ number_format($item->persen_penyerapan, 1) }}%">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Top 10 Kegiatan by Realisasi -->
    <div class="row g-3">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Top 10 Kegiatan (by Realisasi Anggaran)</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="px-4 py-3">#</th>
                                    <th>Kode</th>
                                    <th>Nama Kegiatan</th>
                                    <th>Bidang</th>
                                    <th>Anggaran</th>
                                    <th>Realisasi</th>
                                    <th>Sisa</th>
                                    <th>Penyerapan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topRealisasi as $index => $item)
                                <tr>
                                    <td class="px-4">{{ $index + 1 }}</td>
                                    <td><code>{{ $item->kode_kegiatan }}</code></td>
                                    <td>{{ Str::limit($item->nama_kegiatan, 40) }}</td>
                                    <td>
                                        <span class="badge 
                                            @if($item->bidang == 'PTR') bg-primary
                                            @elseif($item->bidang == 'BM') bg-warning
                                            @elseif($item->bidang == 'CK') bg-success
                                            @else bg-info
                                            @endif">
                                            {{ $item->bidang }}
                                        </span>
                                    </td>
                                    <td>Rp {{ number_format($item->anggaran, 0, ',', '.') }}</td>
                                    <td class="text-success fw-semibold">
                                        Rp {{ number_format($item->total_realisasi, 0, ',', '.') }}
                                    </td>
                                    <td class="text-warning">
                                        Rp {{ number_format($item->anggaran - $item->total_realisasi, 0, ',', '.') }}
                                    </td>
                                    <td>
                                        @php
                                            $persen = $item->anggaran > 0 ? ($item->total_realisasi / $item->anggaran) * 100 : 0;
                                        @endphp
                                        <div class="d-flex align-items-center gap-2" style="min-width: 100px;">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-success"
                                                    style="width: {{ $persen }}%"></div>
                                            </div>
                                            <small>{{ number_format($persen, 1) }}%</small>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="8" class="text-center py-4 text-muted">
                                        Tidak ada data realisasi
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

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Data from Laravel
const bidangData = @json($bidangBreakdown);
const monthlyData = @json($monthlyData);

// Chart 1: Anggaran vs Realisasi Per Bidang (Grouped Bar Chart)
const bidangCtx = document.getElementById('bidangChart').getContext('2d');
new Chart(bidangCtx, {
    type: 'bar',
    data: {
        labels: bidangData.map(item => item.bidang),
        datasets: [
            {
                label: 'Anggaran',
                data: bidangData.map(item => item.total_anggaran),
                backgroundColor: 'rgba(13, 110, 253, 0.7)',
                borderColor: 'rgba(13, 110, 253, 1)',
                borderWidth: 2
            },
            {
                label: 'Realisasi',
                data: bidangData.map(item => item.total_realisasi),
                backgroundColor: 'rgba(25, 135, 84, 0.7)',
                borderColor: 'rgba(25, 135, 84, 1)',
                borderWidth: 2
            },
            {
                label: 'Sisa',
                data: bidangData.map(item => item.sisa_anggaran),
                backgroundColor: 'rgba(255, 193, 7, 0.7)',
                borderColor: 'rgba(255, 193, 7, 1)',
                borderWidth: 2
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(0) + 'M';
                    }
                }
            }
        }
    }
});

// Chart 2: Distribusi Anggaran (Pie Chart)
const sisaCtx = document.getElementById('sisaChart').getContext('2d');
new Chart(sisaCtx, {
    type: 'doughnut',
    data: {
        labels: ['Realisasi', 'Sisa Anggaran'],
        datasets: [{
            data: [{{ $totalRealisasi }}, {{ $sisaAnggaran }}],
            backgroundColor: [
                'rgba(25, 135, 84, 0.8)',  // Green - Realisasi
                'rgba(255, 193, 7, 0.8)',  // Yellow - Sisa
            ],
            borderColor: [
                'rgba(25, 135, 84, 1)',
                'rgba(255, 193, 7, 1)',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += 'Rp ' + context.parsed.toLocaleString('id-ID');
                        label += ' (' + ((context.parsed / {{ $totalAnggaran }}) * 100).toFixed(1) + '%)';
                        return label;
                    }
                }
            }
        }
    }
});

// Chart 3: Monthly Anggaran vs Realisasi (Line Chart)
const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: monthlyData.map(item => monthNames[item.bulan - 1]),
        datasets: [
            {
                label: 'Anggaran',
                data: monthlyData.map(item => item.total_anggaran),
                borderColor: 'rgba(13, 110, 253, 1)',
                backgroundColor: 'rgba(13, 110, 253, 0.1)',
                tension: 0.4,
                fill: true
            },
            {
                label: 'Realisasi',
                data: monthlyData.map(item => item.total_realisasi),
                borderColor: 'rgba(25, 135, 84, 1)',
                backgroundColor: 'rgba(25, 135, 84, 0.1)',
                tension: 0.4,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        interaction: {
            mode: 'index',
            intersect: false,
        },
        plugins: {
            legend: {
                position: 'top',
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        let label = context.dataset.label || '';
                        if (label) {
                            label += ': ';
                        }
                        label += 'Rp ' + context.parsed.y.toLocaleString('id-ID');
                        return label;
                    }
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    callback: function(value) {
                        return 'Rp ' + (value / 1000000).toFixed(0) + 'M';
                    }
                }
            }
        }
    }
});

function exportPDF() {
    const params = new URLSearchParams(window.location.search);
    window.location.href = "{{ route('laporan.anggaran.export.pdf') }}?" + params.toString();
}
</script>
@endsection
