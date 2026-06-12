<div class="row">
    <div class="col-12">
        <!-- Evaluasi Summary Card -->
        <div class="card border-warning mb-4">
            <div class="card-header bg-warning text-dark">
                <h5 class="mb-0"><i class="bi bi-star-fill"></i> Hasil Evaluasi Kinerja</h5>
            </div>
            <div class="card-body">
                
                <!-- Score Total -->
                <div class="text-center mb-4 pb-4 border-bottom">
                    <h6 class="text-muted mb-2">SCORE TOTAL</h6>
                    <h1 class="display-3 mb-2">
                        <span class="text-warning">{{ $kegiatan->evaluasi->score_total }}</span>
                        <span class="text-muted fs-3">/ 5.0</span>
                    </h1>
                    <div class="mb-2">
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= floor($kegiatan->evaluasi->score_total))
                                <i class="bi bi-star-fill text-warning" style="font-size: 2rem;"></i>
                            @elseif($i - 0.5 <= $kegiatan->evaluasi->score_total)
                                <i class="bi bi-star-half text-warning" style="font-size: 2rem;"></i>
                            @else
                                <i class="bi bi-star text-muted" style="font-size: 2rem;"></i>
                            @endif
                        @endfor
                    </div>
                    <h4>
                        <span class="badge 
                            @if($kegiatan->evaluasi->score_total >= 4.0) bg-success
                            @elseif($kegiatan->evaluasi->score_total >= 3.0) bg-warning
                            @else bg-danger
                            @endif
                            ">
                            {{ strtoupper($kegiatan->evaluasi->status) }}
                        </span>
                    </h4>
                </div>

                <!-- Rating per Aspek -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="evaluation-item">
                            <h6 class="fw-bold mb-2">1. Ketepatan Waktu</h6>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $kegiatan->evaluasi->rating_waktu ? '-fill' : '' }} text-warning"></i>
                                    @endfor
                                </div>
                                <h5 class="mb-0 ms-2">{{ $kegiatan->evaluasi->rating_waktu }}/5</h5>
                            </div>
                            <div class="progress mt-2" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: {{ ($kegiatan->evaluasi->rating_waktu / 5) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="evaluation-item">
                            <h6 class="fw-bold mb-2">2. Kualitas Pekerjaan</h6>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $kegiatan->evaluasi->rating_kualitas ? '-fill' : '' }} text-warning"></i>
                                    @endfor
                                </div>
                                <h5 class="mb-0 ms-2">{{ $kegiatan->evaluasi->rating_kualitas }}/5</h5>
                            </div>
                            <div class="progress mt-2" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: {{ ($kegiatan->evaluasi->rating_kualitas / 5) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="evaluation-item">
                            <h6 class="fw-bold mb-2">3. Efisiensi Anggaran</h6>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $kegiatan->evaluasi->rating_anggaran ? '-fill' : '' }} text-warning"></i>
                                    @endfor
                                </div>
                                <h5 class="mb-0 ms-2">{{ $kegiatan->evaluasi->rating_anggaran }}/5</h5>
                            </div>
                            <div class="progress mt-2" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: {{ ($kegiatan->evaluasi->rating_anggaran / 5) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="evaluation-item">
                            <h6 class="fw-bold mb-2">4. Kesesuaian Target</h6>
                            <div class="d-flex align-items-center">
                                <div class="flex-grow-1">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="bi bi-star{{ $i <= $kegiatan->evaluasi->rating_target ? '-fill' : '' }} text-warning"></i>
                                    @endfor
                                </div>
                                <h5 class="mb-0 ms-2">{{ $kegiatan->evaluasi->rating_target }}/5</h5>
                            </div>
                            <div class="progress mt-2" style="height: 8px;">
                                <div class="progress-bar bg-warning" style="width: {{ ($kegiatan->evaluasi->rating_target / 5) * 100 }}%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Metrics Otomatis -->
                <div class="card bg-light mb-4">
                    <div class="card-body">
                        <h6 class="fw-bold mb-3"><i class="bi bi-check-circle"></i> Metrics Otomatis</h6>
                        <div class="row text-center">
                            <div class="col-md-3">
                                <div class="metric-box">
                                    <i class="bi bi-clock-history fs-1 {{ $kegiatan->evaluasi->tepat_waktu ? 'text-success' : 'text-danger' }}"></i>
                                    <h6 class="mt-2 small">Ketepatan Waktu</h6>
                                    @if($kegiatan->evaluasi->tepat_waktu)
                                        <span class="badge bg-success">Tepat Waktu</span>
                                    @else
                                        <span class="badge bg-danger">Terlambat {{ abs($kegiatan->evaluasi->keterlambatan_hari) }} hari</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="metric-box">
                                    <i class="bi bi-wallet2 fs-1 {{ $kegiatan->evaluasi->sesuai_anggaran ? 'text-success' : 'text-danger' }}"></i>
                                    <h6 class="mt-2 small">Kesesuaian Anggaran</h6>
                                    @if($kegiatan->evaluasi->sesuai_anggaran)
                                        <span class="badge bg-success">Sesuai</span>
                                    @else
                                        <span class="badge bg-danger">Over Budget</span>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="metric-box">
                                    <i class="bi bi-calendar-x fs-1 text-{{ $kegiatan->evaluasi->keterlambatan_hari == 0 ? 'success' : 'warning' }}"></i>
                                    <h6 class="mt-2 small">Keterlambatan</h6>
                                    <h6>{{ abs($kegiatan->evaluasi->keterlambatan_hari) }} hari</h6>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="metric-box">
                                    <i class="bi bi-percent fs-1 text-success"></i>
                                    <h6 class="mt-2 small">Efisiensi Anggaran</h6>
                                    <h6>{{ $kegiatan->evaluasi->efisiensi_anggaran_persen }}%</h6>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Catatan & Rekomendasi -->
                @if($kegiatan->evaluasi->catatan || $kegiatan->evaluasi->rekomendasi)
                <div class="row g-3 mb-3">
                    @if($kegiatan->evaluasi->catatan)
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-info text-white">
                                <h6 class="mb-0"><i class="bi bi-file-text"></i> Catatan Evaluasi</h6>
                            </div>
                            <div class="card-body">
                                {{ $kegiatan->evaluasi->catatan }}
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($kegiatan->evaluasi->rekomendasi)
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header bg-primary text-white">
                                <h6 class="mb-0"><i class="bi bi-lightbulb"></i> Rekomendasi</h6>
                            </div>
                            <div class="card-body">
                                {{ $kegiatan->evaluasi->rekomendasi }}
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
                @endif

                <!-- Evaluator Info -->
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <small class="text-muted d-block">Dievaluasi oleh:</small>
                                <h6 class="mb-0">{{ $kegiatan->evaluasi->evaluator->nama }}</h6>
                                <small class="text-muted">{{ $kegiatan->evaluasi->evaluator->namaRoleLengkap }}</small>
                            </div>
                            <div class="col-md-6 text-md-end">
                                <small class="text-muted d-block">Tanggal Evaluasi:</small>
                                <h6 class="mb-0">{{ $kegiatan->evaluasi->created_at->format('d F Y H:i') }}</h6>
                                <small class="text-muted">{{ $kegiatan->evaluasi->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="mt-3">
                    <a href="{{ route('evaluasi.show', $kegiatan->evaluasi->id) }}" class="btn btn-primary">
                        <i class="bi bi-eye"></i> Lihat Detail Lengkap
                    </a>
                    @if(auth()->user()->id === $kegiatan->evaluasi->evaluated_by || auth()->user()->isAdmin())
                    <a href="{{ route('evaluasi.edit', $kegiatan->evaluasi->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil"></i> Edit Evaluasi
                    </a>
                    @endif
                </div>

            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.evaluation-item {
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #dee2e6;
}

.metric-box {
    padding: 15px;
}

.bi-star-fill {
    color: #ffc107;
    font-size: 1.2rem;
}

.bi-star-half {
    color: #ffc107;
    font-size: 1.2rem;
}

.bi-star {
    color: #e0e0e0;
    font-size: 1.2rem;
}
</style>
@endpush
