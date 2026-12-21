@php
    $statsData = $stats->map(fn ($s) => ['icon_key' => $s->icon_key, 'number' => $s->number, 'label' => $s->label])->all();
    $testimonialsData = $testimonials->map(fn ($t) => ['name' => $t->name, 'role' => $t->role, 'text' => $t->text, 'rating' => $t->rating])->all();
    $faqsData = $faqs->map(fn ($f) => ['question' => $f->question, 'answer' => $f->answer])->all();
@endphp

<x-admin-layout :title="$title">
    <form
        method="POST"
        action="{{ route('admin.home-content.update') }}"
        enctype="multipart/form-data"
        class="space-y-6"
        x-data="{
            stats: {{ Js::from($statsData ?: []) }},
            testimonials: {{ Js::from($testimonialsData ?: []) }},
            faqs: {{ Js::from($faqsData ?: []) }},
        }"
    >
        @csrf
        @method('PUT')

        {{-- হিরো সেকশন --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">হিরো সেকশন (হোম পেজের শুরুতে)</h2>
            <div class="mt-5 grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ব্যাজ টেক্সট</label>
                    <input type="text" name="hero_badge_text" value="{{ old('hero_badge_text', $content->hero_badge_text) }}" placeholder="যেমন: ২০,০০০+ শিক্ষার্থীর আস্থার নাম" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">হেডলাইন</label>
                    <input type="text" name="hero_title" value="{{ old('hero_title', $content->hero_title) }}" placeholder="যেমন: কঠিন বিষয়ও হবে" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">হেডলাইন (হাইলাইট অংশ)</label>
                    <input type="text" name="hero_title_highlight" value="{{ old('hero_title_highlight', $content->hero_title_highlight) }}" placeholder="যেমন: সহজ ও আনন্দময়" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">সাবটাইটেল</label>
                    <textarea name="hero_subtitle" rows="3" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('hero_subtitle', $content->hero_subtitle) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">হিরো ছবি</label>
                    <img src="{{ $content->hero_image_url }}" alt="বর্তমান ছবি" class="h-32 w-auto rounded-xl ring-1 ring-slate-200 object-cover mb-3">
                    <input type="file" name="hero_image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-violet-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-violet-700 hover:file:bg-violet-100 cursor-pointer">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">"ফ্রি ক্লাস দেখুন" বাটনের লিংক</label>
                    <input type="text" name="free_class_url" value="{{ old('free_class_url', $content->free_class_url) }}" placeholder="https://www.youtube.com/@faysalsir/" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    <p class="mt-1.5 text-xs text-slate-400">খালি রাখলে ডিফল্ট ইউটিউব চ্যানেল লিংক ব্যবহার হবে।</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">"ইন্ট্রো ভিডিও" (পপআপে দেখাবে)</label>
                    <input type="text" name="intro_video_url" value="{{ old('intro_video_url', $content->intro_video_url) }}" placeholder="YouTube/Vimeo ভিডিও লিংক" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    <p class="mt-1.5 text-xs text-slate-400">খালি রাখলে বাটনটি প্রদর্শিত হবে না।</p>
                </div>
            </div>
        </div>

        {{-- পরিসংখ্যান --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">পরিসংখ্যান (Stats স্ট্রিপ)</h2>
                <button type="button" @click="stats.push({ icon_key: 'courses', number: '', label: '' })" class="text-sm font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ যোগ করুন</button>
            </div>
            <div class="mt-5 space-y-3">
                <template x-for="(stat, index) in stats" :key="index">
                    <div class="grid sm:grid-cols-4 gap-3 items-center bg-slate-50 rounded-xl p-4">
                        <select :name="'stats[' + index + '][icon_key]'" x-model="stat.icon_key" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                            @foreach ($iconOptions as $key => $icon)
                                <option value="{{ $key }}">{{ $icon['label'] }}</option>
                            @endforeach
                        </select>
                        <input type="text" :name="'stats[' + index + '][number]'" x-model="stat.number" placeholder="সংখ্যা (যেমন: ৫০+)" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <input type="text" :name="'stats[' + index + '][label]'" x-model="stat.label" placeholder="লেবেল (যেমন: কোর্স ও লেসন)" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <button type="button" @click="stats.splice(index, 1)" class="text-xs font-medium text-red-500 hover:text-red-700 text-left cursor-pointer">মুছুন</button>
                    </div>
                </template>
                <p x-show="stats.length === 0" class="text-sm text-slate-400">এখনো কোনো পরিসংখ্যান যোগ করা হয়নি</p>
            </div>
        </div>

        {{-- টেস্টিমোনিয়াল --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">শিক্ষার্থীদের মতামত</h2>
                <button type="button" @click="testimonials.push({ name: '', role: '', text: '', rating: 5 })" class="text-sm font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ যোগ করুন</button>
            </div>
            <div class="mt-5 space-y-3">
                <template x-for="(t, index) in testimonials" :key="index">
                    <div class="grid sm:grid-cols-4 gap-3 bg-slate-50 rounded-xl p-4">
                        <input type="text" :name="'testimonials[' + index + '][name]'" x-model="t.name" placeholder="নাম" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <input type="text" :name="'testimonials[' + index + '][role]'" x-model="t.role" placeholder="কোর্স / পরিচয়" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <select :name="'testimonials[' + index + '][rating]'" x-model="t.rating" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                            <option value="5">৫ স্টার</option>
                            <option value="4">৪ স্টার</option>
                            <option value="3">৩ স্টার</option>
                            <option value="2">২ স্টার</option>
                            <option value="1">১ স্টার</option>
                        </select>
                        <button type="button" @click="testimonials.splice(index, 1)" class="text-xs font-medium text-red-500 hover:text-red-700 text-left cursor-pointer">মুছুন</button>
                        <textarea :name="'testimonials[' + index + '][text]'" x-model="t.text" placeholder="মন্তব্য" rows="2" class="sm:col-span-4 rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400"></textarea>
                    </div>
                </template>
                <p x-show="testimonials.length === 0" class="text-sm text-slate-400">এখনো কোনো মতামত যোগ করা হয়নি</p>
            </div>
        </div>

        {{-- FAQ --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">সাধারণ প্রশ্নোত্তর (FAQ)</h2>
                <button type="button" @click="faqs.push({ question: '', answer: '' })" class="text-sm font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ যোগ করুন</button>
            </div>
            <div class="mt-5 space-y-3">
                <template x-for="(faq, index) in faqs" :key="index">
                    <div class="space-y-2 bg-slate-50 rounded-xl p-4">
                        <input type="text" :name="'faqs[' + index + '][question]'" x-model="faq.question" placeholder="প্রশ্ন" class="w-full rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <textarea :name="'faqs[' + index + '][answer]'" x-model="faq.answer" placeholder="উত্তর" rows="2" class="w-full rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400"></textarea>
                        <button type="button" @click="faqs.splice(index, 1)" class="text-xs font-medium text-red-500 hover:text-red-700 cursor-pointer">মুছুন</button>
                    </div>
                </template>
                <p x-show="faqs.length === 0" class="text-sm text-slate-400">এখনো কোনো প্রশ্নোত্তর যোগ করা হয়নি</p>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                সংরক্ষণ করুন
            </button>
        </div>
    </form>
</x-admin-layout>
