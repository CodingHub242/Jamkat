<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('short_description')->nullable();
            $table->decimal('price', 10, 2)->default(0);
            $table->string('duration')->nullable();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->default('repair');
            $table->boolean('requires_appointment')->default(true);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->json('images')->nullable();
            $table->string('thumbnail')->nullable();
            $table->json('included_items')->nullable();
            $table->json('requirements')->nullable();
            $table->integer('sort_order')->default(0);
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'name', 'slug', 'description', 'short_description',
                'price', 'duration', 'category_id', 'type',
                'requires_appointment', 'is_active', 'is_featured',
                'images', 'thumbnail', 'included_items', 'requirements',
                'sort_order', 'deleted_at'
            ]);
        });
    }
};