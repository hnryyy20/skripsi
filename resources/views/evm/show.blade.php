@extends('layouts.app')

@section('title', 'Analisis EVM — ' . $kegiatan->kode_kegiatan)

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('kegiatan.index') }}">Kegiatan</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('kegiatan.show', $kegiatan->id) }}">{{ $kegiatan->kode_kegiatan }}</a></li>
                    <li class="breadcrumb-item active">Analisis EVM</li>
                </ol>
            </nav>
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h2 class="fw-bold mb-1">Analisis Earned Value Management</h2>
                    <p class="text-muted mb-0">{{ $kegiatan->nama_kegiatan }}</p>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <button class="btn btn-outline-info btn-sm" type="button"
                            data-bs-toggle="collapse" data-bs-target="#panduanEVM">
                        <i class="bi bi-question-circle me-1"></i>Panduan Membaca
                    </button>
                    <a href="{{ route('evm.dashboard') }}" class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-left me-1"></i>Kembali
                    </a>
                    <a href="{{ route('laporan.byKegiatan', $kegiatan->id) }}" class="btn btn-outline-primary btn-sm">
                        <i class="bi bi-file-earmark-text me-1"></i>Laporan Progress
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══ PANDUAN BACA EVM (collapsible) ══════════════════════════════ --}}
    <div class="collapse mb-4" id="panduanEVM">
        <div class="card border-0 shadow-sm border-start border-4 border-info">
            <div class="card-body">
                <h6 class="fw-bold text-info mb-3">
                    <i class="bi bi-book me-2"></i>Panduan Membaca Analisis EVM
                </h6>
                <div class="row g-3">

                    <div class="col-md-4">
                        <p class="fw-semibold small mb-2 text-primary">📌 Tiga Nilai Dasar</p>
                        <table class="table table-sm table-bordered small mb-0">
                            <tr class="table-light">
                                <th style="width:45px">Istilah</th>
                                <th>Artinya dalam bahasa sederhana</th>
                            </tr>
                            <tr>
                                <td class="fw-bold text-primary">PV</td>
                                <td><strong>Nilai Rencana</strong> — Berapa rupiah nilai pekerjaan yang <em>seharusnya</em> sudah selesai sesuai jadwal hari ini?</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-success">EV</td>
                                <td><strong>Nilai Hasil Nyata</strong> — Berapa rupiah nilai pekerjaan yang <em>benar-benar</em> sudah selesai secara fisik?</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-danger">AC</td>
                                <td><strong>Biaya yang Sudah Keluar</strong> — Total uang yang sudah benar-benar dibayarkan/direalisasikan.</td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-4">
                        <p class="fw-semibold small mb-2 text-primary">📊 Indeks Kinerja (CPI & SPI)</p>
                        <table class="table table-sm table-bordered small mb-0">
                            <tr class="table-light">
                                <th style="width:45px">Istilah</th>
                                <th>Artinya</th>
                            </tr>
                            <tr>
                                <td class="fw-bold">CPI</td>
                                <td>
                                    <strong>Efisiensi Anggaran</strong><br>
                                    CPI = 1.2 → setiap Rp 1 yg keluar menghasilkan Rp 1,20 pekerjaan <span class="text-success">(efisien ✓)</span><br>
                                    CPI = 0.8 → setiap Rp 1 yg keluar hanya menghasilkan Rp 0,80 pekerjaan <span class="text-danger">(boros ✗)</span>
                                </td>
                            </tr>
                            <tr>
                                <td class="fw-bold">SPI</td>
                                <td>
                                    <strong>Kecepatan Pekerjaan</strong><br>
                                    SPI = 1.0 → pekerjaan sesuai jadwal <span class="text-success">(tepat waktu ✓)</span><br>
                                    SPI = 0.7 → pekerjaan baru 70% dari yang seharusnya selesai <span class="text-danger">(terlambat ✗)</span>
                                </td>
                            </tr>
                        </table>
                    </div>

                    <div class="col-md-4">
                        <p class="fw-semibold small mb-2 text-primary">🔮 Nilai Prediksi</p>
                        <table class="table table-sm table-bordered small mb-0">
                            <tr class="table-light">
                                <th style="width:45px">Istilah</th>
                                <th>Artinya</th>
                            </tr>
                            <tr>
                                <td class="fw-bold">EAC</td>
                                <td><strong>Perkiraan Biaya Akhir</strong> — Jika tren saat ini terus berlanjut, berapa total biaya yang akan dihabiskan hingga kegiatan selesai 100%?</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">ETC</td>
                                <td><strong>Sisa Biaya yang Dibutuhkan</strong> — Berapa lagi uang yang masih perlu dikeluarkan untuk menyelesaikan sisa pekerjaan?</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">VAC</td>
                                <td><strong>Selisih Anggaran Akhir</strong> — Perkiraan sisa anggaran (+) atau kekurangan anggaran (−) di akhir kegiatan.</td>
                            </tr>
                            <tr>
                                <td class="fw-bold">TCPI</td>
                                <td><strong>Target Efisiensi ke Depan</strong> — Seberapa efisien penggunaan anggaran harus dijaga untuk menyelesaikan sisa pekerjaan tepat dalam anggaran.</td>
                            </tr>
                        </table>

                        <div class="mt-2">
                            <p class="fw-semibold small mb-1 text-primary">🏅 Arti Grade</p>
                            <div class="d-flex flex-wrap gap-1">
                                <span class="badge bg-success px-2 py-1" style="font-size:11px">A = Sangat Baik</span>
                                <span class="badge bg-primary px-2 py-1" style="font-size:11px">B = Baik</span>
                                <span class="badge bg-warning text-dark px-2 py-1" style="font-size:11px">C = Cukup</span>
                                <span class="badge bg-danger px-2 py-1" style="font-size:11px">D = Perlu Perhatian</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Info Header --}}
    <div class="card border-0 shadow-sm mb-4 border-start border-4 border-primary">
        <div class="card-body py-3">
            <div class="row g-3 align-items-center">
                <div class="col-md-3 col-6">
                    <small class="text-muted d-block">
                        Anggaran Kontrak (BAC)
                        <i class="bi bi-question-circle text-info ms-1"
                           data-bs-toggle="tooltip"
                           title="BAC (Budget at Completion) — Total anggaran kontrak dari awal hingga kegiatan selesai 100%"></i>
                    </small>
                    <strong>Rp {{ number_format($kegiatan->anggaran, 0, ',', '.') }}</strong>
                </div>
                <div class="col-md-2 col-6">
                    <small class="text-muted d-block">Progress Fisik</small>
                    <strong>{{ $kegiatan->progress }}%</strong>
                </div>
                <div class="col-md-2 col-6">
                    <small class="text-muted d-block">Tanggal Mulai</small>
                    <strong>{{ \Carbon\Carbon::parse($kegiatan->tanggal_mulai)->format('d/m/Y') }}</strong>
                </div>
                <div class="col-md-2 col-6">
                    <small class="text-muted d-block">Target Selesai</small>
                    <strong>{{ \Carbon\Carbon::parse($kegiatan->tanggal_selesai)->format('d/m/Y') }}</strong>
                </div>
                <div class="col-md-3 col-6">
                    <small class="text-muted d-block">Total Laporan</small>
                    <strong>{{ $laporanHistory->count() }} laporan</strong>
                </div>
            </div>
        </div>
    </div>

    {{-- EVM Card --}}
    @include('components.evm-card', ['evm' => $evm, 'compact' => false])

    {{-- ═══ PENJELASAN HASIL EVM ══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 py-3">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-chat-text me-2 text-success"></i>
                Ringkasan Kondisi Kegiatan Saat Ini
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-3">

                {{-- Kondisi anggaran --}}
                <div class="col-md-6">
                    <div class="p-3 rounded border {{ $evm['CPI'] >= 1 ? 'border-success bg-success bg-opacity-10' : 'border-danger bg-danger bg-opacity-10' }}">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-{{ $evm['CPI'] >= 1 ? 'check-circle-fill text-success' : 'exclamation-triangle-fill text-danger' }} fs-5"></i>
                            <strong>Kondisi Anggaran</strong>
                        </div>
                        @if($evm['CPI'] >= 1)
                            <p class="mb-1 small">
                                ✓ <strong>Anggaran Efisien</strong> — Nilai CPI {{ $evm['CPI'] }} menunjukkan
                                setiap Rp 1 yang dikeluarkan menghasilkan Rp {{ $evm['CPI'] }} nilai pekerjaan.
                            </p>
                            <p class="mb-0 small text-muted">
                                Perkiraan biaya akhir <strong>Rp {{ number_format($evm['EAC'], 0, ',', '.') }}</strong>
                                — lebih hemat dari anggaran kontrak.
                            </p>
                        @else
                            <p class="mb-1 small">
                                ⚠ <strong>Anggaran Melebihi Rencana</strong> — Nilai CPI {{ $evm['CPI'] }} menunjukkan
                                setiap Rp 1 yang dikeluarkan hanya menghasilkan Rp {{ $evm['CPI'] }} nilai pekerjaan.
                            </p>
                            <p class="mb-0 small text-muted">
                                Perkiraan biaya akhir <strong class="text-danger">Rp {{ number_format($evm['EAC'], 0, ',', '.') }}</strong>
                                — melebihi anggaran kontrak. Perlu evaluasi efisiensi pengeluaran.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- Kondisi jadwal --}}
                <div class="col-md-6">
                    <div class="p-3 rounded border {{ $evm['SPI'] >= 1 ? 'border-success bg-success bg-opacity-10' : 'border-warning bg-warning bg-opacity-10' }}">
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <i class="bi bi-{{ $evm['SPI'] >= 1 ? 'check-circle-fill text-success' : 'clock-history text-warning' }} fs-5"></i>
                            <strong>Kondisi Jadwal</strong>
                        </div>
                        @if($evm['SPI'] >= 1)
                            <p class="mb-1 small">
                                ✓ <strong>Tepat / Lebih Cepat dari Jadwal</strong> — Nilai SPI {{ $evm['SPI'] }} menunjukkan
                                kemajuan pekerjaan sesuai atau melampaui target waktu yang direncanakan.
                            </p>
                        @else
                            <p class="mb-1 small">
                                ⚠ <strong>Pekerjaan Terlambat</strong> — Nilai SPI {{ $evm['SPI'] }} menunjukkan
                                kemajuan fisik baru {{ round($evm['SPI'] * 100) }}% dari yang seharusnya sudah selesai.
                            </p>
                            <p class="mb-0 small text-muted">
                                Perlu percepatan pelaksanaan agar target penyelesaian tercapai tepat waktu.
                            </p>
                        @endif
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- S-Curve --}}
    @if(count($chartData['labels']) > 0)
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-graph-up me-2 text-primary"></i>
                Grafik S-Curve: Rencana vs Hasil vs Biaya
            </h5>
            <small class="text-muted">
                <span class="text-primary fw-semibold">━ Garis Biru (PV)</span> = Nilai rencana &nbsp;|&nbsp;
                <span class="text-success fw-semibold">━ Garis Hijau (EV)</span> = Nilai hasil fisik &nbsp;|&nbsp;
                <span class="text-danger fw-semibold">- - Garis Merah (AC)</span> = Biaya yang sudah keluar
            </small>
        </div>
        <div class="card-body">
            <div class="alert alert-light border small py-2 mb-3">
                <i class="bi bi-info-circle text-info me-2"></i>
                <strong>Cara membaca grafik:</strong>
                Jika garis hijau (EV) <em>di atas</em> garis biru (PV) → pekerjaan lebih cepat dari jadwal.
                Jika garis merah (AC) <em>di bawah</em> garis hijau (EV) → anggaran efisien.
            </div>
            <canvas id="sCurveChart" height="100"></canvas>
        </div>
    </div>
    @endif

    {{-- Riwayat EVM per Laporan --}}
    @if($laporanHistory->count() > 0)
    <div class="card border-0 shadow-sm mt-4">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-table me-2 text-warning"></i>
                Riwayat Perhitungan EVM per Laporan
            </h5>
            <small class="text-muted">
                Menunjukkan perkembangan kinerja kegiatan dari laporan pertama hingga terbaru
            </small>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Tanggal</th>
                            <th class="text-center">Progress</th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="PV (Nilai Rencana) — Nilai pekerjaan yang seharusnya selesai sesuai jadwal pada tanggal tersebut">
                                PV <i class="bi bi-question-circle text-info" style="font-size:9px"></i>
                            </th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="EV (Nilai Hasil) — Nilai pekerjaan yang benar-benar selesai secara fisik">
                                EV <i class="bi bi-question-circle text-info" style="font-size:9px"></i>
                            </th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="AC (Biaya Nyata) — Total realisasi anggaran yang sudah dikeluarkan">
                                AC <i class="bi bi-question-circle text-info" style="font-size:9px"></i>
                            </th>
                            <th class="text-center"
                                data-bs-toggle="tooltip"
                                title="CPI ≥ 1.0 = efisien (hijau) | CPI < 1.0 = boros (merah)">
                                CPI <i class="bi bi-question-circle text-info" style="font-size:9px"></i>
                            </th>
                            <th class="text-center"
                                data-bs-toggle="tooltip"
                                title="SPI ≥ 1.0 = tepat/lebih cepat jadwal (hijau) | SPI < 1.0 = terlambat (merah)">
                                SPI <i class="bi bi-question-circle text-info" style="font-size:9px"></i>
                            </th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="EAC (Perkiraan Biaya Akhir) — Prediksi total biaya jika tren ini terus berlanjut">
                                EAC <i class="bi bi-question-circle text-info" style="font-size:9px"></i>
                            </th>
                            <th class="text-center">Grade</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php $cumAC = 0; @endphp
                        @foreach($laporanHistory as $laporan)
                        @php
                            $cumAC += (float) $laporan->realisasi_anggaran;
                            $rowEvm = \App\Helpers\EvmCalculator::calculate(
                                (float) $kegiatan->anggaran,
                                $kegiatan->tanggal_mulai,
                                $kegiatan->tanggal_selesai,
                                (float) $laporan->progress_fisik,
                                $cumAC,
                                $laporan->tanggal_laporan
                            );
                        @endphp
                        <tr>
                            <td class="ps-3 small">{{ \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d/m/Y') }}</td>
                            <td class="small text-center">{{ $laporan->progress_fisik }}%</td>
                            <td class="small text-end">Rp {{ number_format($rowEvm['PV']/1000000, 1) }}jt</td>
                            <td class="small text-end">Rp {{ number_format($rowEvm['EV']/1000000, 1) }}jt</td>
                            <td class="small text-end">Rp {{ number_format($rowEvm['AC']/1000000, 1) }}jt</td>
                            <td class="small fw-bold text-center {{ $rowEvm['CPI'] >= 1 ? 'text-success' : 'text-danger' }}"
                                data-bs-toggle="tooltip"
                                title="{{ $rowEvm['CPI'] >= 1 ? '✓ Efisien' : '⚠ Boros' }} — CPI {{ $rowEvm['CPI'] }}">
                                {{ $rowEvm['CPI'] }}
                            </td>
                            <td class="small fw-bold text-center {{ $rowEvm['SPI'] >= 1 ? 'text-success' : 'text-danger' }}"
                                data-bs-toggle="tooltip"
                                title="{{ $rowEvm['SPI'] >= 1 ? '✓ Tepat/Lebih Cepat' : '⚠ Terlambat' }} — SPI {{ $rowEvm['SPI'] }}">
                                {{ $rowEvm['SPI'] }}
                            </td>
                            <td class="small text-end">Rp {{ number_format($rowEvm['EAC']/1000000, 1) }}jt</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $rowEvm['performance_color'] }}"
                                      style="font-size:10px"
                                      data-bs-toggle="tooltip"
                                      title="Grade {{ $rowEvm['performance_grade'] }}: @switch($rowEvm['performance_grade']) @case('A') Sangat Baik @break @case('B') Baik @break @case('C') Cukup @break @default Perlu Perhatian @endswitch">
                                    {{ $rowEvm['performance_grade'] }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-info mt-4">
        <i class="bi bi-info-circle me-2"></i>
        Belum ada laporan progress. Tambah laporan untuk melihat riwayat perhitungan EVM.
    </div>
    @endif

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el, { html: false });
    });
});
</script>

