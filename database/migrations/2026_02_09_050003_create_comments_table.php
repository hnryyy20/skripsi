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
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kegiatan_id')->constrained('kegiatan')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('parent_id')->nullable()->constrained('comments')->onDelete('cascade'); // For nested comments/replies
            
            $table->text('comment_text');
            
            // Attachments (comma separated file names)
            $table->text('attachments')->nullable();
            
            // Comment type
            $table->enum('type', ['comment', 'feedback', 'question', 'update'])->default('comment');
            
            // Mentions (JSON array of user_ids yang di-mention)
            $table->json('mentions')->nullable();
            
            // Status for feedback tracking
            $table->enum('status', ['open', 'resolved', 'closed'])->nullable();
            
            $table->timestamps();

            // Indexes
            $table->index(['kegiatan_id', 'created_at']);
            $table->index('user_id');
            $table->index('parent_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
