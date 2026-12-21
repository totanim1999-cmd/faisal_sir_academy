@php
    $isEdit = $course->exists;
    $learningPoints = $isEdit ? $course->learningPoints->pluck('point')->all() : [];
    $modules = $isEdit
        ? $course->curriculumModules->map(fn ($m) => [
            'id' => $m->id,
            'title' => $m->title,
            'lessons' => $m->lessons->map(fn ($l) => ['id' => $l->id, 'title' => $l->title, 'video_url' => $l->video_url, 'is_free' => $l->is_free])->all(),
        ])->all()
        : [];
    $reviews = $isEdit
        ? $course->reviews->map(fn ($r) => ['name' => $r->name, 'rating' => $r->rating, 'text' => $r->text])->all()
        : [];
    $selectedMentorIds = old('mentor_ids', $isEdit ? $course->mentors->pluck('id')->all() : []);
@endphp

<x-admin-layout :title="$title">
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.courses.update', $course) : route('admin.courses.store') }}"
        enctype="multipart/form-data"
        class="space-y-6"
        x-data="{
            points: {{ Js::from($learningPoints ?: ['']) }},
            modules: {{ Js::from($modules ?: [['title' => '', 'lessons' => [['title' => '', 'video_url' => '', 'is_free' => false]]]]) }},
            reviews: {{ Js::from($reviews ?: []) }},
        }"
    >
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">মূল তথ্য</h2>
            <div class="mt-5 grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">কোর্সের নাম</label>
                    <input type="text" name="title" value="{{ old('title', $course->title) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">স্লাগ (URL) — খালি রাখলে অটো তৈরি হবে</label>
                    <input type="text" name="slug" value="{{ old('slug', $course->slug) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ক্যাটাগরি</label>
                    <select name="category_id" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <option value="">নির্বাচন করুন</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}" @selected(old('category_id', $course->category_id) == $cat->id)>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @if ($categories->isEmpty())
                        <p class="mt-1.5 text-xs text-amber-600">কোনো ক্যাটাগরি নেই। আগে <a href="{{ route('admin.categories.create') }}" class="underline font-medium">ক্যাটাগরি তৈরি</a> করুন।</p>
                    @endif
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">শিক্ষক (একাধিক নির্বাচন করা যাবে, ঐচ্ছিক)</label>
                    @if ($mentors->isEmpty())
                        <p class="text-xs text-amber-600">কোনো শিক্ষক নেই। আগে <a href="{{ route('admin.mentors.create') }}" class="underline font-medium">শিক্ষক যোগ</a> করুন।</p>
                    @else
                        <div class="flex flex-wrap gap-2.5">
                            @foreach ($mentors as $m)
                                <label class="inline-flex items-center gap-2 rounded-xl ring-1 ring-slate-200 px-3.5 py-2 text-sm cursor-pointer has-[:checked]:ring-violet-400 has-[:checked]:bg-violet-50 has-[:checked]:text-violet-700 transition">
                                    <input type="checkbox" name="mentor_ids[]" value="{{ $m->id }}" @checked(in_array($m->id, $selectedMentorIds)) class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                                    {{ $m->name }}
                                </label>
                            @endforeach
                        </div>
                    @endif
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">বিবরণ</label>
                    <textarea name="description" rows="3" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('description', $course->description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">লেভেল (যেমন: নবম-দশম, এসএসসি)</label>
                    <input type="text" name="level" value="{{ old('level', $course->level) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">সময়কাল (যেমন: ৪০ ঘণ্টা)</label>
                    <input type="text" name="duration" value="{{ old('duration', $course->duration) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ক্লাস রুটিন (ঐচ্ছিক, যেমন: শনি, সোম, বুধ — রাত ৮:০০)</label>
                    <input type="text" name="schedule" value="{{ old('schedule', $course->schedule) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ক্লাস সংখ্যা (যেমন: ৫০+ ক্লাস)</label>
                    <input type="text" name="lessons_label" value="{{ old('lessons_label', $course->lessons_label) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">শিক্ষার্থী সংখ্যা (যেমন: ১,৮০০+)</label>
                    <input type="text" name="students_label" value="{{ old('students_label', $course->students_label) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">রেটিং (যেমন: ৫.০)</label>
                    <input type="text" name="rating" value="{{ old('rating', $course->rating) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ব্যাজ (যেমন: জনপ্রিয়, নতুন)</label>
                    <input type="text" name="badge" value="{{ old('badge', $course->badge) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">মূল্য (৳)</label>
                    <input type="number" name="price" value="{{ old('price', $course->price) }}" required min="0" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">পুরাতন মূল্য (৳, ঐচ্ছিক)</label>
                    <input type="number" name="old_price" value="{{ old('old_price', $course->old_price) }}" min="0" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">কভার ছবি</label>
                    <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-violet-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-violet-700 hover:file:bg-violet-100 cursor-pointer">
                    @if ($course->image)
                        <img src="{{ $course->image_url }}" alt="" class="mt-2 h-16 rounded-lg object-cover">
                    @endif
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ট্রেইলার/পরিচিতি ভিডিও লিংক (ঐচ্ছিক, YouTube/Vimeo)</label>
                    <input type="text" name="intro_video_url" value="{{ old('intro_video_url', $course->intro_video_url) }}" placeholder="https://youtube.com/watch?v=..." class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">প্রাইভেট ফেসবুক গ্রুপ লিংক (ঐচ্ছিক)</label>
                    <input type="text" name="facebook_group_link" value="{{ old('facebook_group_link', $course->facebook_group_link) }}" placeholder="https://facebook.com/groups/..." class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    <p class="mt-1.5 text-xs text-slate-400">এনরোলড শিক্ষার্থীরা তাদের ড্যাশবোর্ডে এই লিংক দেখতে পাবে।</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">প্রাইভেট হোয়াটসঅ্যাপ গ্রুপ লিংক (ঐচ্ছিক)</label>
                    <input type="text" name="whatsapp_group_link" value="{{ old('whatsapp_group_link', $course->whatsapp_group_link) }}" placeholder="https://chat.whatsapp.com/..." class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    <p class="mt-1.5 text-xs text-slate-400">এনরোলড শিক্ষার্থীরা তাদের ড্যাশবোর্ডে এই লিংক দেখতে পাবে।</p>
                </div>
                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $course->is_published ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    <label for="is_published" class="text-sm text-slate-700">সাইটে প্রকাশিত থাকবে</label>
                </div>
            </div>
        </div>

        {{-- learning points --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">যা শিখবেন (পয়েন্ট)</h2>
                <button type="button" @click="points.push('')" class="text-sm font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ পয়েন্ট যোগ করুন</button>
            </div>
            <div class="mt-4 space-y-3">
                <template x-for="(point, index) in points" :key="index">
                    <div class="flex items-center gap-2">
                        <input type="text" :name="'learning_points[' + index + ']'" x-model="points[index]" class="flex-1 rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <button type="button" @click="points.splice(index, 1)" class="h-9 w-9 shrink-0 rounded-lg text-red-500 hover:bg-red-50 flex items-center justify-center cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>
                </template>
            </div>
        </div>

        {{-- curriculum --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">কারিকুলাম (মডিউল ও লেসন)</h2>
                <button type="button" @click="modules.push({ title: '', lessons: [{ title: '', video_url: '', is_free: false }] })" class="text-sm font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ মডিউল যোগ করুন</button>
            </div>
            <p class="mt-1 text-xs text-slate-500">প্রতিটি লেসনে YouTube/Vimeo ভিডিও লিংক দিন — কোর্স কেনার পর শিক্ষার্থীরা এখান থেকেই ভিডিও দেখতে পারবে।</p>
            <div class="mt-4 space-y-5">
                <template x-for="(module, mIndex) in modules" :key="mIndex">
                    <div class="rounded-xl bg-slate-50 p-4">
                        <input type="hidden" :name="'modules[' + mIndex + '][id]'" :value="module.id">
                        <div class="flex items-center gap-2">
                            <input type="text" :name="'modules[' + mIndex + '][title]'" x-model="module.title" placeholder="মডিউলের নাম" class="flex-1 rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                            <button type="button" @click="modules.splice(mIndex, 1)" class="h-9 w-9 shrink-0 rounded-lg text-red-500 hover:bg-red-100 flex items-center justify-center cursor-pointer">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                        <div class="mt-3 pl-4 space-y-2.5">
                            <template x-for="(lesson, lIndex) in module.lessons" :key="lIndex">
                                <div class="flex items-center gap-2 bg-white rounded-lg ring-1 ring-slate-200 p-2">
                                    <input type="hidden" :name="'modules[' + mIndex + '][lessons][' + lIndex + '][id]'" :value="lesson.id">
                                    <div class="flex-1 grid sm:grid-cols-2 gap-2">
                                        <input type="text" :name="'modules[' + mIndex + '][lessons][' + lIndex + '][title]'" x-model="lesson.title" placeholder="লেসনের নাম — সময়" class="rounded-lg ring-1 ring-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                                        <input type="url" :name="'modules[' + mIndex + '][lessons][' + lIndex + '][video_url]'" x-model="lesson.video_url" placeholder="YouTube/Vimeo ভিডিও লিংক" class="rounded-lg ring-1 ring-slate-200 px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                                    </div>
                                    <label class="shrink-0 flex items-center gap-1.5 text-xs font-medium text-slate-600 px-2 cursor-pointer" title="কেনার আগেই এই লেসন দেখা যাবে">
                                        <input type="checkbox" :name="'modules[' + mIndex + '][lessons][' + lIndex + '][is_free]'" x-model="lesson.is_free" value="1" class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-400">
                                        ফ্রি প্রিভিউ
                                    </label>
                                    <button type="button" @click="module.lessons.splice(lIndex, 1)" class="h-8 w-8 shrink-0 rounded-lg text-red-400 hover:bg-red-100 flex items-center justify-center cursor-pointer">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                    </button>
                                </div>
                            </template>
                            <button type="button" @click="module.lessons.push({ title: '', video_url: '', is_free: false })" class="text-xs font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ লেসন যোগ করুন</button>
                        </div>
                    </div>
                </template>
            </div>
        </div>

        {{-- reviews --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">রিভিউ</h2>
                <button type="button" @click="reviews.push({ name: '', rating: 5, text: '' })" class="text-sm font-medium text-violet-700 hover:text-violet-800 cursor-pointer">+ রিভিউ যোগ করুন</button>
            </div>
            <div class="mt-4 space-y-4">
                <template x-for="(review, rIndex) in reviews" :key="rIndex">
                    <div class="rounded-xl bg-slate-50 p-4 grid sm:grid-cols-4 gap-3">
                        <input type="text" :name="'reviews[' + rIndex + '][name]'" x-model="review.name" placeholder="নাম" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <select :name="'reviews[' + rIndex + '][rating]'" x-model="review.rating" class="rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                            <option value="5">৫ স্টার</option>
                            <option value="4">৪ স্টার</option>
                            <option value="3">৩ স্টার</option>
                        </select>
                        <input type="text" :name="'reviews[' + rIndex + '][text]'" x-model="review.text" placeholder="মন্তব্য" class="sm:col-span-2 rounded-lg ring-1 ring-slate-200 px-3.5 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <button type="button" @click="reviews.splice(rIndex, 1)" class="text-xs font-medium text-red-500 hover:text-red-700 sm:col-span-4 text-left cursor-pointer">মুছুন</button>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-7 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                {{ $isEdit ? 'আপডেট করুন' : 'কোর্স তৈরি করুন' }}
            </button>
            <a href="{{ route('admin.courses.index') }}" class="px-7 py-3 rounded-xl text-sm font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50 transition">বাতিল</a>
        </div>
    </form>

    @if ($isEdit)
        {{-- lesson PDF materials (separate from the main form above — forms cannot be nested) --}}
        <div class="mt-6 rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">লেসন পিডিএফ ম্যাটেরিয়াল</h2>
            <p class="mt-1 text-xs text-slate-500">প্রতিটি লেসনের সাথে নোট/PDF যুক্ত করুন। প্রথমে উপরের কারিকুলাম সেভ করে নিন, তারপর এখানে লেসন অনুযায়ী পিডিএফ যোগ করুন।</p>

            <div class="mt-5 space-y-5">
                @forelse ($course->curriculumModules as $module)
                    @foreach ($module->lessons as $lesson)
                        <div class="rounded-xl bg-slate-50 p-4">
                            <p class="text-sm font-semibold text-slate-800">{{ $module->title }} — {{ $lesson->title }}</p>

                            @if ($lesson->materials->isNotEmpty())
                                <ul class="mt-3 space-y-2">
                                    @foreach ($lesson->materials as $material)
                                        <li class="flex items-center justify-between text-sm bg-white rounded-lg px-3 py-2 ring-1 ring-slate-200">
                                            <a href="{{ $material->file_url }}" target="_blank" class="text-violet-700 hover:text-violet-800 flex items-center gap-2">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                                {{ $material->title }}
                                            </a>
                                            <form method="POST" action="{{ route('admin.courses.materials.destroy', [$course, $material]) }}" onsubmit="return confirm('মুছে ফেলবেন?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-500 hover:text-red-700 cursor-pointer">মুছুন</button>
                                            </form>
                                        </li>
                                    @endforeach
                                </ul>
                            @endif

                            <form method="POST" action="{{ route('admin.courses.lessons.materials.store', [$course, $lesson]) }}" enctype="multipart/form-data" class="mt-3 flex flex-wrap items-center gap-2">
                                @csrf
                                <input type="text" name="title" placeholder="পিডিএফের শিরোনাম" required class="flex-1 min-w-[140px] rounded-lg ring-1 ring-slate-200 px-3 py-2 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                                <input type="file" name="file" accept="application/pdf" required class="text-xs text-slate-500 file:mr-3 file:rounded-lg file:border-0 file:bg-violet-50 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-violet-700 hover:file:bg-violet-100 cursor-pointer">
                                <button type="submit" class="px-4 py-2 rounded-lg text-xs font-semibold text-white bg-slate-900 hover:bg-violet-700 transition cursor-pointer">যোগ করুন</button>
                            </form>
                        </div>
                    @endforeach
                @empty
                    <p class="text-sm text-slate-500">কারিকুলামে কোনো লেসন নেই। প্রথমে উপরে লেসন যোগ করে সেভ করুন।</p>
                @endforelse
            </div>
        </div>
    @endif
</x-admin-layout>
