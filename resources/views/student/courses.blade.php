@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-14 pb-16 lg:pt-16 lg:pb-20">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    📚 আমার কোর্স
                </span>
                <h1 class="mt-5 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                    আপনার <span class="text-gradient-brand">এনরোল করা কোর্স</span>
                </h1>
            </div>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="mx-auto max-w-7xl px-4 grid lg:grid-cols-4 gap-8">
            <aside class="lg:col-span-1">
                @include('partials.student-sidebar')
            </aside>

            <div class="lg:col-span-3">
                @if ($myCourses->isEmpty())
                    <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-10 text-center">
                        <p class="text-slate-600 dark:text-slate-400">এখনো কোনো কোর্সে এনরোল করা হয়নি। অর্ডারের পেমেন্ট যাচাই হওয়ার পর কোর্স এখানে দেখা যাবে।</p>
                        <a href="{{ url('/') }}#courses" class="btn-flash mt-6 inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                            কোর্সসমূহ দেখুন
                        </a>
                    </div>
                @else
                    <div class="grid sm:grid-cols-2 gap-6">
                        @foreach ($myCourses as $course)
                            <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm overflow-hidden">
                                <div class="h-36 overflow-hidden">
                                    <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="h-full w-full object-cover">
                                </div>
                                <div class="p-5">
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400">এনরোলড</span>
                                    <h3 class="mt-3 font-semibold text-slate-900 dark:text-white leading-snug">{{ $course->title }}</h3>
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $course->level }}</p>
                                    @php $firstLesson = $course->curriculumModules->first()?->lessons->first(); @endphp
                                    <a href="{{ $firstLesson ? route('lessons.show', [$course, $firstLesson]) : route('courses.show', $course) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">
                                        কোর্সে যান
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                    </a>

                                    @if ($course->facebook_group_link || $course->whatsapp_group_link)
                                        <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700/60 flex flex-wrap gap-2.5">
                                            @if ($course->facebook_group_link)
                                                <a href="{{ $course->facebook_group_link }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-3.5 py-2 transition">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24"><path d="M22 12.06C22 6.505 17.523 2 12 2S2 6.505 2 12.06c0 5.02 3.657 9.184 8.438 9.94v-7.03H7.898v-2.91h2.54V9.845c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562v1.875h2.773l-.443 2.91h-2.33V22c4.78-.756 8.437-4.92 8.437-9.94z"/></svg>
                                                    ফেসবুক গ্রুপ
                                                </a>
                                            @endif
                                            @if ($course->whatsapp_group_link)
                                                <a href="{{ $course->whatsapp_group_link }}" target="_blank" rel="noopener" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500 hover:bg-emerald-600 text-white text-xs font-semibold px-3.5 py-2 transition">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 fill-current" viewBox="0 0 24 24"><path d="M12.04 2c-5.46 0-9.91 4.45-9.91 9.91 0 1.75.46 3.45 1.32 4.95L2 22l5.25-1.38a9.9 9.9 0 004.79 1.22h.01c5.46 0 9.91-4.45 9.91-9.91 0-2.65-1.03-5.14-2.9-7.01A9.82 9.82 0 0012.04 2zm0 18.13h-.01a8.23 8.23 0 01-4.2-1.15l-.3-.18-3.12.82.83-3.04-.2-.31a8.24 8.24 0 01-1.26-4.36c0-4.54 3.7-8.24 8.26-8.24 2.2 0 4.27.86 5.83 2.42a8.18 8.18 0 012.42 5.83c0 4.54-3.7 8.21-8.25 8.21zm4.52-6.16c-.25-.12-1.47-.72-1.69-.81-.23-.08-.4-.12-.56.13-.17.25-.64.81-.79.97-.14.17-.29.19-.54.06-.25-.12-1.05-.39-2-1.23-.74-.66-1.24-1.47-1.39-1.72-.14-.25-.02-.38.11-.51.11-.11.25-.29.37-.43.12-.14.16-.25.25-.41.08-.17.04-.31-.02-.43-.06-.12-.56-1.35-.77-1.85-.2-.48-.41-.42-.56-.43-.14-.01-.31-.01-.48-.01-.17 0-.43.06-.66.31-.23.25-.86.84-.86 2.05 0 1.21.88 2.38 1 2.54.12.17 1.73 2.64 4.19 3.7.59.25 1.04.4 1.4.52.59.19 1.12.16 1.55.1.47-.07 1.47-.6 1.68-1.18.21-.58.21-1.08.14-1.18-.06-.11-.23-.17-.48-.29z"/></svg>
                                                    হোয়াটসঅ্যাপ গ্রুপ
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
