@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-12">
            <!-- Header dengan Action Buttons -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="mb-1">{{ $kegiatan->nama_kegiatan }}</h2>
                    <p class="text-muted mb-0">
                        <span class="badge bg-{{ $kegiatan->statusColor }}">{{ ucfirst($kegiatan->status) }}</span>
                        <span class="ms-2">{{ $kegiatan->bidang }} - {{ $kegiatan->kode_kegiatan }}</span>
                    </p>
                </div>
                <div class="d-flex gap-2">
                    <!-- Button Export -->
                    <a href="{{ route('kegiatan.export-pdf', $kegiatan->id) }}" class="btn btn-outline-danger">
                        <i class="bi bi-file-pdf"></i> Export PDF
                    </a>
                    
                    <!-- Button Evaluasi - HANYA MUNCUL JIKA SELESAI -->
                    @if($kegiatan->status === 'selesai' && (auth()->user()->isKadis() || auth()->user()->isKabid() || auth()->user()->isAdmin()))
                        @if($kegiatan->hasEvaluasi())
                            <!-- Jika sudah dievaluasi - button lihat evaluasi -->
                            <a href="{{ route('evaluasi.show', $kegiatan->evaluasi->id) }}" class="btn btn-success">
                                <i class="bi bi-star-fill"></i> Lihat Evaluasi
                            </a>
                        @else
                            <!-- Jika belum dievaluasi - button evaluasi -->
                            <a href="{{ route('evaluasi.create', $kegiatan->id) }}" class="btn btn-warning">
                                <i class="bi bi-star"></i> Evaluasi Kegiatan
                            </a>
                        @endif
                    @endif

                    <!-- Button Edit (untuk admin/kadis/kabid) -->
                    @if(auth()->user()->isAdmin() || auth()->user()->isKadis() || auth()->user()->isKabid())
                    <a href="{{ route('kegiatan.edit', $kegiatan->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit
                    </a>
                    @endif

                    <a href="{{ route('kegiatan.index') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Tab Navigation -->
            <ul class="nav nav-tabs mb-4" id="kegiatanTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail" type="button">
                        <i class="bi bi-info-circle"></i> Detail Kegiatan
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="progress-tab" data-bs-toggle="tab" data-bs-target="#progress" type="button">
                        <i class="bi bi-graph-up"></i> Laporan Progress
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="milestones-tab" data-bs-toggle="tab" data-bs-target="#milestones" type="button">
                        <i class="bi bi-flag"></i> Milestones
                        @if($kegiatan->milestones->count() > 0)
                        <span class="badge bg-primary">{{ $kegiatan->milestones->count() }}</span>
                        @endif
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="comments-tab" data-bs-toggle="tab" data-bs-target="#comments" type="button">
                        <i class="bi bi-chat-dots"></i> Diskusi & Feedback
                        @if($kegiatan->totalComments > 0)
                        <span class="badge bg-info">{{ $kegiatan->totalComments }}</span>
                        @endif
                    </button>
                </li>
                @if($kegiatan->hasEvaluasi())
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="evaluasi-tab" data-bs-toggle="tab" data-bs-target="#evaluasi" type="button">
                        <i class="bi bi-star-fill"></i> Evaluasi
                    </button>
                </li>
                @endif
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="kegiatanTabsContent">
                
                <!-- TAB 1: DETAIL KEGIATAN -->
                <div class="tab-pane fade show active" id="detail" role="tabpanel">
                    <div class="row">
                        <!-- Kolom Kiri: Info Dasar -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-primary text-white">
                                    <h5 class="mb-0"><i class="bi bi-info-circle"></i> Informasi Dasar</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="40%"><strong>Kode Kegiatan</strong></td>
                                            <td>{{ $kegiatan->kode_kegiatan }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Bidang</strong></td>
                                            <td>{{ $kegiatan->bidang }} - {{ $kegiatan->user?->namaBidangLengkap }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Lokasi</strong></td>
                                            <td>{{ $kegiatan->lokasi }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Penanggung Jawab</strong></td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="user-avatar me-2">
                                                        {{ $kegiatan->penanggungJawab?->initials }}
                                                    </div>
                                                    {{ $kegiatan->penanggungJawab?->nama }}
                                                </div>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td><strong>Status</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $kegiatan->statusColor }}">
                                                    {{ ucfirst($kegiatan->status) }}
                                                </span>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="bi bi-calendar"></i> Timeline</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="40%"><strong>Tanggal Mulai</strong></td>
                                            <td>{{ $kegiatan->tanggal_mulai->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Target Selesai</strong></td>
                                            <td>{{ $kegiatan->tanggal_selesai->format('d M Y') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Durasi</strong></td>
                                            <td>{{ $kegiatan->tanggal_mulai->diffInDays($kegiatan->tanggal_selesai) }} hari</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Sisa Waktu</strong></td>
                                            <td>
                                                @if($kegiatan->daysRemaining > 0)
                                                    <span class="text-success">{{ $kegiatan->daysRemaining }} hari</span>
                                                @elseif($kegiatan->daysRemaining === 0)
                                                    <span class="text-warning">Hari terakhir</span>
                                                @else
                                                    <span class="text-danger">Terlambat {{ abs($kegiatan->daysRemaining) }} hari</span>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Kolom Kanan: Progress & Budget -->
                        <div class="col-md-6">
                            <div class="card mb-4">
                                <div class="card-header bg-info text-white">
                                    <h5 class="mb-0"><i class="bi bi-graph-up"></i> Progress Fisik</h5>
                                </div>
                                <div class="card-body">
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>Progress</span>
                                            <strong>{{ $kegiatan->progress }}%</strong>
                                        </div>
                                        <div class="progress" style="height: 25px;">
                                            <div class="progress-bar bg-{{ $kegiatan->progressColor }}" 
                                                 style="width: {{ $kegiatan->progress }}%">
                                                {{ $kegiatan->progress }}%
                                            </div>
                                        </div>
                                    </div>

                                    @if($kegiatan->isAtRisk)
                                    <div class="alert alert-warning mb-0">
                                        <i class="bi bi-exclamation-triangle"></i>
                                        <strong>At Risk!</strong> Progress lebih lambat dari timeline.
                                    </div>
                                    @elseif($kegiatan->progress >= 100)
                                    <div class="alert alert-success mb-0">
                                        <i class="bi bi-check-circle"></i>
                                        <strong>Selesai!</strong> Kegiatan telah mencapai 100%.
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <div class="card mb-4">
                                <div class="card-header bg-warning text-dark">
                                    <h5 class="mb-0"><i class="bi bi-wallet2"></i> Anggaran</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-borderless">
                                        <tr>
                                            <td width="40%"><strong>Alokasi</strong></td>
                                            <td>Rp {{ number_format($kegiatan->anggaran, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Realisasi</strong></td>
                                            <td>Rp {{ number_format($kegiatan->totalRealisasiAnggaran, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Sisa</strong></td>
                                            <td>Rp {{ number_format($kegiatan->anggaran - $kegiatan->totalRealisasiAnggaran, 0, ',', '.') }}</td>
                                        </tr>
                                        <tr>
                                            <td><strong>Efisiensi</strong></td>
                                            <td>
                                                <span class="badge bg-{{ $kegiatan->budgetEfficiency > 100 ? 'danger' : 'success' }}">
                                                    {{ $kegiatan->budgetEfficiency }}%
                                                </span>
                                            </td>
                                        </tr>
                                    </table>

                                    @if($kegiatan->isOverBudget)
                                    <div class="alert alert-danger mb-0">
                                        <i class="bi bi-exclamation-circle"></i>
                                        <strong>Over Budget!</strong> Realisasi melebihi alokasi.
                                    </div>
                                    @endif
                                </div>
                            </div>

                            @if($kegiatan->deskripsi)
                            <div class="card">
                                <div class="card-header">
                                    <h5 class="mb-0"><i class="bi bi-file-text"></i> Deskripsi</h5>
                                </div>
                                <div class="card-body">
                                    {{ $kegiatan->deskripsi }}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                </div>

              <!-- EVM ANALYSIS CARD --> 
                <div class="card border-0 shadow-sm mt-4">
                <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
                <div>
                     <h5 class="mb-0 fw-bold">
                    <i class="bi bi-graph-up-arrow me-2 text-primary"></i>
                Analisis Earned Value Management (EVM)
                 </h5>
                <small class="text-muted">Pengukuran kinerja biaya dan jadwal secara objektif</small>
                </div>
                <a href="{{ route('evm.show', $kegiatan->id) }}" class="btn btn-sm btn-outline-primary">
            <i class="bi bi-fullscreen me-1"></i>Lihat Detail Lengkap
             </a>
            </div>
            <div class="card-body">
        @include('components.evm-card', ['evm' => $evm, 'compact' => true])
         </div>
        </div>
                <!-- TAB 2: LAPORAN PROGRESS (existing content) -->
                <div class="tab-pane fade" id="progress" role="tabpanel">
                    <!-- Existing laporan progress content -->
                    @include('kegiatan.partials.laporan-progress')
                </div>

                <!-- TAB 3: MILESTONES (NEW) -->
                <div class="tab-pane fade" id="milestones" role="tabpanel">
                    @include('kegiatan.partials.milestones')
                </div>

                <!-- TAB 4: DISKUSI & FEEDBACK (NEW) -->
                <div class="tab-pane fade" id="comments" role="tabpanel">
                    @include('kegiatan.partials.comments')
                </div>

                <!-- TAB 5: EVALUASI (jika sudah dievaluasi) -->
                @if($kegiatan->hasEvaluasi())
                <div class="tab-pane fade" id="evaluasi" role="tabpanel">
                    @include('kegiatan.partials.evaluasi-summary')
                </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.user-avatar {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: #007bff;
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
</style>
@endpush
