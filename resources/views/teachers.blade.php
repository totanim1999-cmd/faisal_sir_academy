@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-emerald-200/40 dark:bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-violet-200/50 dark:bg-violet-600/20 blur-3xl"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-24 lg:pt-20 lg:pb-28 text-center">
            <div class="reveal max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    👩‍🏫 আমাদের টিম
                </span>
                <h1 class="mt-6 text-4xl sm:text-5xl font-bold leading-tight text-slate-900 dark:text-white">
                    শিক্ষক <span class="text-gradient-animated">প্যানেল</span>
                </h1>
                <p class="mt-5 text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    ফয়সাল স্যার একাডেমির অভিজ্ঞ ও দক্ষ শিক্ষক-মেন্টরদের সাথে পরিচিত হোন, যারা আপনার শেখার যাত্রায় সাথে থাকবেন।
                </p>
            </div>
        </div>
    </section>

    {{-- ============ TEACHERS GRID ============ --}}
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4">
            @if ($mentors->isEmpty())
                <p class="text-center text-slate-500 dark:text-slate-400">শীঘ্রই শিক্ষকদের তথ্য যুক্ত করা হবে।</p>
            @else
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                    @foreach ($mentors as $mentor)
                        <div class="reveal group rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm hover:shadow-xl hover:shadow-violet-100 dark:hover:shadow-black/40 overflow-hidden transition hover:-translate-y-1" style="transition-delay:{{ $loop->index * 0.06 }}s">
                            <div class="relative h-56 overflow-hidden">
                                <img src="{{ $mentor->photo_url }}" alt="{{ $mentor->name }}" class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            </div>
                            <div class="p-6 text-center">
                                <h3 class="font-semibold text-lg text-slate-900 dark:text-white">{{ $mentor->name }}</h3>
                                @if ($mentor->designation)
                                    <p class="mt-1 text-sm font-medium text-violet-700 dark:text-violet-400">{{ $mentor->designation }}</p>
                                @endif
                                @if ($mentor->qualification)
                                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $mentor->qualification }}</p>
                                @endif

                                @if (! empty($mentor->subjects_list))
                                    <div class="mt-4 flex flex-wrap justify-center gap-1.5">
                                        @foreach ($mentor->subjects_list as $subject)
                                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300">{{ $subject }}</span>
                                        @endforeach
                                    </div>
                                @endif

                                @if ($mentor->short_bio)
                                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $mentor->short_bio }}</p>
                                @endif

                                <div class="mt-4 flex flex-wrap justify-center gap-2">
                                    @if ($mentor->experience_years)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-violet-700 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/15 px-3 py-1 rounded-full">
                                            {{ bn_number($mentor->experience_years) }}+ বছরের অভিজ্ঞতা
                                        </span>
                                    @endif
                                    @if ($mentor->courses_count > 0)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 dark:text-emerald-400 bg-emerald-50 dark:bg-emerald-500/15 px-3 py-1 rounded-full">
                                            {{ bn_number($mentor->courses_count) }}টি কোর্স পড়াচ্ছেন
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    @include('partials.footer')
@endsection
