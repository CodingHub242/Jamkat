<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingModule extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id', 'title', 'description', 'sort_order', 'is_free_preview',
    ];

    protected $casts = [
        'sort_order' => 'integer',
        'is_free_preview' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class);
    }

    public function videos(): HasMany
    {
        return $this->hasMany(TrainingVideo::class, 'module_id')->orderBy('sort_order');
    }

    public function getDurationAttribute(): int
    {
        return $this->videos->sum('duration_seconds');
    }

    public function getVideoCountAttribute(): int
    {
        return $this->videos->count();
    }
}