@extends('layouts.app')

@section('title', 'Rekap Kegiatan')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-0">
                        <i class="bi bi-graph-up me-2"></i>Rekap Kegiatan
                    </h2>
                    <p class="text-muted mb-0">Laporan rekapitulasi kegiatan PUPRD Kota Tomohon</p>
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
            <form action="{{ route('laporan.rekap') }}" method="GET" class="row g-3">
                <div class="col-md-3">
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

                <div class="col-md-2">
                    <label class="form-label small text-muted">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">Semua Bulan</option>
                        @for($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                {{ DateTime::createFromFormat('!m', $i)->format('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>Filter
                        </button>
                        <a href="{{ route('laporan.rekap') }}" class="btn btn-outline-secondary">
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

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted mb-1 small">Total Anggaran</p>
                            <h5 class="fw-bold mb-0">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</h5>
                        </div>
                        <div class="bg-success bg-opacity-10 p-3 rounded">
                            <i class="bi bi-cash-stack fs-2 text-success"></i>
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
                            <i class="bi bi-wallet2 fs-2 text-warning"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-3 mb-4">
        <!-- Bar Chart: Kegiatan Per Bidang -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Kegiatan Per Bidang</h5>
                </div>
                <div class="card-body">
                    <canvas id="bidangChart" height="80"></canvas>
                </div>
            </div>
        </div>

        <!-- Pie Chart: Status Kegiatan -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Status Kegiatan</h5>
                </div>
                <div class="card-body d-flex align-items-center justify-content-center">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Line Chart: Monthly Progress -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Tren Progress Bulanan</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyChart" height="60"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top 10 Kegiatan -->
    <div class="row g-3 mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Top 10 Kegiatan (by Progress)</h5>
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
                                    <th>Penanggung Jawab</th>
                                    <th>Progress</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($topKegiatan as $index => $item)
                                <tr>
                                    <td class="px-4">{{ $index + 1 }}</td>
                                    <td><code>{{ $item->kode_kegiatan }}</code></td>
                                    <td>{{ Str::limit($item->nama_kegiatan, 50) }}</td>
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
                                    <td>{{ $item->penanggungJawab->nama }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2" style="min-width: 120px;">
                                            <div class="progress flex-grow-1" style="height: 8px;">
                                                <div class="progress-bar bg-success"
                                                    style="width: {{ $item->progress }}%"></div>
                                            </div>
                                            <small>{{ $item->progress }}%</small>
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
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">
                                        Tidak ada data kegiatan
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

    <!-- Detail Breakdown Per Bidang -->
    <div class="row g-3">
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
                            <div class="text-center">
                                <h3 class="fw-bold mb-0">{{ $item->total }}</h3>
                                <small class="text-muted">Total Kegiatan</small>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="text-center">
                                <h3 class="fw-bold mb-0">{{ number_format($item->avg_progress, 1) }}%</h3>
                                <small class="text-muted">Rata-rata Progress</small>
                            </div>
                        </div>
                        <div class="col-12">
                            <div class="text-center border-top pt-3">
                                <h6 class="fw-bold mb-0">Rp {{ number_format($item->total_anggaran, 0, ',', '.') }}</h6>
                                <small class="text-muted">Total Anggaran</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Data from Laravel
const bidangData = @json($bidangBreakdown);
const monthlyData = @json($monthlyProgress);

// Chart 1: Kegiatan Per Bidang (Bar Chart)
const bidangCtx = document.getElementById('bidangChart').getContext('2d');
new Chart(bidangCtx, {
    type: 'bar',
    data: {
        labels: bidangData.map(item => item.bidang + ' - ' + item.total + ' kegiatan'),
        datasets: [{
            label: 'Jumlah Kegiatan',
            data: bidangData.map(item => item.total),
            backgroundColor: [
                'rgba(54, 162, 235, 0.8)',  // PTR - Blue
                'rgba(255, 206, 86, 0.8)',  // BM - Yellow
                'rgba(75, 192, 192, 0.8)',  // CK - Green
                'rgba(153, 102, 255, 0.8)', // SDA - Purple
            ],
            borderColor: [
                'rgba(54, 162, 235, 1)',
                'rgba(255, 206, 86, 1)',
                'rgba(75, 192, 192, 1)',
                'rgba(153, 102, 255, 1)',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: false
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: {
                    stepSize: 1
                }
            }
        }
    }
});

// Chart 2: Status Kegiatan (Pie Chart)
const statusCtx = document.getElementById('statusChart').getContext('2d');
new Chart(statusCtx, {
    type: 'doughnut',
    data: {
        labels: ['Perencanaan', 'Pelaksanaan', 'Selesai', 'Dibatalkan'],
        datasets: [{
            data: [
                {{ $statusPerencanaan }},
                {{ $statusPelaksanaan }},
                {{ $statusSelesai }},
                {{ $statusDibatalkan }}
            ],
            backgroundColor: [
                'rgba(108, 117, 125, 0.8)', // Secondary
                'rgba(255, 193, 7, 0.8)',   // Warning
                'rgba(25, 135, 84, 0.8)',   // Success
                'rgba(220, 53, 69, 0.8)',   // Danger
            ],
            borderColor: [
                'rgba(108, 117, 125, 1)',
                'rgba(255, 193, 7, 1)',
                'rgba(25, 135, 84, 1)',
                'rgba(220, 53, 69, 1)',
            ],
            borderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            }
        }
    }
});

// Chart 3: Monthly Progress (Line Chart)
const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: monthlyData.map(item => monthNames[item.bulan - 1]),
        datasets: [
            {
                label: 'Jumlah Kegiatan',
                data: monthlyData.map(item => item.total),
                borderColor: 'rgba(54, 162, 235, 1)',
                backgroundColor: 'rgba(54, 162, 235, 0.1)',
                tension: 0.4,
                yAxisID: 'y'
            },
            {
                label: 'Rata-rata Progress (%)',
                data: monthlyData.map(item => item.avg_progress),
                borderColor: 'rgba(75, 192, 192, 1)',
                backgroundColor: 'rgba(75, 192, 192, 0.1)',
                tension: 0.4,
                yAxisID: 'y1'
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
            }
        },
        scales: {
            y: {
                type: 'linear',
                display: true,
                position: 'left',
                title: {
                    display: true,
                    text: 'Jumlah Kegiatan'
                }
            },
            y1: {
                type: 'linear',
                display: true,
                position: 'right',
                title: {
                    display: true,
                    text: 'Progress (%)'
                },
                grid: {
                    drawOnChartArea: false,
                },
                max: 100
            }
        }
    }
});



function exportPDF() {
    const params = new URLSearchParams(window.location.search);
    window.location.href = "{{ route('laporan.export.pdf') }}?" + params.toString();
}
</script>
@endsection
