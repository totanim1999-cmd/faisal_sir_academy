<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.payment-settings.edit', [
            'title' => 'পেমেন্ট সেটিংস',
            'settings' => PaymentSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bkash_personal_number' => ['nullable', 'string', 'max:30'],
            'bkash_personal_enabled' => ['nullable', 'boolean'],
            'nagad_personal_number' => ['nullable', 'string', 'max:30'],
            'nagad_personal_enabled' => ['nullable', 'boolean'],
            'rocket_personal_number' => ['nullable', 'string', 'max:30'],
            'rocket_personal_enabled' => ['nullable', 'boolean'],

            'bkash_merchant_username' => ['nullable', 'string', 'max:255'],
            'bkash_merchant_password' => ['nullable', 'string', 'max:255'],
            'bkash_merchant_app_key' => ['nullable', 'string', 'max:255'],
            'bkash_merchant_app_secret' => ['nullable', 'string', 'max:255'],
            'bkash_merchant_enabled' => ['nullable', 'boolean'],

            'nagad_merchant_id' => ['nullable', 'string', 'max:255'],
            'nagad_merchant_public_key' => ['nullable', 'string'],
            'nagad_merchant_private_key' => ['nullable', 'string'],
            'nagad_merchant_enabled' => ['nullable', 'boolean'],

            'sslcommerz_store_id' => ['nullable', 'string', 'max:255'],
            'sslcommerz_store_password' => ['nullable', 'string', 'max:255'],
            'sslcommerz_sandbox' => ['nullable', 'boolean'],
            'sslcommerz_enabled' => ['nullable', 'boolean'],
        ]);

        foreach (['bkash_personal_enabled', 'nagad_personal_enabled', 'rocket_personal_enabled', 'bkash_merchant_enabled', 'nagad_merchant_enabled', 'sslcommerz_enabled', 'sslcommerz_sandbox'] as $flag) {
            $data[$flag] = $request->boolean($flag);
        }

        $settings = PaymentSetting::current();
        $settings->update($data);

        return back()->with('status', 'পেমেন্ট সেটিংস আপডেট করা হয়েছে।');
    }
}
