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
        Schema::create('tuition_assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained('tuition_students')->onDelete('cascade');
            $table->string('subject');
            $table->string('month'); // e.g., January, February, etc.
            $table->integer('year');
            $table->decimal('score', 5, 2)->nullable();
            $table->text('comments')->nullable();
            $table->string('graded_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_assessments');
    }
};
