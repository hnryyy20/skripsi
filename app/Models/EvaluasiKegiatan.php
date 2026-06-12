<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EvaluasiKegiatan extends Model
{
    use HasFactory;

    protected $table = 'evaluasi_kegiatan';

    protected $fillable = [
        'kegiatan_id',
        'evaluated_by',
        'rating_waktu',
        'rating_kualitas',
        'rating_anggaran',
        'rating_target',
        'score_total',
        'status',
        'catatan',
        'rekomendasi',
        'tepat_waktu',
        'sesuai_anggaran',
        'keterlambatan_hari',
        'efisiensi_anggaran_persen'
    ];

    protected $casts = [
        'score_total' => 'decimal:2',
        'efisiensi_anggaran_persen' => 'decimal:2',
        'tepat_waktu' => 'boolean',
        'sesuai_anggaran' => 'boolean',
        'keterlambatan_hari' => 'integer'
    ];

    /**
     * Relationships
     */
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function evaluator()
    {
        return $this->belongsTo(User::class, 'evaluated_by');
    }

    /**
     * Auto-calculate score saat save
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($evaluasi) {
            // Calculate average score
            $evaluasi->score_total = (
                $evaluasi->rating_waktu +
                $evaluasi->rating_kualitas +
                $evaluasi->rating_anggaran +
                $evaluasi->rating_target
            ) / 4;

            // Determine status based on score
            if ($evaluasi->score_total >= 4.0) {
                $evaluasi->status = 'memuaskan';
            } elseif ($evaluasi->score_total >= 3.0) {
                $evaluasi->status = 'cukup';
            } else {
                $evaluasi->status = 'kurang';
            }

            // Calculate performance metrics from kegiatan
            $kegiatan = $evaluasi->kegiatan;
            if ($kegiatan) {
                // Tepat waktu check
                $evaluasi->tepat_waktu = $kegiatan->tanggal_selesai >= now()->toDateString();
                
                // Keterlambatan hari
                if (!$evaluasi->tepat_waktu) {
                    $evaluasi->keterlambatan_hari = now()->diffInDays($kegiatan->tanggal_selesai);
                }

                // Sesuai anggaran check
                $totalRealisasi = $kegiatan->laporanProgress()->sum('realisasi_anggaran');
                $evaluasi->sesuai_anggaran = $totalRealisasi <= $kegiatan->anggaran;
                
                // Efisiensi anggaran
                if ($kegiatan->anggaran > 0) {
                    $evaluasi->efisiensi_anggaran_persen = ($totalRealisasi / $kegiatan->anggaran) * 100;
                }
            }
        });
    }

    /**
     * Scopes
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeHighScore($query)
    {
        return $query->where('score_total', '>=', 4.0);
    }

    public function scopeLowScore($query)
    {
        return $query->where('score_total', '<', 3.0);
    }

    public function scopeRecentEvaluations($query, $days = 30)
    {
        return $query->where('created_at', '>=', now()->subDays($days));
    }

    /**
     * Accessors
     */
    public function getScorePercentAttribute()
    {
        return ($this->score_total / 5) * 100;
    }

    public function getStatusBadgeAttribute()
    {
        $badges = [
            'memuaskan' => 'success',
            'cukup' => 'warning',
            'kurang' => 'danger'
        ];

        return $badges[$this->status] ?? 'secondary';
    }

    public function getStatusIconAttribute()
    {
        $icons = [
            'memuaskan' => 'bi-emoji-smile',
            'cukup' => 'bi-emoji-neutral',
            'kurang' => 'bi-emoji-frown'
        ];

        return $icons[$this->status] ?? 'bi-circle';
    }

    /**
     * Helper methods
     */
    public function getStarRating($aspect)
    {
        $rating = 0;
        switch ($aspect) {
            case 'waktu':
                $rating = $this->rating_waktu;
                break;
            case 'kualitas':
                $rating = $this->rating_kualitas;
                break;
            case 'anggaran':
                $rating = $this->rating_anggaran;
                break;
            case 'target':
                $rating = $this->rating_target;
                break;
        }

        $stars = '';
        for ($i = 1; $i <= 5; $i++) {
            $stars .= $i <= $rating ? '⭐' : '☆';
        }
        return $stars;
    }

    public function isExcellent()
    {
        return $this->score_total >= 4.5;
    }

    public function isGood()
    {
        return $this->score_total >= 4.0 && $this->score_total < 4.5;
    }

    public function isFair()
    {
        return $this->score_total >= 3.0 && $this->score_total < 4.0;
    }

    public function isPoor()
    {
        return $this->score_total < 3.0;
    }
}
