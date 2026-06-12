<div class="row">
    <div class="col-12">
        <h5 class="mb-3"><i class="bi bi-graph-up"></i> Riwayat Laporan Progress</h5>

        <!-- Add Laporan Button (untuk PJ atau Admin) -->
        @if(auth()->user()->id === $kegiatan->penanggung_jawab_id || auth()->user()->isAdmin() || auth()->user()->isKadis() || auth()->user()->isKabid())
        <div class="mb-3">
            <a href="{{ route('laporan.create') }}?kegiatan_id={{ $kegiatan->id }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Laporan Progress
            </a>
        </div>
        @endif

        <!-- Laporan List -->
        @if($kegiatan->laporanProgress->count() > 0)
        <div class="timeline">
            @foreach($kegiatan->laporanProgress->sortByDesc('tanggal_laporan') as $laporan)
            <div class="timeline-item mb-3">
                <div class="card">
                    <div class="card-body">
                        <div class="row">
                            <!-- Date Badge -->
                            <div class="col-auto">
                                <div class="date-badge">
                                    <div class="day">{{ $laporan->tanggal_laporan->format('d') }}</div>
                                    <div class="month">{{ $laporan->tanggal_laporan->format('M') }}</div>
                                    <div class="year">{{ $laporan->tanggal_laporan->format('Y') }}</div>
                                </div>
                            </div>

                            <!-- Laporan Content -->
                            <div class="col">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">
                                            Laporan Progress - {{ $laporan->tanggal_laporan->format('d M Y') }}
                                        </h6>
                                        <small class="text-muted">
                                            <i class="bi bi-person"></i> Dilaporkan oleh: {{ $laporan->pelapor->nama }}
                                            <span class="ms-2">
                                                <i class="bi bi-clock"></i> {{ $laporan->created_at->diffForHumans() }}
                                            </span>
                                        </small>
                                    </div>
                                    <span class="badge bg-primary" style="font-size: 1.1rem;">
                                        {{ $laporan->progress_fisik }}%
                                    </span>
                                </div>

                                <!-- Progress Info -->
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="small text-muted mb-1">Progress Fisik</label>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar bg-success" style="width: {{ $laporan->progress_fisik }}%">
                                                    {{ $laporan->progress_fisik }}%
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="info-box">
                                            <label class="small text-muted mb-1">Realisasi Anggaran</label>
                                            <h6 class="mb-0">Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}</h6>
                                        </div>
                                    </div>
                                </div>

                                <!-- Keterangan -->
                                @if($laporan->keterangan)
                                <div class="alert alert-light mb-2">
                                    <strong>Keterangan:</strong><br>
                                    {{ $laporan->keterangan }}
                                </div>
                                @endif

                                <!-- Kendala & Solusi -->
                                <div class="row g-2">
                                    @if($laporan->kendala)
                                    <div class="col-md-6">
                                        <div class="alert alert-warning mb-0">
                                            <strong><i class="bi bi-exclamation-triangle"></i> Kendala:</strong><br>
                                            {{ $laporan->kendala }}
                                        </div>
                                    </div>
                                    @endif

                                    @if($laporan->solusi)
                                    <div class="col-md-6">
                                        <div class="alert alert-info mb-0">
                                            <strong><i class="bi bi-lightbulb"></i> Solusi:</strong><br>
                                            {{ $laporan->solusi }}
                                        </div>
                                    </div>
                                    @endif
                                </div>

                                <!-- Dokumentasi Foto -->
                                @if($laporan->dokumentasi_foto)
                                <div class="mt-2">
                                    <button type="button" class="btn btn-sm btn-outline-secondary" onclick="showImage('{{ asset('storage/' . $laporan->dokumentasi_foto) }}')">
                                        <i class="bi bi-image"></i> Lihat Dokumentasi Foto
                                    </button>
                                </div>
                                @endif

                                <!-- Action Buttons -->
                                @if(auth()->user()->id === $laporan->pelapor_id || auth()->user()->isAdmin())
                                <div class="mt-2 pt-2 border-top">
                                    <a href="{{ route('laporan.edit', $laporan->id) }}" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('laporan.destroy', $laporan->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus laporan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        @else
        <!-- Empty State -->
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-graph-up fs-1 text-muted"></i>
                <h5 class="mt-3">Belum Ada Laporan Progress</h5>
                <p class="text-muted">Laporan progress akan muncul di sini setelah dibuat</p>
                @if(auth()->user()->id === $kegiatan->penanggung_jawab_id || auth()->user()->isAdmin())
                <a href="{{ route('laporan.create') }}?kegiatan_id={{ $kegiatan->id }}" class="btn btn-primary">
                    <i class="bi bi-plus-circle"></i> Buat Laporan Pertama
                </a>
                @endif
            </div>
        </div>
        @endif
    </div>
</div>

<!-- Modal for Image Preview -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Dokumentasi Foto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body text-center">
                <img id="previewImage" src="" class="img-fluid" alt="Dokumentasi">
            </div>
        </div>
    </div>
</div>

@push('styles')
<style>
.date-badge {
    text-align: center;
    padding: 10px;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    border-radius: 10px;
    min-width: 80px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.1);
}

.date-badge .day {
    font-size: 1.8rem;
    font-weight: bold;
    line-height: 1;
}

.date-badge .month {
    font-size: 0.9rem;
    text-transform: uppercase;
    margin-top: 2px;
}

.date-badge .year {
    font-size: 0.8rem;
    opacity: 0.9;
}

.timeline-item {
    animation: slideIn 0.3s ease-out;
}

@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateY(-10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.info-box {
    padding: 10px;
    background: #f8f9fa;
    border-radius: 5px;
}
</style>
@endpush

@push('scripts')
<script>
function showImage(imageUrl) {
    document.getElementById('previewImage').src = imageUrl;
    new bootstrap.Modal(document.getElementById('imageModal')).show();
}
</script>
@endpush
