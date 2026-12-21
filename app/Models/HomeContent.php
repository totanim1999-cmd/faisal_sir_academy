<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class HomeContent extends Model
{
    protected $fillable = [
        'hero_badge_text', 'hero_title', 'hero_title_highlight', 'hero_subtitle', 'hero_image',
        'free_class_url', 'intro_video_url',
    ];

    public static function current(): self
    {
        return static::first() ?? static::create([]);
    }

    public function getHeroImageUrlAttribute(): string
    {
        if (! $this->hero_image) {
            return asset('images/hero-card.jpg');
        }

        return Storage::disk('public')->url($this->hero_image);
    }

    public function getFreeClassUrlOrDefaultAttribute(): string
    {
        return $this->free_class_url ?: 'https://www.youtube.com/@faysalsir/';
    }

    public function getIntroVideoEmbedUrlAttribute(): ?string
    {
        $url = $this->intro_video_url;
        if (! $url) {
            return null;
        }

        if (preg_match('/(?:youtu\.be\/|youtube\.com\/(?:watch\?v=|embed\/|shorts\/))([A-Za-z0-9_-]{6,})/', $url, $m)) {
            return 'https://www.youtube.com/embed/' . $m[1];
        }

        if (preg_match('/vimeo\.com\/(?:video\/)?(\d+)/', $url, $m)) {
            return 'https://player.vimeo.com/video/' . $m[1];
        }

        return $url;
    }
}
