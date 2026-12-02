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
        Schema::create('tuition_students', function (Blueprint $table) {
            $table->id();
            $table->string('child_name');
            $table->date('date_of_birth');
            $table->enum('gender', ['male', 'female']);
            $table->string('class_level'); // e.g., Primary 1-6, JHS 1-3, SHS 1-3
            $table->string('parent_guardian');
            $table->string('phone_number');
            $table->string('location');
            $table->text('subjects'); // JSON array of subjects selected
            $table->string('payment_option'); // option1 or option2
            $table->decimal('amount_paid', 10, 2)->default(0);
            $table->enum('payment_status', ['pending', 'partial', 'paid', 'failed'])->default('pending');
            $table->string('payment_reference')->nullable();
            $table->text('terms_accepted')->nullable();
            $table->boolean('terms_and_conditions')->default(false);
            $table->enum('status', ['pending', 'approved', 'active', 'suspended', 'completed'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tuition_students');
    }
};
