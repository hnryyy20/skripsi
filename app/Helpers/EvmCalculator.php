<?php

namespace App\Helpers;

use Carbon\Carbon;


class EvmCalculator
{
    // ─────────────────────────────────────────
    // CORE CALCULATION
    // ─────────────────────────────────────────

    /**
     * Hitung semua metrik EVM untuk satu kegiatan
     *
     * @param  float       $bac             Budget at Completion (total anggaran)
     * @param  string      $startDate       Tanggal mulai (Y-m-d)
     * @param  string      $endDate         Tanggal rencana selesai (Y-m-d)
     * @param  float       $progressPercent Progress fisik 0-100
     * @param  float       $actualCost      Total realisasi anggaran s/d sekarang
     * @param  string|null $currentDate     Tanggal evaluasi (default: hari ini)
     * @return array
     */
    public static function calculate(
        $bac,
        $startDate,
        $endDate,
        $progressPercent,
        $actualCost,
        $currentDate = null
    ) {
        $today = Carbon::parse($currentDate ? $currentDate : now());
        $start = Carbon::parse($startDate);
        $end   = Carbon::parse($endDate);

        // Proteksi pembagian nol
        if ($bac <= 0) {
            return self::emptyResult('BAC tidak valid (0 atau negatif)');
        }

        // ── TAHAP 1: Komponen Dasar ──────────────────────────────────────
        $totalDays   = max($start->diffInDays($end), 1);
        $elapsedDays = max(0, $start->diffInDays($today, false));
        $elapsedDays = min($elapsedDays, $totalDays);

        $timeRatio = $totalDays > 0 ? $elapsedDays / $totalDays : 0;

        $PV = $bac * $timeRatio;
        $EV = $bac * ($progressPercent / 100);
        $AC = $actualCost;

        // ── TAHAP 2: Metrik Varians ──────────────────────────────────────
        $CV = $EV - $AC;
        $SV = $EV - $PV;

        // ── TAHAP 3: Indeks Kinerja ──────────────────────────────────────
        $CPI = $AC > 0 ? $EV / $AC : ($EV > 0 ? 999 : 1);
        $SPI = $PV > 0 ? $EV / $PV : ($EV > 0 ? 999 : 1);

        // ── TAHAP 4: Metrik Prediksi ─────────────────────────────────────
        $EAC      = $CPI > 0 ? $bac / $CPI : $bac;
        $ETC      = max(0, $EAC - $AC);
        $VAC      = $bac - $EAC;
        $remaining  = $bac - $EV;
        $budgetLeft = $bac - $AC;
        $TCPI     = $budgetLeft > 0 ? $remaining / $budgetLeft : ($remaining <= 0 ? 0 : 999);

        // ── TAHAP 5: Interpretasi & Kategorisasi ────────────────────────
        $costStatus     = self::interpretCost($CV, $CPI);
        $scheduleStatus = self::interpretSchedule($SV, $SPI);
        $performance    = self::categorizePerformance($CPI, $SPI);

        return array(
            // Input echo
            'bac'              => round($bac, 2),
            'progress_percent' => $progressPercent,
            'actual_cost'      => round($AC, 2),
            'elapsed_days'     => $elapsedDays,
            'total_days'       => $totalDays,
            'time_ratio'       => round($timeRatio * 100, 2),

            // Komponen dasar
            'PV' => round($PV, 2),
            'EV' => round($EV, 2),
            'AC' => round($AC, 2),

            // Varians
            'CV' => round($CV, 2),
            'SV' => round($SV, 2),

            // Indeks kinerja
            'CPI' => round($CPI, 3),
            'SPI' => round($SPI, 3),

            // Prediksi
            'EAC'  => round($EAC, 2),
            'ETC'  => round($ETC, 2),
            'VAC'  => round($VAC, 2),
            'TCPI' => round($TCPI, 3),

            // Interpretasi
            'cost_status'          => $costStatus,
            'schedule_status'      => $scheduleStatus,
            'performance_category' => $performance['category'],
            'performance_grade'    => $performance['grade'],
            'performance_color'    => $performance['color'],

            // Meta
            'evaluation_date' => $today->format('Y-m-d'),
            'is_valid'        => true,
            'error'           => null,
        );
    }

    // ─────────────────────────────────────────
    // BATCH CALCULATION (untuk dashboard)
    // ─────────────────────────────────────────

