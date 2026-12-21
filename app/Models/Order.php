<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'order_number', 'user_id', 'name', 'guardian_name', 'email', 'phone', 'whatsapp_number',
        'address', 'institution_name',
        'payment_method', 'sender_number', 'transaction_id', 'coupon_code',
        'subtotal', 'discount', 'total', 'status',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function generateOrderNumber(): string
    {
        return 'FSA-' . now()->format('ymd') . '-' . strtoupper(substr(uniqid(), -5));
    }

    public function getRouteKeyName(): string
    {
        return 'order_number';
    }

    public function getPaymentMethodLabelAttribute(): string
    {
        return match ($this->payment_method) {
            'bkash_personal' => 'বিকাশ (পার্সোনাল)',
            'nagad_personal' => 'নগদ (পার্সোনাল)',
            'rocket_personal' => 'রকেট (পার্সোনাল)',
            'bkash_merchant' => 'বিকাশ (মার্চেন্ট)',
            'nagad_merchant' => 'নগদ (মার্চেন্ট)',
            'sslcommerz' => 'SSLCommerz',
            default => $this->payment_method,
        };
    }
}
