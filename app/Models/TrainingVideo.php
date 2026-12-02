<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TrainingVideo extends Model
{
    use HasFactory;

    protected $fillable = [
        'module_id', 'title', 'description', 'video_url', 'thumbnail',
        'duration_seconds', 'sort_order', 'is_free_preview', 'resources',
    ];

    protected $casts = [
        'duration_seconds' => 'integer',
        'sort_order' => 'integer',
        'is_free_preview' => 'boolean',
        'resources' => 'array',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(TrainingModule::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(TrainingProgress::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class);
    }

    public function getFormattedDurationAttribute(): string
    {
        $minutes = floor($this->duration_seconds / 60);
        $seconds = $this->duration_seconds % 60;
        return sprintf('%d:%02d', $minutes, $seconds);
    }
}