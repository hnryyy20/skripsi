<?php

namespace App\Console\Commands;

use App\Models\Kegiatan;
use App\Models\Notification;
use App\Models\User;
use Illuminate\Console\Command;
use Carbon\Carbon;

class CheckKegiatanAlerts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'monev:check-alerts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check kegiatan and generate alerts for deadlines, at-risk activities, over-budget, and no updates';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting alert check...');

        $alertsGenerated = 0;

        // Get all active kegiatan
        $kegiatanList = Kegiatan::whereIn('status', ['perencanaan', 'pelaksanaan'])->get();

        foreach ($kegiatanList as $kegiatan) {
            // Check 1: Deadline Passed
            if ($this->checkDeadlinePassed($kegiatan)) {
                $alertsGenerated++;
            }

            // Check 2: At Risk (progress < 50% when time > 75%)
            if ($this->checkAtRisk($kegiatan)) {
                $alertsGenerated++;
            }

            // Check 3: Over Budget
            if ($this->checkOverBudget($kegiatan)) {
                $alertsGenerated++;
            }

            // Check 4: No Update (7 days)
            if ($this->checkNoUpdate($kegiatan)) {
                $alertsGenerated++;
            }
        }

        // Check for completed kegiatan needing evaluation
        $completedKegiatanNeedingEval = Kegiatan::where('status', 'selesai')
            ->doesntHave('evaluasi')
            ->get();

        foreach ($completedKegiatanNeedingEval as $kegiatan) {
            if ($this->checkEvaluationNeeded($kegiatan)) {
                $alertsGenerated++;
            }
        }

        $this->info("Alert check completed. {$alertsGenerated} alerts generated.");

        return 0;
    }

    /**
     * Check if kegiatan passed deadline
     */
    private function checkDeadlinePassed(Kegiatan $kegiatan)
    {
        if ($kegiatan->tanggal_selesai < now() && $kegiatan->status !== 'selesai') {
            // Check if alert already exists today
            $existingAlert = Notification::where('kegiatan_id', $kegiatan->id)
                ->where('type', 'deadline_passed')
                ->whereDate('created_at', today())
                ->exists();

            if (!$existingAlert) {
                // Notify penanggung jawab
                Notification::createDeadlineAlert($kegiatan, $kegiatan->penanggungJawab);

                // Notify kabid
                if ($kegiatan->penanggungJawab->isStaff()) {
                    $kabid = User::where('bidang', $kegiatan->bidang)
                        ->where('role', 'kabid')
                        ->first();
                    
                    if ($kabid) {
                        Notification::createDeadlineAlert($kegiatan, $kabid);
                    }
                }

                // Notify kadis
                $kadis = User::where('role', 'kadis')->first();
                if ($kadis) {
                    Notification::createDeadlineAlert($kegiatan, $kadis);
                }

                $this->line("→ Deadline alert: {$kegiatan->nama_kegiatan}");
                return true;
            }
        }

        return false;
    }

    /**
     * Check if kegiatan is at risk
     */
    private function checkAtRisk(Kegiatan $kegiatan)
    {
        $totalDays = $kegiatan->tanggal_mulai->diffInDays($kegiatan->tanggal_selesai);
        $daysElapsed = $kegiatan->tanggal_mulai->diffInDays(now());
        
        if ($totalDays > 0) {
            $timeProgress = ($daysElapsed / $totalDays) * 100;

            if ($timeProgress > 75 && $kegiatan->progress < 50) {
                // Check if alert already exists in last 3 days
                $existingAlert = Notification::where('kegiatan_id', $kegiatan->id)
                    ->where('type', 'at_risk')
                    ->where('created_at', '>=', now()->subDays(3))
                    ->exists();

                if (!$existingAlert) {
                    // Notify penanggung jawab
                    Notification::createAtRiskAlert($kegiatan, $kegiatan->penanggungJawab);

                    // Notify kabid
                    if ($kegiatan->penanggungJawab->isStaff()) {
                        $kabid = User::where('bidang', $kegiatan->bidang)
                            ->where('role', 'kabid')
                            ->first();
                        
                        if ($kabid) {
                            Notification::createAtRiskAlert($kegiatan, $kabid);
                        }
                    }

                    $this->line("→ At-risk alert: {$kegiatan->nama_kegiatan}");
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Check if kegiatan is over budget
     */
    private function checkOverBudget(Kegiatan $kegiatan)
    {
        $totalRealisasi = $kegiatan->laporanProgress()->sum('realisasi_anggaran');

        if ($totalRealisasi > $kegiatan->anggaran) {
            // Check if alert already exists in last 7 days
            $existingAlert = Notification::where('kegiatan_id', $kegiatan->id)
                ->where('type', 'over_budget')
                ->where('created_at', '>=', now()->subDays(7))
                ->exists();

            if (!$existingAlert) {
                // Notify penanggung jawab
                Notification::createOverBudgetAlert($kegiatan, $kegiatan->penanggungJawab, $totalRealisasi);

                // Notify kabid
                if ($kegiatan->penanggungJawab->isStaff()) {
                    $kabid = User::where('bidang', $kegiatan->bidang)
                        ->where('role', 'kabid')
                        ->first();
                    
                    if ($kabid) {
                        Notification::createOverBudgetAlert($kegiatan, $kabid, $totalRealisasi);
                    }
                }

                // Notify kadis (critical)
                $kadis = User::where('role', 'kadis')->first();
                if ($kadis) {
                    Notification::createOverBudgetAlert($kegiatan, $kadis, $totalRealisasi);
                }

                $this->line("→ Over-budget alert: {$kegiatan->nama_kegiatan}");
                return true;
            }
        }

        return false;
    }

    /**
     * Check if kegiatan has no update for 7 days
     */
    private function checkNoUpdate(Kegiatan $kegiatan)
    {
        if ($kegiatan->status !== 'pelaksanaan') {
            return false;
        }

        $latestLaporan = $kegiatan->laporanProgress()->latest()->first();
        
        if (!$latestLaporan) {
            $daysSinceStart = $kegiatan->tanggal_mulai->diffInDays(now());
            
            if ($daysSinceStart >= 7) {
                // Check if alert already exists in last 3 days
                $existingAlert = Notification::where('kegiatan_id', $kegiatan->id)
                    ->where('type', 'no_update')
                    ->where('created_at', '>=', now()->subDays(3))
                    ->exists();

                if (!$existingAlert) {
                    Notification::createNoUpdateAlert($kegiatan, $kegiatan->penanggungJawab, $daysSinceStart);

                    $this->line("→ No-update alert: {$kegiatan->nama_kegiatan}");
                    return true;
                }
            }
        } else {
            $daysSinceUpdate = $latestLaporan->created_at->diffInDays(now());
            
            if ($daysSinceUpdate >= 7) {
                // Check if alert already exists in last 3 days
                $existingAlert = Notification::where('kegiatan_id', $kegiatan->id)
                    ->where('type', 'no_update')
                    ->where('created_at', '>=', now()->subDays(3))
                    ->exists();

                if (!$existingAlert) {
                    Notification::createNoUpdateAlert($kegiatan, $kegiatan->penanggungJawab, $daysSinceUpdate);

                    $this->line("→ No-update alert: {$kegiatan->nama_kegiatan}");
                    return true;
                }
            }
        }

        return false;
    }

    /**
     * Check if completed kegiatan needs evaluation
     */
    private function checkEvaluationNeeded(Kegiatan $kegiatan)
    {
        // Check if alert already exists
        $existingAlert = Notification::where('kegiatan_id', $kegiatan->id)
            ->where('type', 'evaluation_needed')
            ->exists();

        if (!$existingAlert) {
            // Notify kabid
            $kabid = User::where('bidang', $kegiatan->bidang)
                ->where('role', 'kabid')
                ->first();
            
            if ($kabid) {
                Notification::createEvaluationNeeded($kegiatan, $kabid);
            }

            // Notify kadis
            $kadis = User::where('role', 'kadis')->first();
            if ($kadis) {
                Notification::createEvaluationNeeded($kegiatan, $kadis);
            }

            $this->line("→ Evaluation-needed alert: {$kegiatan->nama_kegiatan}");
            return true;
        }

        return false;
    }
}
