<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Anggaran PUPRD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 5px 0;
        }
        .stats {
            margin-bottom: 20px;
            border: 1px solid #ddd;
            padding: 10px;
            background-color: #f8f9fa;
        }
        .stats-grid {
            display: table;
            width: 100%;
        }
        .stats-row {
            display: table-row;
        }
        .stats-cell {
            display: table-cell;
            padding: 5px;
            width: 25%;
        }
        .stats-cell strong {
            display: block;
            margin-bottom: 3px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #e2efda;
            font-weight: bold;
            font-size: 10px;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 9px;
            display: inline-block;
        }
        .badge-primary { background-color: #0d6efd; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-success { background-color: #198754; color: white; }
        .badge-info { background-color: #0dcaf0; color: black; }
        .text-success { color: #198754; font-weight: bold; }
        .text-warning { color: #856404; font-weight: bold; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9px;
            color: #6c757d;
        }
        .progress-text {
            font-size: 9px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h2>LAPORAN REALISASI ANGGARAN</h2>
        <h3>DINAS PUPRD KOTA TOMOHON</h3>
        <p>Tanggal Cetak: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <!-- Statistics Summary -->
    <div class="stats">
        <div class="stats-grid">
            <div class="stats-row">
                <div class="stats-cell">
                    <strong>Total Anggaran:</strong>
                    <span>Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</span>
                </div>
                <div class="stats-cell">
                    <strong>Total Realisasi:</strong>
                    <span class="text-success">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</span>
                </div>
                <div class="stats-cell">
                    <strong>Sisa Anggaran:</strong>
                    <span class="text-warning">Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}</span>
                </div>
                <div class="stats-cell">
                    <strong>Penyerapan:</strong>
                    <span>{{ number_format($persenPenyerapan, 2) }}%</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <table>
        <thead>
            <tr>
                <th width="4%">No</th>
                <th width="10%">Kode</th>
                <th width="28%">Nama Kegiatan</th>
                <th width="6%">Bidang</th>
                <th width="16%">Anggaran</th>
                <th width="16%">Realisasi</th>
                <th width="14%">Sisa</th>
                <th width="6%">%</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kegiatan as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $item->kode_kegiatan }}</td>
                <td>{{ $item->nama_kegiatan }}</td>
                <td class="text-center">
                    <span class="badge 
                        @if($item->bidang == 'PTR') badge-primary
                        @elseif($item->bidang == 'BM') badge-warning
                        @elseif($item->bidang == 'CK') badge-success
                        @else badge-info
                        @endif">
                        {{ $item->bidang }}
                    </span>
                </td>
                <td class="text-right">Rp {{ number_format($item->anggaran, 0, ',', '.') }}</td>
                <td class="text-right text-success">Rp {{ number_format($item->total_realisasi, 0, ',', '.') }}</td>
                <td class="text-right text-warning">Rp {{ number_format($item->sisa_anggaran, 0, ',', '.') }}</td>
                <td class="text-center progress-text">{{ number_format($item->persen_realisasi, 1) }}%</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr style="background-color: #f8f9fa;">
                <th colspan="4" class="text-right">TOTAL:</th>
                <th class="text-right">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</th>
                <th class="text-right text-success">Rp {{ number_format($totalRealisasi, 0, ',', '.') }}</th>
                <th class="text-right text-warning">Rp {{ number_format($sisaAnggaran, 0, ',', '.') }}</th>
                <th class="text-center">{{ number_format($persenPenyerapan, 1) }}%</th>
            </tr>
        </tfoot>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem Monitoring & Evaluasi PUPRD</p>
        <p>Kota Tomohon - {{ now()->format('Y') }}</p>
    </div>
</body>
</html>
