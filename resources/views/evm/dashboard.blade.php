@extends('layouts.app')

@section('title', 'Dashboard EVM')

@section('content')
<div class="container-fluid py-4">

    {{-- Header --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <div>
                    <h2 class="fw-bold mb-1">Dashboard Earned Value Management</h2>
                    <p class="text-muted mb-0">Analisis kinerja portfolio seluruh kegiatan PUPRD</p>
                </div>
                {{-- Tombol panduan --}}
                <button class="btn btn-outline-info btn-sm" type="button"
                        data-bs-toggle="collapse" data-bs-target="#panduanBaca">
                    <i class="bi bi-question-circle me-1"></i>Panduan Membaca Halaman Ini
                </button>
            </div>
        </div>
    </div>

    {{-- ═══ PANDUAN BACA (collapsible) ══════════════════════════════════════ --}}
    <div class="collapse mb-4" id="panduanBaca">
        <div class="card border-0 shadow-sm border-start border-4 border-info">
            <div class="card-body">
                <h6 class="fw-bold text-info mb-3">
                    <i class="bi bi-book me-2"></i>Panduan Membaca Halaman Ini
                </h6>
                <div class="row g-3">

                    <div class="col-md-4">
                        <p class="fw-bold small mb-2 text-primary">📊 Kartu Ringkasan Portfolio</p>
                        <ul class="small text-muted ps-3 mb-0">
                            <li class="mb-1">
                                <strong>Portfolio CPI</strong> — Indeks efisiensi anggaran seluruh kegiatan.
                                Nilai <span class="text-success fw-bold">≥ 1.0</span> artinya anggaran efisien.
                                Nilai <span class="text-danger fw-bold">&lt; 1.0</span> artinya anggaran boros.
                            </li>
                            <li class="mb-1">
                                <strong>Portfolio SPI</strong> — Indeks kecepatan pekerjaan seluruh kegiatan.
                                Nilai <span class="text-success fw-bold">≥ 1.0</span> artinya pekerjaan tepat atau lebih cepat dari jadwal.
                                Nilai <span class="text-danger fw-bold">&lt; 1.0</span> artinya pekerjaan terlambat.
                            </li>
                            <li class="mb-1">
                                <strong>On Track</strong> — Jumlah kegiatan yang anggaran efisien DAN jadwal tepat (CPI ≥ 1 dan SPI ≥ 1).
                            </li>
                            <li class="mb-1">
                                <strong>Over Budget</strong> — Jumlah kegiatan yang realisasi biayanya melebihi nilai pekerjaan yang dihasilkan.
                            </li>
                            <li class="mb-1">
                                <strong>Behind Schedule</strong> — Jumlah kegiatan yang kemajuan fisiknya tertinggal dari jadwal rencana.
                            </li>
                            <li class="mb-1">
                                <strong>Total BAC</strong> — Total seluruh anggaran kontrak dari semua kegiatan.
                                <strong>EAC</strong> = perkiraan total biaya akhir yang akan dihabiskan.
                            </li>
                        </ul>
                    </div>

                    <div class="col-md-4">
                        <p class="fw-bold small mb-2 text-primary">📋 Kolom Tabel Kegiatan</p>
                        <ul class="small text-muted ps-3 mb-0">
                            <li class="mb-1">
                                <strong>PV (Planned Value)</strong> — Nilai pekerjaan yang <em>seharusnya</em> sudah selesai sesuai jadwal, dinyatakan dalam rupiah.
                            </li>
                            <li class="mb-1">
                                <strong>EV (Earned Value)</strong> — Nilai pekerjaan yang <em>benar-benar</em> sudah selesai secara fisik, dinyatakan dalam rupiah.
                            </li>
                            <li class="mb-1">
                                <strong>AC (Actual Cost)</strong> — Total uang yang sudah <em>benar-benar dikeluarkan/direalisasikan</em> hingga saat ini.
                            </li>
                            <li class="mb-1">
                                <strong>CPI</strong> — Setiap Rp 1 yang dikeluarkan menghasilkan nilai pekerjaan berapa?
                                Contoh: CPI 1.2 artinya setiap Rp 1 menghasilkan Rp 1,20 pekerjaan (efisien).
                            </li>
                            <li class="mb-1">
                                <strong>SPI</strong> — Seberapa cepat pekerjaan berjalan dibanding rencana?
                                Contoh: SPI 0.8 artinya pekerjaan baru 80% dari yang seharusnya sudah selesai.
                            </li>
                            <li class="mb-1">
                                <strong>EAC (Perkiraan Biaya Akhir)</strong> — Prediksi total biaya yang akan dihabiskan hingga kegiatan selesai 100%.
                                Jika EAC &gt; anggaran kontrak, berarti diperkirakan akan kekurangan anggaran.
                            </li>
                        </ul>
                    </div>

                    <div class="col-md-4">
                        <p class="fw-bold small mb-2 text-primary">🏅 Arti Grade Kinerja</p>
                        <div class="d-flex flex-column gap-2">
                            <div class="p-2 rounded" style="background:#DCFCE7">
                                <span class="badge bg-success me-2">A — Sangat Baik</span>
                                <span class="small text-success">Anggaran efisien <strong>DAN</strong> pekerjaan tepat/lebih cepat jadwal</span>
                            </div>
                            <div class="p-2 rounded" style="background:#DBEAFE">
                                <span class="badge bg-primary me-2">B — Baik</span>
                                <span class="small text-primary">Anggaran efisien, tapi pekerjaan sedikit terlambat</span>
                            </div>
                            <div class="p-2 rounded" style="background:#FEF9C3">
                                <span class="badge bg-warning text-dark me-2">C — Cukup</span>
                                <span class="small text-warning-emphasis">Pekerjaan cepat, tapi anggaran sedikit boros</span>
                            </div>
                            <div class="p-2 rounded" style="background:#FEE2E2">
                                <span class="badge bg-danger me-2">D — Perlu Perhatian</span>
                                <span class="small text-danger">Anggaran boros <strong>DAN</strong> pekerjaan terlambat — segera evaluasi</span>
                            </div>
                        </div>

                        <div class="alert alert-warning mt-3 mb-0 py-2 small">
                            <i class="bi bi-lightbulb me-1"></i>
                            <strong>Tips:</strong> Klik tombol <i class="bi bi-graph-up"></i> di kolom Aksi
                            untuk melihat analisis lengkap dan grafik S-Curve setiap kegiatan.
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- Filter --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body py-3">
            <form method="GET" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label small text-muted">Bidang</label>
                    <select name="bidang" class="form-select form-select-sm">
                        <option value="">Semua Bidang</option>
                        @foreach(['PTR','BM','CK','SDA'] as $b)
                        <option value="{{ $b }}" {{ request('bidang') == $b ? 'selected' : '' }}>{{ $b }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">Tahun</label>
                    <select name="tahun" class="form-select form-select-sm">
                        <option value="">Semua Tahun</option>
                        @foreach($tahunList as $t)
                        <option value="{{ $t }}" {{ request('tahun') == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary btn-sm w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('evm.dashboard') }}" class="btn btn-outline-secondary btn-sm w-100">
                        <i class="bi bi-arrow-clockwise me-1"></i>Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ═══ PORTFOLIO SUMMARY CARDS ══════════════════════════════════════ --}}
    @php $s = $evmBatch['summary']; @endphp
    <div class="row g-3 mb-4">

        {{-- Portfolio CPI --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body py-3">
                    <p class="text-muted small mb-1">
                        Portfolio CPI
                        <i class="bi bi-question-circle text-info ms-1"
                           data-bs-toggle="tooltip" data-bs-placement="top"
                           title="Indeks Efisiensi Biaya seluruh kegiatan. ≥ 1.0 = anggaran efisien. < 1.0 = anggaran boros."></i>
                    </p>
                    <h4 class="fw-bold {{ $s['portfolio_CPI'] >= 1 ? 'text-success' : 'text-danger' }} mb-0">
                        {{ $s['portfolio_CPI'] }}
                    </h4>
                    <small class="text-muted">
                        {{ $s['portfolio_CPI'] >= 1 ? '✓ Efisien' : '⚠ Perlu Perhatian' }}
                    </small>
                </div>
            </div>
        </div>

        {{-- Portfolio SPI --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body py-3">
                    <p class="text-muted small mb-1">
                        Portfolio SPI
                        <i class="bi bi-question-circle text-info ms-1"
                           data-bs-toggle="tooltip" data-bs-placement="top"
                           title="Indeks Kecepatan Pekerjaan seluruh kegiatan. ≥ 1.0 = tepat atau lebih cepat jadwal. < 1.0 = terlambat."></i>
                    </p>
                    <h4 class="fw-bold {{ $s['portfolio_SPI'] >= 1 ? 'text-success' : 'text-danger' }} mb-0">
                        {{ $s['portfolio_SPI'] }}
                    </h4>
                    <small class="text-muted">
                        {{ $s['portfolio_SPI'] >= 1 ? '✓ Tepat Jadwal' : '⚠ Terlambat' }}
                    </small>
                </div>
            </div>
        </div>

        {{-- On Track --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body py-3">
                    <p class="text-muted small mb-1">
                        On Track
                        <i class="bi bi-question-circle text-info ms-1"
                           data-bs-toggle="tooltip" data-bs-placement="top"
                           title="Kegiatan yang berjalan BAIK: anggaran efisien DAN tidak terlambat (CPI ≥ 1 dan SPI ≥ 1)."></i>
                    </p>
                    <h4 class="fw-bold text-success mb-0">{{ $s['count_on_track'] }}</h4>
                    <small class="text-muted">kegiatan berjalan baik</small>
                </div>
            </div>
        </div>

        {{-- Over Budget --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body py-3">
                    <p class="text-muted small mb-1">
                        Over Budget
                        <i class="bi bi-question-circle text-info ms-1"
                           data-bs-toggle="tooltip" data-bs-placement="top"
                           title="Kegiatan yang biaya realisasinya melebihi nilai pekerjaan yang dihasilkan. Perlu evaluasi penggunaan anggaran."></i>
                    </p>
                    <h4 class="fw-bold text-danger mb-0">{{ $s['count_over_budget'] }}</h4>
                    <small class="text-muted">kegiatan boros anggaran</small>
                </div>
            </div>
        </div>

        {{-- Behind Schedule --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body py-3">
                    <p class="text-muted small mb-1">
                        Behind Schedule
                        <i class="bi bi-question-circle text-info ms-1"
                           data-bs-toggle="tooltip" data-bs-placement="top"
                           title="Kegiatan yang kemajuan fisiknya tertinggal dari target jadwal. Perlu percepatan pelaksanaan."></i>
                    </p>
                    <h4 class="fw-bold text-warning mb-0">{{ $s['count_behind_sched'] }}</h4>
                    <small class="text-muted">kegiatan terlambat</small>
                </div>
            </div>
        </div>

        {{-- Total BAC & EAC --}}
        <div class="col-xl-2 col-md-4 col-6">
            <div class="card border-0 shadow-sm text-center h-100">
                <div class="card-body py-3">
                    <p class="text-muted small mb-1">
                        Total Anggaran
                        <i class="bi bi-question-circle text-info ms-1"
                           data-bs-toggle="tooltip" data-bs-placement="top"
                           title="BAC = Total anggaran kontrak semua kegiatan. EAC = Perkiraan total biaya akhir yang akan dihabiskan jika tren saat ini berlanjut."></i>
                    </p>
                    <h6 class="fw-bold text-primary mb-0">
                        Rp {{ number_format($s['total_BAC']/1000000, 0) }}jt
                    </h6>
                    <small class="text-muted">
                        Perkiraan akhir: Rp {{ number_format($s['portfolio_EAC']/1000000, 0) }}jt
                    </small>
                </div>
            </div>
        </div>

    </div>

    {{-- ═══ CHART CPI/SPI per Kegiatan ══════════════════════════════════ --}}
    @if(count($portfolioChartData['labels']) > 0)
    <div class="row g-3 mb-4">
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-bar-chart me-2 text-primary"></i>CPI per Kegiatan
                    </h6>
                    <small class="text-muted">
                        Batang <span class="text-success fw-bold">hijau</span> = anggaran efisien (≥ 1.0) &nbsp;|&nbsp;
                        Batang <span class="text-danger fw-bold">merah</span> = anggaran boros (&lt; 1.0)
                    </small>
                </div>
                <div class="card-body"><canvas id="cpiChart" height="200"></canvas></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3">
                    <h6 class="fw-bold mb-0">
                        <i class="bi bi-bar-chart me-2 text-warning"></i>SPI per Kegiatan
                    </h6>
                    <small class="text-muted">
                        Batang <span class="text-success fw-bold">hijau</span> = tepat/lebih cepat jadwal (≥ 1.0) &nbsp;|&nbsp;
                        Batang <span class="text-warning fw-bold">kuning</span> = terlambat (&lt; 1.0)
                    </small>
                </div>
                <div class="card-body"><canvas id="spiChart" height="200"></canvas></div>
            </div>
        </div>
    </div>
    @endif

    {{-- ═══ TABEL SEMUA KEGIATAN ══════════════════════════════════════════ --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0">
                    <i class="bi bi-table me-2"></i>Rekap EVM Semua Kegiatan
                    <span class="badge bg-secondary ms-2">{{ $s['count_total'] }}</span>
                </h5>
                <small class="text-muted d-none d-md-block">
                    <i class="bi bi-info-circle me-1 text-info"></i>
                    Arahkan kursor ke judul kolom untuk melihat penjelasan
                </small>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-sm mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Kode</th>
                            <th>Nama Kegiatan</th>
                            <th class="text-center">Bidang</th>
                            <th class="text-center">Progress</th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="PV (Nilai Rencana) — Nilai pekerjaan yang seharusnya sudah selesai sesuai jadwal">
                                PV <i class="bi bi-question-circle text-info" style="font-size:10px"></i>
                            </th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="EV (Nilai Hasil) — Nilai pekerjaan yang benar-benar sudah selesai secara fisik">
                                EV <i class="bi bi-question-circle text-info" style="font-size:10px"></i>
                            </th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="AC (Biaya Nyata) — Total uang yang sudah benar-benar dikeluarkan/direalisasikan">
                                AC <i class="bi bi-question-circle text-info" style="font-size:10px"></i>
                            </th>
                            <th class="text-center"
                                data-bs-toggle="tooltip"
                                title="CPI (Indeks Efisiensi Biaya) — ≥ 1.0 artinya efisien (hijau), < 1.0 artinya boros (merah)">
                                CPI <i class="bi bi-question-circle text-info" style="font-size:10px"></i>
                            </th>
                            <th class="text-center"
                                data-bs-toggle="tooltip"
                                title="SPI (Indeks Kecepatan Jadwal) — ≥ 1.0 artinya tepat/lebih cepat (hijau), < 1.0 artinya terlambat (kuning)">
                                SPI <i class="bi bi-question-circle text-info" style="font-size:10px"></i>
                            </th>
                            <th class="text-end"
                                data-bs-toggle="tooltip"
                                title="EAC (Perkiraan Biaya Akhir) — Prediksi total biaya yang akan dihabiskan hingga kegiatan selesai 100%. Merah jika melebihi anggaran.">
                                EAC <i class="bi bi-question-circle text-info" style="font-size:10px"></i>
                            </th>
                            <th class="text-center"
                                data-bs-toggle="tooltip"
                                title="Grade Kinerja: A=Sangat Baik, B=Baik, C=Cukup, D=Perlu Perhatian">
                                Grade <i class="bi bi-question-circle text-info" style="font-size:10px"></i>
                            </th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($evmBatch['results'] as $row)
                        <tr>
                            <td class="ps-3 small fw-semibold">{{ $row['kode_kegiatan'] }}</td>
                            <td class="small">{{ \Illuminate\Support\Str::limit($row['nama_kegiatan'], 35) }}</td>
                            <td class="text-center">
                                <span class="badge
                                    @if($row['bidang']=='PTR') bg-primary
                                    @elseif($row['bidang']=='BM') bg-warning text-dark
                                    @elseif($row['bidang']=='CK') bg-success
                                    @else bg-info text-dark @endif"
                                    style="font-size:10px">{{ $row['bidang'] }}</span>
                            </td>
                            <td class="text-center small">{{ $row['progress_percent'] }}%</td>
                            <td class="text-end small">Rp {{ number_format($row['PV']/1000000,1) }}jt</td>
                            <td class="text-end small">Rp {{ number_format($row['EV']/1000000,1) }}jt</td>
                            <td class="text-end small">Rp {{ number_format($row['AC']/1000000,1) }}jt</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $row['CPI'] >= 1 ? 'success' : 'danger' }}"
                                      style="font-size:11px"
                                      data-bs-toggle="tooltip"
                                      title="{{ $row['CPI'] >= 1 ? 'Efisien: setiap Rp 1 menghasilkan Rp '.$row['CPI'].' nilai pekerjaan' : 'Boros: setiap Rp 1 hanya menghasilkan Rp '.$row['CPI'].' nilai pekerjaan' }}">
                                    {{ $row['CPI'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $row['SPI'] >= 1 ? 'success' : 'warning' }} {{ $row['SPI'] < 1 ? 'text-dark' : '' }}"
                                      style="font-size:11px"
                                      data-bs-toggle="tooltip"
                                      title="{{ $row['SPI'] >= 1 ? 'Tepat/Lebih cepat dari jadwal' : 'Terlambat: pekerjaan baru '.round($row['SPI']*100).'% dari yang seharusnya selesai' }}">
                                    {{ $row['SPI'] }}
                                </span>
                            </td>
                            <td class="text-end small {{ $row['EAC'] > $row['bac'] ? 'text-danger fw-bold' : 'text-success' }}"
                                data-bs-toggle="tooltip"
                                title="{{ $row['EAC'] > $row['bac'] ? '⚠ Diperkirakan melebihi anggaran kontrak!' : '✓ Diperkirakan selesai dalam anggaran' }}">
                                Rp {{ number_format($row['EAC']/1000000,1) }}jt
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $row['performance_color'] }}"
                                      data-bs-toggle="tooltip"
                                      title="Grade {{ $row['performance_grade'] }}: @switch($row['performance_grade']) @case('A') Sangat Baik — Anggaran efisien DAN tepat jadwal @break @case('B') Baik — Anggaran efisien, sedikit terlambat @break @case('C') Cukup — Pekerjaan cepat tapi anggaran boros @break @default Perlu Perhatian — Anggaran boros DAN terlambat @endswitch">
                                    {{ $row['performance_grade'] }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('evm.show', $row['kegiatan_id']) }}"
                                   class="btn btn-sm btn-outline-primary" style="font-size:11px"
                                   title="Lihat Analisis EVM Lengkap">
                                    <i class="bi bi-graph-up"></i>
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center py-4 text-muted">Belum ada data kegiatan</td>
                        </tr>
                        @endforelse
                    </tbody>
                    <tfoot class="table-light">
                        <tr class="fw-bold">
                            <td colspan="4" class="text-end ps-3 small">PORTFOLIO TOTAL:</td>
                            <td class="text-end small">Rp {{ number_format($s['total_PV']/1000000,1) }}jt</td>
                            <td class="text-end small">Rp {{ number_format($s['total_EV']/1000000,1) }}jt</td>
                            <td class="text-end small">Rp {{ number_format($s['total_AC']/1000000,1) }}jt</td>
                            <td class="text-center">
                                <span class="badge bg-{{ $s['portfolio_CPI'] >= 1 ? 'success':'danger' }}">{{ $s['portfolio_CPI'] }}</span>
                            </td>
                            <td class="text-center">
                                <span class="badge bg-{{ $s['portfolio_SPI'] >= 1 ? 'success':'warning' }} {{ $s['portfolio_SPI'] < 1 ? 'text-dark':'' }}">{{ $s['portfolio_SPI'] }}</span>
                            </td>
                            <td class="text-end small">Rp {{ number_format($s['portfolio_EAC']/1000000,1) }}jt</td>
                            <td colspan="2"></td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
// Aktifkan semua tooltip Bootstrap
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach(function (el) {
        new bootstrap.Tooltip(el, { html: false });
    });
});
</script>

@if(count($portfolioChartData['labels']) > 0)
<script>
const labels  = @json($portfolioChartData['labels']);
const cpiData = @json($portfolioChartData['cpiData']);
const spiData = @json($portfolioChartData['spiData']);

const cpiColors = cpiData.map(v => v >= 1 ? '#198754' : '#dc3545');
const spiColors = spiData.map(v => v >= 1 ? '#198754' : '#ffc107');

const baseOptions = {
    responsive: true,
    plugins: { legend: { display: false } },
    scales: {
        y: { min: 0, max: Math.max(...[...cpiData,...spiData], 1.5), ticks: { stepSize: 0.25 } },
        x: { ticks: { font: { size: 10 } } }
    }
};

const annotationPlugin = {
    afterDraw(chart) {
        const { ctx, chartArea: { left, right }, scales: { y } } = chart;
        const y1 = y.getPixelForValue(1);
        ctx.save();
        ctx.strokeStyle = '#dc3545';
        ctx.lineWidth = 1.5;
        ctx.setLineDash([6, 3]);
        ctx.beginPath(); ctx.moveTo(left, y1); ctx.lineTo(right, y1); ctx.stroke();
        ctx.restore();
    }
};

new Chart(document.getElementById('cpiChart').getContext('2d'), {
    type: 'bar',
    data: { labels, datasets: [{ data: cpiData, backgroundColor: cpiColors }] },
    options: baseOptions,
    plugins: [annotationPlugin],
});

new Chart(document.getElementById('spiChart').getContext('2d'), {
    type: 'bar',
    data: { labels, datasets: [{ data: spiData, backgroundColor: spiColors }] },
    options: baseOptions,
    plugins: [annotationPlugin],
});
</script>
@endif
@endpush