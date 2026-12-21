<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Database\Seeder;

class CourseSeeder extends Seeder
{
    public function run(): void
    {
        $categories = Category::pluck('id', 'name');

        $courses = [
            [
                'slug' => 'basic-to-pro-math',
                'category_id' => $categories['গণিত'] ?? null,
                'title' => 'Basic to Pro ম্যাথ কোর্স',
                'lessons_label' => '৫০+ ক্লাস',
                'duration' => '৪০ ঘণ্টা',
                'students_label' => '১,৮০০+',
                'rating' => '৫.০',
                'price' => 1999,
                'old_price' => 3499,
                'image' => 'course-math.jpg',
                'badge' => 'জনপ্রিয়',
                'level' => 'নবম-দশম, এসএসসি, দাখিল',
                'order' => 1,
                'description' => 'নবম-দশম শ্রেণির গণিতকে ভিত্তি থেকে শুরু করে অ্যাডভান্সড পর্যায় পর্যন্ত সহজ বাংলায়, ধাপে ধাপে এবং প্রচুর অনুশীলনীর মাধ্যমে শেখানো হয় এই কোর্সে।',
                'learn' => [
                    'বীজগণিত ও জ্যামিতির মূল ধারণা স্বচ্ছভাবে বোঝা',
                    'সৃজনশীল প্রশ্নের ধাপে ধাপে সমাধান পদ্ধতি',
                    'দ্রুত ক্যালকুলেশনের কৌশল ও শর্টকাট',
                    'বোর্ড পরীক্ষার প্রশ্নের প্যাটার্ন অনুযায়ী প্র্যাকটিস',
                ],
                'curriculum' => [
                    ['title' => 'ভিত্তি অধ্যায়সমূহ', 'lessons' => ['বীজগাণিতিক রাশি — ৪৫ মিনিট', 'সূচক ও লগারিদম — ৫০ মিনিট', 'উৎপাদক বিশ্লেষণ — ৪০ মিনিট']],
                    ['title' => 'জ্যামিতি', 'lessons' => ['ত্রিভুজ ও সদৃশতা — ৫৫ মিনিট', 'বৃত্ত সংক্রান্ত উপপাদ্য — ৬০ মিনিট', 'ক্ষেত্রফল ও পরিসীমা — ৪৫ মিনিট']],
                    ['title' => 'বোর্ড পরীক্ষার প্রস্তুতি', 'lessons' => ['সৃজনশীল প্রশ্ন সমাধান — ৬৫ মিনিট', 'পূর্ণাঙ্গ মডেল টেস্ট — ৯০ মিনিট']],
                ],
                'reviews' => [
                    ['name' => 'রাকিব হাসান', 'rating' => 5, 'text' => 'কোর্সটি খুবই সহজভাবে বোঝানো হয়েছে। প্র্যাকটিক্যাল প্রজেক্ট করতে করতে শেখাটা অনেক কাজে দিয়েছে।'],
                    ['name' => 'সাদিয়া আক্তার', 'rating' => 5, 'text' => 'ফয়সাল স্যারের পড়ানোর ধরন অসাধারণ। প্রতিটি টপিক ধাপে ধাপে বুঝিয়ে দেওয়া হয়েছে।'],
                ],
            ],
            [
                'slug' => 'english-spoken-grammar-writing',
                'category_id' => $categories['ইংরেজি'] ?? null,
                'title' => 'ইংরেজি কোর্স — Spoken, Grammar & Writing',
                'lessons_label' => '৪৫+ ক্লাস',
                'duration' => '৩৫ ঘণ্টা',
                'students_label' => '১,৫০০+',
                'rating' => '৪.৯',
                'price' => 1799,
                'old_price' => 2999,
                'image' => 'course-english.jpg',
                'badge' => null,
                'level' => 'নবম-দশম থেকে এইচএসসি',
                'order' => 2,
                'description' => 'গ্রামার, রাইটিং ও স্পোকেন ইংলিশ — তিনটি অংশ একসাথে শিখে পরীক্ষায় ভালো ফলাফল এবং দৈনন্দিন জীবনে আত্মবিশ্বাসের সাথে ইংরেজিতে কথা বলার দক্ষতা অর্জন করুন।',
                'learn' => [
                    'Tense, Voice, Narration সহ গ্রামারের মূল অংশ',
                    'Paragraph, Letter, Essay লেখার সঠিক নিয়ম',
                    'দৈনন্দিন কথোপকথনে ব্যবহারযোগ্য স্পোকেন ইংলিশ',
                    'পরীক্ষার খাতায় নম্বর বাড়ানোর কৌশল',
                ],
                'curriculum' => [
                    ['title' => 'গ্রামার ফাউন্ডেশন', 'lessons' => ['Parts of Speech — ৪০ মিনিট', 'Tense & Voice — ৫৫ মিনিট', 'Narration — ৪৫ মিনিট']],
                    ['title' => 'রাইটিং স্কিল', 'lessons' => ['Paragraph Writing — ৫০ মিনিট', 'Letter & Application — ৪৫ মিনিট', 'Essay Writing — ৬০ মিনিট']],
                    ['title' => 'স্পোকেন ইংলিশ', 'lessons' => ['ডেইলি কনভারসেশন প্র্যাকটিস — ৫০ মিনিট', 'ফ্লুয়েন্সি বিল্ডিং সেশন — ৪৫ মিনিট']],
                ],
                'reviews' => [
                    ['name' => 'তানভীর আহমেদ', 'rating' => 5, 'text' => 'কমিউনিটি সাপোর্ট এতটাই ভালো যে কোনো সমস্যায় আটকে থাকতে হয়নি। সত্যিই রিকমেন্ড করবো।'],
                ],
            ],
            [
                'slug' => 'dakhil-btp-math',
                'category_id' => $categories['দাখিল'] ?? null,
                'title' => 'দাখিল বিটিপি ম্যাথ কোর্স',
                'lessons_label' => '৪০+ ক্লাস',
                'duration' => '৩০ ঘণ্টা',
                'students_label' => '১,২০০+',
                'rating' => '৪.৮',
                'price' => 1499,
                'old_price' => 2499,
                'image' => 'course-dakhil-btp-math.jpg',
                'badge' => 'নতুন',
                'level' => 'দাখিল, বিটিপি',
                'order' => 3,
                'description' => 'দাখিল ও বিটিপি সিলেবাস অনুযায়ী সাজানো এই কোর্সে গণিতের প্রতিটি অধ্যায় সহজ ভাষায় বুঝিয়ে, পর্যাপ্ত অনুশীলনীর মাধ্যমে পরীক্ষার জন্য প্রস্তুত করা হয়।',
                'learn' => [
                    'দাখিল সিলেবাসের সবগুলো অধ্যায় সহজভাবে আয়ত্ত করা',
                    'বিটিপি পরীক্ষার প্রশ্নের ধরন অনুযায়ী প্র্যাকটিস',
                    'সময় ব্যবস্থাপনা করে খাতায় লেখার কৌশল',
                    'দুর্বল জায়গাগুলো চিহ্নিত করে বাড়তি অনুশীলন',
                ],
                'curriculum' => [
                    ['title' => 'মৌলিক অধ্যায়', 'lessons' => ['সেট ও ফাংশন — ৪৫ মিনিট', 'বীজগণিতীয় রাশি — ৫০ মিনিট']],
                    ['title' => 'জ্যামিতি ও পরিমিতি', 'lessons' => ['ত্রিভুজ ও চতুর্ভুজ — ৫৫ মিনিট', 'ক্ষেত্রফল ও আয়তন — ৪৫ মিনিট']],
                    ['title' => 'পরীক্ষা প্রস্তুতি', 'lessons' => ['মডেল টেস্ট ১ — ৭৫ মিনিট', 'মডেল টেস্ট ২ — ৭৫ মিনিট']],
                ],
                'reviews' => [
                    ['name' => 'সাদিয়া আক্তার', 'rating' => 5, 'text' => 'ফয়সাল স্যারের পড়ানোর ধরন অসাধারণ। এখন আমি নিজেই ভালো ফলাফল করছি।'],
                ],
            ],
        ];

        foreach ($courses as $data) {
            $learn = $data['learn'];
            $curriculum = $data['curriculum'];
            $reviews = $data['reviews'];
            unset($data['learn'], $data['curriculum'], $data['reviews']);

            $course = Course::updateOrCreate(['slug' => $data['slug']], $data);

            $course->learningPoints()->delete();
            foreach ($learn as $i => $point) {
                $course->learningPoints()->create(['point' => $point, 'order' => $i]);
            }

            $course->curriculumModules()->delete();
            foreach ($curriculum as $mi => $module) {
                $m = $course->curriculumModules()->create(['title' => $module['title'], 'order' => $mi]);
                foreach ($module['lessons'] as $li => $lesson) {
                    $m->lessons()->create(['title' => $lesson, 'order' => $li]);
                }
            }

            $course->reviews()->delete();
            foreach ($reviews as $review) {
                $course->reviews()->create($review);
            }
        }
    }
}
