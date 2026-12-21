@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-emerald-200/40 dark:bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-violet-200/50 dark:bg-violet-600/20 blur-3xl"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-3xl px-4 pt-16 pb-20 lg:pt-20 lg:pb-24 text-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    ✉️ আমাদের সাথে যোগাযোগ
                </span>
                <h1 class="mt-6 text-4xl sm:text-5xl font-bold leading-tight text-slate-900 dark:text-white">
                    কোনো প্রশ্ন আছে? <span class="text-gradient-brand">আমরা শুনতে চাই</span>
                </h1>
                <p class="mt-5 text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    কোর্স, ভর্তি প্রক্রিয়া বা পেমেন্ট নিয়ে যেকোনো প্রশ্নে নির্দ্বিধায় যোগাযোগ করুন। আমরা যত দ্রুত সম্ভব উত্তর দেওয়ার চেষ্টা করি।
                </p>
            </div>
        </div>

        {{-- info strip --}}
        <div class="relative z-10 -mt-8 lg:-mt-10 px-4">
            <div class="reveal mx-auto max-w-5xl bg-white dark:bg-slate-800 rounded-3xl shadow-glow ring-1 ring-slate-100 dark:ring-slate-700/60 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-slate-100 dark:divide-slate-700/60">
                @foreach ([
                    ['icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z', 'label' => 'ইমেইল', 'value' => $siteSettings->contact_email],
                    ['icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z', 'label' => 'ফোন', 'value' => $siteSettings->contact_phone],
                    ['icon' => 'M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'ঠিকানা', 'value' => $siteSettings->contact_address],
                ] as $info)
                    @if ($info['value'])
                        <div class="flex items-center gap-4 p-6">
                            <div class="h-11 w-11 rounded-xl bg-violet-50 dark:bg-violet-500/15 flex items-center justify-center text-violet-700 dark:text-violet-400 shrink-0">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $info['icon'] }}"/></svg>
                            </div>
                            <div>
                                <p class="text-xs text-slate-500 dark:text-slate-400">{{ $info['label'] }}</p>
                                <p class="font-semibold text-slate-900 dark:text-white text-sm mt-0.5">{{ $info['value'] }}</p>
                            </div>
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ FORM + INFO ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-6xl px-4 grid lg:grid-cols-5 gap-8">
            <form method="POST" action="{{ route('contact.store') }}" class="reveal lg:col-span-3 rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-7 sm:p-9">
                @csrf
                <h2 class="text-2xl font-bold text-slate-900 dark:text-white">বার্তা পাঠান</h2>
                <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">ফর্মটি পূরণ করুন, আমরা যত দ্রুত সম্ভব যোগাযোগ করব।</p>

                @if (session('status'))
                    <div class="mt-5 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 px-4 py-3 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="mt-7 grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নাম</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="আপনার নাম" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">ইমেইল</label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        @error('email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-5">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">বিষয়</label>
                    <input type="text" name="subject" value="{{ old('subject') }}" placeholder="কোন বিষয়ে যোগাযোগ করছেন" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>

                <div class="mt-5">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">বার্তা</label>
                    <textarea name="message" rows="5" placeholder="আপনার প্রশ্ন বা মন্তব্য লিখুন..." class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('message') }}</textarea>
                    @error('message') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-flash mt-7 inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition cursor-pointer">
                    বার্তা পাঠান
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </button>
            </form>

            <div class="lg:col-span-2 space-y-6">
                <div class="reveal rounded-3xl bg-slate-900 text-white p-7 sm:p-8" style="transition-delay:.08s">
                    <h3 class="font-semibold text-lg">🔗 যুক্ত থাকুন যেভাবে ইচ্ছে</h3>
                    <div class="mt-5 space-y-3">
                        @foreach ([
                            ['name' => 'ফেসবুক', 'url' => $siteSettings->facebook_url],
                            ['name' => 'ইউটিউব', 'url' => $siteSettings->youtube_url],
                            ['name' => 'ইনস্টাগ্রাম', 'url' => $siteSettings->instagram_url],
                        ] as $social)
                            @if ($social['url'])
                                <a href="{{ $social['url'] }}" target="_blank" rel="noopener" class="flex items-center justify-between rounded-xl bg-white/5 hover:bg-white/10 transition px-4 py-3">
                                    <span class="text-sm font-medium">{{ $social['name'] }}</span>
                                    <span class="text-xs text-slate-400">দেখুন →</span>
                                </a>
                            @endif
                        @endforeach
                    </div>
                </div>

                <div class="reveal rounded-3xl bg-emerald-50/60 dark:bg-emerald-500/[0.06] ring-1 ring-emerald-100 dark:ring-emerald-500/20 p-7" style="transition-delay:.16s">
                    <h3 class="font-semibold text-emerald-700 dark:text-emerald-400 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        যা নিয়ে মেসেজ করতে পারেন
                    </h3>
                    <ul class="mt-4 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                        <li>কোর্স সংক্রান্ত প্রশ্ন</li>
                        <li>পেমেন্ট বা ভর্তি সংক্রান্ত সমস্যা</li>
                        <li>পরামর্শ বা মতামত</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
