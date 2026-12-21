@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft min-h-screen">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-2xl px-4 pt-14 pb-20">
            @if (session('status'))
                <div class="reveal mb-6 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 px-5 py-3 text-sm font-medium text-center">
                    {{ session('status') }}
                </div>
            @endif

            <div class="reveal text-center">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    {{ $exam->title }}
                </span>
            </div>

            @if ($exam->results_published)
                @php
                    $percentage = $submission->total ? round($submission->score / $submission->total * 100) : 0;
                    $band = $percentage >= 80 ? 'high' : ($percentage >= 50 ? 'mid' : 'low');
                    $ringColor = ['high' => '#10b981', 'mid' => '#f59e0b', 'low' => '#ef4444'][$band];
                    $bandText = ['high' => 'চমৎকার ফলাফল! 🎉', 'mid' => 'ভালো করেছেন, আরও অনুশীলন করুন', 'low' => 'আরও পরিশ্রম প্রয়োজন'][$band];
                    $bandBg = ['high' => 'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400', 'mid' => 'bg-amber-50 dark:bg-amber-500/10 text-amber-700 dark:text-amber-400', 'low' => 'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400'][$band];
                @endphp
                <div class="reveal mt-8 rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-glow p-10 text-center">
                    <p class="text-sm text-slate-500 dark:text-slate-400">আপনার ফলাফল</p>

                    <div class="relative mx-auto mt-5 h-40 w-40" style="background: conic-gradient({{ $ringColor }} {{ $percentage * 3.6 }}deg, #e2e8f0 0deg); border-radius: 9999px;">
                        <div class="absolute inset-2.5 rounded-full bg-white dark:bg-slate-800 flex flex-col items-center justify-center">
                            <span class="text-3xl font-bold text-slate-900 dark:text-white">{{ bn_number($percentage) }}%</span>
                            <span class="text-xs text-slate-500 dark:text-slate-400 mt-1">{{ bn_number($submission->score) }} / {{ bn_number($submission->total) }}</span>
                        </div>
                    </div>

                    <span class="mt-6 inline-block px-4 py-1.5 rounded-full text-sm font-semibold {{ $bandBg }}">{{ $bandText }}</span>
                </div>
            @else
                <div class="reveal mt-8 rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-glow p-10 text-center">
                    <span class="mx-auto h-14 w-14 rounded-full bg-amber-50 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </span>
                    <p class="mt-4 font-semibold text-slate-900 dark:text-white">পরীক্ষা সাবমিট করা হয়েছে</p>
                    <p class="mt-2 text-sm text-slate-600 dark:text-slate-400">শিক্ষক ফলাফল প্রকাশ করলে এখানেই দেখতে পাবেন।</p>
                </div>
            @endif

            <div class="reveal mt-8 text-center">
                <a href="{{ route('exams.index', $exam->course) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">
                    সব পরীক্ষায় ফিরে যান
                </a>
            </div>
        </div>

        @include('partials.footer')
    </section>
@endsection
