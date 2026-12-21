@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-4xl px-4 pt-14 pb-14">
            <div class="reveal text-xs sm:text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2 mb-4">
                <a href="{{ url('/') }}" class="hover:text-violet-700 dark:hover:text-violet-400">হোম</a>
                <span>/</span>
                <a href="{{ route('courses.show', $course) }}" class="hover:text-violet-700 dark:hover:text-violet-400">{{ $course->title }}</a>
                <span>/</span>
                <span class="text-slate-700 dark:text-slate-300">পরীক্ষাসমূহ</span>
            </div>
            <span class="reveal inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                📝 পরীক্ষাসমূহ
            </span>
            <h1 class="reveal mt-5 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                {{ $course->title }}
            </h1>
        </div>
    </section>

    <section class="py-14">
        <div class="mx-auto max-w-4xl px-4 space-y-5">
            @forelse ($exams as $exam)
                @php $submission = $submissions->get($exam->id); @endphp
                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6 flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h3 class="font-semibold text-slate-900 dark:text-white">{{ $exam->title }}</h3>
                        <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">
                            {{ bn_number($exam->questions_count) }}টি প্রশ্ন
                            @if ($exam->duration_minutes) · {{ bn_number($exam->duration_minutes) }} মিনিট @endif
                        </p>
                    </div>

                    @if ($submission)
                        @if ($exam->results_published)
                            <a href="{{ route('exams.result', $exam) }}" class="px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 transition">
                                ফলাফল দেখুন
                            </a>
                        @else
                            <span class="px-5 py-2.5 rounded-full text-sm font-semibold text-amber-700 dark:text-amber-400 bg-amber-50 dark:bg-amber-500/10">
                                সাবমিট করা হয়েছে — ফলাফলের অপেক্ষায়
                            </span>
                        @endif
                    @else
                        <a href="{{ route('exams.take', $exam) }}" class="btn-flash px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                            পরীক্ষা দিন
                        </a>
                    @endif
                </div>
            @empty
                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-10 text-center">
                    <p class="text-slate-600 dark:text-slate-400">এখনো কোনো পরীক্ষা প্রকাশ করা হয়নি।</p>
                </div>
            @endforelse
        </div>
    </section>

    @include('partials.footer')
@endsection
