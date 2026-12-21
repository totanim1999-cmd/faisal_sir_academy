@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-10 pb-16 lg:pt-14 lg:pb-20">
            <div class="reveal text-xs sm:text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2">
                <a href="{{ url('/') }}" class="hover:text-violet-700 dark:hover:text-violet-400">হোম</a>
                <span>/</span>
                <a href="{{ url('/') }}#courses" class="hover:text-violet-700 dark:hover:text-violet-400">কোর্সসমূহ</a>
                <span>/</span>
                <span class="text-slate-700 dark:text-slate-300">{{ $course->title }}</span>
            </div>

            <div class="reveal mt-5 flex flex-wrap items-center gap-3">
                <span class="px-4 py-1.5 rounded-full text-sm font-medium bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-300 ring-1 ring-slate-200 dark:ring-slate-700">{{ $course->category?->name }}</span>
                @if ($course->badge)
                    <span class="px-4 py-1.5 rounded-full text-sm font-medium bg-gradient-brand text-white">{{ $course->badge }}</span>
                @endif
                @if ($course->activeCoupon)
                    <span class="animate-pulse px-4 py-1.5 rounded-full text-sm font-bold bg-emerald-500 text-white shadow-lg">
                        🎉 কুপন: {{ $course->activeCoupon->code }}
                    </span>
                @endif
            </div>

            <h1 class="reveal mt-4 text-3xl sm:text-4xl lg:text-[2.6rem] font-bold leading-tight text-slate-900 dark:text-white max-w-3xl">
                {{ $course->title }}
            </h1>

            <div class="reveal mt-4 flex items-center gap-3 text-sm">
                <div class="flex text-amber-400">
                    @for ($s = 0; $s < 5; $s++)
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                    @endfor
                </div>
                <span class="text-slate-600 dark:text-slate-400">{{ $course->rating }} · {{ $course->students_label }} শিক্ষার্থী</span>
            </div>
        </div>
    </section>

    <section class="py-14 lg:py-20">
        <div class="mx-auto max-w-7xl px-4 grid lg:grid-cols-3 gap-10">
            {{-- ============ LEFT: CONTENT ============ --}}
            <div class="lg:col-span-2 space-y-12">
                <div class="reveal">
                    <div class="rounded-2xl overflow-hidden aspect-video ring-1 ring-slate-100 dark:ring-slate-700/60">
                        <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="h-full w-full object-cover">
                    </div>
                </div>

                @if ($course->intro_video_embed_url)
                    <div class="reveal rounded-2xl overflow-hidden bg-black ring-1 ring-slate-100 dark:ring-slate-700/60 aspect-video">
                        <iframe
                            src="{{ $course->intro_video_embed_url }}"
                            class="w-full h-full"
                            frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen
                        ></iframe>
                    </div>
                @endif

                @if ($course->description)
                    <div class="reveal">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">কোর্স সম্পর্কে</h2>
                        <p class="mt-4 text-slate-600 dark:text-slate-400 leading-relaxed">{{ $course->description }}</p>
                    </div>
                @endif

                @if ($course->learningPoints->isNotEmpty())
                    <div class="reveal">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">যা শিখবেন</h2>
                        <div class="mt-5 grid sm:grid-cols-2 gap-4">
                            @foreach ($course->learningPoints as $point)
                                <div class="flex items-start gap-3 rounded-xl bg-slate-50 dark:bg-white/[0.03] p-4">
                                    <span class="mt-0.5 h-5 w-5 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </span>
                                    <span class="text-sm text-slate-700 dark:text-slate-300">{{ $point->point }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($course->curriculumModules->isNotEmpty())
                    <div class="reveal" x-data="{ open: 0 }">
                        <div class="flex items-center justify-between">
                            <h2 class="text-2xl font-bold text-slate-900 dark:text-white">কারিকুলাম</h2>
                            @unless ($isEnrolled)
                                <span class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-400 dark:text-slate-500">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                    কোর্স কেনার পর ভিডিও আনলক হবে
                                </span>
                            @endunless
                        </div>
                        <div class="mt-5 space-y-3">
                            @foreach ($course->curriculumModules as $module)
                                <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm overflow-hidden">
                                    <button @click="open === {{ $loop->index }} ? open = null : open = {{ $loop->index }}" class="w-full flex items-center justify-between gap-4 px-6 py-4 text-left cursor-pointer">
                                        <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $module->title }}</span>
                                        <span class="h-7 w-7 shrink-0 rounded-full bg-violet-50 dark:bg-violet-500/20 text-violet-700 dark:text-violet-400 flex items-center justify-center transition-transform" :class="open === {{ $loop->index }} ? 'rotate-45' : ''">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                                        </span>
                                    </button>
                                    <div x-show="open === {{ $loop->index }}" x-transition x-cloak class="px-6 pb-5">
                                        <ul class="space-y-2.5">
                                            @foreach ($module->lessons as $lesson)
                                                <li class="flex items-center justify-between gap-2.5 text-sm text-slate-600 dark:text-slate-400">
                                                    @if ($isEnrolled || $lesson->is_free)
                                                        <a href="{{ route('lessons.show', [$course, $lesson]) }}" class="flex items-center gap-2.5 hover:text-violet-700 dark:hover:text-violet-400 transition">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-violet-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                            {{ $lesson->title }}
                                                            @if (! $isEnrolled && $lesson->is_free)
                                                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400">ফ্রি</span>
                                                            @endif
                                                        </a>
                                                        <span class="text-xs font-medium text-emerald-600 dark:text-emerald-400 shrink-0">প্লে করুন</span>
                                                    @else
                                                        <span class="flex items-center gap-2.5 text-slate-400 dark:text-slate-500">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                            {{ $lesson->title }}
                                                        </span>
                                                    @endif
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($isEnrolled && $course->exams->isNotEmpty())
                    <div class="reveal rounded-2xl bg-emerald-50/60 dark:bg-emerald-500/[0.06] ring-1 ring-emerald-100 dark:ring-emerald-500/20 p-7 flex items-center justify-between gap-5">
                        <div class="flex items-center gap-4">
                            <span class="h-12 w-12 rounded-2xl bg-emerald-500 flex items-center justify-center text-white shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/></svg>
                            </span>
                            <div>
                                <h3 class="font-semibold text-slate-900 dark:text-white">পরীক্ষাসমূহ</h3>
                                <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">ক্লাস শেষে দেওয়া পরীক্ষাগুলো দিন ও ফলাফল দেখুন।</p>
                            </div>
                        </div>
                        <a href="{{ route('exams.index', $course) }}" class="shrink-0 px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition">
                            দেখুন
                        </a>
                    </div>
                @endif

                @if ($course->reviews->isNotEmpty())
                    <div class="reveal">
                        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">শিক্ষার্থীদের মতামত</h2>
                        <div class="mt-5 flex items-center gap-4">
                            <span class="text-4xl font-bold text-slate-900 dark:text-white">{{ $course->rating }}</span>
                            <div>
                                <div class="flex text-amber-400">
                                    @for ($s = 0; $s < 5; $s++)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                                    @endfor
                                </div>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ $course->students_label }} শিক্ষার্থীর রিভিউ থেকে</p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-5">
                            @foreach ($course->reviews as $review)
                                <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6">
                                    <div class="flex items-center gap-3">
                                        <div class="h-10 w-10 rounded-full bg-gradient-brand flex items-center justify-center text-white font-bold text-sm">{{ mb_substr($review->name, 0, 1) }}</div>
                                        <div>
                                            <p class="font-semibold text-slate-800 dark:text-slate-100 text-sm">{{ $review->name }}</p>
                                            <div class="flex text-amber-400">
                                                @for ($s = 0; $s < $review->rating; $s++)
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                                                @endfor
                                            </div>
                                        </div>
                                    </div>
                                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">"{{ $review->text }}"</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            {{-- ============ RIGHT: STICKY SIDEBAR ============ --}}
            <div class="lg:col-span-1">
                <div class="reveal lg:sticky lg:top-6 rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-glow p-7">
                    <div class="flex items-end gap-3">
                        <span class="text-3xl font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($course->price)) }}</span>
                        @if ($course->old_price)
                            <span class="text-base text-slate-400 dark:text-slate-500 line-through">৳ {{ bn_number(number_format($course->old_price)) }}</span>
                        @endif
                    </div>

                    @if ($isEnrolled)
                        <div class="mt-6 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 px-4 py-2.5 text-sm font-medium text-center">
                            আপনি এই কোর্সে এনরোলড
                        </div>
                        @if ($firstLesson)
                            <a href="{{ route('lessons.show', [$course, $firstLesson]) }}" class="btn-flash mt-3 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                                কোর্সে যান
                            </a>
                        @endif
                        @if ($course->exams->isNotEmpty())
                            <a href="{{ route('exams.index', $course) }}" class="mt-3 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full font-semibold text-slate-700 dark:text-slate-200 border-2 border-slate-200 dark:border-slate-700 hover:border-violet-300 dark:hover:border-violet-500 transition">
                                পরীক্ষাসমূহ
                            </a>
                        @endif
                    @else
                        <form method="POST" action="{{ route('cart.add', $course) }}">
                            @csrf
                            <button type="submit" class="btn-flash mt-6 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition cursor-pointer">
                                কার্টে যোগ করুন
                            </button>
                        </form>
                        <form method="POST" action="{{ route('cart.add', $course) }}">
                            @csrf
                            <input type="hidden" name="buy_now" value="1">
                            <button type="submit" class="mt-3 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full font-semibold text-slate-700 dark:text-slate-200 border-2 border-slate-200 dark:border-slate-700 hover:border-violet-300 dark:hover:border-violet-500 transition cursor-pointer">
                                এখনই কিনুন
                            </button>
                        </form>
                    @endif

                    <div class="mt-7 pt-6 border-t border-slate-100 dark:border-slate-700/60 space-y-3 text-sm">
                        @foreach ([
                            ['label' => 'লেভেল', 'value' => $course->level],
                            ['label' => 'সময়কাল', 'value' => $course->duration],
                            ['label' => 'মোট ক্লাস', 'value' => $course->lessons_label],
                            ['label' => 'ক্লাস রুটিন', 'value' => $course->schedule],
                        ] as $meta)
                            @if ($meta['value'])
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">{{ $meta['label'] }}</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200">{{ $meta['value'] }}</span>
                                </div>
                            @endif
                        @endforeach
                    </div>

                    @if ($course->mentors->isNotEmpty())
                        <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700/60">
                            <h4 class="font-semibold text-sm text-slate-800 dark:text-slate-100">{{ $course->mentors->count() > 1 ? 'শিক্ষকগণ' : 'শিক্ষক' }}</h4>
                            <div class="mt-3 space-y-4">
                                @foreach ($course->mentors as $mentor)
                                    <div>
                                        <div class="flex items-center gap-3">
                                            <img src="{{ $mentor->photo_url }}" alt="{{ $mentor->name }}" class="h-12 w-12 rounded-full object-cover ring-1 ring-slate-200 dark:ring-slate-700 shrink-0">
                                            <div class="min-w-0">
                                                <p class="font-semibold text-sm text-slate-800 dark:text-slate-100 truncate">{{ $mentor->name }}</p>
                                                @if ($mentor->designation)
                                                    <p class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ $mentor->designation }}</p>
                                                @endif
                                            </div>
                                        </div>
                                        @if ($mentor->short_bio)
                                            <p class="mt-3 text-sm text-slate-600 dark:text-slate-400">{{ $mentor->short_bio }}</p>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700/60">
                        <h4 class="font-semibold text-sm text-slate-800 dark:text-slate-100">কী কী থাকছে</h4>
                        <ul class="mt-3 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                            @foreach (['সোর্স ফাইল ও নোট', 'গুরুত্বপূর্ণ রিসোর্স মেটেরিয়াল', 'ডেডিকেটেড কমিউনিটি গ্রুপ', 'লাইফটাইম অ্যাক্সেস'] as $item)
                                <li class="flex items-center gap-2.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    {{ $item }}
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    @if ($course->level)
                        <div class="mt-6 pt-6 border-t border-slate-100 dark:border-slate-700/60">
                            <h4 class="font-semibold text-sm text-slate-800 dark:text-slate-100">যাদের জন্য উপযুক্ত</h4>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $course->level }} শ্রেণির শিক্ষার্থী, যারা বিষয়টি ভিত্তি থেকে শক্তভাবে আয়ত্ত করতে চান।</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
