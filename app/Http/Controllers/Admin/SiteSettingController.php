<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteSettingController extends Controller
{
    public function edit(): View
    {
        return view('admin.site-settings.edit', [
            'title' => 'সাইট সেটিংস',
            'settings' => SiteSetting::current(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'site_name' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:1000'],
            'logo' => ['nullable', 'image', 'max:2048'],
            'favicon' => ['nullable', 'mimes:png,jpg,jpeg,svg,ico', 'max:512'],
            'footer_description' => ['nullable', 'string', 'max:1000'],
            'copyright_text' => ['nullable', 'string', 'max:255'],
            'contact_email' => ['nullable', 'email', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'contact_phone_2' => ['nullable', 'string', 'max:50'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'facebook_url' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'string', 'max:255'],
            'instagram_url' => ['nullable', 'string', 'max:255'],
            'announcement_enabled' => ['nullable', 'boolean'],
            'announcement_text' => ['nullable', 'string', 'max:255'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'whatsapp_position' => ['nullable', 'in:left,right'],
        ], [], [
            'site_name' => 'সাইটের নাম',
            'tagline' => 'ট্যাগলাইন',
            'meta_description' => 'মেটা বিবরণ',
            'logo' => 'লোগো',
            'favicon' => 'ফেভিকন',
            'footer_description' => 'ফুটার বিবরণ',
            'copyright_text' => 'কপিরাইট টেক্সট',
            'contact_email' => 'ইমেইল',
            'contact_phone' => 'ফোন নম্বর',
            'contact_phone_2' => 'অতিরিক্ত ফোন নম্বর',
            'contact_address' => 'ঠিকানা',
            'facebook_url' => 'ফেসবুক লিংক',
            'youtube_url' => 'ইউটিউব লিংক',
            'instagram_url' => 'ইনস্টাগ্রাম লিংক',
            'announcement_text' => 'ঘোষণা টেক্সট',
            'whatsapp_number' => 'হোয়াটসঅ্যাপ নম্বর',
        ]);

        $data['announcement_enabled'] = $request->boolean('announcement_enabled');
        $data['whatsapp_position'] = $data['whatsapp_position'] ?? 'right';

        $settings = SiteSetting::current();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('site', 'public');
        }

        if ($request->hasFile('favicon')) {
            $data['favicon'] = $request->file('favicon')->store('site', 'public');
        }

        $settings->update($data);

        return back()->with('status', 'সাইট সেটিংস আপডেট করা হয়েছে।');
    }
}
