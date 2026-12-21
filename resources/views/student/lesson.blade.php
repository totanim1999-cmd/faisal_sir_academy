@extends('layouts.app')

@section('content')
    @include('partials.header')

    <section class="py-8 lg:py-10">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal text-xs sm:text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2 mb-6">
                <a href="{{ url('/') }}" class="hover:text-violet-700 dark:hover:text-violet-400">হোম</a>
                <span>/</span>
                <a href="{{ route('courses.show', $course) }}" class="hover:text-violet-700 dark:hover:text-violet-400">{{ $course->title }}</a>
                <span>/</span>
                <span class="text-slate-700 dark:text-slate-300">{{ $lesson->title }}</span>
            </div>

            <div class="grid lg:grid-cols-4 gap-8">
                {{-- ============ VIDEO + MATERIALS ============ --}}
                <div class="lg:col-span-3 lg:order-2 space-y-6">
                    <div class="reveal rounded-2xl overflow-hidden bg-black ring-1 ring-slate-100 dark:ring-slate-700/60 aspect-video">
                        @if ($lesson->embed_url)
                            <iframe
                                src="{{ $lesson->embed_url }}"
                                class="w-full h-full"
                                frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        @else
                            <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">
                                এই লেসনের ভিডিও এখনো যোগ করা হয়নি
                            </div>
                        @endif
                    </div>

                    <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6">
                        <h1 class="text-xl font-bold text-slate-900 dark:text-white">{{ $lesson->title }}</h1>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $course->title }}</p>
                    </div>

                    @if ($lesson->materials->isNotEmpty())
                        <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6">
                            <h2 class="font-semibold text-slate-900 dark:text-white">ক্লাস নোট / পিডিএফ</h2>
                            <div class="mt-4 space-y-2.5">
                                @foreach ($lesson->materials as $material)
                                    <a href="{{ $material->file_url }}" target="_blank" class="flex items-center gap-3 rounded-xl bg-slate-50 dark:bg-white/[0.03] px-4 py-3 hover:bg-slate-100 dark:hover:bg-white/[0.06] transition">
                                        <span class="h-9 w-9 rounded-lg bg-red-50 dark:bg-red-500/15 text-red-600 dark:text-red-400 flex items-center justify-center shrink-0">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                                        </span>
                                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $material->title }}</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-slate-400 ml-auto shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 8.25H7.5a2.25 2.25 0 00-2.25 2.25v9a2.25 2.25 0 002.25 2.25h9a2.25 2.25 0 002.25-2.25v-9a2.25 2.25 0 00-2.25-2.25H15m0-3l-3-3m0 0l-3 3m3-3V15"/></svg>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- ============ LESSON LIST SIDEBAR ============ --}}
                <div class="lg:col-span-1 lg:order-1">
                    <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-5 lg:sticky lg:top-6 max-h-[80vh] overflow-y-auto">
                        <h3 class="font-semibold text-slate-900 dark:text-white px-1">কোর্স কন্টেন্ট</h3>
                        <div class="mt-4 space-y-4">
                            @foreach ($course->curriculumModules as $module)
                                <div>
                                    <p class="px-1 text-xs font-semibold text-slate-500 dark:text-slate-400 uppercase tracking-wide">{{ $module->title }}</p>
                                    <div class="mt-2 space-y-1">
                                        @foreach ($module->lessons as $item)
                                            @if ($isEnrolled || $item->is_free)
                                                <a
                                                    href="{{ route('lessons.show', [$course, $item]) }}"
                                                    class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm transition {{ $item->id === $lesson->id ? 'bg-gradient-brand text-white font-medium' : 'text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-white/5' }}"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                                                    <span class="truncate">{{ $item->title }}</span>
                                                    @if (! $isEnrolled && $item->is_free)
                                                        <span class="ml-auto shrink-0 px-1.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 dark:bg-emerald-500/20 text-emerald-700 dark:text-emerald-400">ফ্রি</span>
                                                    @endif
                                                </a>
                                            @else
                                                <span class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl text-sm text-slate-400 dark:text-slate-500">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                                                    <span class="truncate">{{ $item->title }}</span>
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @if ($course->exams()->where('is_published', true)->exists())
                            <a href="{{ route('exams.index', $course) }}" class="mt-4 flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/10 hover:bg-emerald-100 dark:hover:bg-emerald-500/20 transition">
                                পরীক্ষাসমূহ দেখুন
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
