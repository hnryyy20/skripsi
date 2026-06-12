<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'kegiatan_id',
        'type',
        'title',
        'message',
        'priority',
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
        'created_at' => 'datetime',
    ];

    /**
     * Relationships
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    /**
     * Scopes
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    public function scopeRead($query)
    {
        return $query->where('is_read', true);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeRecent($query, $days = 7)
    {
        return $query->where('created_at', '>=', Carbon::now()->subDays($days));
    }

    /**
     * Methods
     */
    public function markAsRead()
    {
        $this->update([
            'is_read' => true,
            'read_at' => now()
        ]);
    }

    public function markAsUnread()
    {
        $this->update([
            'is_read' => false,
            'read_at' => null
        ]);
    }

    /**
     * Accessors
     */
    public function getIconAttribute()
    {
        $icons = [
            'deadline_passed' => 'bi-calendar-x',
            'at_risk' => 'bi-exclamation-triangle',
            'over_budget' => 'bi-wallet2',
            'no_update' => 'bi-clock-history',
            'completion' => 'bi-check-circle',
            'evaluation_needed' => 'bi-star',
            'comment_received' => 'bi-chat-dots',
            'milestone_completed' => 'bi-flag'
        ];

        return $icons[$this->type] ?? 'bi-bell';
    }

    public function getColorAttribute()
    {
        $colors = [
            'deadline_passed' => 'danger',
            'at_risk' => 'warning',
            'over_budget' => 'danger',
            'no_update' => 'warning',
            'completion' => 'success',
            'evaluation_needed' => 'info',
            'comment_received' => 'primary',
            'milestone_completed' => 'success'
        ];

        return $colors[$this->type] ?? 'secondary';
    }

    public function getTimeAgoAttribute()
    {
        return $this->created_at->diffForHumans();
    }

    /**
     * Static Helper Methods untuk Create Notifications
     */
    public static function createDeadlineAlert($kegiatan, $user)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'deadline_passed',
            'title' => 'Kegiatan Melewati Deadline',
            'message' => "Kegiatan '{$kegiatan->nama_kegiatan}' telah melewati deadline.",
            'priority' => 'high'
        ]);
    }

    public static function createAtRiskAlert($kegiatan, $user)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'at_risk',
            'title' => 'Kegiatan Berisiko Terlambat',
            'message' => "Kegiatan '{$kegiatan->nama_kegiatan}' memiliki progress rendah ({$kegiatan->progress}%). Perlu percepatan!",
            'priority' => 'high'
        ]);
    }

    public static function createOverBudgetAlert($kegiatan, $user, $realisasi)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'over_budget',
            'title' => 'Anggaran Melebihi Alokasi',
            'message' => "Kegiatan '{$kegiatan->nama_kegiatan}' realisasi anggaran (Rp " . number_format($realisasi, 0, ',', '.') . ") melebihi alokasi.",
            'priority' => 'critical'
        ]);
    }

    public static function createNoUpdateAlert($kegiatan, $user, $days)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'no_update',
            'title' => 'Tidak Ada Update',
            'message' => "Kegiatan '{$kegiatan->nama_kegiatan}' tidak ada laporan selama {$days} hari.",
            'priority' => 'medium'
        ]);
    }

    public static function createCompletionNotification($kegiatan, $user)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'completion',
            'title' => 'Kegiatan Selesai',
            'message' => "Kegiatan '{$kegiatan->nama_kegiatan}' telah selesai. Silakan lakukan evaluasi.",
            'priority' => 'low'
        ]);
    }

    public static function createEvaluationNeeded($kegiatan, $user)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'evaluation_needed',
            'title' => 'Evaluasi Diperlukan',
            'message' => "Kegiatan '{$kegiatan->nama_kegiatan}' perlu dievaluasi.",
            'priority' => 'medium'
        ]);
    }

    public static function createCommentNotification($kegiatan, $user, $commenter)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'comment_received',
            'title' => 'Komentar Baru',
            'message' => "{$commenter->nama} mengomentari kegiatan '{$kegiatan->nama_kegiatan}'.",
            'priority' => 'low'
        ]);
    }

    public static function createMilestoneNotification($kegiatan, $user, $milestone)
    {
        return self::create([
            'user_id' => $user->id,
            'kegiatan_id' => $kegiatan->id,
            'type' => 'milestone_completed',
            'title' => 'Milestone Selesai',
            'message' => "Milestone '{$milestone->nama_milestone}' pada kegiatan '{$kegiatan->nama_kegiatan}' telah selesai.",
            'priority' => 'low'
        ]);
    }
}
