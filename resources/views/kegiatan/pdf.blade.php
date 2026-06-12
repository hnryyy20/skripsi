<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Kegiatan - {{ $kegiatan->nama_kegiatan }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            font-size: 11pt;
            line-height: 1.6;
            color: #333;
        }

        /* Header */
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 3px solid #0066cc;
            padding-bottom: 10px;
        }

        .header h1 {
            font-size: 16pt;
            color: #0066cc;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 14pt;
            color: #333;
            margin-bottom: 3px;
        }

        .header p {
            font-size: 9pt;
            color: #666;
        }

        /* Kode Kegiatan Badge */
        .kode-badge {
            background: #0066cc;
            color: white;
            padding: 5px 15px;
            border-radius: 3px;
            display: inline-block;
            font-weight: bold;
            margin: 10px 0;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 3px;
            font-size: 10pt;
            font-weight: bold;
            margin-left: 10px;
        }

        .status-selesai { background: #28a745; color: white; }
        .status-pelaksanaan { background: #007bff; color: white; }
        .status-perencanaan { background: #6c757d; color: white; }
        .status-dibatalkan { background: #dc3545; color: white; }

        /* Section */
        .section {
            margin-bottom: 20px;
            page-break-inside: avoid;
        }

        .section-title {
            background: #f8f9fa;
            padding: 8px 12px;
            border-left: 4px solid #0066cc;
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 10px;
        }

        /* Table */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        table.info-table td {
            padding: 6px 10px;
            border-bottom: 1px solid #dee2e6;
        }

        table.info-table td:first-child {
            font-weight: bold;
            width: 35%;
            color: #555;
        }

        table.data-table {
            width: 100%;
            margin-top: 10px;
        }

        table.data-table th {
            background: #0066cc;
            color: white;
            padding: 8px;
            text-align: left;
            font-size: 10pt;
        }

        table.data-table td {
            padding: 6px 8px;
            border-bottom: 1px solid #dee2e6;
            font-size: 10pt;
        }

        table.data-table tr:nth-child(even) {
            background: #f8f9fa;
        }

        /* Progress Bar */
        .progress-container {
            background: #e9ecef;
            border-radius: 10px;
            height: 25px;
            overflow: hidden;
            margin: 10px 0;
        }

        .progress-bar {
            background: #28a745;
            height: 100%;
            text-align: center;
            line-height: 25px;
            color: white;
            font-weight: bold;
            font-size: 10pt;
        }

        /* Stats Grid */
        .stats-grid {
            display: table;
            width: 100%;
            margin: 15px 0;
        }

        .stat-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 10px;
            border: 1px solid #dee2e6;
        }

        .stat-label {
            font-size: 9pt;
            color: #666;
            margin-bottom: 5px;
        }

        .stat-value {
            font-size: 14pt;
            font-weight: bold;
            color: #0066cc;
        }

        /* Alert Box */
        .alert {
            padding: 10px 15px;
            border-radius: 5px;
            margin: 10px 0;
            font-size: 10pt;
        }

        .alert-warning {
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            color: #856404;
        }

        .alert-danger {
            background: #f8d7da;
            border-left: 4px solid #dc3545;
            color: #721c24;
        }

        .alert-success {
            background: #d4edda;
            border-left: 4px solid #28a745;
            color: #155724;
        }

        /* Footer */
        .footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            text-align: center;
            font-size: 8pt;
            color: #999;
            padding: 10px;
            border-top: 1px solid #dee2e6;
        }

        /* Page Break */
        .page-break {
            page-break-after: always;
        }

        /* Signature */
        .signature {
            margin-top: 40px;
            text-align: right;
        }

        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }

        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
    </style>
</head>
<body>

    <!-- Header -->
    <div class="header">
        <h1>PEMERINTAH KOTA TOMOHON</h1>
        <h2>DINAS PEKERJAAN UMUM DAN PENATAAN RUANG DAERAH</h2>
        <p>Jl. [Alamat], Tomohon, Sulawesi Utara | Telp: [Nomor] | Email: puprd@tomohonkota.go.id</p>
    </div>

    <!-- Judul Dokumen -->
    <div style="text-align: center; margin: 20px 0;">
        <h2 style="color: #0066cc; font-size: 14pt;">LAPORAN DETAIL KEGIATAN</h2>
        <div class="kode-badge">{{ $kegiatan->kode_kegiatan }}</div>
        <span class="status-badge status-{{ $kegiatan->status }}">
            {{ strtoupper($kegiatan->status) }}
        </span>
    </div>

    <!-- SECTION 1: INFORMASI KEGIATAN -->
    <div class="section">
        <div class="section-title">📋 INFORMASI KEGIATAN</div>
        <table class="info-table">
            <tr>
                <td>Nama Kegiatan</td>
                <td><strong>{{ $kegiatan->nama_kegiatan }}</strong></td>
            </tr>
            <tr>
                <td>Kode Kegiatan</td>
                <td>{{ $kegiatan->kode_kegiatan }}</td>
            </tr>
            <tr>
                <td>Bidang</td>
                <td>{{ $kegiatan->bidang }}</td>
            </tr>
            <tr>
                <td>Lokasi</td>
                <td>{{ $kegiatan->lokasi }}</td>
            </tr>
            <tr>
                <td>Penanggung Jawab</td>
                <td>{{ $kegiatan->penanggungJawab?->nama }} ({{ $kegiatan->penanggungJawab?->nip }})</td>
            </tr>
            <tr>
                <td>Deskripsi</td>
                <td>{{ $kegiatan->deskripsi ?? '-' }}</td>
            </tr>
        </table>
    </div>

    <!-- SECTION 2: TIMELINE -->
    <div class="section">
        <div class="section-title">📅 TIMELINE PELAKSANAAN</div>
        <table class="info-table">
            <tr>
                <td>Tanggal Mulai</td>
                <td>{{ $kegiatan->tanggal_mulai->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Tanggal Selesai</td>
                <td>{{ $kegiatan->tanggal_selesai->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Durasi</td>
                <td>{{ $totalDays }} hari</td>
            </tr>
            <tr>
                <td>Waktu Berjalan</td>
                <td>{{ $daysElapsed }} hari ({{ round(($daysElapsed / $totalDays) * 100) }}%)</td>
            </tr>
            <tr>
                <td>Sisa Waktu</td>
                <td>
                    @if($daysRemaining > 0)
                        {{ $daysRemaining }} hari
                    @elseif($daysRemaining === 0)
                        Hari terakhir
                    @else
                        <strong style="color: #dc3545;">Terlambat {{ abs($daysRemaining) }} hari</strong>
                    @endif
                </td>
            </tr>
        </table>

        @if($daysRemaining < 0 && $kegiatan->status !== 'selesai')
        <div class="alert alert-danger">
            <strong>⚠ Peringatan:</strong> Kegiatan melewati deadline {{ abs($daysRemaining) }} hari!
        </div>
        @endif
    </div>

    <!-- SECTION 3: PROGRESS & ANGGARAN -->
    <div class="section">
        <div class="section-title">📊 PROGRESS & ANGGARAN</div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-label">Progress Fisik</div>
                <div class="stat-value">{{ $kegiatan->progress }}%</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Alokasi Anggaran</div>
                <div class="stat-value" style="font-size: 10pt;">Rp {{ number_format($kegiatan->anggaran, 0, ',', '.') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Realisasi Anggaran</div>
                <div class="stat-value" style="font-size: 10pt;">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Efisiensi</div>
                <div class="stat-value">{{ round($budgetEfficiency) }}%</div>
            </div>
        </div>

        <!-- Progress Bar -->
        <p style="margin-top: 15px;"><strong>Progress Fisik:</strong></p>
        <div class="progress-container">
            <div class="progress-bar" style="width: {{ $kegiatan->progress }}%;">
                {{ $kegiatan->progress }}%
            </div>
        </div>

        @if($budgetEfficiency > 100)
        <div class="alert alert-danger">
            <strong>⚠ Over Budget:</strong> Realisasi anggaran melebihi alokasi sebesar Rp {{ number_format($totalRealisasi - $kegiatan->anggaran, 0, ',', '.') }}
        </div>
        @elseif($kegiatan->progress >= 100)
        <div class="alert alert-success">
            <strong>✓ Selesai:</strong> Kegiatan telah mencapai 100% dengan efisiensi anggaran {{ round($budgetEfficiency) }}%
        </div>
        @endif
    </div>

    <!-- Page Break -->
    <div class="page-break"></div>

    <!-- SECTION 4: LAPORAN PROGRESS -->
    <div class="section">
        <div class="section-title">📈 RIWAYAT LAPORAN PROGRESS</div>
        
        @if($kegiatan->laporanProgress->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th width="15%">Tanggal</th>
                    <th width="15%">Progress</th>
                    <th width="20%">Realisasi Anggaran</th>
                    <th width="50%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kegiatan->laporanProgress->take(10) as $laporan)
                <tr>
                    <td>{{ $laporan->tanggal_laporan->format('d/m/Y') }}</td>
                    <td>{{ $laporan->progress_fisik }}%</td>
                    <td>Rp {{ number_format($laporan->realisasi_anggaran, 0, ',', '.') }}</td>
                    <td>{{ $laporan->keterangan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        @if($kegiatan->laporanProgress->count() > 10)
        <p style="font-style: italic; font-size: 9pt; color: #666;">
            *Menampilkan 10 laporan terbaru dari {{ $kegiatan->laporanProgress->count() }} total laporan
        </p>
        @endif
        @else
        <p style="text-align: center; color: #999; padding: 20px;">Belum ada laporan progress</p>
        @endif
    </div>

    <!-- SECTION 5: MILESTONES (if exists) -->
    @if($kegiatan->milestones->count() > 0)
    <div class="section">
        <div class="section-title">🚩 MILESTONES</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th width="5%">#</th>
                    <th width="35%">Milestone</th>
                    <th width="15%">Target Date</th>
                    <th width="15%">Progress</th>
                    <th width="30%">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kegiatan->milestones as $milestone)
                <tr>
                    <td>{{ $milestone->urutan }}</td>
                    <td>{{ $milestone->nama_milestone }}</td>
                    <td>{{ $milestone->target_date->format('d/m/Y') }}</td>
                    <td>{{ $milestone->progress_pct }}%</td>
                    <td>
                        <strong>{{ strtoupper($milestone->status) }}</strong>
                        @if($milestone->actual_date)
                        <br><small>(Selesai: {{ $milestone->actual_date->format('d/m/Y') }})</small>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <!-- SECTION 6: EVALUASI (if exists) -->
    @if($kegiatan->evaluasi)
    <div class="section">
        <div class="section-title">⭐ EVALUASI KINERJA</div>
        
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-label">Ketepatan Waktu</div>
                <div class="stat-value">{{ $kegiatan->evaluasi->rating_waktu }}/5</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Kualitas</div>
                <div class="stat-value">{{ $kegiatan->evaluasi->rating_kualitas }}/5</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Anggaran</div>
                <div class="stat-value">{{ $kegiatan->evaluasi->rating_anggaran }}/5</div>
            </div>
            <div class="stat-item">
                <div class="stat-label">Target</div>
                <div class="stat-value">{{ $kegiatan->evaluasi->rating_target }}/5</div>
            </div>
        </div>

        <table class="info-table" style="margin-top: 15px;">
            <tr>
                <td>Score Total</td>
                <td><strong style="font-size: 12pt; color: #0066cc;">{{ $kegiatan->evaluasi->score_total }}/5.0</strong></td>
            </tr>
            <tr>
                <td>Status</td>
                <td><strong style="text-transform: uppercase;">{{ $kegiatan->evaluasi->status }}</strong></td>
            </tr>
            <tr>
                <td>Evaluator</td>
                <td>{{ $kegiatan->evaluasi->evaluator->nama }}</td>
            </tr>
            <tr>
                <td>Tanggal Evaluasi</td>
                <td>{{ $kegiatan->evaluasi->created_at->format('d F Y') }}</td>
            </tr>
            @if($kegiatan->evaluasi->catatan)
            <tr>
                <td>Catatan</td>
                <td>{{ $kegiatan->evaluasi->catatan }}</td>
            </tr>
            @endif
            @if($kegiatan->evaluasi->rekomendasi)
            <tr>
                <td>Rekomendasi</td>
                <td>{{ $kegiatan->evaluasi->rekomendasi }}</td>
            </tr>
            @endif
        </table>
    </div>
    @endif

    <!-- Signature -->
    <div class="signature">
        <div class="signature-box">
            <p>Tomohon, {{ $generatedAt }}</p>
            <p><strong>Dicetak oleh:</strong></p>
            <div class="signature-line">
                <strong>{{ $generatedBy }}</strong>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini digenerate otomatis dari Sistem Monev PUPRD Kota Tomohon pada {{ $generatedAt }}</p>
        <p>Halaman @pageNumber dari @totalPages</p>
    </div>

</body>
</html>