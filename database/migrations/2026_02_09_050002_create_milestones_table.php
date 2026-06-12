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
        Schema::create('milestones', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->onDelete('cascade');
            
            $table->string('nama_milestone');
            $table->text('deskripsi')->nullable();
            $table->integer('urutan')->unsigned(); // 1, 2, 3, ...
            
            // Timeline
            $table->date('target_date');
            $table->date('actual_date')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'in_progress', 'completed', 'delayed'])->default('pending');
            
            // Progress
            $table->integer('progress_pct')->unsigned()->default(0); // 0-100
            $table->integer('target_progress')->unsigned()->default(0); // Expected progress at this milestone
            
            // Budget (optional - untuk tracking budget per milestone)
            $table->decimal('alokasi_anggaran', 15, 2)->nullable();
            $table->decimal('realisasi_anggaran', 15, 2)->nullable();
            
            // Notes
            $table->text('catatan')->nullable();
            
            // Tracking
            $table->foreignId('completed_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('completed_at')->nullable();
            
            $table->timestamps();

            // Indexes
            $table->index(['kegiatan_id', 'urutan']);
            $table->index('status');
            $table->index('target_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('milestones');
    }
};
