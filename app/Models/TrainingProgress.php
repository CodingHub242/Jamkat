<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrainingProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'enrollment_id', 'video_id', 'watched_seconds', 'total_seconds',
        'completion_percentage', 'is_completed', 'completed_at', 'watch_positions',
    ];

    protected $casts = [
        'watched_seconds' => 'integer',
        'total_seconds' => 'integer',
        'completion_percentage' => 'decimal:2',
        'is_completed' => 'boolean',
        'completed_at' => 'datetime',
        'watch_positions' => 'array',
    ];

    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(TrainingEnrollment::class);
    }

    public function video(): BelongsTo
    {
        return $this->belongsTo(TrainingVideo::class);
    }

    public function markCompleted(): void
    {
        $this->update([
            'is_completed' => true,
            'completion_percentage' => 100,
            'completed_at' => now(),
            'watched_seconds' => $this->total_seconds,
        ]);
    }

    public function updateProgress(int $watchedSeconds, int $totalSeconds): void
    {
        $percentage = $totalSeconds > 0 ? round(($watchedSeconds / $totalSeconds) * 100, 2) : 0;
        
        $this->update([
            'watched_seconds' => $watchedSeconds,
            'total_seconds' => $totalSeconds,
            'completion_percentage' => $percentage,
            'is_completed' => $percentage >= 95, // 95% threshold for completion
        ]);

        if ($this->is_completed && !$this->completed_at) {
            $this->markCompleted();
        }
    }
}