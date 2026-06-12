<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\LaporanProgress;
use App\Helpers\EvmCalculator;   // ← ADDED
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardKadisController extends Controller
{
    /**
     * Display Dashboard Kadis (Kepala Dinas)
     * Overview semua bidang
     */
    public function index()
    {
        // Overall Statistics
        $stats = [
            'total_kegiatan'   => Kegiatan::count(),
            'kegiatan_selesai' => Kegiatan::where('status', 'selesai')->count(),
            'kegiatan_aktif'   => Kegiatan::where('status', 'pelaksanaan')->count(),
            'total_anggaran'   => Kegiatan::sum('anggaran'),
            'total_realisasi'  => LaporanProgress::sum('realisasi_anggaran'),
            'avg_progress'     => Kegiatan::avg('progress'),
            'total_laporan'    => LaporanProgress::count(),
            'total_staff'      => User::where('role', 'staff')->count(),
        ];

        $stats['sisa_anggaran']    = $stats['total_anggaran'] - $stats['total_realisasi'];
        $stats['persen_penyerapan'] = $stats['total_anggaran'] > 0
            ? ($stats['total_realisasi'] / $stats['total_anggaran']) * 100
            : 0;

        // Statistics per Bidang
        $bidangStats = Kegiatan::select('bidang')
            ->selectRaw('COUNT(*) as total_kegiatan')
            ->selectRaw('SUM(anggaran) as total_anggaran')
            ->selectRaw('AVG(progress) as avg_progress')
            ->selectRaw('SUM(CASE WHEN status = "selesai" THEN 1 ELSE 0 END) as selesai')
            ->selectRaw('SUM(CASE WHEN status = "pelaksanaan" THEN 1 ELSE 0 END) as aktif')
            ->groupBy('bidang')
            ->get()
            ->map(function($item) {
                $item->total_realisasi = LaporanProgress::whereHas('kegiatan', function($q) use ($item) {
                    $q->where('bidang', $item->bidang);
                })->sum('realisasi_anggaran');

                $item->sisa_anggaran    = $item->total_anggaran - $item->total_realisasi;
                $item->persen_penyerapan = $item->total_anggaran > 0
                    ? ($item->total_realisasi / $item->total_anggaran) * 100
                    : 0;

                return $item;
            });

        // Status Distribution
        $statusDistribution = Kegiatan::select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Monthly Progress (Last 6 months)
        $monthlyProgress = Kegiatan::select(DB::raw('YEAR(tanggal_mulai) as tahun'))
            ->selectRaw('MONTH(tanggal_mulai) as bulan')
            ->selectRaw('COUNT(*) as total_kegiatan')
            ->selectRaw('AVG(progress) as avg_progress')
            ->where('tanggal_mulai', '>=', now()->subMonths(6))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // Top 10 Kegiatan by Progress
        $topProgress = Kegiatan::with('penanggungJawab')
            ->orderBy('progress', 'desc')
            ->limit(10)
            ->get();

        // Top 10 Kegiatan by Budget
        $topBudget = Kegiatan::with('penanggungJawab')
            ->orderBy('anggaran', 'desc')
            ->limit(10)
            ->get();

        // Recent Activities
        $recentKegiatan = Kegiatan::with('penanggungJawab')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentLaporan = LaporanProgress::with(['kegiatan', 'pelapor'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Staff Performance
        $staffPerformance = User::where('role', 'staff')
            ->withCount('kegiatanDitangani')
            ->with(['kegiatanDitangani' => function($query) {
                $query->select('penanggung_jawab_id', 'progress', 'status');
            }])
            ->get()
            ->map(function($staff) {
                $staff->total_kegiatan  = $staff->kegiatan_ditangani_count;
                $staff->avg_progress    = $staff->kegiatanDitangani->avg('progress') ?? 0;
                $staff->kegiatan_selesai = $staff->kegiatanDitangani->where('status', 'selesai')->count();
                return $staff;
            })
            ->sortByDesc('avg_progress')
            ->take(10);

        // Critical Kegiatan (Progress < 30% dan status aktif)
        $criticalKegiatan = Kegiatan::with('penanggungJawab')
            ->where('status', 'pelaksanaan')
            ->where('progress', '<', 30)
            ->orderBy('progress', 'asc')
            ->limit(5)
            ->get();

        // ── EVM PORTFOLIO SUMMARY ────────────────────────────────────────
        // Load semua kegiatan aktif beserta laporan untuk batch EVM
        $kegiatanForEvm = Kegiatan::with('laporanProgress')
            ->where('status', '!=', 'dibatalkan')
            ->get();

        $evmSummary = EvmCalculator::calculateBatch($kegiatanForEvm)['summary'];
        // ─────────────────────────────────────────────────────────────────

        return view('dashboard.kadis', compact(
            'stats',
            'bidangStats',
            'statusDistribution',
            'monthlyProgress',
            'topProgress',
            'topBudget',
            'recentKegiatan',
            'recentLaporan',
            'staffPerformance',
            'criticalKegiatan',
            'evmSummary'    // ← ADDED
        ));
    }
}