@extends('layouts.app')

@section('title', 'Dashboard Staff')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="fw-bold mb-0">
                <i class="bi bi-person-workspace me-2"></i>Dashboard Saya
            </h2>
            <p class="text-muted mb-0">Selamat datang, {{ Auth::user()->nama }}! Pantau kegiatan dan progress Anda di sini.</p>
        </div>
    </div>

    <!-- Personal Statistics Cards -->
    <div class="row g-3 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded me-3">
                            <i class="bi bi-clipboard-check fs-3 text-primary"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">{{ $stats['total_kegiatan'] }}</h4>
                            <small class="text-muted">Kegiatan Saya</small>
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
                            <small class="text-muted">Telah Selesai</small>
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
                            <i class="bi bi-hourglass-split fs-3 text-warning"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">{{ $stats['kegiatan_aktif'] }}</h4>
                            <small class="text-muted">Sedang Berjalan</small>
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
                            <i class="bi bi-file-earmark-text fs-3 text-info"></i>
                        </div>
                        <div>
                            <h4 class="fw-bold mb-0">{{ $stats['total_laporan'] }}</h4>
                            <small class="text-muted">Laporan Dibuat</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Performance Cards -->
    <div class="row g-3 mb-4">
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-speedometer2 fs-1 text-primary"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ number_format($stats['avg_progress'], 1) }}%</h3>
                    <p class="text-muted mb-2">Rata-rata Progress Saya</p>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary" style="width: {{ $stats['avg_progress'] }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-trophy fs-1 text-warning"></i>
                    </div>
                    <h3 class="fw-bold mb-1">
                        @if($stats['performance_vs_team'] > 0)
                            +{{ number_format($stats['performance_vs_team'], 1) }}%
                        @else
                            {{ number_format($stats['performance_vs_team'], 1) }}%
                        @endif
                    </h3>
                    <p class="text-muted mb-2">vs Rata-rata Tim</p>
                    <small class="text-muted">
                        @if($stats['performance_vs_team'] > 0)
                            <i class="bi bi-arrow-up-circle text-success"></i> Lebih baik dari tim
                        @elseif($stats['performance_vs_team'] < 0)
                            <i class="bi bi-arrow-down-circle text-danger"></i> Perlu peningkatan
                        @else
                            <i class="bi bi-dash-circle"></i> Sama dengan tim
                        @endif
                    </small>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body text-center">
                    <div class="mb-3">
                        <i class="bi bi-percent fs-1 text-success"></i>
                    </div>
                    <h3 class="fw-bold mb-1">{{ number_format($stats['persen_penyerapan'], 1) }}%</h3>
                    <p class="text-muted mb-2">Penyerapan Anggaran</p>
                    <small class="text-muted">
                        Rp {{ number_format($stats['total_realisasi'], 0, ',', '.') }} dari 
                        Rp {{ number_format($stats['total_anggaran'], 0, ',', '.') }}
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content Row -->
    <div class="row g-3 mb-4">
        <!-- My Kegiatan List -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-list-task me-2"></i>Kegiatan Saya
                    </h6>
                    <div class="btn-group btn-group-sm" role="group">
                        <button type="button" class="btn btn-outline-primary active" data-filter="all">
                            Semua ({{ $stats['total_kegiatan'] }})
                        </button>
                        <button type="button" class="btn btn-outline-warning" data-filter="pelaksanaan">
                            Aktif ({{ $stats['kegiatan_aktif'] }})
                        </button>
                        <button type="button" class="btn btn-outline-success" data-filter="selesai">
                            Selesai ({{ $stats['kegiatan_selesai'] }})
                        </button>
                    </div>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Kegiatan</th>
                                    <th class="text-center">Status</th>
                                    <th class="text-center">Progress</th>
                                    <th class="text-center">Deadline</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="kegiatanTable">
                                @forelse($myKegiatan as $kegiatan)
                                <tr data-status="{{ $kegiatan->status }}">
                                    <td>
                                        <div class="fw-semibold">{{ Str::limit($kegiatan->nama_kegiatan, 40) }}</div>
                                        <small class="text-muted font-monospace">{{ $kegiatan->kode_kegiatan }}</small>
                                    </td>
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
                                            <div class="progress me-2" style="width: 80px; height: 10px;">
                                                <div class="progress-bar 
                                                    @if($kegiatan->progress >= 75) bg-success
                                                    @elseif($kegiatan->progress >= 50) bg-info
                                                    @elseif($kegiatan->progress >= 25) bg-warning
                                                    @else bg-danger
                                                    @endif" 
                                                    style="width: {{ $kegiatan->progress }}%">
                                                </div>
                                            </div>
                                            <small class="fw-bold">{{ $kegiatan->progress }}%</small>
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <small class="text-muted">
                                            {{ $kegiatan->tanggal_selesai->format('d M Y') }}
                                            @if($kegiatan->tanggal_selesai < now() && $kegiatan->status != 'selesai')
                                                <br><span class="badge bg-danger">Terlambat</span>
                                            @endif
                                        </small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                                               class="btn btn-outline-primary" 
                                               title="Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                            <a href="{{ route('laporan.create', ['kegiatan_id' => $kegiatan->id]) }}" 
                                               class="btn btn-outline-success" 
                                               title="Buat Laporan">
                                                <i class="bi bi-file-plus"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">
                                        <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                                        Belum ada kegiatan yang ditugaskan kepada Anda
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar: Alerts & Info -->
        <div class="col-lg-4">
            <!-- Upcoming Deadlines -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-warning bg-opacity-10">
                    <h6 class="mb-0 fw-bold text-warning">
                        <i class="bi bi-alarm me-2"></i>Deadline Mendekat
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($upcomingDeadlines->take(3) as $kegiatan)
                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 small">{{ Str::limit($kegiatan->nama_kegiatan, 30) }}</h6>
                                    <small class="text-danger">
                                        <i class="bi bi-calendar-x"></i>
                                        {{ $kegiatan->tanggal_selesai->format('d M Y') }}
                                        ({{ $kegiatan->tanggal_selesai->diffForHumans() }})
                                    </small>
                                </div>
                                <span class="badge bg-warning">{{ $kegiatan->progress }}%</span>
                            </div>
                        </a>
                        @empty
                        <div class="list-group-item text-center py-3 text-muted">
                            <i class="bi bi-check-circle text-success"></i>
                            <small class="d-block">Tidak ada deadline mendekat</small>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Critical Tasks -->
            @if($criticalTasks->count() > 0)
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-danger bg-opacity-10">
                    <h6 class="mb-0 fw-bold text-danger">
                        <i class="bi bi-exclamation-triangle me-2"></i>Perlu Perhatian
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($criticalTasks->take(3) as $kegiatan)
                        <a href="{{ route('kegiatan.show', $kegiatan->id) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 small">{{ Str::limit($kegiatan->nama_kegiatan, 30) }}</h6>
                                    <small class="text-muted">Progress rendah</small>
                                </div>
                                <span class="badge bg-danger">{{ $kegiatan->progress }}%</span>
                            </div>
                        </a>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Status Distribution -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-pie-chart me-2"></i>Status Kegiatan
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="statusChart" style="max-height: 200px;"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-clock-history me-2"></i>Aktivitas Terakhir
                    </h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($recentActivities as $activity)
                        <div class="list-group-item">
                            <div class="d-flex w-100 align-items-center">
                                <div class="me-3">
                                    <i class="bi {{ $activity['icon'] }} fs-4 text-{{ $activity['color'] }}"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <h6 class="mb-1">{{ $activity['title'] }}</h6>
                                    <small class="text-muted">{{ $activity['description'] }}</small>
                                    <div class="small text-muted mt-1">
                                        <i class="bi bi-clock"></i> {{ $activity['date']->diffForHumans() }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="list-group-item text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada aktivitas
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- My Recent Laporan -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-file-text me-2"></i>Laporan Saya
                    </h6>
                    <a href="{{ route('laporan.index') }}" class="btn btn-sm btn-outline-primary">
                        Lihat Semua
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse($myLaporan->take(5) as $laporan)
                        <a href="{{ route('laporan.show', $laporan->id) }}" 
                           class="list-group-item list-group-item-action">
                            <div class="d-flex w-100 justify-content-between align-items-center">
                                <div class="flex-grow-1">
                                    <h6 class="mb-1 small">{{ Str::limit($laporan->kegiatan->nama_kegiatan, 35) }}</h6>
                                    <small class="text-muted">
                                        Progress: {{ $laporan->progress_fisik }}% | 
                                        Realisasi: Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}
                                    </small>
                                </div>
                                <div class="text-end ms-2">
                                    <span class="badge bg-primary">{{ $laporan->progress_fisik }}%</span>
                                    <div class="small text-muted mt-1">{{ $laporan->created_at->format('d M') }}</div>
                                </div>
                            </div>
                        </a>
                        @empty
                        <div class="list-group-item text-center py-4 text-muted">
                            <i class="bi bi-inbox fs-3 d-block mb-2"></i>
                            Belum ada laporan yang dibuat
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Progress Timeline Chart -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h6 class="mb-0 fw-bold">
                        <i class="bi bi-graph-up me-2"></i>Timeline Progress Kegiatan
                    </h6>
                </div>
                <div class="card-body">
                    <canvas id="progressTimelineChart"></canvas>
                </div>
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
                        position: 'bottom',
                        labels: {
                            padding: 10,
                            font: {
                                size: 11
                            }
                        }
                    }
                }
            }
        });
    }

    // Progress Timeline Chart
    const timelineCtx = document.getElementById('progressTimelineChart');
    if (timelineCtx) {
        const timelineData = @json($progressTimeline);
        new Chart(timelineCtx, {
            type: 'bar',
            data: {
                labels: timelineData.map(item => item.nama_kegiatan.substring(0, 20) + '...'),
                datasets: [{
                    label: 'Progress',
                    data: timelineData.map(item => item.progress),
                    backgroundColor: timelineData.map(item => {
                        if (item.progress >= 75) return 'rgba(25, 135, 84, 0.8)';
                        if (item.progress >= 50) return 'rgba(13, 202, 240, 0.8)';
                        if (item.progress >= 25) return 'rgba(255, 193, 7, 0.8)';
                        return 'rgba(220, 53, 69, 0.8)';
                    })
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

    // Filter kegiatan by status
    const filterButtons = document.querySelectorAll('[data-filter]');
    const kegiatanRows = document.querySelectorAll('#kegiatanTable tr[data-status]');

    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            const filter = this.getAttribute('data-filter');
            
            // Update active button
            filterButtons.forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            // Filter rows
            kegiatanRows.forEach(row => {
                const status = row.getAttribute('data-status');
                if (filter === 'all' || status === filter) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });
    });
});
</script>
@endpush
@endsection