    /**
     * Hitung EVM untuk koleksi kegiatan sekaligus
     *
     * @param  \Illuminate\Support\Collection $kegiatanList
     * @return array  ['results' => [...], 'summary' => [...]]
     */
    public static function calculateBatch($kegiatanList)
    {
        $results = array();
        $totalPV  = $totalEV  = $totalAC  = $totalBAC = 0;
        $countOverBudget = $countBehindSchedule = $countOnTrack = 0;

        foreach ($kegiatanList as $kegiatan) {
            $actualCost = $kegiatan->laporanProgress
                ? $kegiatan->laporanProgress->sum('realisasi_anggaran')
                : 0;

            $evm = self::calculate(
                (float) $kegiatan->anggaran,
                $kegiatan->tanggal_mulai,
                $kegiatan->tanggal_selesai,
                (float) $kegiatan->progress,
                (float) $actualCost
            );

            $evm['kegiatan_id']   = $kegiatan->id;
            $evm['nama_kegiatan'] = $kegiatan->nama_kegiatan;
            $evm['kode_kegiatan'] = $kegiatan->kode_kegiatan;
            $evm['bidang']        = $kegiatan->bidang;

            $results[] = $evm;

            if ($evm['is_valid']) {
                $totalPV  += $evm['PV'];
                $totalEV  += $evm['EV'];
                $totalAC  += $evm['AC'];
                $totalBAC += $evm['bac'];

                if ($evm['CPI'] < 1) $countOverBudget++;
                if ($evm['SPI'] < 1) $countBehindSchedule++;
                if ($evm['CPI'] >= 1 && $evm['SPI'] >= 1) $countOnTrack++;
            }
        }

        $portfolioCPI = $totalAC  > 0 ? $totalEV / $totalAC  : 1;
        $portfolioSPI = $totalPV  > 0 ? $totalEV / $totalPV  : 1;
        $portfolioEAC = $portfolioCPI > 0 ? $totalBAC / $portfolioCPI : $totalBAC;

        return array(
            'results' => $results,
            'summary' => array(
                'total_BAC'          => round($totalBAC, 2),
                'total_PV'           => round($totalPV, 2),
                'total_EV'           => round($totalEV, 2),
                'total_AC'           => round($totalAC, 2),
                'portfolio_CPI'      => round($portfolioCPI, 3),
                'portfolio_SPI'      => round($portfolioSPI, 3),
                'portfolio_EAC'      => round($portfolioEAC, 2),
                'count_over_budget'  => $countOverBudget,
                'count_behind_sched' => $countBehindSchedule,
                'count_on_track'     => $countOnTrack,
                'count_total'        => count($results),
            ),
        );
    }

    // ─────────────────────────────────────────
    // INTERPRETASI
    // ─────────────────────────────────────────

    private static function interpretCost($cv, $cpi)
    {
        if ($cpi >= 1.1) {
            return array('label' => 'Under Budget',      'color' => 'success', 'icon' => 'bi-arrow-down-circle-fill');
        } elseif ($cpi >= 0.9) {
            return array('label' => 'On Budget',         'color' => 'info',    'icon' => 'bi-check-circle-fill');
        } elseif ($cpi >= 0.75) {
            return array('label' => 'Over Budget',       'color' => 'warning', 'icon' => 'bi-exclamation-triangle-fill');
        } else {
            return array('label' => 'Severe Over Budget','color' => 'danger',  'icon' => 'bi-x-circle-fill');
        }
    }

    private static function interpretSchedule($sv, $spi)
    {
        if ($spi >= 1.1) {
            return array('label' => 'Ahead of Schedule', 'color' => 'success', 'icon' => 'bi-clock-history');
        } elseif ($spi >= 0.9) {
            return array('label' => 'On Schedule',       'color' => 'info',    'icon' => 'bi-clock-fill');
        } elseif ($spi >= 0.75) {
            return array('label' => 'Behind Schedule',   'color' => 'warning', 'icon' => 'bi-clock-history');
        } else {
            return array('label' => 'Severely Delayed',  'color' => 'danger',  'icon' => 'bi-alarm-fill');
        }
    }

    private static function categorizePerformance($cpi, $spi)
    {
        $avg = ($cpi + $spi) / 2;

        if ($avg >= 1.0) {
            return array('category' => 'EXCELLENT', 'grade' => 'A', 'color' => 'success');
        } elseif ($avg >= 0.9) {
            return array('category' => 'GOOD',      'grade' => 'B', 'color' => 'info');
        } elseif ($avg >= 0.75) {
            return array('category' => 'FAIR',      'grade' => 'C', 'color' => 'warning');
        } else {
            return array('category' => 'POOR',      'grade' => 'D', 'color' => 'danger');
        }
    }

    private static function emptyResult($error)
    {
        $empty = array(
            'PV' => 0, 'EV' => 0, 'AC' => 0,
            'CV' => 0, 'SV' => 0,
            'CPI' => 0, 'SPI' => 0,
            'EAC' => 0, 'ETC' => 0, 'VAC' => 0, 'TCPI' => 0,
            'bac' => 0, 'progress_percent' => 0, 'actual_cost' => 0,
            'elapsed_days' => 0, 'total_days' => 0, 'time_ratio' => 0,
            'cost_status'     => array('label' => '-', 'color' => 'secondary', 'icon' => 'bi-dash'),
            'schedule_status' => array('label' => '-', 'color' => 'secondary', 'icon' => 'bi-dash'),
            'performance_category' => '-',
            'performance_grade'    => '-',
            'performance_color'    => 'secondary',
            'evaluation_date' => now()->format('Y-m-d'),
            'is_valid' => false,
            'error'    => $error,
        );

        return $empty;
    }
}