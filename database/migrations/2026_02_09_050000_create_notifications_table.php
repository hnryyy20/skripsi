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
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('kegiatan_id')->nullable()->constrained('kegiatan')->onDelete('cascade');
            $table->enum('type', [
                'deadline_passed',      // Kegiatan melewati deadline
                'at_risk',             // Progress < 50% saat waktu > 75%
                'over_budget',         // Realisasi > alokasi
                'no_update',           // Tidak ada laporan 7 hari
                'completion',          // Kegiatan selesai
                'evaluation_needed',   // Perlu evaluasi
                'comment_received',    // Ada comment baru
                'milestone_completed'  // Milestone selesai
            ]);
            $table->string('title');
            $table->text('message');
            $table->enum('priority', ['low', 'medium', 'high', 'critical'])->default('medium');
            $table->boolean('is_read')->default(false);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index(['user_id', 'is_read']);
            $table->index('type');
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
