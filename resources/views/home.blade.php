@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden bg-gradient-brand-soft" x-data="{ introOpen: false }">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-emerald-200/40 dark:bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-violet-200/50 dark:bg-violet-600/20 blur-3xl"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-28 lg:pt-24 lg:pb-36 grid lg:grid-cols-2 gap-14 items-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                        <span class="relative inline-flex h-2 w-2 rounded-full bg-emerald-500"></span>
                    </span>
                    {{ $homeContent->hero_badge_text ?? '২০,০০০+ শিক্ষার্থীর আস্থার নাম' }}
                </span>

                <h1 class="mt-6 text-4xl sm:text-5xl lg:text-[3.4rem] font-bold leading-tight text-slate-900 dark:text-white">
                    {{ $homeContent->hero_title ?? 'কঠিন বিষয়ও হবে' }}
                    <span class="text-gradient-animated">{{ $homeContent->hero_title_highlight ?? 'সহজ ও আনন্দময়' }}</span>
                </h1>

                <p class="mt-6 text-lg text-slate-600 dark:text-slate-400 leading-relaxed max-w-xl">
                    {{ $homeContent->hero_subtitle ?? 'ফয়সাল স্যার একাডেমিতে থাকছে প্র্যাকটিক্যাল প্রজেক্ট ভিত্তিক লাইভ ও রেকর্ডেড কোর্স। শূন্য থেকে শুরু করে দক্ষতা অর্জন করুন, নিজের ক্যারিয়ার নিজেই গড়ে তুলুন — একদম সহজ বাংলায়।' }}
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#courses" class="btn-flash inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:shadow-pink-200 dark:hover:shadow-pink-900/40 hover:-translate-y-0.5 transition">
                        কোর্সসমূহ দেখুন
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ $homeContent->free_class_url_or_default }}" target="_blank" rel="noopener" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 hover:border-violet-300 dark:hover:border-violet-500 hover:text-violet-700 dark:hover:text-violet-400 transition">
                        <span class="h-7 w-7 rounded-full bg-violet-50 dark:bg-violet-500/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-violet-600 dark:text-violet-400" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                        ফ্রি ক্লাস দেখুন
                    </a>
                </div>

                <div class="mt-10 flex items-center gap-5">
                    <div class="flex -space-x-3">
                        @foreach (['student-12.jpg', 'student-32.jpg', 'student-45.jpg', 'student-68.jpg'] as $avatar)
                            <img src="{{ asset('images/avatars/' . $avatar) }}" alt="শিক্ষার্থী" class="h-10 w-10 rounded-full object-cover ring-4 ring-white dark:ring-slate-900">
                        @endforeach
                    </div>
                    <p class="text-sm text-slate-600 dark:text-slate-400 leading-snug">
                        <span class="font-bold text-slate-900 dark:text-white">২০,০০০+</span> শিক্ষার্থী ইতিমধ্যে যুক্ত হয়েছেন <br class="hidden sm:block">
                        আজই আপনার যাত্রা শুরু করুন
                    </p>
                </div>
            </div>

            <div class="relative reveal" style="transition-delay:.15s">
                {{-- decorative rotated backdrop --}}
                <div class="absolute inset-0 rounded-[2.5rem] bg-gradient-to-br from-violet-200 to-pink-200 dark:from-violet-800/40 dark:to-pink-800/30 rotate-6 scale-95 opacity-60"></div>

                <div class="relative mx-auto max-w-md rounded-[2rem] bg-white dark:bg-slate-800 p-3 shadow-2xl shadow-violet-100 dark:shadow-black/40 ring-1 ring-slate-100 dark:ring-slate-700/60">
                    <div class="rounded-[1.5rem] aspect-[4/5] relative overflow-hidden">
                        <img src="{{ $homeContent->hero_image_url }}" alt="ফয়সাল স্যার একাডেমি" class="absolute inset-0 h-full w-full object-cover">
                    </div>

                    {{-- floating badge cards --}}
                    <div class="absolute left-0 sm:-left-10 top-6 sm:top-10 bg-white dark:bg-slate-800 rounded-2xl shadow-xl ring-1 ring-slate-100 dark:ring-slate-700/60 px-4 py-3 flex items-center gap-3 animate-float">
                        <div class="h-9 w-9 rounded-full bg-violet-50 dark:bg-violet-500/20 flex items-center justify-center text-violet-600 dark:text-violet-400 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5l4.72-2.362A.75.75 0 0121.5 8.792v6.416a.75.75 0 01-1.03.654L15.75 13.5m-9-6.75h6.75a1.5 1.5 0 011.5 1.5v7.5a1.5 1.5 0 01-1.5 1.5H6.75a1.5 1.5 0 01-1.5-1.5v-7.5a1.5 1.5 0 011.5-1.5z"/></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">লাইভ ক্লাস</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">সরাসরি শিখুন</p>
                        </div>
                    </div>

                    <div class="absolute right-0 sm:-right-8 bottom-14 sm:bottom-16 bg-white dark:bg-slate-800 rounded-2xl shadow-xl ring-1 ring-slate-100 dark:ring-slate-700/60 px-4 py-3 flex items-center gap-3 animate-float-delayed">
                        <div class="h-9 w-9 rounded-full bg-emerald-50 dark:bg-emerald-500/20 flex items-center justify-center text-amber-500 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                        </div>
                        <div class="text-left">
                            <p class="text-sm font-semibold text-slate-800 dark:text-slate-100">৪.৯ / ৫</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">১২০০+ রিভিউ</p>
                        </div>
                    </div>

                    @if ($homeContent->intro_video_embed_url)
                        <button
                            type="button"
                            @click="introOpen = true"
                            class="absolute left-1/2 -translate-x-1/2 -bottom-7 bg-white dark:bg-slate-800 rounded-full shadow-xl ring-1 ring-slate-100 dark:ring-slate-700/60 pl-2 pr-4 py-2 flex items-center gap-2.5 cursor-pointer hover:-translate-y-0.5 transition"
                        >
                            <span class="h-8 w-8 rounded-full bg-gradient-brand flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                            </span>
                            <span class="text-sm font-semibold text-slate-800 dark:text-slate-100">ইন্ট্রো ভিডিও দেখুন</span>
                        </button>
                    @endif
                </div>
            </div>
        </div>

        @if ($homeContent->intro_video_embed_url)
            <template x-teleport="body">
                <div
                    x-show="introOpen"
                    x-cloak
                    @keydown.escape.window="introOpen = false"
                    class="fixed inset-0 z-[100] flex items-center justify-center p-4"
                >
                    <div x-show="introOpen" x-transition.opacity @click="introOpen = false" class="absolute inset-0 bg-slate-900/80 backdrop-blur-sm"></div>

                    <div
                        x-show="introOpen"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="relative w-full max-w-3xl"
                    >
                        <button type="button" @click="introOpen = false" aria-label="বন্ধ করুন" class="absolute -top-11 right-0 h-9 w-9 rounded-full bg-white/10 hover:bg-white/20 text-white flex items-center justify-center transition cursor-pointer">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                        <div class="rounded-2xl overflow-hidden bg-black shadow-2xl aspect-video">
                            <iframe
                                x-bind:src="introOpen ? '{{ $homeContent->intro_video_embed_url }}' : ''"
                                class="w-full h-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                </div>
            </template>
        @endif
    </section>

    {{-- ============ STATS STRIP ============ --}}
    <div class="relative z-10 -mt-12 lg:-mt-14 px-4">
        <div class="reveal mx-auto max-w-6xl bg-white dark:bg-slate-800 rounded-3xl shadow-glow ring-1 ring-slate-100 dark:ring-slate-700/60 grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-slate-100 dark:divide-slate-700/60">
            @forelse ($homeStats as $stat)
                <div class="flex items-center gap-4 p-6 lg:p-7">
                    <div class="h-11 w-11 rounded-xl bg-violet-50 dark:bg-violet-500/15 flex items-center justify-center text-violet-700 dark:text-violet-400 shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="{{ $stat->icon_fill ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat->icon_path }}"/></svg>
                    </div>
                    <div>
                        <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stat->number }}</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $stat->label }}</p>
                    </div>
                </div>
            @empty
                <p class="col-span-2 lg:col-span-4 text-center text-sm text-slate-400 py-6">এখনো কোনো পরিসংখ্যান যোগ করা হয়নি</p>
            @endforelse
        </div>
    </div>

    {{-- ============ FEATURES ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 dark:bg-violet-500/15 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                    কেন আমাদের বেছে নেবেন
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    প্রিমিয়াম মানের <span class="text-gradient-brand">লার্নিং এক্সপেরিয়েন্স</span>
                </h2>
                <p class="mt-4 text-slate-600 dark:text-slate-400">
                    প্রতিটি কোর্স ডিজাইন করা হয়েছে বাস্তব জীবনের দক্ষতা তৈরির লক্ষ্যে, যাতে শেখা শেষে আপনি আত্মবিশ্বাসের সাথে কাজ শুরু করতে পারেন।
                </p>
            </div>

            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'title' => 'লাইভ ও রেকর্ডেড ক্লাস', 'desc' => 'সরাসরি ক্লাসে অংশ নিন অথবা সুবিধামতো সময়ে রেকর্ডেড ভিডিও দেখে শিখুন।', 'grad' => 'from-violet-600 to-sky-400'],
                    ['icon' => 'M9 12.75L11.25 15 15 9.75M21 12c0 4.556-3.03 8.401-7.183 9.632-.396.117-.817.117-1.213 0C8.45 20.401 5.42 16.556 5.42 12c0-.34.019-.675.056-1.006A11.955 11.955 0 0112 2.944a11.955 11.955 0 016.524 8.05c.037.331.056.666.056 1.006z', 'title' => 'অভিজ্ঞ মেন্টর', 'desc' => 'বছরের পর বছরের বাস্তব অভিজ্ঞতা সম্পন্ন মেন্টরের কাছ থেকে সরাসরি শিখুন।', 'grad' => 'from-emerald-500 to-teal-400'],
                    ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'প্র্যাকটিক্যাল প্রজেক্ট', 'desc' => 'থিওরি নয়, প্রতিটি মডিউলে থাকছে হাতে-কলমে রিয়েল লাইফ প্রজেক্ট ওয়ার্ক।', 'grad' => 'from-violet-600 to-sky-400'],
                    ['icon' => 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z', 'title' => 'কমিউনিটি সাপোর্ট', 'desc' => 'ডেডিকেটেড কমিউনিটিতে যুক্ত হয়ে যেকোনো সমস্যায় সবসময় সাহায্য পান।', 'grad' => 'from-emerald-500 to-teal-400'],
                ] as $i => $feature)
                    <div class="reveal group relative rounded-3xl bg-white dark:bg-slate-800 p-7 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm hover:shadow-2xl hover:shadow-violet-100 dark:hover:shadow-black/40 hover:-translate-y-1.5 hover:ring-violet-100 dark:hover:ring-violet-800/60 transition-all duration-300 overflow-hidden" style="transition-delay:{{ $i * 0.08 }}s">
                        <div class="absolute -top-8 -right-8 h-28 w-28 rounded-full bg-gradient-to-br {{ $feature['grad'] }} opacity-0 group-hover:opacity-10 blur-2xl transition duration-500"></div>

                        <span class="absolute top-6 right-7 text-4xl font-extrabold text-transparent select-none transition group-hover:text-slate-100 dark:group-hover:text-slate-700" style="-webkit-text-stroke: 1.5px #f1f5f9;">0{{ $i + 1 }}</span>

                        <div class="relative">
                            <div class="relative h-14 w-14 rounded-2xl bg-gradient-to-br {{ $feature['grad'] }} flex items-center justify-center text-white mb-5 group-hover:scale-110 group-hover:-rotate-3 transition duration-300 shadow-lg shadow-violet-100 dark:shadow-black/30">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}"/></svg>
                            </div>
                            <h3 class="font-semibold text-lg text-slate-900 dark:text-white">{{ $feature['title'] }}</h3>
                            <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $feature['desc'] }}</p>

                            <div class="mt-5 h-1 w-10 rounded-full bg-gradient-to-r {{ $feature['grad'] }} group-hover:w-full transition-all duration-500"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ COURSES ============ --}}
    <section id="courses" class="py-20 lg:py-28 bg-slate-50 dark:bg-white/[0.03]" x-data="{ selectedCategory: '{{ request('category', 'all') }}' }">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal flex flex-col sm:flex-row sm:items-end justify-between gap-6">
                <div class="max-w-xl">
                    <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 dark:bg-emerald-500/15 px-4 py-1.5 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M12.963 2.286a.75.75 0 00-1.071-.136 9.742 9.742 0 00-3.539 6.176 7.547 7.547 0 01-1.705-1.715.75.75 0 00-1.152-.082A9 9 0 1015.68 4.534a7.46 7.46 0 01-2.717-2.248zM15.75 14.25a3.75 3.75 0 11-7.313-1.172c.628.465 1.35.81 2.133 1a5.99 5.99 0 011.925-3.545 3.75 3.75 0 013.255 3.717z" clip-rule="evenodd"/></svg>
                        জনপ্রিয় কোর্স
                    </span>
                    <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                        একটি কোর্স বেছে নিয়ে <span class="text-gradient-brand">শেখা শুরু করুন</span>
                    </h2>
                </div>

                {{-- category dropdown filter --}}
                <div class="reveal shrink-0">
                    <label for="course-category-filter" class="sr-only">ক্যাটাগরি নির্বাচন করুন</label>
                    <select
                        id="course-category-filter"
                        x-model="selectedCategory"
                        class="w-full sm:w-56 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 ring-1 ring-slate-200 dark:ring-slate-700 px-5 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-violet-400 cursor-pointer"
                    >
                        <option value="all">সকল ক্যাটাগরি</option>
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse ($courses as $course)
                    <div
                        x-show="selectedCategory === 'all' || selectedCategory === '{{ $course->category?->slug }}'"
                        x-transition
                        class="reveal group rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm hover:shadow-xl hover:shadow-violet-100 dark:hover:shadow-black/40 overflow-hidden transition hover:-translate-y-1"
                        style="transition-delay:{{ $loop->index * 0.08 }}s"
                    >
                        <div class="relative h-44 overflow-hidden">
                            <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            <span class="absolute top-4 left-4 bg-white/90 backdrop-blur text-slate-700 text-xs font-semibold px-3 py-1 rounded-full">
                                {{ $course->category?->name }}
                            </span>
                            @if ($course->badge)
                                <span class="absolute top-4 right-4 bg-slate-900/80 backdrop-blur text-white text-xs font-semibold px-3 py-1 rounded-full">
                                    {{ $course->badge }}
                                </span>
                            @endif
                            @if ($course->activeCoupon)
                                <span class="animate-pulse absolute bottom-4 left-4 bg-emerald-500 text-white text-xs font-bold px-3 py-1 rounded-full shadow-lg">
                                    🎉 কুপন: {{ $course->activeCoupon->code }}
                                </span>
                            @endif
                        </div>
                        <div class="p-6">
                            <h3 class="font-semibold text-lg text-slate-900 dark:text-white leading-snug min-h-[3.5rem]">{{ $course->title }}</h3>

                            <div class="mt-3 flex items-center gap-2 text-sm">
                                <div class="flex text-amber-400">
                                    @for ($s = 0; $s < 5; $s++)
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                                    @endfor
                                </div>
                                <span class="text-slate-500 dark:text-slate-400 text-xs">{{ $course->rating }} · {{ $course->students_label }} শিক্ষার্থী</span>
                            </div>

                            <div class="mt-3 flex items-center gap-4 text-xs text-slate-500 dark:text-slate-400">
                                <span class="flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9" stroke-width="2"/></svg>
                                    {{ $course->duration }}
                                </span>
                                <span class="flex items-center gap-1.5">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    {{ $course->lessons_label }}
                                </span>
                            </div>

                            <div class="mt-5 pt-5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                                <div>
                                    <span class="text-lg font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($course->price)) }}</span>
                                    @if ($course->old_price)
                                        <span class="text-sm text-slate-400 dark:text-slate-500 line-through ml-2">৳ {{ bn_number(number_format($course->old_price)) }}</span>
                                    @endif
                                </div>
                                <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-white bg-slate-900 dark:bg-violet-600 hover:bg-violet-700 dark:hover:bg-violet-500 px-4 py-2 rounded-full transition">
                                    বিস্তারিত
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-slate-500 dark:text-slate-400">শীঘ্রই নতুন কোর্স যুক্ত হবে।</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============ WHY STUDENTS FALL BEHIND ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 dark:bg-violet-500/15 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                    আসল পার্থক্য এখানেই
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    কেন বেশিরভাগ মানুষ <span class="text-gradient-brand">পিছিয়ে পড়ে?</span>
                </h2>
                <p class="mt-4 text-slate-600 dark:text-slate-400">
                    শেখার ইচ্ছা সবার থাকে, কিন্তু সঠিক গাইডলাইন না থাকলে পথ হারিয়ে যায়। পার্থক্যটা দেখুন নিজের চোখে।
                </p>
            </div>

            <div class="mt-14 grid md:grid-cols-2 gap-6">
                <div class="reveal rounded-2xl bg-red-50/50 dark:bg-red-500/[0.06] ring-1 ring-red-100 dark:ring-red-500/20 p-8">
                    <h3 class="font-semibold text-lg text-red-700 dark:text-red-400 flex items-center gap-3">
                        <span class="h-9 w-9 rounded-full bg-red-100 dark:bg-red-500/20 flex items-center justify-center text-red-600 dark:text-red-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                        </span>
                        একা একা শেখার বাস্তবতা
                    </h3>
                    <ul class="mt-6 space-y-4">
                        @foreach ([
                            'এলোমেলো রিসোর্স, সঠিক দিকনির্দেশনা নেই',
                            'থিওরি বেশি, হাতে-কলমে প্র্যাকটিস কম',
                            'মোটিভেশন হারিয়ে মাঝপথে ছেড়ে দেওয়া',
                            'কোনো প্রশ্ন করলে উত্তর পাওয়ার জায়গা নেই',
                        ] as $point)
                            <li class="flex items-start gap-3 text-sm text-slate-600 dark:text-slate-400">
                                <span class="mt-0.5 h-5 w-5 rounded-full bg-red-100 dark:bg-red-500/20 text-red-500 dark:text-red-400 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                </span>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </div>

                <div class="reveal rounded-2xl bg-emerald-50/50 dark:bg-emerald-500/[0.06] ring-1 ring-emerald-100 dark:ring-emerald-500/20 p-8" style="transition-delay:.1s">
                    <h3 class="font-semibold text-lg text-emerald-700 dark:text-emerald-400 flex items-center gap-3">
                        <span class="h-9 w-9 rounded-full bg-emerald-100 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        </span>
                        ফয়সাল স্যার একাডেমির সিস্টেম
                    </h3>
                    <ul class="mt-6 space-y-4">
                        @foreach ([
                            'ধাপে ধাপে সাজানো, ফাউন্ডেশন থেকে অ্যাডভান্সড কারিকুলাম',
                            'প্রতিটি মডিউলে রিয়েল প্রজেক্ট ভিত্তিক প্র্যাকটিস',
                            'নিয়মিত মেন্টরশিপ ও প্রগ্রেস ট্র্যাকিং',
                            'একটিভ কমিউনিটিতে সব প্রশ্নের সমাধান',
                        ] as $point)
                            <li class="flex items-start gap-3 text-sm text-slate-600 dark:text-slate-400">
                                <span class="mt-0.5 h-5 w-5 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center shrink-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                </span>
                                {{ $point }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ INSTRUCTOR ============ --}}
    <section id="mentor" class="py-20 lg:py-28 bg-slate-50 dark:bg-white/[0.03] overflow-hidden">
        <div class="mx-auto max-w-7xl px-4 grid lg:grid-cols-2 gap-14 items-center">
            <div class="reveal relative">
                <div class="relative mx-auto max-w-sm">
                    <div class="absolute -inset-3 rounded-[2.5rem] bg-gradient-to-br from-violet-200 to-pink-200 dark:from-violet-800/40 dark:to-pink-800/30 -rotate-3 opacity-60"></div>
                    <div class="relative aspect-[4/5] rounded-[2rem] shadow-2xl shadow-violet-100 dark:shadow-black/40 overflow-hidden">
                        <img src="{{ asset('images/instructor-about.jpg') }}" alt="ফয়সাল স্যার" class="absolute inset-0 h-full w-full object-cover">
                    </div>
                    <div class="absolute -bottom-6 -right-6 bg-white dark:bg-slate-800 rounded-2xl shadow-xl ring-1 ring-slate-100 dark:ring-slate-700/60 px-5 py-4 flex items-center gap-3">
                        <span class="h-10 w-10 rounded-full bg-emerald-50 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347M8.242 5.482A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342A50.532 50.532 0 0012 5.882a50.532 50.532 0 00-3.758 3.6z"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-800 dark:text-slate-100 text-sm">৯ বছরের অভিজ্ঞতা</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">শিক্ষকতা ও প্রশিক্ষণে</p>
                        </div>
                    </div>
                    <div class="absolute -top-6 -left-6 bg-white dark:bg-slate-800 rounded-2xl shadow-xl ring-1 ring-slate-100 dark:ring-slate-700/60 px-5 py-4 flex items-center gap-3">
                        <span class="h-10 w-10 rounded-full bg-violet-50 dark:bg-violet-500/20 flex items-center justify-center text-violet-600 dark:text-violet-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        </span>
                        <div>
                            <p class="font-semibold text-slate-800 dark:text-slate-100 text-sm">২০,০০০+ শিক্ষার্থী</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400">সফলভাবে শিখেছেন</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="reveal" style="transition-delay:.1s">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 dark:bg-emerald-500/15 px-4 py-1.5 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                    আপনার মেন্টর
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    আমি <span class="text-gradient-brand">ফয়সাল স্যার</span>
                </h2>
                <p class="mt-3 text-sm font-medium text-slate-500 dark:text-slate-400">শিক্ষক • মেন্টর • ফয়সাল স্যার একাডেমি প্রতিষ্ঠাতা</p>

                <p class="mt-6 text-slate-600 dark:text-slate-400 leading-relaxed">
                    দীর্ঘ বছর ধরে শিক্ষার্থীদের সাথে কাজ করার অভিজ্ঞতা থেকে জেনেছি, জটিল বিষয়ও সহজ ভাষায় ব্যাখ্যা করলে যে কেউ শিখতে পারে। ফয়সাল স্যার একাডেমি সেই লক্ষ্য নিয়েই তৈরি — যেখানে প্রতিটি শিক্ষার্থী নিজের গতিতে, সঠিক গাইডলাইনে দক্ষতা অর্জন করতে পারবে।
                </p>

                <div class="mt-7 grid grid-cols-2 gap-4 max-w-md">
                    @foreach ([
                        'দক্ষ ও অভিজ্ঞ শিক্ষকতা',
                        'হাজারো সফল শিক্ষার্থী',
                        'প্র্যাকটিক্যাল কারিকুলাম',
                        '২৪/৭ কমিউনিটি সাপোর্ট',
                    ] as $point)
                        <div class="flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 font-medium">
                            <span class="h-5 w-5 rounded-full bg-violet-50 dark:bg-violet-500/20 text-violet-600 dark:text-violet-400 flex items-center justify-center shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            </span>
                            {{ $point }}
                        </div>
                    @endforeach
                </div>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="#contact" class="btn-flash inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                        আমার সাথে যুক্ত হন
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ url('/mentor') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 hover:border-violet-300 dark:hover:border-violet-500 hover:text-violet-700 dark:hover:text-violet-400 transition">
                        সম্পূর্ণ প্রোফাইল দেখুন
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ TESTIMONIALS ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 dark:bg-violet-500/15 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.4-.092-.787-.397-1.06C3.669 16.427 3 14.586 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                    শিক্ষার্থীদের মতামত
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    তাঁরা পেরেছেন, <span class="text-gradient-brand">আপনিও পারবেন</span>
                </h2>
                <div class="mt-4 flex items-center justify-center gap-2 text-sm text-slate-600 dark:text-slate-400">
                    <div class="flex text-amber-400">
                        @for ($s = 0; $s < 5; $s++)
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                        @endfor
                    </div>
                    <span class="font-semibold text-slate-800 dark:text-slate-200">৪.৯</span> · ১,২০০+ রিভিউ থেকে
                </div>
            </div>

            <div class="mt-14 grid md:grid-cols-3 gap-7">
                @forelse ($testimonials as $i => $t)
                    <div class="reveal relative rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-7" style="transition-delay:{{ $i * 0.08 }}s">
                        <svg xmlns="http://www.w3.org/2000/svg" class="absolute top-6 right-6 h-9 w-9 text-violet-50 dark:text-violet-500/10" fill="currentColor" viewBox="0 0 24 24"><path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z"/></svg>
                        <div class="relative flex text-amber-400">
                            @for ($s = 0; $s < $t->rating; $s++)
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z"/></svg>
                            @endfor
                        </div>
                        <p class="relative mt-4 text-slate-600 dark:text-slate-400 leading-relaxed text-sm">"{{ $t->text }}"</p>
                        <div class="relative mt-6 flex items-center gap-3 pt-5 border-t border-slate-100 dark:border-slate-700/60">
                            <div class="h-11 w-11 rounded-full bg-gradient-brand flex items-center justify-center text-white font-bold">
                                {{ mb_substr($t->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-semibold text-slate-800 dark:text-slate-100 text-sm">{{ $t->name }}</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $t->role }}</p>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-slate-500 dark:text-slate-400">এখনো কোনো মতামত যোগ করা হয়নি</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============ FAQ ============ --}}
    <section id="faq" class="py-20 lg:py-28 bg-slate-50 dark:bg-white/[0.03]">
        <div class="mx-auto max-w-3xl px-4">
            <div class="reveal text-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 dark:bg-emerald-500/15 px-4 py-1.5 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z"/></svg>
                    সাধারণ প্রশ্নোত্তর
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    যা জানতে চান, <span class="text-gradient-brand">সব এখানে</span>
                </h2>
            </div>

            <div class="reveal mt-12 space-y-4" x-data="{ open: 0 }">
                @forelse ($faqs as $i => $faq)
                    <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm overflow-hidden">
                        <button @click="open === {{ $i }} ? open = null : open = {{ $i }}" class="w-full flex items-center justify-between gap-4 px-6 py-5 text-left cursor-pointer">
                            <span class="font-semibold text-slate-800 dark:text-slate-100">{{ $faq->question }}</span>
                            <span class="h-7 w-7 shrink-0 rounded-full bg-violet-50 dark:bg-violet-500/20 text-violet-700 dark:text-violet-400 flex items-center justify-center transition-transform" :class="open === {{ $i }} ? 'rotate-45' : ''">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            </span>
                        </button>
                        <div x-show="open === {{ $i }}" x-transition x-cloak class="px-6 pb-5 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                            {{ $faq->answer }}
                        </div>
                    </div>
                @empty
                    <p class="text-center text-slate-500 dark:text-slate-400">এখনো কোনো প্রশ্নোত্তর যোগ করা হয়নি</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============ CTA ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-gradient-brand px-8 py-16 sm:px-16 text-center">
                <div class="absolute inset-0 opacity-10 bg-dot-grid" style="filter:invert(1)"></div>
                <div class="absolute -top-16 -right-16 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-16 -left-16 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="relative">
                    <h2 class="text-3xl sm:text-4xl font-bold text-white max-w-2xl mx-auto leading-tight">
                        স্বপ্নে বিভোর না হয়ে, স্কিল ডেভেলপ করে নিজের স্বপ্ন সত্যি করুন
                    </h2>
                    <p class="mt-4 text-white/85 max-w-xl mx-auto">
                        সময় নষ্ট না করে আজই যুক্ত হোন। সিদ্ধান্তটা এখন আপনার হাতে।
                    </p>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                        <a href="#courses" class="px-7 py-3.5 rounded-full font-semibold bg-white text-violet-700 hover:bg-slate-50 shadow-lg hover:-translate-y-0.5 transition">
                            কোর্সসমূহ দেখুন
                        </a>
                        <a href="#contact" class="px-7 py-3.5 rounded-full font-semibold text-white border-2 border-white/40 hover:bg-white/10 transition">
                            যোগাযোগ করুন
                        </a>
                    </div>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 text-sm text-white/80">
                        @foreach (['লাইফটাইম অ্যাক্সেস', 'ডেডিকেটেড কমিউনিটি'] as $item)
                            <span class="flex items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                {{ $item }}
                            </span>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
