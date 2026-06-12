@extends('layouts.app')

@section('content')
<div class="container-fluid px-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <!-- Header -->
            <div class="mb-4">
                <h2><i class="bi bi-pencil"></i> Edit Evaluasi Kinerja</h2>
                <p class="text-muted">Update penilaian evaluasi kegiatan</p>
            </div>

            <!-- Info Kegiatan -->
            <div class="card mb-4">
                <div class="card-body">
                    <h5 class="card-title">{{ $evaluasi->kegiatan->nama_kegiatan }}</h5>
                    <div class="row text-center mt-3">
                        <div class="col-md-3">
                            <div class="small text-muted">Progress</div>
                            <h4 class="text-success">{{ $evaluasi->kegiatan->progress }}%</h4>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">Penanggung Jawab</div>
                            <h6>{{ $evaluasi->kegiatan->penanggungJawab?->nama }}</h6>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">Score Saat Ini</div>
                            <h4 class="text-warning">{{ $evaluasi->score_total }}/5.0</h4>
                        </div>
                        <div class="col-md-3">
                            <div class="small text-muted">Status</div>
                            <h6>{{ ucfirst($evaluasi->status) }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Edit Evaluasi -->
            <form action="{{ route('evaluasi.update', $evaluasi->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-star-fill"></i> Rating Aspek Kinerja</h5>
                        <small>Klik bintang untuk mengubah nilai (1 = Sangat Kurang, 5 = Sangat Baik)</small>
                    </div>
                    <div class="card-body">
                        
                        <!-- Rating 1: Ketepatan Waktu -->
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label fw-bold">1. Ketepatan Waktu</label>
                            <p class="text-muted small mb-2">Apakah kegiatan diselesaikan sesuai jadwal?</p>
                            <div class="star-rating" data-rating="rating_waktu">
                                <input type="hidden" name="rating_waktu" id="rating_waktu" value="{{ $evaluasi->rating_waktu }}">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $evaluasi->rating_waktu ? '-fill' : '' }} star" data-value="{{ $i }}"></i>
                                @endfor
                                <span class="ms-2 rating-text">({{ $evaluasi->rating_waktu }}/5)</span>
                            </div>
                            @error('rating_waktu')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rating 2: Kualitas Pekerjaan -->
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label fw-bold">2. Kualitas Pekerjaan</label>
                            <p class="text-muted small mb-2">Apakah hasil pekerjaan sesuai spesifikasi dan berkualitas baik?</p>
                            <div class="star-rating" data-rating="rating_kualitas">
                                <input type="hidden" name="rating_kualitas" id="rating_kualitas" value="{{ $evaluasi->rating_kualitas }}">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $evaluasi->rating_kualitas ? '-fill' : '' }} star" data-value="{{ $i }}"></i>
                                @endfor
                                <span class="ms-2 rating-text">({{ $evaluasi->rating_kualitas }}/5)</span>
                            </div>
                            @error('rating_kualitas')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rating 3: Efisiensi Anggaran -->
                        <div class="mb-4 pb-3 border-bottom">
                            <label class="form-label fw-bold">3. Efisiensi Anggaran</label>
                            <p class="text-muted small mb-2">Apakah anggaran digunakan secara efisien?</p>
                            <div class="star-rating" data-rating="rating_anggaran">
                                <input type="hidden" name="rating_anggaran" id="rating_anggaran" value="{{ $evaluasi->rating_anggaran }}">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $evaluasi->rating_anggaran ? '-fill' : '' }} star" data-value="{{ $i }}"></i>
                                @endfor
                                <span class="ms-2 rating-text">({{ $evaluasi->rating_anggaran }}/5)</span>
                            </div>
                            @error('rating_anggaran')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Rating 4: Kesesuaian Target -->
                        <div class="mb-4">
                            <label class="form-label fw-bold">4. Kesesuaian Target</label>
                            <p class="text-muted small mb-2">Apakah target kegiatan tercapai dengan baik?</p>
                            <div class="star-rating" data-rating="rating_target">
                                <input type="hidden" name="rating_target" id="rating_target" value="{{ $evaluasi->rating_target }}">
                                @for($i = 1; $i <= 5; $i++)
                                <i class="bi bi-star{{ $i <= $evaluasi->rating_target ? '-fill' : '' }} star" data-value="{{ $i }}"></i>
                                @endfor
                                <span class="ms-2 rating-text">({{ $evaluasi->rating_target }}/5)</span>
                            </div>
                            @error('rating_target')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Preview Score Total -->
                        <div class="alert alert-info">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <strong>Score Total:</strong>
                                </div>
                                <div class="col-md-6 text-end">
                                    <h3 class="mb-0" id="total-score">{{ $evaluasi->score_total }} / 5.0</h3>
                                    <span class="badge bg-{{ $evaluasi->score_total >= 4.0 ? 'success' : ($evaluasi->score_total >= 3.0 ? 'warning' : 'danger') }}" id="status-badge">
                                        {{ ucfirst($evaluasi->status) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>

                <!-- Catatan Evaluasi -->
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0"><i class="bi bi-file-text"></i> Catatan Evaluasi</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="catatan" class="form-label">Catatan / Komentar</label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="4" 
                                      placeholder="Berikan catatan atau komentar tentang pelaksanaan kegiatan...">{{ old('catatan', $evaluasi->catatan) }}</textarea>
                            <small class="text-muted">Contoh: Pekerjaan diselesaikan dengan baik, koordinasi lancar, dll.</small>
                        </div>

                        <div class="mb-3">
                            <label for="rekomendasi" class="form-label">Rekomendasi</label>
                            <textarea class="form-control" id="rekomendasi" name="rekomendasi" rows="4"
                                      placeholder="Berikan rekomendasi untuk perbaikan atau apresiasi...">{{ old('rekomendasi', $evaluasi->rekomendasi) }}</textarea>
                            <small class="text-muted">Contoh: Staff recommended untuk proyek serupa, tingkatkan koordinasi, dll.</small>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('evaluasi.show', $evaluasi->id) }}" class="btn btn-secondary">
                                <i class="bi bi-arrow-left"></i> Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Update Evaluasi
                            </button>
                        </div>
                    </div>
                </div>

            </form>

        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.star-rating {
    font-size: 2rem;
    color: #ffc107;
    cursor: pointer;
    user-select: none;
}

