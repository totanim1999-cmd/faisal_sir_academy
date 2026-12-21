@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-emerald-200/40 dark:bg-emerald-500/10 blur-3xl"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-3xl px-4 pt-16 pb-20 lg:pt-20 lg:pb-24 text-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    🎓 কোর্সসমূহ
                </span>
                <h1 class="mt-6 text-4xl sm:text-5xl font-bold leading-tight text-slate-900 dark:text-white">
                    আপনার জন্য <span class="text-gradient-brand">সঠিক কোর্সটি</span> বেছে নিন
                </h1>
                <p class="mt-5 text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    ক্যাটাগরি অনুযায়ী কোর্স খুঁজে নিন এবং আজই শেখা শুরু করুন।
                </p>
            </div>
        </div>
    </section>

    {{-- ============ COURSE GRID ============ --}}
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal flex justify-center sm:justify-end mb-10">
                <label for="course-category-filter" class="sr-only">ক্যাটাগরি নির্বাচন করুন</label>
                <select
                    id="course-category-filter"
                    onchange="window.location = this.value"
                    class="w-full sm:w-56 rounded-full bg-white dark:bg-slate-800 text-slate-700 dark:text-slate-200 ring-1 ring-slate-200 dark:ring-slate-700 px-5 py-2.5 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-violet-400 cursor-pointer"
                >
                    <option value="{{ route('courses.index') }}" {{ $selectedCategory ? '' : 'selected' }}>সকল ক্যাটাগরি</option>
                    @foreach ($categories as $cat)
                        <option value="{{ route('courses.index', ['category' => $cat->slug]) }}" {{ $selectedCategory?->id === $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse ($courses as $course)
                    <div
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

            @if ($courses->hasPages())
                <div class="reveal mt-12">
                    {{ $courses->links() }}
                </div>
            @endif
        </div>
    </section>

    @include('partials.footer')
@endsection
