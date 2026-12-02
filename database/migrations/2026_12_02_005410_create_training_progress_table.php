<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('training_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('enrollment_id')->constrained('training_enrollments')->onDelete('cascade');
            $table->foreignId('video_id')->constrained('training_videos')->onDelete('cascade');
            $table->integer('watched_seconds')->default(0);
            $table->integer('total_seconds')->default(0);
            $table->decimal('completion_percentage', 5, 2)->default(0);
            $table->boolean('is_completed')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->json('watch_positions')->nullable(); // for resume functionality
            $table->timestamps();
            
            $table->unique(['enrollment_id', 'video_id']);
            $table->index(['enrollment_id', 'is_completed']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_progress');
    }
};