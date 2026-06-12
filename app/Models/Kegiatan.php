<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'kode_kegiatan',
        'nama_kegiatan',
        'deskripsi',
        'bidang',
        'lokasi',
        'tanggal_mulai',
        'tanggal_selesai',
        'anggaran',
        'status',
        'progress',
        'penanggung_jawab_id'
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'anggaran' => 'decimal:2'
    ];

    // Relationships
    public function penanggungJawab()
    {
        return $this->belongsTo(User::class, 'penanggung_jawab_id');
    }

    public function laporanProgress()
    {
        return $this->hasMany(LaporanProgress::class);
    }

    /**
     * ===== NEW RELATIONSHIPS =====
     */

    // Evaluasi relationship
    public function evaluasi()
    {
        return $this->hasOne(EvaluasiKegiatan::class);
    }

    // Milestones relationship
    public function milestones()
    {
        return $this->hasMany(Milestone::class)->orderBy('urutan');
    }

    // Comments relationship (only parent comments)
    public function comments()
    {
        return $this->hasMany(Comment::class)->whereNull('parent_id')->latest();
    }

    // All comments including replies
    public function allComments()
    {
        return $this->hasMany(Comment::class)->latest();
    }

    // Notifications relationship
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    /**
     * ===== NEW HELPER METHODS =====
     */

    /**
     * Check if kegiatan has evaluasi
     */
    public function hasEvaluasi()
    {
        return $this->evaluasi()->exists();
    }

    /**
     * Get milestone-based progress
     */
    public function getMilestoneProgress()
    {
        $total = $this->milestones()->count();
        
        if ($total === 0) {
            return 0;
        }

        $completed = $this->milestones()->where('status', 'completed')->count();
        return round(($completed / $total) * 100);
    }

    /**
     * Get days remaining until deadline
     */
    public function getDaysRemainingAttribute()
    {
        if ($this->status === 'selesai' || $this->status === 'dibatalkan') {
            return 0;
        }

        return now()->diffInDays($this->tanggal_selesai, false);
    }

    /**
     * Check if kegiatan is overdue
     */
    public function getIsOverdueAttribute()
    {
        return $this->tanggal_selesai < now() && 
               $this->status !== 'selesai' && 
               $this->status !== 'dibatalkan';
    }

    /**
     * Check if kegiatan is at risk (progress < 50% when time > 75%)
     */
    public function getIsAtRiskAttribute()
    {
        if ($this->status === 'selesai' || $this->status === 'dibatalkan') {
            return false;
        }

        $totalDays = $this->tanggal_mulai->diffInDays($this->tanggal_selesai);
        $daysElapsed = $this->tanggal_mulai->diffInDays(now());
        $timeProgress = $totalDays > 0 ? ($daysElapsed / $totalDays) * 100 : 0;

        return $timeProgress > 75 && $this->progress < 50;
    }

    /**
     * Get total realisasi anggaran
     */
    public function getTotalRealisasiAnggaranAttribute()
    {
        return $this->laporanProgress()->sum('realisasi_anggaran');
    }

    /**
     * Check if over budget
     */
    public function getIsOverBudgetAttribute()
    {
        return $this->totalRealisasiAnggaran > $this->anggaran;
    }

    /**
     * Get budget efficiency percentage
     */
    public function getBudgetEfficiencyAttribute()
    {
        if ($this->anggaran <= 0) {
            return 0;
        }

        return round(($this->totalRealisasiAnggaran / $this->anggaran) * 100, 2);
    }

    /**
     * Get last update date (from latest laporan)
     */
    public function getLastUpdateAttribute()
    {
        $latestLaporan = $this->laporanProgress()->latest()->first();
        return $latestLaporan ? $latestLaporan->created_at : null;
    }

    /**
     * Get days since last update
     */
    public function getDaysSinceLastUpdateAttribute()
    {
        if (!$this->lastUpdate) {
            return $this->tanggal_mulai->diffInDays(now());
        }

        return $this->lastUpdate->diffInDays(now());
    }

    /**
     * Check if needs update (no laporan for 7 days)
     */
    public function getNeedsUpdateAttribute()
    {
        return $this->daysSinceLastUpdate >= 7 && 
               $this->status === 'pelaksanaan';
    }

    /**
     * Get status badge color
     */
    public function getStatusColorAttribute()
    {
        $colors = [
            'perencanaan' => 'secondary',
            'pelaksanaan' => 'primary',
            'selesai' => 'success',
            'dibatalkan' => 'danger'
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    /**
     * Get progress bar color based on progress
     */
    public function getProgressColorAttribute()
    {
        if ($this->progress >= 100) {
            return 'success';
        } elseif ($this->progress >= 75) {
            return 'info';
        } elseif ($this->progress >= 50) {
            return 'primary';
        } elseif ($this->progress >= 25) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    /**
     * Get total comments count (including replies)
     */
    public function getTotalCommentsAttribute()
    {
        return $this->allComments()->count();
    }

    /**
     * Get unresolved feedback/questions count
     */
    public function getUnresolvedFeedbackCountAttribute()
    {
        return $this->allComments()
            ->whereIn('type', ['feedback', 'question'])
            ->where('status', 'open')
            ->count();
    }

    /**
     * Scopes
     */
    public function scopeByBidang($query, $bidang)
    {
        return $query->where('bidang', $bidang);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeOverdue($query)
    {
        return $query->where('tanggal_selesai', '<', now())
            ->whereNotIn('status', ['selesai', 'dibatalkan']);
    }

    public function scopeAtRisk($query)
    {
        // Complex scope - need to calculate
        return $query->where('status', 'pelaksanaan')
            ->whereRaw('progress < 50')
            ->whereRaw('DATEDIFF(NOW(), tanggal_mulai) / DATEDIFF(tanggal_selesai, tanggal_mulai) > 0.75');
    }

    public function scopeNeedingUpdate($query)
    {
        return $query->where('status', 'pelaksanaan')
            ->whereNotIn('id', function($q) {
                $q->select('kegiatan_id')
                  ->from('laporan_progress')
                  ->where('created_at', '>=', now()->subDays(7));
            });
    }

    public function scopeWithEvaluasi($query)
    {
        return $query->has('evaluasi');
    }

    public function scopeWithoutEvaluasi($query)
    {
        return $query->doesntHave('evaluasi')
            ->where('status', 'selesai');
    }
}
