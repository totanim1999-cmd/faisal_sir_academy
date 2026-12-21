<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mentor extends Model
{
    protected $fillable = [
        'name', 'slug', 'designation', 'experience_years', 'subjects', 'qualification',
        'photo', 'short_bio', 'is_published', 'order',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'experience_years' => 'integer',
    ];

    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }

    public function getSubjectsListAttribute(): array
    {
        if (! $this->subjects) {
            return [];
        }

        return array_filter(array_map('trim', explode(',', $this->subjects)));
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getPhotoUrlAttribute(): string
    {
        if (! $this->photo) {
            return asset('images/instructor-about.jpg');
        }

        return str_starts_with($this->photo, 'mentors/')
            ? asset('storage/'.$this->photo)
            : asset('images/'.$this->photo);
    }
}