@if(count($chartData['labels']) > 0)
<script>
const ctx = document.getElementById('sCurveChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: @json($chartData['labels']),
        datasets: [
            {
                label: 'Planned Value / Nilai Rencana (PV)',
                data: @json($chartData['pvData']),
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.08)',
                fill: true,
                tension: 0.4,
                pointRadius: 5,
            },
            {
                label: 'Earned Value / Nilai Hasil Fisik (EV)',
                data: @json($chartData['evData']),
                borderColor: '#198754',
                backgroundColor: 'rgba(25,135,84,0.08)',
                fill: false,
                tension: 0.4,
                pointRadius: 5,
            },
            {
                label: 'Actual Cost / Biaya Nyata (AC)',
                data: @json($chartData['acData']),
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.08)',
                fill: false,
                tension: 0.4,
                borderDash: [5, 5],
                pointRadius: 5,
            },
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'index', intersect: false },
        plugins: {
            legend: { position: 'top' },
            tooltip: {
                callbacks: {
                    label: (ctx) => `${ctx.dataset.label}: Rp ${new Intl.NumberFormat('id-ID').format(ctx.parsed.y)}`
                }
            }
        },
        scales: {
            y: {
                ticks: {
                    callback: (v) => 'Rp ' + new Intl.NumberFormat('id-ID').format(v)
                }
            }
        }
    }
});
</script>
@endif
@endpush