@extends('layouts.app')

@section('content')
    <section class="relative overflow-hidden bg-gradient-brand-soft min-h-screen flex flex-col">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-emerald-200/40 dark:bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-violet-200/50 dark:bg-violet-600/20 blur-3xl"></div>

        @include('partials.header')

        <div class="relative flex-1 flex items-center justify-center px-4 py-14">
            <div class="reveal w-full max-w-md rounded-3xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-glow p-8 sm:p-10">
                <div class="text-center">
                    <a href="{{ url('/') }}" class="inline-flex items-center justify-center">
                        <img src="{{ $siteSettings->logo_url }}" alt="{{ $siteSettings->site_name }}" class="h-11 w-auto">
                    </a>
                    <h1 class="mt-6 text-2xl font-bold text-slate-900 dark:text-white">অ্যাকাউন্ট তৈরি করুন</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">শেখা শুরু করতে ভর্তি হয়ে যান এখনই</p>
                </div>

                <form method="POST" action="{{ route('register.submit') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">পুরো নাম</label>
                        <input type="text" name="name" value="{{ old('name') }}" placeholder="আপনার নাম" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">মোবাইল নম্বর</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" placeholder="০১XXXXXXXXX" inputmode="numeric" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <p class="mt-1.5 text-xs text-slate-400">এই নম্বরে ওটিপি কোড পাঠানো হবে।</p>
                        @error('phone') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">ইমেইল <span class="text-slate-400 font-normal">(ঐচ্ছিক)</span></label>
                        <input type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        @error('email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">পাসওয়ার্ড</label>
                            <input type="password" name="password" placeholder="••••••••" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                            @error('password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নিশ্চিত করুন</label>
                            <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        </div>
                    </div>

                    <button type="submit" class="btn-flash w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition cursor-pointer">
                        রেজিস্ট্রেশন করুন
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-slate-600 dark:text-slate-400">
                    আগে থেকে অ্যাকাউন্ট আছে?
                    <a href="{{ url('/login') }}" class="font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">লগইন করুন</a>
                </p>
            </div>
        </div>

        @include('partials.footer')
    </section>
@endsection
