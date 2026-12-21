@extends('layouts.app')

@section('content')
    @include('partials.header')

    <section
        class="py-10 lg:py-14"
        x-data="{
            started: false,
            timeUp: false,
            remaining: {{ $exam->duration_minutes ? $exam->duration_minutes * 60 : 0 }},
            timer: null,
            answered: 0,
            totalQuestions: {{ $exam->questions->count() }},
            updateProgress() {
                this.answered = this.$refs.examForm.querySelectorAll('input[type=radio]:checked').length;
            },
            start() {
                this.started = true;
                @if ($exam->duration_minutes)
                    this.timer = setInterval(() => {
                        if (this.remaining <= 0) {
                            clearInterval(this.timer);
                            this.timeUp = true;
                            setTimeout(() => this.$refs.examForm.submit(), 1500);
                            return;
                        }
                        this.remaining--;
                    }, 1000);
                @endif
            },
            get minutes() { return Math.floor(this.remaining / 60).toString().padStart(2, '0'); },
            get seconds() { return (this.remaining % 60).toString().padStart(2, '0'); },
        }"
    >
        <div class="mx-auto max-w-3xl px-4">
            <div class="reveal text-center mb-8">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    📝 {{ $course->title }}
                </span>
                <h1 class="mt-4 text-2xl sm:text-3xl font-bold text-slate-900 dark:text-white">{{ $exam->title }}</h1>
                @if ($exam->description)
                    <p class="mt-2 text-slate-600 dark:text-slate-400">{{ $exam->description }}</p>
                @endif
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                    মোট {{ bn_number($exam->questions->count()) }}টি প্রশ্ন
                    @if ($exam->duration_minutes) · সময়সীমা {{ bn_number($exam->duration_minutes) }} মিনিট @endif
                </p>
            </div>

            {{-- ============ START CONFIRMATION ============ --}}
            <div x-show="!started" x-cloak class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-8 text-center">
                <span class="mx-auto h-14 w-14 rounded-2xl bg-gradient-brand flex items-center justify-center text-white">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12c0 4.556-3.03 8.401-7.183 9.632-.396.117-.817.117-1.213 0C8.45 20.401 5.42 16.556 5.42 12c0-.34.019-.675.056-1.006A11.955 11.955 0 0112 2.944a11.955 11.955 0 016.524 8.05c.037.331.056.666.056 1.006z"/></svg>
                </span>
                <h2 class="mt-5 text-lg font-bold text-slate-900 dark:text-white">আপনি কি এখন পরীক্ষা শুরু করতে চান?</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                    শুরু করার সাথে সাথে
                    @if ($exam->duration_minutes)
                        সময় গণনা শুরু হবে এবং সময় শেষ হলে পরীক্ষা স্বয়ংক্রিয়ভাবে সাবমিট হয়ে যাবে।
                    @else
                        পরীক্ষা শুরু হয়ে যাবে।
                    @endif
                    প্রস্তুত থাকলে নিচের বাটনে ক্লিক করুন।
                </p>
                <button type="button" @click="start()" class="btn-flash mt-6 inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition cursor-pointer">
                    হ্যাঁ, পরীক্ষা শুরু করুন
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </div>

            {{-- ============ TIMER BAR ============ --}}
            @if ($exam->duration_minutes)
                <div x-show="started && !timeUp" x-cloak class="reveal sticky top-3 z-20 mb-6 flex items-center justify-center">
                    <div
                        class="inline-flex items-center gap-2.5 px-5 py-2.5 rounded-full shadow-lg ring-1 font-semibold text-sm transition"
                        :class="remaining <= 60 ? 'bg-red-50 dark:bg-red-500/10 ring-red-200 dark:ring-red-500/30 text-red-600 dark:text-red-400 animate-pulse' : 'bg-white dark:bg-slate-800 ring-slate-100 dark:ring-slate-700/60 text-slate-800 dark:text-slate-100'"
                    >
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2"/><circle cx="12" cy="12" r="9" stroke-width="2"/></svg>
                        <span x-text="minutes + ':' + seconds"></span>
                        <span class="font-normal text-xs opacity-75">বাকি আছে</span>
                    </div>
                </div>
            @endif

            {{-- ============ PROGRESS BAR ============ --}}
            <div x-show="started && !timeUp" x-cloak class="reveal mb-6">
                <div class="flex items-center justify-between text-xs font-medium text-slate-500 dark:text-slate-400 mb-1.5">
                    <span>উত্তর দেওয়া হয়েছে</span>
                    <span x-text="answered + ' / ' + totalQuestions"></span>
                </div>
                <div class="h-2 rounded-full bg-slate-100 dark:bg-slate-800 overflow-hidden">
                    <div class="h-full bg-gradient-brand rounded-full transition-all duration-300" :style="'width: ' + (totalQuestions ? (answered / totalQuestions * 100) : 0) + '%'"></div>
                </div>
            </div>

            {{-- ============ TIME UP OVERLAY ============ --}}
            <div x-show="timeUp" x-cloak class="reveal rounded-2xl bg-amber-50 dark:bg-amber-500/10 ring-1 ring-amber-200 dark:ring-amber-500/30 p-6 text-center mb-6">
                <p class="font-semibold text-amber-700 dark:text-amber-400">⏰ সময় শেষ হয়ে গেছে!</p>
                <p class="mt-1 text-sm text-amber-600 dark:text-amber-400/80">আপনার পরীক্ষা স্বয়ংক্রিয়ভাবে সাবমিট করা হচ্ছে...</p>
            </div>

            {{-- ============ EXAM FORM ============ --}}
            <form
                x-show="started"
                x-cloak
                x-ref="examForm"
                @change="updateProgress()"
                method="POST"
                action="{{ route('exams.submit', $exam) }}"
                class="space-y-5"
                onsubmit="return confirm('আপনি কি নিশ্চিত? সাবমিট করার পর আর উত্তর পরিবর্তন করা যাবে না।');"
            >
                @csrf

                @foreach ($exam->questions as $question)
                    <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6">
                        <p class="font-semibold text-slate-900 dark:text-white">
                            {{ $loop->iteration }}. {{ $question->question }}
                        </p>
                        <div class="mt-4 space-y-2.5">
                            @foreach ($question->options as $index => $option)
                                <label class="flex items-center gap-3 rounded-xl px-4 py-3 ring-1 ring-slate-200 dark:ring-slate-700 hover:ring-violet-300 dark:hover:ring-violet-500 cursor-pointer transition">
                                    <input type="radio" name="answers[{{ $question->id }}]" value="{{ $index }}" required class="text-violet-600 focus:ring-violet-400">
                                    <span class="text-sm text-slate-700 dark:text-slate-300">{{ $option }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="btn-flash w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition cursor-pointer">
                    পরীক্ষা সাবমিট করুন
                </button>
            </form>
        </div>
    </section>

    @include('partials.footer')
@endsection
