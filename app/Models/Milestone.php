<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Milestone extends Model
{
    use HasFactory;

    protected $fillable = [
        'kegiatan_id',
        'nama_milestone',
        'deskripsi',
        'urutan',
        'target_date',
        'actual_date',
        'status',
        'progress_pct',
        'target_progress',
        'alokasi_anggaran',
        'realisasi_anggaran',
        'catatan',
        'completed_by',
        'completed_at'
    ];

    protected $casts = [
        'target_date' => 'date',
        'actual_date' => 'date',
        'alokasi_anggaran' => 'decimal:2',
        'realisasi_anggaran' => 'decimal:2',
        'completed_at' => 'datetime'
    ];

    /**
     * Relationships
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function completedBy()
    {
        return $this->belongsTo(User::class, 'completed_by');
    }

    /**
     * Scopes
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeInProgress($query)
    {
        return $query->where('status', 'in_progress');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeDelayed($query)
    {
        return $query->where('status', 'delayed');
    }

    public function scopeOverdue($query)
    {
        return $query->where('target_date', '<', now())
                     ->whereNotIn('status', ['completed']);
    }

    public function scopeUpcoming($query, $days = 7)
    {
        return $query->where('target_date', '<=', now()->addDays($days))
                     ->where('target_date', '>=', now())
                     ->whereNotIn('status', ['completed']);
    }

    /**
     * Auto-update status
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($milestone) {
            // Auto-detect delayed status
            if ($milestone->target_date < now() && $milestone->status !== 'completed') {
                $milestone->status = 'delayed';
            }

            // Auto-set status to in_progress if progress > 0
            if ($milestone->progress_pct > 0 && $milestone->progress_pct < 100 && $milestone->status === 'pending') {
                $milestone->status = 'in_progress';
            }

            // Auto-complete if progress = 100%
            if ($milestone->progress_pct >= 100 && $milestone->status !== 'completed') {
                $milestone->status = 'completed';
                $milestone->actual_date = $milestone->actual_date ?? now();
                $milestone->completed_at = $milestone->completed_at ?? now();
            }
        });
    }

    /**
     * Accessors
     */
    public function getIsOverdueAttribute()
    {
        return $this->target_date < now() && $this->status !== 'completed';
    }

    public function getIsUpcomingAttribute()
    {
        return $this->target_date <= now()->addDays(7) && 
               $this->target_date >= now() && 
               $this->status !== 'completed';
    }

    public function getDaysRemainingAttribute()
    {
        if ($this->status === 'completed') {
            return 0;
        }

        $days = now()->diffInDays($this->target_date, false);
        return $days;
    }

    public function getDaysDelayedAttribute()
    {
        if ($this->status !== 'delayed' && $this->status !== 'completed') {
            return 0;
        }

        $comparisonDate = $this->actual_date ?? now();
        return $comparisonDate->diffInDays($this->target_date);
    }

    public function getStatusColorAttribute()
    {
        $colors = [
            'pending' => 'secondary',
            'in_progress' => 'primary',
            'completed' => 'success',
            'delayed' => 'danger'
        ];

        return $colors[$this->status] ?? 'secondary';
    }

    public function getStatusIconAttribute()
    {
        $icons = [
            'pending' => 'bi-circle',
            'in_progress' => 'bi-arrow-repeat',
            'completed' => 'bi-check-circle-fill',
            'delayed' => 'bi-exclamation-circle-fill'
        ];

        return $icons[$this->status] ?? 'bi-circle';
    }

    public function getProgressBarColorAttribute()
    {
        if ($this->progress_pct >= 100) {
            return 'success';
        } elseif ($this->progress_pct >= 75) {
            return 'info';
        } elseif ($this->progress_pct >= 50) {
            return 'primary';
        } elseif ($this->progress_pct >= 25) {
            return 'warning';
        } else {
            return 'danger';
        }
    }

    /**
     * Methods
     */
    public function markAsCompleted($userId = null)
    {
        $this->update([
            'status' => 'completed',
            'progress_pct' => 100,
            'actual_date' => now(),
            'completed_by' => $userId ?? auth()->id(),
            'completed_at' => now()
        ]);

        // Create notification
        if ($this->kegiatan && $this->kegiatan->penanggungJawab) {
            Notification::createMilestoneNotification(
                $this->kegiatan,
                $this->kegiatan->penanggungJawab,
                $this
            );
        }

        return $this;
    }

    public function updateProgress($progress)
    {
        $this->update([
            'progress_pct' => min(100, max(0, $progress))
        ]);

        return $this;
    }

    /**
     * Helper untuk Gantt Chart
     */
    public function toGanttData()
    {
        return [
            'id' => 'milestone_' . $this->id,
            'name' => $this->nama_milestone,
            'start' => $this->kegiatan->tanggal_mulai->format('Y-m-d'),
            'end' => $this->target_date->format('Y-m-d'),
            'progress' => $this->progress_pct,
            'custom_class' => $this->status
        ];
    }
}
