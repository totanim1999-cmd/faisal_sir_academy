<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentSetting extends Model
{
    protected $fillable = [
        'bkash_personal_number', 'bkash_personal_enabled',
        'nagad_personal_number', 'nagad_personal_enabled',
        'rocket_personal_number', 'rocket_personal_enabled',
        'bkash_merchant_username', 'bkash_merchant_password',
        'bkash_merchant_app_key', 'bkash_merchant_app_secret', 'bkash_merchant_enabled',
        'nagad_merchant_id', 'nagad_merchant_public_key', 'nagad_merchant_private_key', 'nagad_merchant_enabled',
        'sslcommerz_store_id', 'sslcommerz_store_password', 'sslcommerz_sandbox', 'sslcommerz_enabled',
    ];

    protected $casts = [
        'bkash_personal_enabled' => 'boolean',
        'nagad_personal_enabled' => 'boolean',
        'rocket_personal_enabled' => 'boolean',
        'bkash_merchant_enabled' => 'boolean',
        'nagad_merchant_enabled' => 'boolean',
        'sslcommerz_sandbox' => 'boolean',
        'sslcommerz_enabled' => 'boolean',
    ];

    public static function current(): self
    {
        return static::first() ?? static::create([]);
    }

    public function availableMethods(): array
    {
        $methods = [];

        if ($this->bkash_personal_enabled && $this->bkash_personal_number) {
            $methods['bkash_personal'] = ['label' => 'বিকাশ (পার্সোনাল)', 'number' => $this->bkash_personal_number, 'manual' => true];
        }
        if ($this->nagad_personal_enabled && $this->nagad_personal_number) {
            $methods['nagad_personal'] = ['label' => 'নগদ (পার্সোনাল)', 'number' => $this->nagad_personal_number, 'manual' => true];
        }
        if ($this->rocket_personal_enabled && $this->rocket_personal_number) {
            $methods['rocket_personal'] = ['label' => 'রকেট (পার্সোনাল)', 'number' => $this->rocket_personal_number, 'manual' => true];
        }
        if ($this->bkash_merchant_enabled && $this->bkash_merchant_app_key) {
            $methods['bkash_merchant'] = ['label' => 'বিকাশ (মার্চেন্ট)', 'manual' => false];
        }
        if ($this->nagad_merchant_enabled && $this->nagad_merchant_id) {
            $methods['nagad_merchant'] = ['label' => 'নগদ (মার্চেন্ট)', 'manual' => false];
        }
        if ($this->sslcommerz_enabled && $this->sslcommerz_store_id) {
            $methods['sslcommerz'] = ['label' => 'SSLCommerz (কার্ড/মোবাইল ব্যাংকিং)', 'manual' => false];
        }

        return $methods;
    }
}
