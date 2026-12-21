<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SmsSetting;
use App\Services\BulkSmsBdService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.sms-settings.edit', [
            'title' => 'এসএমএস সেটিংস',
            'settings' => SmsSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'api_key' => ['nullable', 'string', 'max:255'],
            'sender_id' => ['nullable', 'string', 'max:255'],
            'is_enabled' => ['nullable', 'boolean'],
        ]);

        $data['is_enabled'] = $request->boolean('is_enabled');

        $settings = SmsSetting::current();
        $settings->update($data);

        return back()->with('status', 'এসএমএস সেটিংস আপডেট করা হয়েছে।');
    }

    public function sendTest(Request $request, BulkSmsBdService $sms): RedirectResponse
    {
        $data = $request->validate([
            'test_phone' => ['required', 'string', 'regex:/^01[3-9]\d{8}$/'],
        ], [], [
            'test_phone' => 'মোবাইল নম্বর',
        ]);

        $sent = $sms->send($data['test_phone'], 'ফয়সাল স্যার একাডেমি — এটি একটি টেস্ট এসএমএস।');

        if (! $sent) {
            return back()->withErrors([
                'test_phone' => 'এসএমএস পাঠানো যায়নি। সেটিংস/ক্রেডিট যাচাই করুন এবং লগ দেখুন।',
            ]);
        }

        return back()->with('status', 'টেস্ট এসএমএস পাঠানো হয়েছে।');
    }
}
