<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BlogPost extends Model
{
    protected $fillable = [
        'slug', 'title', 'tag', 'excerpt', 'body', 'image',
        'author', 'is_published', 'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/hero-card.jpg');
        }

        return str_starts_with($this->image, 'blog/')
            ? asset('storage/' . $this->image)
            : asset('images/' . $this->image);
    }
}
