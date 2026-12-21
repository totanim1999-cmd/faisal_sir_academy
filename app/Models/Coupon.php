<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Coupon extends Model
{
    protected $fillable = ['code', 'course_id', 'discount_type', 'discount_value', 'is_active', 'expires_at'];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function isValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        return ! $this->expires_at || $this->expires_at->isFuture();
    }

    public function appliesToCourseIds(array $courseIds): bool
    {
        return $this->course_id === null || in_array($this->course_id, $courseIds, true);
    }

    public function discountFor(int $subtotal): int
    {
        if ($this->discount_type === 'percent') {
            return (int) round($subtotal * $this->discount_value / 100);
        }

        return min($this->discount_value, $subtotal);
    }
}
