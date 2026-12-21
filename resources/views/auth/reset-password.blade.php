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
                    <h1 class="mt-6 text-2xl font-bold text-slate-900 dark:text-white">নতুন পাসওয়ার্ড সেট করুন</h1>
                    <p class="mt-2 text-sm text-slate-500 dark:text-slate-400">
                        <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $maskedPhone }}</span> নম্বরে পাঠানো ৬ ডিজিটের কোডটি লিখুন
                    </p>
                </div>

                @if (session('status'))
                    <div class="mt-6 rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/20 px-4 py-3 text-sm font-medium text-center">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('password.reset.submit') }}" class="mt-8 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2 text-center">ভেরিফিকেশন কোড</label>
                        <input type="text" name="otp_code" value="{{ old('otp_code') }}" maxlength="6" inputmode="numeric" autocomplete="one-time-code" placeholder="------" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-center text-2xl tracking-[0.5em] font-bold text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        @error('otp_code') <p class="mt-1.5 text-xs text-red-500 text-center">{{ $message }}</p> @enderror
                        @error('phone') <p class="mt-1.5 text-xs text-red-500 text-center">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নতুন পাসওয়ার্ড</label>
                        <input type="password" name="password" placeholder="••••••••" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                        @error('password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নতুন পাসওয়ার্ড নিশ্চিত করুন</label>
                        <input type="password" name="password_confirmation" placeholder="••••••••" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-violet-400">
                    </div>

                    <button type="submit" class="btn-flash w-full inline-flex items-center justify-center gap-2 px-6 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition cursor-pointer">
                        পাসওয়ার্ড পরিবর্তন করুন
                    </button>
                </form>

                <div x-data="{ seconds: 60 }" x-init="const t = setInterval(() => { if (seconds > 0) seconds--; else clearInterval(t) }, 1000)" class="mt-6 text-center text-sm">
                    <form method="POST" action="{{ route('password.reset.resend-otp') }}">
                        @csrf
                        <button type="submit" :disabled="seconds > 0" :class="seconds > 0 ? 'text-slate-400 cursor-not-allowed' : 'text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300 cursor-pointer'" class="font-semibold">
                            <span x-show="seconds > 0">আবার পাঠান (<span x-text="seconds"></span>s)</span>
                            <span x-show="seconds === 0">আবার কোড পাঠান</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        @include('partials.footer')
    </section>
@endsection
