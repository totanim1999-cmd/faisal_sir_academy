@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-3xl px-4 pt-14 pb-14 text-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    🛒 আপনার কার্ট
                </span>
                <h1 class="mt-5 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                    কার্ট <span class="text-gradient-brand">রিভিউ করুন</span>
                </h1>
            </div>
        </div>
    </section>

    <section class="py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4">
            @if ($items->isEmpty())
                <div class="reveal text-center py-16">
                    <p class="text-lg text-slate-600 dark:text-slate-400">আপনার কার্ট খালি।</p>
                    <a href="{{ url('/') }}#courses" class="btn-flash mt-6 inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                        কোর্সসমূহ দেখুন
                    </a>
                </div>
            @else
                <div class="grid lg:grid-cols-3 gap-8">
                    <div class="lg:col-span-2 space-y-5">
                        @foreach ($items as $item)
                            <div class="reveal flex flex-col sm:flex-row items-center gap-5 rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-5">
                                <div class="h-24 w-full sm:w-32 rounded-xl overflow-hidden shrink-0">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                                </div>
                                <div class="flex-1 text-center sm:text-left">
                                    <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300">{{ $item->category?->name }}</span>
                                    <h3 class="mt-2 font-semibold text-slate-900 dark:text-white">{{ $item->title }}</h3>
                                    <p class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ $item->level }}</p>
                                </div>
                                <div class="flex items-center gap-6">
                                    <div>
                                        <span class="text-lg font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($item->price)) }}</span>
                                        @if ($item->old_price)
                                            <span class="block text-xs text-slate-400 dark:text-slate-500 line-through text-center">৳ {{ bn_number(number_format($item->old_price)) }}</span>
                                        @endif
                                    </div>
                                    <form method="POST" action="{{ route('cart.remove', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="h-9 w-9 rounded-full flex items-center justify-center text-red-500 bg-red-50 dark:bg-red-500/10 hover:bg-red-100 dark:hover:bg-red-500/20 transition cursor-pointer" aria-label="সরিয়ে ফেলুন">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        @endforeach

                        <a href="{{ url('/') }}#courses" class="reveal inline-flex items-center gap-2 text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            আরও কোর্স যোগ করুন
                        </a>
                    </div>

                    <div class="lg:col-span-1">
                        <div class="reveal rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-glow p-7">
                            <h3 class="font-semibold text-lg text-slate-900 dark:text-white">অর্ডার সামারি</h3>

                            <div class="mt-6 space-y-3 text-sm border-t border-slate-100 dark:border-slate-700/60 pt-5">
                                <div class="flex items-center justify-between">
                                    <span class="text-slate-500 dark:text-slate-400">সাবটোটাল</span>
                                    <span class="font-medium text-slate-800 dark:text-slate-200">৳ {{ bn_number(number_format($subtotal)) }}</span>
                                </div>
                                <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-700/60 text-base">
                                    <span class="font-semibold text-slate-900 dark:text-white">সর্বমোট</span>
                                    <span class="font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($subtotal)) }}</span>
                                </div>
                            </div>

                            <a href="{{ route('checkout.show') }}" class="btn-flash mt-7 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                                চেকআউট করুন
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                            </a>
                            @guest
                                <p class="mt-3 text-xs text-center text-slate-500 dark:text-slate-400">চেকআউট করতে হলে <a href="{{ route('login') }}" class="font-semibold text-violet-700 dark:text-violet-400">লগইন</a> অথবা <a href="{{ route('register') }}" class="font-semibold text-violet-700 dark:text-violet-400">অ্যাকাউন্ট তৈরি</a> করতে হবে</p>
                            @else
                                <p class="mt-3 text-xs text-center text-slate-400 dark:text-slate-500">কুপন কোড চেকআউট পেজে প্রয়োগ করতে পারবেন</p>
                            @endguest
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </section>

    @include('partials.footer')
@endsection
