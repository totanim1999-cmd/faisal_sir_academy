<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Exam extends Model
{
    protected $fillable = ['course_id', 'title', 'description', 'duration_minutes', 'is_published', 'results_published'];

    protected $casts = [
        'is_published' => 'boolean',
        'results_published' => 'boolean',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ExamQuestion::class)->orderBy('order');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ExamSubmission::class);
    }

    public function submissionFor(User $user): ?ExamSubmission
    {
        return $this->submissions->firstWhere('user_id', $user->id);
    }
}
