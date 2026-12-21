<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class LessonMaterial extends Model
{
    protected $fillable = ['lesson_id', 'title', 'file_path'];

    public function lesson(): BelongsTo
    {
        return $this->belongsTo(CourseCurriculumLesson::class, 'lesson_id');
    }

    public function getFileUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->file_path);
    }
}
