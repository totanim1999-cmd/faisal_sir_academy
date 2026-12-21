<?php

namespace Database\Seeders;

use App\Models\Faq;
use App\Models\HomeContent;
use App\Models\HomeStat;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class HomeContentSeeder extends Seeder
{
    public function run(): void
    {
        if (HomeContent::count() === 0) {
            HomeContent::create([
                'hero_badge_text' => '২০,০০০+ শিক্ষার্থীর আস্থার নাম',
                'hero_title' => 'কঠিন বিষয়ও হবে',
                'hero_title_highlight' => 'সহজ ও আনন্দময়',
                'hero_subtitle' => 'ফয়সাল স্যার একাডেমিতে থাকছে প্র্যাকটিক্যাল প্রজেক্ট ভিত্তিক লাইভ ও রেকর্ডেড কোর্স। শূন্য থেকে শুরু করে দক্ষতা অর্জন করুন, নিজের ক্যারিয়ার নিজেই গড়ে তুলুন — একদম সহজ বাংলায়।',
            ]);
        }

        $stats = [
            ['icon_key' => 'courses', 'number' => '৫০+', 'label' => 'কোর্স ও লেসন', 'order' => 0],
            ['icon_key' => 'students', 'number' => '২০,০০০+', 'label' => 'সন্তুষ্ট শিক্ষার্থী', 'order' => 1],
            ['icon_key' => 'rating', 'number' => '৪.৯ / ৫', 'label' => 'গড় রেটিং', 'order' => 2],
            ['icon_key' => 'completion', 'number' => '৯৫%', 'label' => 'কোর্স সম্পন্নের হার', 'order' => 3],
        ];
        foreach ($stats as $stat) {
            HomeStat::updateOrCreate(['label' => $stat['label']], $stat);
        }

        $testimonials = [
            ['name' => 'রাকিব হাসান', 'role' => 'ওয়েব ডেভেলপমেন্ট মাস্টারক্লাস', 'text' => 'কোর্সটি খুবই সহজভাবে বোঝানো হয়েছে। প্র্যাকটিক্যাল প্রজেক্ট করতে করতে শেখাটা অনেক কাজে দিয়েছে।', 'rating' => 5, 'order' => 0],
            ['name' => 'সাদিয়া আক্তার', 'role' => 'গ্রাফিক ডিজাইন কোর্স', 'text' => 'ফয়সাল স্যারের পড়ানোর ধরন অসাধারণ। এখন আমি নিজেই ফ্রিল্যান্স কাজ করছি, পুরো কৃতিত্ব এই একাডেমির।', 'rating' => 5, 'order' => 1],
            ['name' => 'তানভীর আহমেদ', 'role' => 'ডিজিটাল মার্কেটিং গাইড', 'text' => 'কমিউনিটি সাপোর্ট এতটাই ভালো যে কোনো সমস্যায় আটকে থাকতে হয়নি। সত্যিই রিকমেন্ড করবো।', 'rating' => 5, 'order' => 2],
        ];
        foreach ($testimonials as $t) {
            Testimonial::updateOrCreate(['name' => $t['name'], 'role' => $t['role']], $t);
        }

        $faqs = [
            ['question' => 'কম্পিউটার ছাড়া কি শেখা যাবে?', 'answer' => 'কিছু কোর্স মোবাইল দিয়েও করা যায়, তবে প্র্যাকটিক্যাল কাজের জন্য কম্পিউটার/ল্যাপটপ থাকলে ভালো অভিজ্ঞতা পাবেন।', 'order' => 0],
            ['question' => 'আমার বয়স/ব্যাকগ্রাউন্ড কি সমস্যা হবে?', 'answer' => 'না, শেখার আগ্রহ থাকলেই যথেষ্ট। যেকোনো বয়স ও ব্যাকগ্রাউন্ডের মানুষ আমাদের কোর্স করতে পারবেন।', 'order' => 1],
            ['question' => 'ক্লাস কি লাইভ নাকি রেকর্ডেড?', 'answer' => 'উভয় সুবিধাই আছে। লাইভ ক্লাসে অংশ নিতে পারেন, আবার সুবিধামতো সময়ে রেকর্ডেড ভিডিও দেখতে পারেন।', 'order' => 2],
            ['question' => 'পেমেন্ট ও কিস্তির সুযোগ আছে?', 'answer' => 'হ্যাঁ, একাধিক পেমেন্ট মেথড এবং প্রয়োজনে কিস্তিতে পরিশোধের সুযোগ রয়েছে।', 'order' => 3],
        ];
        foreach ($faqs as $faq) {
            Faq::updateOrCreate(['question' => $faq['question']], $faq);
        }
    }
}
