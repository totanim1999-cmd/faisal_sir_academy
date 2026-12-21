<?php

namespace App\Models;

use App\Support\Concerns\HasEmbeddableVideo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Course extends Model
{
    use HasEmbeddableVideo;

    protected $fillable = [
        'slug', 'title', 'category_id', 'description', 'level', 'duration',
        'lessons_label', 'students_label', 'rating', 'price', 'old_price',
        'image', 'badge', 'is_published', 'order', 'intro_video_url', 'schedule',
        'facebook_group_link', 'whatsapp_group_link',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function mentors(): BelongsToMany
    {
        return $this->belongsToMany(Mentor::class);
    }

    public function learningPoints(): HasMany
    {
        return $this->hasMany(CourseLearningPoint::class)->orderBy('order');
    }

    public function curriculumModules(): HasMany
    {
        return $this->hasMany(CourseCurriculumModule::class)->orderBy('order');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(CourseReview::class)->where('is_published', true);
    }

    public function exams(): HasMany
    {
        return $this->hasMany(Exam::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function activeCoupon(): HasOne
    {
        return $this->hasOne(Coupon::class)
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    public function isEnrolledBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->enrollments()->where('user_id', $user->id)->exists();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/hero-card.jpg');
        }

        return str_starts_with($this->image, 'courses/')
            ? asset('storage/' . $this->image)
            : asset('images/' . $this->image);
    }

    public function getIntroVideoEmbedUrlAttribute(): ?string
    {
        return $this->embedUrlFor($this->intro_video_url);
    }
}
