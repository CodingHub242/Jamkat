<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingCourse extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title', 'slug', 'description', 'thumbnail', 'price',
        'level', 'duration_minutes', 'is_published', 'is_free',
        'prerequisites', 'learning_outcomes', 'category_id',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'duration_minutes' => 'integer',
        'is_published' => 'boolean',
        'is_free' => 'boolean',
        'prerequisites' => 'array',
        'learning_outcomes' => 'array',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function modules(): HasMany
    {
        return $this->hasMany(TrainingModule::class, 'course_id')->orderBy('sort_order');
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(TrainingEnrollment::class, 'course_id');
    }

    public function scopePublished($query)
    {
        return $query->where('is_published', true);
    }

    public function scopeFree($query)
    {
        return $query->where('is_free', true);
    }

    public function getTotalDurationAttribute(): int
    {
        return $this->modules->sum(fn($m) => $m->videos->sum('duration_seconds'));
    }

    public function getVideoCountAttribute(): int
    {
        return $this->modules->sum(fn($m) => $m->videos->count());
    }
}