<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Rekap Kegiatan PUPRD</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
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
        .stats-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #e2efda;
            font-weight: bold;
        }
        .text-center {
            text-align: center;
        }
        .text-right {
            text-align: right;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
        }
        .badge-primary { background-color: #0d6efd; color: white; }
        .badge-warning { background-color: #ffc107; color: black; }
        .badge-success { background-color: #198754; color: white; }
        .badge-info { background-color: #0dcaf0; color: black; }
        .badge-secondary { background-color: #6c757d; color: white; }
        .badge-danger { background-color: #dc3545; color: white; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 10px;
            color: #6c757d;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h2>REKAPITULASI KEGIATAN</h2>
        <h3>DINAS PUPRD KOTA TOMOHON</h3>
        <p>Tanggal Cetak: {{ now()->format('d F Y H:i') }}</p>
    </div>

    <!-- Statistics -->
    <div class="stats">
        <div class="stats-row">
            <strong>Total Kegiatan:</strong>
            <span>{{ $totalKegiatan }} kegiatan</span>
        </div>
        <div class="stats-row">
            <strong>Total Anggaran:</strong>
            <span>Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</span>
        </div>
        <div class="stats-row">
            <strong>Rata-rata Progress:</strong>
            <span>{{ number_format($avgProgress, 1) }}%</span>
        </div>
    </div>

    <!-- Table -->
    <table>
        <thead>
            <tr>
                <th class="text-center" width="5%">No</th>
                <th width="12%">Kode</th>
                <th width="30%">Nama Kegiatan</th>
                <th width="8%">Bidang</th>
                <th width="20%">Penanggung Jawab</th>
                <th width="10%">Status</th>
                <th class="text-center" width="10%">Progress</th>
                <th class="text-right" width="15%">Anggaran</th>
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
                <td>{{ $item->penanggungJawab->nama }}</td>
                <td>
                    <span class="badge 
                        @if($item->status == 'perencanaan') badge-secondary
                        @elseif($item->status == 'pelaksanaan') badge-warning
                        @elseif($item->status == 'selesai') badge-success
                        @else badge-danger
                        @endif">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
                <td class="text-center">{{ $item->progress }}%</td>
                <td class="text-right">Rp {{ number_format($item->anggaran, 0, ',', '.') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data kegiatan</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <th colspan="7" class="text-right">TOTAL ANGGARAN:</th>
                <th class="text-right">Rp {{ number_format($totalAnggaran, 0, ',', '.') }}</th>
            </tr>
        </tfoot>
    </table>

    <!-- Footer -->
    <div class="footer">
        <p>Dokumen ini dicetak secara otomatis dari Sistem Monitoring & Evaluasi PUPRD</p>
    </div>
</body>
</html>
