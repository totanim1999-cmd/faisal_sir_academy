@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-14 pb-16 lg:pt-16 lg:pb-20">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    👋 আমার ড্যাশবোর্ড
                </span>
                <h1 class="mt-5 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                    স্বাগতম, <span class="text-gradient-brand">{{ $user->name }}</span>
                </h1>
                @if ($user->registration_number)
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">আপনার রেজিস্ট্রেশন নম্বর: <span class="font-semibold text-slate-700 dark:text-slate-200">{{ $user->registration_number }}</span></p>
                @endif
            </div>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="mx-auto max-w-7xl px-4 grid lg:grid-cols-4 gap-8">
            <aside class="lg:col-span-1">
                @include('partials.student-sidebar')
            </aside>

            <div class="lg:col-span-3 space-y-8">
                <div class="grid grid-cols-2 sm:grid-cols-3 gap-5">
                    @foreach ([
                        ['num' => $myCourses->count(), 'label' => 'এনরোল করা কোর্স'],
                        ['num' => $orders->count(), 'label' => 'মোট অর্ডার'],
                        ['num' => $orders->where('status', 'pending')->count(), 'label' => 'পেন্ডিং অর্ডার'],
                    ] as $stat)
                        <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-5">
                            <p class="text-2xl font-bold text-slate-900 dark:text-white">{{ bn_number($stat['num']) }}</p>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">{{ $stat['label'] }}</p>
                        </div>
                    @endforeach
                </div>

                {{-- ============ MY COURSES PREVIEW ============ --}}
                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6 sm:p-7">
                    <div class="flex items-center justify-between">
                        <h2 class="font-semibold text-lg text-slate-900 dark:text-white">আমার কোর্স</h2>
                        <a href="{{ route('dashboard.courses') }}" class="text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">সব দেখুন</a>
                    </div>

                    @if ($myCourses->isEmpty())
                        <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">এখনো কোনো কোর্সে এনরোল করা হয়নি। পেমেন্ট যাচাই হওয়ার পর কোর্স এখানে দেখা যাবে।</p>
                        <a href="{{ url('/') }}#courses" class="btn-flash mt-5 inline-flex items-center gap-2 px-6 py-3 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                            কোর্সসমূহ দেখুন
                        </a>
                    @else
                        <div class="mt-5 grid sm:grid-cols-2 gap-5">
                            @foreach ($myCourses->take(4) as $course)
                                <div class="flex items-center gap-3 rounded-xl bg-slate-50 dark:bg-white/[0.03] p-3">
                                    <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="h-14 w-16 rounded-lg object-cover shrink-0">
                                    @php $firstLesson = $course->curriculumModules->first()?->lessons->first(); @endphp
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-slate-800 dark:text-slate-100 truncate">{{ $course->title }}</p>
                                        <a href="{{ $firstLesson ? route('lessons.show', [$course, $firstLesson]) : route('courses.show', $course) }}" class="text-xs font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800">কোর্সে যান →</a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                {{-- ============ RECENT ORDERS PREVIEW ============ --}}
                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6 sm:p-7">
                    <div class="flex items-center justify-between">
                        <h2 class="font-semibold text-lg text-slate-900 dark:text-white">সাম্প্রতিক অর্ডার</h2>
                        <a href="{{ route('dashboard.orders') }}" class="text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">সব দেখুন</a>
                    </div>

                    @if ($orders->isEmpty())
                        <p class="mt-4 text-sm text-slate-500 dark:text-slate-400">এখনো কোনো অর্ডার নেই।</p>
                    @else
                        <div class="mt-4 divide-y divide-slate-100 dark:divide-slate-700/60">
                            @foreach ($orders->take(3) as $order)
                                <div class="flex items-center justify-between py-3 text-sm">
                                    <div>
                                        <p class="font-medium text-slate-800 dark:text-slate-100">{{ $order->order_number }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400">{{ $order->items->pluck('title')->implode(', ') }}</p>
                                    </div>
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold shrink-0
                                        @if ($order->status === 'paid') bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400
                                        @elseif ($order->status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400
                                        @else bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 @endif">
                                        @if ($order->status === 'paid') পরিশোধিত
                                        @elseif ($order->status === 'cancelled') বাতিল
                                        @else যাচাইয়ের অপেক্ষায় @endif
                                    </span>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
