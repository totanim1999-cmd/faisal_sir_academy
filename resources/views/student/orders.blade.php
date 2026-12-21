@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-14 pb-16 lg:pt-16 lg:pb-20">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    🧾 অর্ডার হিস্টোরি
                </span>
                <h1 class="mt-5 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                    আপনার <span class="text-gradient-brand">সব অর্ডার</span>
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
                @if ($orders->isEmpty())
                    <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-10 text-center">
                        <p class="text-slate-600 dark:text-slate-400">এখনো কোনো অর্ডার নেই।</p>
                    </div>
                @else
                    <div class="space-y-5">
                        @foreach ($orders as $order)
                            <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <p class="font-semibold text-slate-900 dark:text-white">{{ $order->order_number }}</p>
                                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ bn_number($order->created_at->format('d M, Y')) }} · {{ $order->payment_method_label }}</p>
                                    </div>
                                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                                        @if ($order->status === 'paid') bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400
                                        @elseif ($order->status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400
                                        @else bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 @endif">
                                        @if ($order->status === 'paid') পরিশোধিত
                                        @elseif ($order->status === 'cancelled') বাতিল
                                        @else যাচাইয়ের অপেক্ষায় @endif
                                    </span>
                                </div>

                                <div class="mt-4 pt-4 border-t border-slate-100 dark:border-slate-700/60 space-y-2">
                                    @foreach ($order->items as $item)
                                        <div class="flex items-center justify-between text-sm">
                                            <span class="text-slate-600 dark:text-slate-400">{{ $item->title }}</span>
                                            <span class="font-medium text-slate-800 dark:text-slate-200">৳ {{ bn_number(number_format($item->price)) }}</span>
                                        </div>
                                    @endforeach
                                </div>

                                <div class="mt-3 pt-3 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between text-sm">
                                    <span class="font-semibold text-slate-900 dark:text-white">সর্বমোট</span>
                                    <span class="font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($order->total)) }}</span>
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
