@extends('layouts.app')

@section('title', 'Detail Laporan Progress')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('laporan.index') }}">Laporan Progress</a></li>
                    <li class="breadcrumb-item active">Detail Laporan</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h2 class="fw-bold mb-1">{{ $laporan->kegiatan->nama_kegiatan }}</h2>
                    <div class="d-flex gap-2 align-items-center">
                        <span class="badge 
                            @if($laporan->kegiatan->bidang == 'PTR') bg-primary
                            @elseif($laporan->kegiatan->bidang == 'BM') bg-warning
                            @elseif($laporan->kegiatan->bidang == 'CK') bg-success
                            @else bg-info
                            @endif">
                            {{ $laporan->kegiatan->kode_kegiatan }}
                        </span>
                        <span class="text-muted">{{ $laporan->tanggal_laporan->format('d F Y') }}</span>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('laporan.edit', $laporan->id) }}" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit Laporan
                    </a>
                    <a href="{{ route('kegiatan.show', $laporan->kegiatan->id) }}" class="btn btn-outline-primary">
                        <i class="bi bi-arrow-left me-2"></i>Lihat Kegiatan
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Left Column: Detail Laporan -->
        <div class="col-lg-8">
            <!-- Info Laporan -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Detail Laporan Progress</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <!-- Tanggal Laporan -->
                        <div class="col-md-6">
                            <label class="form-label text-muted small mb-1">Tanggal Laporan</label>
                            <div class="fw-semibold">
                                <i class="bi bi-calendar-event text-primary me-1"></i>
                                {{ $laporan->tanggal_laporan->format('d F Y') }}
                            </div>
                        </div>

                        <!-- Progress Fisik -->
                        <div class="col-md-6">
                            <label class="form-label text-muted small mb-1">Progress Fisik</label>
                            <div>
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <div class="progress flex-grow-1" style="height: 10px;">
                                        <div class="progress-bar
                                            @if($laporan->progress_fisik < 30) bg-danger
                                            @elseif($laporan->progress_fisik < 70) bg-warning
                                            @else bg-success
                                            @endif"
                                            role="progressbar"
                                            style="width: {{ $laporan->progress_fisik }}%">
                                        </div>
                                    </div>
                                    <span class="fw-bold">{{ $laporan->progress_fisik }}%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Realisasi Anggaran -->
                        <div class="col-md-6">
                            <label class="form-label text-muted small mb-1">Realisasi Anggaran</label>
                            <div class="fw-semibold">
                                <i class="bi bi-cash text-success me-1"></i>
                                Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}
                            </div>
                        </div>

                        <!-- Pelapor -->
                        <div class="col-md-6">
                            <label class="form-label text-muted small mb-1">Dilaporkan Oleh</label>
                            <div class="d-flex align-items-center">
                                <div class="bg-primary bg-opacity-10 p-2 rounded me-2">
                                    <i class="bi bi-person-circle text-primary"></i>
                                </div>
                                <div>
                                    <div class="fw-semibold">{{ $laporan->pelapor->nama }}</div>
                                    <small class="text-muted">{{ $laporan->pelapor->role }}</small>
                                </div>
                            </div>
                        </div>

                        <!-- Keterangan -->
                        @if($laporan->keterangan)
                        <div class="col-12">
                            <label class="form-label text-muted small mb-1">Keterangan Progress</label>
                            <div class="border-start border-primary border-3 ps-3">
                                {{ $laporan->keterangan }}
                            </div>
                        </div>
                        @endif

                        <!-- Kendala -->
                        @if($laporan->kendala)
                        <div class="col-12">
                            <label class="form-label text-muted small mb-1">Kendala/Hambatan</label>
                            <div class="alert alert-warning mb-0">
                                <i class="bi bi-exclamation-triangle me-2"></i>
                                {{ $laporan->kendala }}
                            </div>
                        </div>
                        @endif

                       
                    </div>
                </div>
            </div>

            <!-- Foto Dokumentasi -->
            @if(count($fotoDokumentasi) > 0)
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">
                        <i class="bi bi-camera me-2"></i>Foto Dokumentasi
                        <span class="badge bg-primary ms-2">{{ count($fotoDokumentasi) }}</span>
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @foreach($fotoDokumentasi as $foto)
                        <div class="col-md-4">
                            <a href="/storage/dokumentasi/{{ $foto }}" 
                               data-lightbox="dokumentasi" 
                               data-title="Dokumentasi {{ $laporan->tanggal_laporan->format('d/m/Y') }}">
                                <img src="/storage/dokumentasi/{{ $foto }}" 
                                     class="img-fluid rounded shadow-sm" 
                                     alt="Dokumentasi"
                                     style="height: 200px; object-fit: cover; width: 100%; cursor: pointer;">
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @else
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body text-center py-4 text-muted">
                    <i class="bi bi-image fs-1 d-block mb-2"></i>
                    <p class="mb-0">Tidak ada foto dokumentasi</p>
                </div>
            </div>
            @endif

            <!-- Timeline Laporan -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold">Timeline Laporan Kegiatan Ini</h5>
                </div>
                <div class="card-body">
                    @forelse($timelineLaporan as $item)
                    <div class="d-flex gap-3 mb-4 pb-4 {{ !$loop->last ? 'border-bottom' : '' }}">
                        <!-- Timeline Icon -->
                        <div class="flex-shrink-0">
                            <div class="bg-{{ $item->id == $laporan->id ? 'primary' : 'secondary' }} bg-opacity-10 p-3 rounded-circle">
                                <i class="bi bi-clipboard-check text-{{ $item->id == $laporan->id ? 'primary' : 'secondary' }} fs-5"></i>
                            </div>
                        </div>

                        <!-- Timeline Content -->
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-start mb-2">
                                <div>
                                    <div class="fw-semibold">
                                        Laporan Progress - {{ $item->progress_fisik }}%
                                        @if($item->id == $laporan->id)
                                        <span class="badge bg-primary ms-2">Laporan Ini</span>
                                        @endif
                                    </div>
                                    <div class="small text-muted">
                                        <i class="bi bi-calendar3 me-1"></i>
                                        {{ $item->tanggal_laporan->format('d F Y') }}
                                        <span class="mx-2">•</span>
                                        <i class="bi bi-person me-1"></i>
                                        {{ $item->pelapor->nama }}
                                    </div>
                                </div>
                                <span class="badge bg-success">
                                    Rp {{ number_format($item->realisasi_anggaran, 0, ',', '.') }}
                                </span>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mb-2">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" 
                                         style="width: {{ $item->progress_fisik }}%">
                                    </div>
                                </div>
                            </div>

                            <!-- Keterangan Singkat -->
                            @if($item->keterangan)
                            <p class="small text-muted mb-0">
                                {{ Str::limit($item->keterangan, 100) }}
                            </p>
                            @endif

                            <!-- View Button -->
                            @if($item->id != $laporan->id)
                            <a href="{{ route('laporan.show', $item->id) }}" 
                               class="btn btn-sm btn-outline-primary mt-2">
                                Lihat Detail
                            </a>
                            @endif
                        </div>
                    </div>
                    @empty
                    <div class="text-center text-muted py-4">
                        <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                        <p class="mb-0">Belum ada laporan lain</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Right Column: Info Sidebar -->
        <div class="col-lg-4">
            <!-- Info Kegiatan -->
            <div class="card border-0 shadow-sm mb-3">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Info Kegiatan</h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="text-muted small">Nama Kegiatan</label>
                        <div class="fw-semibold">{{ $laporan->kegiatan->nama_kegiatan }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Kode Kegiatan</label>
                        <div class="fw-semibold">{{ $laporan->kegiatan->kode_kegiatan }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Bidang</label>
                        <div>
                            <span class="badge bg-primary">{{ $laporan->kegiatan->bidang }}</span>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Penanggung Jawab</label>
                        <div class="fw-semibold">{{ $laporan->kegiatan->penanggungJawab->nama }}</div>
                    </div>
                    <div class="mb-3">
                        <label class="text-muted small">Progress Kegiatan</label>
                        <div class="progress mb-1" style="height: 8px;">
                            <div class="progress-bar bg-success" 
                                 style="width: {{ $laporan->kegiatan->progress }}%">
                            </div>
                        </div>
                        <small class="text-muted">{{ $laporan->kegiatan->progress }}%</small>
                    </div>
                    <a href="{{ route('kegiatan.show', $laporan->kegiatan->id) }}" 
                       class="btn btn-sm btn-outline-primary w-100">
                        <i class="bi bi-eye me-1"></i>
                        Lihat Detail Kegiatan
                    </a>
                </div>
            </div>

            <!-- Statistik Laporan -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="mb-0 fw-bold">Statistik</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small">Total Laporan</span>
                        <span class="fw-bold">{{ $timelineLaporan->count() }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span class="text-muted small">Dibuat</span>
                        <span class="small">{{ $laporan->created_at->format('d/m/Y H:i') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted small">Terakhir Update</span>
                        <span class="small">{{ $laporan->updated_at->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox2 for Image Gallery -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.min.css" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js"></script>

@endsection