@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <!-- Header -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2><i class="bi bi-star-fill text-warning"></i> Detail Evaluasi Kinerja</h2>
                    <p class="text-muted mb-0">Hasil evaluasi kegiatan yang telah selesai</p>
                </div>
                <div>
                    @if(auth()->user()->id === $evaluasi->evaluated_by || auth()->user()->isAdmin())
                    <a href="{{ route('evaluasi.edit', $evaluasi->id) }}" class="btn btn-primary">
                        <i class="bi bi-pencil"></i> Edit Evaluasi
                    </a>
                    @endif
                    <a href="{{ route('kegiatan.show', $evaluasi->kegiatan_id) }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>

            <!-- Kegiatan Info Card -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="bi bi-folder"></i> Informasi Kegiatan</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Nama Kegiatan</strong></td>
                                    <td>{{ $evaluasi->kegiatan->nama_kegiatan }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Kode Kegiatan</strong></td>
                                    <td><span class="badge bg-secondary">{{ $evaluasi->kegiatan->kode_kegiatan }}</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Bidang</strong></td>
                                    <td>{{ $evaluasi->kegiatan->bidang }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="40%"><strong>Penanggung Jawab</strong></td>
                                    <td>{{ $evaluasi->kegiatan->penanggungJawab->nama }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Progress</strong></td>
                                    <td><span class="badge bg-success">{{ $evaluasi->kegiatan->progress }}%</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td><span class="badge bg-success">{{ ucfirst($evaluasi->kegiatan->status) }}</span></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Score Total Card -->
            <div class="card mb-4 border-warning">
                <div class="card-body text-center py-4">
                    <h6 class="text-muted mb-2">SCORE TOTAL</h6>
                    <h1 class="display-3 mb-2">
                        <span class="text-warning">{{ $evaluasi->score_total }}</span>
                        <span class="text-muted fs-3">/ 5.0</span>
                    </h1>
                    <div class="mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($evaluasi->score_total))
                                <i class="bi bi-star-fill text-warning" style="font-size: 2rem;"></i>
                            @elseif($i - 0.5 <= $evaluasi->score_total)
                                <i class="bi bi-star-half text-warning" style="font-size: 2rem;"></i>
                            @else
                                <i class="bi bi-star text-muted" style="font-size: 2rem;"></i>
                            @endif
                        @endfor
                    </div>
                    <h4>
                        <span class="badge 
                            @if($evaluasi->score_total >= 4.0) bg-success
                            @elseif($evaluasi->score_total >= 3.0) bg-warning
                            @else bg-danger
                            @endif
                            ">
                            {{ strtoupper($evaluasi->status) }}
                        </span>
                    </h4>
                </div>
            </div>

            <!-- Rating Details -->
            <div class="card mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="bi bi-bar-chart"></i> Detail Rating per Aspek</h5>
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        <!-- Rating 1: Ketepatan Waktu -->
                        <div class="col-md-6">
                            <div class="rating-card">
                                <h6 class="fw-bold">1. Ketepatan Waktu</h6>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $evaluasi->rating_waktu ? '-fill' : '' }} text-warning" style="font-size: 1.5rem;"></i>
                                        @endfor
                                    </div>
                                    <h4 class="mb-0 ms-2">{{ $evaluasi->rating_waktu }}/5</h4>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: {{ ($evaluasi->rating_waktu / 5) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Rating 2: Kualitas Pekerjaan -->
                        <div class="col-md-6">
                            <div class="rating-card">
                                <h6 class="fw-bold">2. Kualitas Pekerjaan</h6>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $evaluasi->rating_kualitas ? '-fill' : '' }} text-warning" style="font-size: 1.5rem;"></i>
                                        @endfor
                                    </div>
                                    <h4 class="mb-0 ms-2">{{ $evaluasi->rating_kualitas }}/5</h4>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: {{ ($evaluasi->rating_kualitas / 5) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Rating 3: Efisiensi Anggaran -->
                        <div class="col-md-6">
                            <div class="rating-card">
                                <h6 class="fw-bold">3. Efisiensi Anggaran</h6>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $evaluasi->rating_anggaran ? '-fill' : '' }} text-warning" style="font-size: 1.5rem;"></i>
                                        @endfor
                                    </div>
                                    <h4 class="mb-0 ms-2">{{ $evaluasi->rating_anggaran }}/5</h4>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: {{ ($evaluasi->rating_anggaran / 5) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>

                        <!-- Rating 4: Kesesuaian Target -->
                        <div class="col-md-6">
                            <div class="rating-card">
                                <h6 class="fw-bold">4. Kesesuaian Target</h6>
                                <div class="d-flex align-items-center mb-2">
                                    <div class="flex-grow-1">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="bi bi-star{{ $i <= $evaluasi->rating_target ? '-fill' : '' }} text-warning" style="font-size: 1.5rem;"></i>
                                        @endfor
                                    </div>
                                    <h4 class="mb-0 ms-2">{{ $evaluasi->rating_target }}/5</h4>
                                </div>
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-warning" style="width: {{ ($evaluasi->rating_target / 5) * 100 }}%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Metrics Card -->
            <div class="card mb-4">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0"><i class="bi bi-check-circle"></i> Metrics Otomatis</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <div class="metric-box">
                                <i class="bi bi-clock-history fs-1 {{ $evaluasi->tepat_waktu ? 'text-success' : 'text-danger' }}"></i>
                                <h6 class="mt-2">Ketepatan Waktu</h6>
                                <h5>
                                    @if($evaluasi->tepat_waktu)
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    @else
                                        <span class="badge bg-danger">Terlambat {{ abs($evaluasi->keterlambatan_hari) }} hari</span>
                                    @endif
                                </h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="metric-box">
                                <i class="bi bi-wallet2 fs-1 {{ $evaluasi->sesuai_anggaran ? 'text-success' : 'text-danger' }}"></i>
                                <h6 class="mt-2">Kesesuaian Anggaran</h6>
                                <h5>
                                    @if($evaluasi->sesuai_anggaran)
                                        <span class="badge bg-success">Sesuai</span>
                                    @else
                                        <span class="badge bg-danger">Over Budget</span>
                                    @endif
                                </h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="metric-box">
                                <i class="bi bi-calendar-x fs-1 text-{{ $evaluasi->keterlambatan_hari == 0 ? 'success' : 'warning' }}"></i>
                                <h6 class="mt-2">Keterlambatan</h6>
                                <h5>{{ abs($evaluasi->keterlambatan_hari) }} hari</h5>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="metric-box">
                                <i class="bi bi-percent fs-1 text-success"></i>
                                <h6 class="mt-2">Efisiensi Anggaran</h6>
                                <h5>{{ $evaluasi->efisiensi_anggaran_persen }}%</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Catatan & Rekomendasi -->
            @if($evaluasi->catatan || $evaluasi->rekomendasi)
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="bi bi-file-text"></i> Catatan & Rekomendasi</h5>
                </div>
                <div class="card-body">
                    @if($evaluasi->catatan)
                    <div class="mb-3">
                        <h6><strong>Catatan Evaluasi:</strong></h6>
                        <div class="alert alert-light">
                            {{ $evaluasi->catatan }}
                        </div>
                    </div>
                    @endif

                    @if($evaluasi->rekomendasi)
                    <div>
                        <h6><strong>Rekomendasi:</strong></h6>
                        <div class="alert alert-info">
                            <i class="bi bi-lightbulb"></i> {{ $evaluasi->rekomendasi }}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif

            <!-- Evaluator Info -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <small class="text-muted">Dievaluasi oleh:</small>
                            <h6>{{ $evaluasi->evaluator->nama }}</h6>
                            <small class="text-muted">{{ $evaluasi->evaluator->namaRoleLengkap }}</small>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <small class="text-muted">Tanggal Evaluasi:</small>
                            <h6>{{ $evaluasi->created_at->format('d F Y H:i') }}</h6>
                            <small class="text-muted">{{ $evaluasi->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.rating-card {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.metric-box {
    padding: 20px;
}

.bi-star-fill {
    color: #ffc107;
}

.bi-star-half {
    color: #ffc107;
}

.bi-star {
    color: #e0e0e0;
}
</style>
@endpush
