<?php

namespace Database\Seeders;

use App\Models\SiteSetting;
use Illuminate\Database\Seeder;

class SiteSettingSeeder extends Seeder
{
    public function run(): void
    {
        if (SiteSetting::count() > 0) {
            return;
        }

        SiteSetting::create([
            'site_name' => 'ফয়সাল স্যার একাডেমি',
            'tagline' => 'শিখুন, বাড়ুন, সফল হোন',
            'meta_description' => 'ফয়সাল স্যার একাডেমিতে দক্ষতা ভিত্তিক অনলাইন কোর্স করুন — এক্সপার্ট মেন্টর ও প্র্যাকটিক্যাল প্রজেক্টের মাধ্যমে।',
            'footer_description' => 'দক্ষতা ভিত্তিক প্র্যাকটিক্যাল কোর্সের মাধ্যমে শিখুন, নিজেকে গড়ে তুলুন আর ক্যারিয়ারে সফলতা অর্জন করুন — এই লক্ষ্য নিয়েই ফয়সাল স্যার একাডেমির পথচলা।',
            'copyright_text' => 'ফয়সাল স্যার একাডেমি। সর্বস্বত্ব সংরক্ষিত।',
            'contact_email' => 'support@faisalsiracademy.com',
            'contact_phone' => '+৮৮০ ১XXX-XXXXXX',
            'contact_address' => 'ঢাকা, বাংলাদেশ',
            'facebook_url' => '#',
            'youtube_url' => '#',
            'instagram_url' => '#',
            'announcement_enabled' => true,
            'announcement_text' => 'ভর্তি চলছে — কুপন কোডে ২০% ছাড় পাচ্ছেন সকল কোর্সে। কোড: WELCOME20',
        ]);
    }
}
