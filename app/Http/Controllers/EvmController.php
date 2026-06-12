<?php

namespace App\Http\Controllers;

use App\Helpers\EvmCalculator;
use App\Models\Kegiatan;
use App\Models\LaporanProgress;
use Illuminate\Http\Request;

class EvmController extends Controller
{
    /**
     * Halaman EVM untuk satu kegiatan (standalone page)
     * Route: GET /evm/{kegiatan}
     */
    public function show(Kegiatan $kegiatan)
    {
        $actualCost = LaporanProgress::where('kegiatan_id', $kegiatan->id)
            ->sum('realisasi_anggaran');

        $evm = EvmCalculator::calculate(
            (float) $kegiatan->anggaran,
            $kegiatan->tanggal_mulai,
            $kegiatan->tanggal_selesai,
            (float) $kegiatan->progress,
            (float) $actualCost   // ← FIXED (was $totalRealisasi)
        );

        $laporanHistory = LaporanProgress::where('kegiatan_id', $kegiatan->id)
            ->orderBy('tanggal_laporan')
            ->get();

        $chartData = $this->buildChartData($kegiatan, $laporanHistory);

        return view('evm.show', compact('kegiatan', 'evm', 'chartData', 'laporanHistory'));
    }

    /**
     * API endpoint untuk data EVM
     * Route: GET /evm/{kegiatan}/api
     */
    public function apiData(Kegiatan $kegiatan)
    {
        $actualCost = LaporanProgress::where('kegiatan_id', $kegiatan->id)
            ->sum('realisasi_anggaran');

        $evm = EvmCalculator::calculate(
            (float) $kegiatan->anggaran,
            $kegiatan->tanggal_mulai,
            $kegiatan->tanggal_selesai,
            (float) $kegiatan->progress,
            (float) $actualCost   // ← FIXED
        );

        return response()->json($evm);
    }

    /**
     * Dashboard EVM - semua kegiatan (untuk Kadis/Admin)
     * Route: GET /evm
     */
    public function dashboard(Request $request)
    {
        $query = Kegiatan::with(['laporanProgress', 'penanggungJawab'])
            ->where('status', '!=', 'dibatalkan');

        if ($request->filled('bidang')) {
            $query->where('bidang', $request->bidang);
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_mulai', $request->tahun);
        }

        $kegiatanList = $query->get();

        $evmBatch = EvmCalculator::calculateBatch($kegiatanList);

        $portfolioChartData = $this->buildPortfolioChart($evmBatch['results']);

        $tahunList = Kegiatan::selectRaw('YEAR(tanggal_mulai) as tahun')
            ->distinct()->orderByDesc('tahun')->pluck('tahun');

        return view('evm.dashboard', compact(
            'evmBatch', 'portfolioChartData', 'tahunList'
        ));
    }

    // ─────────────────────────────────────────
    // PRIVATE HELPERS
    // ─────────────────────────────────────────

    private function buildChartData(Kegiatan $kegiatan, $laporanHistory)
    {
        $labels = [];
        $pvData = [];
        $evData = [];
        $acData = [];

        $cumulativeAC = 0;

        foreach ($laporanHistory as $laporan) {
            $cumulativeAC += (float) $laporan->realisasi_anggaran;

            $evm = EvmCalculator::calculate(
                (float) $kegiatan->anggaran,
                $kegiatan->tanggal_mulai,
                $kegiatan->tanggal_selesai,
                (float) $laporan->progress_fisik,  // ← progress per laporan
                (float) $cumulativeAC,             // ← cumulative AC
                $laporan->tanggal_laporan          // ← tanggal evaluasi
            );

            $labels[] = \Carbon\Carbon::parse($laporan->tanggal_laporan)->format('d/m/Y');
            $pvData[]  = $evm['PV'];
            $evData[]  = $evm['EV'];
            $acData[]  = $evm['AC'];
        }

        return compact('labels', 'pvData', 'evData', 'acData');
    }

    private function buildPortfolioChart($results)
    {
        $labels  = [];
        $cpiData = [];
        $spiData = [];
        $colors  = [];

        foreach ($results as $r) {
            if (!$r['is_valid']) continue;

            $labels[]  = $r['kode_kegiatan'];
            $cpiData[] = $r['CPI'];
            $spiData[] = $r['SPI'];

            if ($r['performance_color'] === 'success') {
                $colors[] = '#198754';
            } elseif ($r['performance_color'] === 'info') {
                $colors[] = '#0dcaf0';
            } elseif ($r['performance_color'] === 'warning') {
                $colors[] = '#ffc107';
            } else {
                $colors[] = '#dc3545';
            }
        }

        return compact('labels', 'cpiData', 'spiData', 'colors');
    }
}