<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class SiteSetting extends Model
{
    protected $fillable = [
        'site_name', 'tagline', 'meta_description', 'logo', 'favicon',
        'footer_description', 'copyright_text',
        'contact_email', 'contact_phone', 'contact_phone_2', 'contact_address',
        'facebook_url', 'youtube_url', 'instagram_url',
        'announcement_enabled', 'announcement_text',
        'whatsapp_number', 'whatsapp_position',
    ];

    protected $casts = [
        'announcement_enabled' => 'boolean',
    ];

    public static function current(): self
    {
        return static::first() ?? static::create([]);
    }

    public function getLogoUrlAttribute(): string
    {
        if (! $this->logo) {
            return asset('images/logo.png');
        }

        return Storage::disk('public')->url($this->logo);
    }

    public function getFaviconUrlAttribute(): ?string
    {
        if (! $this->favicon) {
            return null;
        }

        return Storage::disk('public')->url($this->favicon);
    }

    public function getWhatsappLinkAttribute(): ?string
    {
        if (! $this->whatsapp_number) {
            return null;
        }

        return 'https://wa.me/'.preg_replace('/\D/', '', $this->whatsapp_number);
    }
}
