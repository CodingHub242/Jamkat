<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class TrainingEnrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'course_id', 'status', 'amount_paid',
        'payment_status', 'payment_reference', 'enrolled_at',
        'completed_at', 'expires_at',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime',
        'expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(TrainingCourse::class);
    }

    public function progress(): HasMany
    {
        return $this->hasMany(TrainingProgress::class, 'enrollment_id');
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function isPaid(): bool
    {
        return $this->payment_status === 'paid' || $this->course->is_free;
    }

    public function getProgressPercentageAttribute(): float
    {
        $totalVideos = $this->course->video_count;
        if ($totalVideos === 0) return 0;
        
        $completedVideos = $this->progress()->where('is_completed', true)->count();
        return round(($completedVideos / $totalVideos) * 100, 2);
    }

    public function canAccessVideo(TrainingVideo $video): bool
    {
        if ($this->course->is_free) return true;
        if ($video->is_free_preview) return true;
        return $this->isPaid();
    }
}