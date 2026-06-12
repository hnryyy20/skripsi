<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('evaluasi_kegiatan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->onDelete('cascade');
            $table->foreignId('evaluated_by')->constrained('users')->onDelete('cascade');
            
            // Rating 1-5 untuk setiap aspek
            $table->integer('rating_waktu')->unsigned()->default(3); // 1-5
            $table->integer('rating_kualitas')->unsigned()->default(3); // 1-5
            $table->integer('rating_anggaran')->unsigned()->default(3); // 1-5
            $table->integer('rating_target')->unsigned()->default(3); // 1-5
            
            // Auto-calculated score (average of ratings)
            $table->decimal('score_total', 3, 2)->default(3.00); // 1.00-5.00
            
            // Status evaluasi
            $table->enum('status', ['memuaskan', 'cukup', 'kurang'])->default('cukup');
            
            // Catatan evaluasi
            $table->text('catatan')->nullable();
            $table->text('rekomendasi')->nullable();
            
            // Performance metrics (auto-calculated)
            $table->boolean('tepat_waktu')->default(false);
            $table->boolean('sesuai_anggaran')->default(false);
            $table->integer('keterlambatan_hari')->default(0);
            $table->decimal('efisiensi_anggaran_persen', 5, 2)->default(0); // %
            
            $table->timestamps();

            // Indexes
            $table->index('kegiatan_id');
            $table->index('evaluated_by');
            $table->index('status');
            $table->index('score_total');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_kegiatan');
    }
};
