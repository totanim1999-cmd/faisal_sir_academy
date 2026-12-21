<?php

namespace App\Models;

use App\Support\Concerns\HasEmbeddableVideo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseCurriculumLesson extends Model
{
    use HasEmbeddableVideo;

    protected $fillable = ['module_id', 'title', 'video_url', 'is_free', 'order'];

    protected $casts = [
        'is_free' => 'boolean',
    ];

    public function module(): BelongsTo
    {
        return $this->belongsTo(CourseCurriculumModule::class, 'module_id');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(LessonMaterial::class, 'lesson_id');
    }

    public function getEmbedUrlAttribute(): ?string
    {
        return $this->embedUrlFor($this->video_url);
    }
}
