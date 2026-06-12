<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanProgress extends Model
{
    use HasFactory;

    protected $table = 'laporan_progress';

    protected $fillable = [
        'kegiatan_id',
        'tanggal_laporan',
        'progress_fisik',
        'realisasi_anggaran',
        'keterangan',
        'dokumentasi_foto',
        'kendala',
        'dilaporkan_oleh'
    ];

    protected $casts = [
        'tanggal_laporan' => 'date',
        'realisasi_anggaran' => 'decimal:2'
    ];

    // Relationships
    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'dilaporkan_oleh');
    }
}