.star-rating .star {
    transition: all 0.2s;
}

.star-rating .star:hover {
    transform: scale(1.2);
}

.star-rating .bi-star {
    color: #ddd;
}

.star-rating .bi-star-fill {
    color: #ffc107;
}

.rating-text {
    font-size: 1rem;
    color: #666;
    vertical-align: middle;
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Star rating functionality
    const starRatings = document.querySelectorAll('.star-rating');
    
    starRatings.forEach(function(ratingDiv) {
        const ratingName = ratingDiv.getAttribute('data-rating');
        const hiddenInput = document.getElementById(ratingName);
        const stars = ratingDiv.querySelectorAll('.star');
        const ratingText = ratingDiv.querySelector('.rating-text');
        
        stars.forEach(function(star) {
            star.addEventListener('click', function() {
                const value = parseInt(this.getAttribute('data-value'));
                hiddenInput.value = value;
                
                // Update stars visual
                stars.forEach(function(s, index) {
                    if (index < value) {
                        s.classList.remove('bi-star');
                        s.classList.add('bi-star-fill');
                    } else {
                        s.classList.remove('bi-star-fill');
                        s.classList.add('bi-star');
                    }
                });
                
                // Update text
                ratingText.textContent = `(${value}/5)`;
                
                // Update total score
                updateTotalScore();
            });
        });
    });
    
    function updateTotalScore() {
        const waktu = parseInt(document.getElementById('rating_waktu').value);
        const kualitas = parseInt(document.getElementById('rating_kualitas').value);
        const anggaran = parseInt(document.getElementById('rating_anggaran').value);
        const target = parseInt(document.getElementById('rating_target').value);
        
        const total = (waktu + kualitas + anggaran + target) / 4;
        const totalRounded = total.toFixed(1);
        
        document.getElementById('total-score').textContent = totalRounded + ' / 5.0';
        
        // Update status badge
        const statusBadge = document.getElementById('status-badge');
        if (total >= 4.0) {
            statusBadge.className = 'badge bg-success';
            statusBadge.textContent = 'Memuaskan';
        } else if (total >= 3.0) {
            statusBadge.className = 'badge bg-warning';
            statusBadge.textContent = 'Cukup';
        } else {
            statusBadge.className = 'badge bg-danger';
            statusBadge.textContent = 'Kurang';
        }
    }
});
</script>
@endpush
