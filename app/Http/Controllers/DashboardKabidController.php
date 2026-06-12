<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\LaporanProgress;
use App\Helpers\EvmCalculator;   // ← ADDED
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardKabidController extends Controller
{
    /**
     * Display Dashboard Kabid (Kepala Bidang)
     * Show statistics and kegiatan filtered by user's bidang
     */
    public function index()
    {
        $user = Auth::user();
        $bidang = $user->bidang;

        // Overall Statistics for this Bidang
        $stats = [
            'total_kegiatan' => Kegiatan::where('bidang', $bidang)->count(),
            'kegiatan_selesai' => Kegiatan::where('bidang', $bidang)->where('status', 'selesai')->count(),
            'kegiatan_aktif' => Kegiatan::where('bidang', $bidang)->where('status', 'pelaksanaan')->count(),
            'kegiatan_perencanaan' => Kegiatan::where('bidang', $bidang)->where('status', 'perencanaan')->count(),
            'total_anggaran' => Kegiatan::where('bidang', $bidang)->sum('anggaran'),
            'avg_progress' => Kegiatan::where('bidang', $bidang)->avg('progress'),
            'total_laporan' => LaporanProgress::whereHas('kegiatan', function($q) use ($bidang) {
                $q->where('bidang', $bidang);
            })->count(),
            'total_staff' => User::where('role', 'staff')->where('bidang', $bidang)->count(),
        ];

        // Calculate realisasi anggaran
        $stats['total_realisasi'] = LaporanProgress::whereHas('kegiatan', function($q) use ($bidang) {
            $q->where('bidang', $bidang);
        })->sum('realisasi_anggaran');

        $stats['sisa_anggaran'] = $stats['total_anggaran'] - $stats['total_realisasi'];
        $stats['persen_penyerapan'] = $stats['total_anggaran'] > 0
            ? ($stats['total_realisasi'] / $stats['total_anggaran']) * 100
            : 0;

        // Status Distribution
        $statusDistribution = Kegiatan::where('bidang', $bidang)
            ->select('status')
            ->selectRaw('COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Monthly Progress (Last 6 months)
        $monthlyProgress = Kegiatan::where('bidang', $bidang)
            ->select(DB::raw('YEAR(tanggal_mulai) as tahun'))
            ->selectRaw('MONTH(tanggal_mulai) as bulan')
            ->selectRaw('COUNT(*) as total_kegiatan')
            ->selectRaw('AVG(progress) as avg_progress')
            ->where('tanggal_mulai', '>=', now()->subMonths(6))
            ->groupBy('tahun', 'bulan')
            ->orderBy('tahun')
            ->orderBy('bulan')
            ->get();

        // Kegiatan List - All kegiatan in this bidang
        $kegiatanList = Kegiatan::where('bidang', $bidang)
            ->with('penanggungJawab')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // Recent Activities
        $recentKegiatan = Kegiatan::where('bidang', $bidang)
            ->with('penanggungJawab')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        $recentLaporan = LaporanProgress::whereHas('kegiatan', function($q) use ($bidang) {
                $q->where('bidang', $bidang);
            })
            ->with(['kegiatan', 'pelapor'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Staff Performance in this Bidang
        $staffPerformance = User::where('role', 'staff')
            ->where('bidang', $bidang)
            ->withCount('kegiatanDitangani')
            ->with(['kegiatanDitangani' => function($query) {
                $query->select('penanggung_jawab_id', 'progress', 'status');
            }])
            ->get()
            ->map(function($staff) {
                $staff->total_kegiatan = $staff->kegiatan_ditangani_count;
                $staff->avg_progress = $staff->kegiatanDitangani->avg('progress') ?? 0;
                $staff->kegiatan_selesai = $staff->kegiatanDitangani->where('status', 'selesai')->count();
                return $staff;
            })
            ->sortByDesc('avg_progress');

        // Critical Kegiatan (Progress < 30% dan status aktif)
        $criticalKegiatan = Kegiatan::where('bidang', $bidang)
            ->where('status', 'pelaksanaan')
            ->where('progress', '<', 30)
            ->with('penanggungJawab')
            ->orderBy('progress', 'asc')
            ->limit(5)
            ->get();

        // Budget Progress Over Time
        $budgetProgress = Kegiatan::where('bidang', $bidang)
            ->select(DB::raw('MONTH(created_at) as bulan'))
            ->selectRaw('SUM(anggaran) as total_anggaran')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // ── EVM SUMMARY BIDANG ───────────────────────────────────────────
        $kegiatanForEvm = Kegiatan::with('laporanProgress')
            ->where('bidang', $bidang)
            ->where('status', '!=', 'dibatalkan')
            ->get();
        $evmSummary = EvmCalculator::calculateBatch($kegiatanForEvm)['summary'];
        // ─────────────────────────────────────────────────────────────────

        return view('dashboard.kabid', compact(
            'stats',
            'bidang',
            'statusDistribution',
            'monthlyProgress',
            'kegiatanList',
            'recentKegiatan',
            'recentLaporan',
            'staffPerformance',
            'criticalKegiatan',
            'budgetProgress',
            'evmSummary'    // ← ADDED
        ));
    }

    /**
     * Show detail kegiatan in bidang
     */
    public function showKegiatan($id)
    {
        $user = Auth::user();
        $kegiatan = Kegiatan::where('bidang', $user->bidang)
            ->with(['penanggungJawab', 'laporanProgress'])
            ->findOrFail($id);

        return view('kegiatan.show', compact('kegiatan'));
    }
}