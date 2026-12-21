@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft min-h-screen">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-2xl px-4 pt-14 pb-20">
            <div class="reveal text-center">
                <span class="mx-auto h-16 w-16 rounded-full bg-emerald-100 dark:bg-emerald-500/20 text-emerald-600 dark:text-emerald-400 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <h1 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    ধন্যবাদ, <span class="text-gradient-brand">অর্ডার সম্পন্ন হয়েছে</span>!
                </h1>
                <p class="mt-3 text-slate-600 dark:text-slate-400">
                    আপনার অর্ডার নম্বর: <span class="font-semibold text-slate-900 dark:text-white">{{ $order->order_number }}</span>
                </p>
            </div>

            <div class="reveal mt-10 rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-glow p-7 sm:p-8">
                <div class="flex items-center justify-between">
                    <h3 class="font-semibold text-slate-900 dark:text-white">অর্ডারের স্ট্যাটাস</h3>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if ($order->status === 'paid') bg-emerald-100 text-emerald-700 dark:bg-emerald-500/20 dark:text-emerald-400
                        @elseif ($order->status === 'cancelled') bg-red-100 text-red-700 dark:bg-red-500/20 dark:text-red-400
                        @else bg-amber-100 text-amber-700 dark:bg-amber-500/20 dark:text-amber-400 @endif">
                        @if ($order->status === 'paid') পরিশোধিত
                        @elseif ($order->status === 'cancelled') বাতিল
                        @else যাচাইয়ের অপেক্ষায় @endif
                    </span>
                </div>

                @if ($order->status === 'pending')
                    <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">
                        আপনার পেমেন্ট যাচাই করার পর আমরা অ্যাক্সেস চালু করে দেব। কোনো প্রশ্ন থাকলে <a href="{{ url('/contact') }}" class="text-violet-700 dark:text-violet-400 font-medium">যোগাযোগ</a> করুন।
                    </p>
                @endif

                <div class="mt-6 space-y-3 text-sm border-t border-slate-100 dark:border-slate-700/60 pt-5">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between">
                            <span class="text-slate-700 dark:text-slate-300">{{ $item->title }}</span>
                            <span class="font-medium text-slate-800 dark:text-slate-200">৳ {{ bn_number(number_format($item->price)) }}</span>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 space-y-2 text-sm border-t border-slate-100 dark:border-slate-700/60 pt-4">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500 dark:text-slate-400">সাবটোটাল</span>
                        <span class="text-slate-700 dark:text-slate-300">৳ {{ bn_number(number_format($order->subtotal)) }}</span>
                    </div>
                    @if ($order->discount > 0)
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 dark:text-slate-400">ছাড়</span>
                            <span class="text-emerald-600 dark:text-emerald-400">- ৳ {{ bn_number(number_format($order->discount)) }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between text-base pt-2">
                        <span class="font-semibold text-slate-900 dark:text-white">সর্বমোট</span>
                        <span class="font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($order->total)) }}</span>
                    </div>
                </div>
            </div>

            <div class="reveal mt-8 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">
                    হোমে ফিরে যান
                </a>
            </div>
        </div>

        @include('partials.footer')
    </section>
@endsection
