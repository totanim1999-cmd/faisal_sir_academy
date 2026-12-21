<?php

namespace Database\Seeders;

use App\Models\PaymentSetting;
use Illuminate\Database\Seeder;

class PaymentSettingSeeder extends Seeder
{
    public function run(): void
    {
        if (PaymentSetting::count() === 0) {
            PaymentSetting::create([]);
        }
    }
}
