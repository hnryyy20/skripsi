<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\LaporanProgress;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardStaffController extends Controller
{
    /**
     * Display Dashboard Staff
     * Show personal kegiatan and laporan progress
     */
    public function index()
    {
        $user = Auth::user();

        // Personal Statistics
        $kegiatanSaya = Kegiatan::where('penanggung_jawab_id', $user->id)->get();

        $stats = [
            'total_kegiatan' => $kegiatanSaya->count(),
            'kegiatan_selesai' => $kegiatanSaya->where('status', 'selesai')->count(),
            'kegiatan_aktif' => $kegiatanSaya->where('status', 'pelaksanaan')->count(),
            'kegiatan_perencanaan' => $kegiatanSaya->where('status', 'perencanaan')->count(),
            'avg_progress' => $kegiatanSaya->avg('progress') ?? 0,
            'total_laporan' => LaporanProgress::where('dilaporkan_oleh', $user->id)->count(),
            'total_anggaran' => $kegiatanSaya->sum('anggaran'),
        ];

        // Calculate realisasi anggaran from my kegiatan
        $stats['total_realisasi'] = LaporanProgress::whereHas('kegiatan', function($q) use ($user) {
            $q->where('penanggung_jawab_id', $user->id);
        })->sum('realisasi_anggaran');

        $stats['persen_penyerapan'] = $stats['total_anggaran'] > 0 
            ? ($stats['total_realisasi'] / $stats['total_anggaran']) * 100 
            : 0;

        // My Kegiatan List with Laporan
        $myKegiatan = Kegiatan::where('penanggung_jawab_id', $user->id)
            ->with('laporanProgress')
            ->orderBy('created_at', 'desc')
            ->get();

        // Status Distribution of My Kegiatan
        $statusDistribution = $kegiatanSaya->groupBy('status')->map(function($items) {
            return $items->count();
        });

        // My Recent Laporan
        $myLaporan = LaporanProgress::where('dilaporkan_oleh', $user->id)
            ->with('kegiatan')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Progress Timeline (My kegiatan progress over time)
        $progressTimeline = Kegiatan::where('penanggung_jawab_id', $user->id)
            ->select('nama_kegiatan', 'progress', 'status', 'tanggal_mulai', 'tanggal_selesai')
            ->orderBy('tanggal_mulai')
            ->get();

        // Upcoming Deadlines (Kegiatan yang deadline-nya mendekat)
        $upcomingDeadlines = Kegiatan::where('penanggung_jawab_id', $user->id)
            ->where('status', '!=', 'selesai')
            ->where('tanggal_selesai', '>=', now())
            ->where('tanggal_selesai', '<=', now()->addDays(30))
            ->orderBy('tanggal_selesai', 'asc')
            ->get();

        // Critical Tasks (Progress < 50% dan sudah lewat setengah durasi)
        $criticalTasks = Kegiatan::where('penanggung_jawab_id', $user->id)
            ->where('status', 'pelaksanaan')
            ->where('progress', '<', 50)
            ->whereRaw('DATEDIFF(NOW(), tanggal_mulai) > DATEDIFF(tanggal_selesai, tanggal_mulai) / 2')
            ->orderBy('tanggal_selesai', 'asc')
            ->get();

        // Monthly Activity (Laporan per bulan dalam tahun ini)
        $monthlyActivity = LaporanProgress::where('dilaporkan_oleh', $user->id)
            ->select(DB::raw('MONTH(created_at) as bulan'))
            ->selectRaw('COUNT(*) as total_laporan')
            ->whereYear('created_at', date('Y'))
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        // Performance Comparison with Team Average
        $teamAvgProgress = Kegiatan::where('bidang', $user->bidang)
            ->avg('progress');

        $stats['team_avg_progress'] = $teamAvgProgress ?? 0;
        $stats['performance_vs_team'] = $stats['avg_progress'] - $stats['team_avg_progress'];

        // Recent Activity Log (Kombinasi kegiatan baru dan laporan baru)
        $recentActivities = collect();

        // Add recent kegiatan
        $recentKegiatan = Kegiatan::where('penanggung_jawab_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'kegiatan',
                    'title' => 'Kegiatan Baru: ' . $item->nama_kegiatan,
                    'description' => 'Kegiatan ' . $item->nama_kegiatan . ' telah dibuat',
                    'date' => $item->created_at,
                    'icon' => 'bi-clipboard-plus',
                    'color' => 'primary'
                ];
            });

        // Add recent laporan
        $recentLaporan = LaporanProgress::where('dilaporkan_oleh', $user->id)
            ->with('kegiatan')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function($item) {
                return [
                    'type' => 'laporan',
                    'title' => 'Laporan Progress',
                    'description' => 'Laporan untuk ' . $item->kegiatan->nama_kegiatan,
                    'date' => $item->created_at,
                    'icon' => 'bi-file-text',
                    'color' => 'success'
                ];
            });

        $recentActivities = $recentKegiatan->concat($recentLaporan)
    ->sortByDesc('date')
    ->take(5);

        return view('dashboard.staff', compact(
            'stats',
            'myKegiatan',
            'statusDistribution',
            'myLaporan',
            'progressTimeline',
            'upcomingDeadlines',
            'criticalTasks',
            'monthlyActivity',
            'recentActivities'
        ));
    }

    /**
     * Show my kegiatan detail
     */
    public function showMyKegiatan($id)
    {
        $user = Auth::user();
        $kegiatan = Kegiatan::where('penanggung_jawab_id', $user->id)
            ->with('laporanProgress')
            ->findOrFail($id);

        return view('kegiatan.show', compact('kegiatan'));
    }

    /**
     * Quick update progress
     */
    public function quickUpdateProgress(Request $request, $id)
    {
        $user = Auth::user();
        $kegiatan = Kegiatan::where('penanggung_jawab_id', $user->id)->findOrFail($id);

        $request->validate([
            'progress' => 'required|numeric|min:0|max:100'
        ]);

        $kegiatan->update([
            'progress' => $request->progress
        ]);

        return redirect()->back()->with('success', 'Progress berhasil diupdate');
    }
}
