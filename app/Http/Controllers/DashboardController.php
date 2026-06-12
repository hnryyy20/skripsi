<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Kegiatan;
use App\Models\LaporanProgress;
use App\Helpers\EvmCalculator;   // ← ADDED
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        // Statistik Umum
        $totalKegiatan = Kegiatan::count();
        $kegiatanAktif = Kegiatan::whereIn('status', ['perencanaan', 'pelaksanaan'])->count();
        $kegiatanSelesai = Kegiatan::where('status', 'selesai')->count();
        $totalPengguna = User::where('status', 'aktif')->count();

        // Statistik Per Bidang
        $kegiatanPerBidang = Kegiatan::select('bidang', DB::raw('count(*) as total'))
            ->groupBy('bidang')
            ->get();

        // Total Anggaran
        $totalAnggaran = Kegiatan::sum('anggaran');
        $totalRealisasi = LaporanProgress::sum('realisasi_anggaran');

        // Kegiatan Terbaru
        $kegiatanTerbaru = Kegiatan::with('penanggungJawab')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // Kegiatan Berdasarkan Status
        $statusPerencanaan = Kegiatan::where('status', 'perencanaan')->count();
        $statusPelaksanaan = Kegiatan::where('status', 'pelaksanaan')->count();
        $statusSelesai = Kegiatan::where('status', 'selesai')->count();
        $statusDibatalkan = Kegiatan::where('status', 'dibatalkan')->count();

        // Progress Rata-rata Per Bidang
        $progressPerBidang = Kegiatan::select('bidang', DB::raw('AVG(progress) as rata_progress'))
            ->groupBy('bidang')
            ->get();

        // Laporan Terbaru
        $laporanTerbaru = LaporanProgress::with(['kegiatan', 'pelapor'])
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();

        // ── EVM PORTFOLIO SUMMARY ────────────────────────────────────────
        $kegiatanForEvm = Kegiatan::with('laporanProgress')
            ->where('status', '!=', 'dibatalkan')
            ->get();
        $evmSummary = EvmCalculator::calculateBatch($kegiatanForEvm)['summary'];
        // ─────────────────────────────────────────────────────────────────

        return view('dashboard.admin', compact(
            'totalKegiatan',
            'kegiatanAktif',
            'kegiatanSelesai',
            'totalPengguna',
            'kegiatanPerBidang',
            'totalAnggaran',
            'totalRealisasi',
            'kegiatanTerbaru',
            'statusPerencanaan',
            'statusPelaksanaan',
            'statusSelesai',
            'statusDibatalkan',
            'progressPerBidang',
            'laporanTerbaru',
            'evmSummary'    // ← ADDED
        ));
    }

    public function kadisDashboard()
    {
        // Kepala Dinas sees overview of all bidang (similar to admin but more limited)
        $totalKegiatan = Kegiatan::count();
        $kegiatanAktif = Kegiatan::whereIn('status', ['perencanaan', 'pelaksanaan'])->count();
        $kegiatanSelesai = Kegiatan::where('status', 'selesai')->count();

        // Statistik Per Bidang
        $kegiatanPerBidang = Kegiatan::select('bidang', DB::raw('count(*) as total'))
            ->groupBy('bidang')
            ->get();

        // Anggaran
        $totalAnggaran = Kegiatan::sum('anggaran');
        $totalRealisasi = LaporanProgress::sum('realisasi_anggaran');

        // Kegiatan Terbaru
        $kegiatanTerbaru = Kegiatan::with('penanggungJawab')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // ── EVM PORTFOLIO SUMMARY ────────────────────────────────────────
        $kegiatanForEvm = Kegiatan::with('laporanProgress')
            ->where('status', '!=', 'dibatalkan')
            ->get();
        $evmSummary = EvmCalculator::calculateBatch($kegiatanForEvm)['summary'];
        // ─────────────────────────────────────────────────────────────────

        return view('dashboard.kadis', compact(
            'totalKegiatan',
            'kegiatanAktif',
            'kegiatanSelesai',
            'totalAnggaran',
            'totalRealisasi',
            'kegiatanPerBidang',
            'kegiatanTerbaru',
            'evmSummary'    // ← ADDED
        ));
    }

    public function kabidDashboard()
    {
        $user = Auth::user();
        $bidang = $user->bidang;

        // Statistik untuk Bidang Terkait
        $totalKegiatan = Kegiatan::where('bidang', $bidang)->count();
        $kegiatanAktif = Kegiatan::where('bidang', $bidang)
            ->whereIn('status', ['perencanaan', 'pelaksanaan'])
            ->count();
        $kegiatanSelesai = Kegiatan::where('bidang', $bidang)
            ->where('status', 'selesai')
            ->count();

        // Anggaran Bidang
        $totalAnggaran = Kegiatan::where('bidang', $bidang)->sum('anggaran');
        $totalRealisasi = LaporanProgress::whereHas('kegiatan', function($q) use ($bidang) {
            $q->where('bidang', $bidang);
        })->sum('realisasi_anggaran');

        // Kegiatan di Bidang
        $kegiatanBidang = Kegiatan::where('bidang', $bidang)
            ->with('penanggungJawab')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // ── EVM SUMMARY BIDANG ───────────────────────────────────────────
        $kegiatanForEvm = Kegiatan::with('laporanProgress')
            ->where('bidang', $bidang)
            ->where('status', '!=', 'dibatalkan')
            ->get();
        $evmSummary = EvmCalculator::calculateBatch($kegiatanForEvm)['summary'];
        // ─────────────────────────────────────────────────────────────────

        return view('dashboard.kabid', compact(
            'totalKegiatan',
            'kegiatanAktif',
            'kegiatanSelesai',
            'totalAnggaran',
            'totalRealisasi',
            'kegiatanBidang',
            'bidang',
            'evmSummary'    // ← ADDED
        ));
    }

    public function staffDashboard()
    {
        $user = Auth::user();

        // Kegiatan yang ditangani staff
        $kegiatanSaya = Kegiatan::where('penanggung_jawab_id', $user->id)
            ->with('laporanProgress')
            ->orderBy('created_at', 'desc')
            ->get();

        // Statistik
        $totalKegiatan = $kegiatanSaya->count();
        $kegiatanAktif = $kegiatanSaya->whereIn('status', ['perencanaan', 'pelaksanaan'])->count();
        $kegiatanSelesai = $kegiatanSaya->where('status', 'selesai')->count();

        // Laporan yang sudah dibuat
        $laporanSaya = LaporanProgress::where('dilaporkan_oleh', $user->id)
            ->with('kegiatan')
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('dashboard.staff', compact(
            'kegiatanSaya',
            'totalKegiatan',
            'kegiatanAktif',
            'kegiatanSelesai',
            'laporanSaya'
        ));
    }
}