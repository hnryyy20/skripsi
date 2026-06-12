<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama',
        'nip',
        'email',
        'password',
        'role',
        'bidang',
        'jabatan',
        'foto',
        'status'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relationships
     */

    // Kegiatan yang ditangani user sebagai penanggung jawab
    public function kegiatanDitangani()
    {
        return $this->hasMany(Kegiatan::class, 'penanggung_jawab_id');
    }

    // Laporan progress yang dibuat user
    public function laporanProgress()
    {
        return $this->hasMany(LaporanProgress::class, 'dilaporkan_oleh');
    }

    // ===== NEW RELATIONSHIPS =====

    // Notifications relationship
    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function unreadNotifications()
    {
        return $this->notifications()->unread();
    }

    // Evaluasi relationship
    public function evaluasiKegiatan()
    {
        return $this->hasMany(EvaluasiKegiatan::class, 'evaluated_by');
    }

    // Comments relationship
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Milestones completed by user
    public function milestonesCompleted()
    {
        return $this->hasMany(Milestone::class, 'completed_by');
    }

    /**
     * Helper Methods untuk Check Role
     */

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isKadis()
    {
        return $this->role === 'kadis';
    }

    public function isKabid()
    {
        return $this->role === 'kabid';
    }

    public function isStaff()
    {
        return $this->role === 'staff';
    }

    /**
     * Helper Methods untuk Check Bidang
     */

    public function isPTR()
    {
        return $this->bidang === 'PTR';
    }

    public function isBM()
    {
        return $this->bidang === 'BM';
    }

    public function isCK()
    {
        return $this->bidang === 'CK';
    }

    public function isSDA()
    {
        return $this->bidang === 'SDA';
    }

    /**
     * Scopes
     */

    // Scope untuk filter user aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'aktif');
    }

    // Scope untuk filter berdasarkan role
    public function scopeByRole($query, $role)
    {
        return $query->where('role', $role);
    }

    // Scope untuk filter berdasarkan bidang
    public function scopeByBidang($query, $bidang)
    {
        return $query->where('bidang', $bidang);
    }

    /**
     * Accessor untuk nama bidang lengkap
     */
    public function getNamaBidangLengkapAttribute()
    {
        $bidangNames = [
            'PTR' => 'Penataan Ruang dan Pertanahan',
            'BM' => 'Bina Marga',
            'CK' => 'Cipta Karya',
            'SDA' => 'Sumber Daya Air',
            'UMUM' => 'Umum'
        ];

        return $bidangNames[$this->bidang] ?? $this->bidang;
    }

    /**
     * Accessor untuk nama role lengkap
     */
    public function getNamaRoleLengkapAttribute()
    {
        $roleNames = [
            'admin' => 'Administrator',
            'kadis' => 'Kepala Dinas',
            'kabid' => 'Kepala Bidang',
            'staff' => 'Staff'
        ];

        return $roleNames[$this->role] ?? $this->role;
    }

    /**
     * Get user's avatar initials
     */
    public function getInitialsAttribute()
    {
        $words = explode(' ', $this->nama);
        if (count($words) >= 2) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1));
        }
        return strtoupper(substr($this->nama, 0, 2));
    }

    /**
     * Get foto URL dengan fallback
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(public_path('storage/foto_user/' . $this->foto))) {
            return asset('storage/foto_user/' . $this->foto);
        }

        // Fallback ke avatar placeholder
        return 'https://ui-avatars.com/api/?name=' . urlencode($this->nama) . '&color=7F9CF5&background=EBF4FF';
    }

    /**
     * ===== NEW HELPER METHODS =====
     */

    /**
     * Get unread notification count
     */
    public function getUnreadNotificationCountAttribute()
    {
        return $this->unreadNotifications()->count();
    }

    /**
     * Get user's performance score (based on evaluations)
     */
    public function getPerformanceScoreAttribute()
    {
        $kegiatanIds = $this->kegiatanDitangani()->pluck('id');
        
        if ($kegiatanIds->isEmpty()) {
            return null;
        }

        $avgScore = EvaluasiKegiatan::whereIn('kegiatan_id', $kegiatanIds)
            ->avg('score_total');

        return $avgScore ? round($avgScore, 2) : null;
    }

    /**
     * Check if user has pending feedback/questions
     */
    public function hasPendingFeedback()
    {
        $kegiatanIds = $this->kegiatanDitangani()->pluck('id');
        
        return Comment::whereIn('kegiatan_id', $kegiatanIds)
            ->whereIn('type', ['feedback', 'question'])
            ->where('status', 'open')
            ->exists();
    }
}
