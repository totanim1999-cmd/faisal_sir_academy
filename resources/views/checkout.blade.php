@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-3xl px-4 pt-14 pb-14 text-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    ✅ চেকআউট
                </span>
                <h1 class="mt-5 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                    অর্ডার <span class="text-gradient-brand">সম্পন্ন করুন</span>
                </h1>
            </div>
        </div>
    </section>

    <section class="py-14 lg:py-20">
        <div class="mx-auto max-w-6xl px-4 grid lg:grid-cols-5 gap-8 items-start">
            <form id="checkout-form" method="POST" action="{{ route('checkout.store') }}" class="lg:col-span-3 space-y-6">
                    @csrf
                    <div class="reveal rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-7 sm:p-8">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">বিলিং তথ্য</h2>
                        <div class="mt-6 grid sm:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নাম</label>
                                <input type="text" name="name" value="{{ old('name', auth()->user()->name ?? '') }}" placeholder="আপনার নাম" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                                @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">পিতা/মায়ের নাম</label>
                                <input type="text" name="guardian_name" value="{{ old('guardian_name') }}" placeholder="পিতা অথবা মায়ের নাম" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                                @error('guardian_name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">ফোন নম্বর</label>
                                <input type="tel" name="phone" value="{{ old('phone') }}" placeholder="০১XXX-XXXXXX" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                                @error('phone') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">হোয়াটসঅ্যাপ নম্বর <span class="text-slate-400 font-normal">(যদি থাকে)</span></label>
                                <input type="tel" name="whatsapp_number" value="{{ old('whatsapp_number') }}" placeholder="০১XXX-XXXXXX" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">ইমেইল <span class="text-slate-400 font-normal">(যদি থাকে)</span></label>
                                <input type="email" name="email" value="{{ old('email', auth()->user()->email ?? '') }}" placeholder="you@example.com" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                                @error('email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">ঠিকানা (বিভাগ, জেলা, পোস্ট অফিস)</label>
                                <input type="text" name="address" value="{{ old('address') }}" placeholder="যেমন: ঢাকা বিভাগ, গাজীপুর, টঙ্গী" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                                @error('address') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">প্রতিষ্ঠানের নাম</label>
                                <input type="text" name="institution_name" value="{{ old('institution_name') }}" placeholder="স্কুল/কলেজ/মাদ্রাসার নাম" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                                @error('institution_name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="reveal rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-7 sm:p-8" x-data="{ method: '{{ old('payment_method', array_key_first($paymentMethods) ?? '') }}' }">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white">পেমেন্ট পদ্ধতি</h2>

                        @if (empty($paymentMethods))
                            <p class="mt-4 text-sm text-red-500">এই মুহূর্তে কোনো পেমেন্ট পদ্ধতি চালু নেই। অনুগ্রহ করে সরাসরি যোগাযোগ করুন।</p>
                        @else
                            <div class="mt-6 grid sm:grid-cols-2 gap-4">
                                @foreach ($paymentMethods as $key => $method)
                                    <label
                                        class="flex items-center gap-3 rounded-xl px-4 py-3.5 ring-1 cursor-pointer transition"
                                        :class="method === '{{ $key }}' ? 'ring-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'ring-slate-200 dark:ring-slate-700 hover:ring-violet-200'"
                                    >
                                        <input type="radio" name="payment_method" value="{{ $key }}" x-model="method" class="text-violet-600 focus:ring-violet-400">
                                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">{{ $method['label'] }}</span>
                                    </label>
                                @endforeach
                            </div>
                            @error('payment_method') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror

                            @foreach ($paymentMethods as $key => $method)
                                @if ($method['manual'])
                                    <div x-show="method === '{{ $key }}'" x-cloak class="mt-5 rounded-xl bg-slate-50 dark:bg-white/[0.03] p-5">
                                        <p class="text-sm text-slate-700 dark:text-slate-300">
                                            <strong>{{ $method['number'] }}</strong> নম্বরে (পার্সোনাল) Send Money করুন, তারপর নিচে আপনার সেন্ডার নম্বর ও ট্রানজেকশন আইডি দিন।
                                        </p>
                                        <div class="mt-4 grid sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5">আপনার সেন্ডার নম্বর</label>
                                                <input type="text" name="sender_number" value="{{ old('sender_number') }}" placeholder="০১XXX-XXXXXX" class="w-full rounded-lg bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 px-3.5 py-2.5 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                                            </div>
                                            <div>
                                                <label class="block text-xs font-medium text-slate-600 dark:text-slate-400 mb-1.5">ট্রানজেকশন আইডি</label>
                                                <input type="text" name="transaction_id" value="{{ old('transaction_id') }}" placeholder="TrxID" class="w-full rounded-lg bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 px-3.5 py-2.5 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                                            </div>
                                        </div>
                                        @error('sender_number') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                                        @error('transaction_id') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                                    </div>
                                @endif
                            @endforeach
                        @endif
                    </div>
            </form>

            {{-- ============ STICKY ORDER SUMMARY ============ --}}
            <div class="lg:col-span-2 lg:sticky lg:top-6 space-y-4">
                <div class="reveal rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-glow p-7">
                    <h3 class="font-semibold text-lg text-slate-900 dark:text-white">অর্ডার সামারি</h3>

                    <div class="mt-5 space-y-4">
                        @foreach ($items as $item)
                            <div class="flex items-center gap-3">
                                <div class="h-14 w-16 rounded-lg overflow-hidden shrink-0">
                                    <img src="{{ $item->image_url }}" alt="{{ $item->title }}" class="h-full w-full object-cover">
                                </div>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-slate-800 dark:text-slate-100 leading-snug">{{ $item->title }}</p>
                                </div>
                                <span class="text-sm font-semibold text-slate-900 dark:text-white shrink-0">৳ {{ bn_number(number_format($item->price)) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <form method="POST" action="{{ route('checkout.coupon') }}" class="mt-5 pt-5 border-t border-slate-100 dark:border-slate-700/60 flex items-center gap-2">
                        @csrf
                        <input type="text" name="code" value="{{ $coupon->code ?? '' }}" placeholder="কুপন কোড" class="flex-1 rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-2.5 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <button type="submit" class="shrink-0 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-slate-900 dark:bg-violet-600 hover:bg-violet-700 transition cursor-pointer">প্রয়োগ</button>
                    </form>
                    @error('code') <p class="mt-2 text-xs text-red-500">{{ $message }}</p> @enderror

                    <div class="mt-5 space-y-3 text-sm border-t border-slate-100 dark:border-slate-700/60 pt-5">
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500 dark:text-slate-400">সাবটোটাল</span>
                            <span class="font-medium text-slate-800 dark:text-slate-200">৳ {{ bn_number(number_format($subtotal)) }}</span>
                        </div>
                        @if ($discount > 0)
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500 dark:text-slate-400">ছাড় ({{ $coupon->code }})</span>
                                <span class="font-medium text-emerald-600 dark:text-emerald-400">- ৳ {{ bn_number(number_format($discount)) }}</span>
                            </div>
                        @endif
                        <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-700/60 text-base">
                            <span class="font-semibold text-slate-900 dark:text-white">সর্বমোট</span>
                            <span class="font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($total)) }}</span>
                        </div>
                    </div>

                    <button type="submit" form="checkout-form" class="btn-flash mt-6 w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition cursor-pointer">
                        অর্ডার সম্পন্ন করুন
                    </button>
                    <p class="mt-3 text-xs text-center text-slate-400 dark:text-slate-500">অর্ডার করার মাধ্যমে আপনি আমাদের শর্তাবলীতে সম্মত হচ্ছেন।</p>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
