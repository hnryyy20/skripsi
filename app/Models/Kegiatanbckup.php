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
}
