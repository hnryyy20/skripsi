<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->onDelete('cascade');
            $table->date('tanggal_laporan');
            $table->integer('progress_fisik'); // 0-100
            $table->decimal('realisasi_anggaran', 15, 2);
            $table->text('keterangan')->nullable();
            $table->string('foto_dokumentasi')->nullable();
            $table->text('kendala')->nullable();
            $table->foreignId('dilaporkan_oleh')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_progress');
    }
};
