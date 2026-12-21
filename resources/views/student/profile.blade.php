@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-14 pb-16 lg:pt-16 lg:pb-20">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    👤 প্রোফাইল
                </span>
                <h1 class="mt-5 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                    প্রোফাইল <span class="text-gradient-brand">সেটিংস</span>
                </h1>
            </div>
        </div>
    </section>

    <section class="py-10 lg:py-14">
        <div class="mx-auto max-w-7xl px-4 grid lg:grid-cols-4 gap-8">
            <aside class="lg:col-span-1">
                @include('partials.student-sidebar')
            </aside>

            <div class="lg:col-span-3 space-y-6">
                @if (session('status'))
                    <div class="reveal rounded-xl bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 ring-1 ring-emerald-200 dark:ring-emerald-500/30 px-5 py-3 text-sm font-medium">
                        {{ session('status') }}
                    </div>
                @endif

                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6 sm:p-7">
                    <h2 class="font-semibold text-lg text-slate-900 dark:text-white">ব্যক্তিগত তথ্য</h2>
                    <form method="POST" action="{{ route('dashboard.profile.update') }}" class="mt-5 grid sm:grid-cols-2 gap-5">
                        @csrf
                        @method('PUT')
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নাম</label>
                            <input type="text" name="name" value="{{ old('name', $user->name) }}" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                            @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">মোবাইল নম্বর</label>
                            <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="০১XXX-XXXXXX" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">ইমেইল</label>
                            <input type="email" value="{{ $user->email }}" disabled class="w-full rounded-xl bg-slate-100 dark:bg-white/[0.03] ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-500 dark:text-slate-500 cursor-not-allowed">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="px-6 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 dark:shadow-violet-900/40 hover:opacity-95 transition cursor-pointer">
                                তথ্য আপডেট করুন
                            </button>
                        </div>
                    </form>
                </div>

                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6 sm:p-7">
                    <h2 class="font-semibold text-lg text-slate-900 dark:text-white">পাসওয়ার্ড পরিবর্তন</h2>
                    <form method="POST" action="{{ route('dashboard.password.update') }}" class="mt-5 grid sm:grid-cols-2 gap-5">
                        @csrf
                        @method('PUT')
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">বর্তমান পাসওয়ার্ড</label>
                            <input type="password" name="current_password" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                            @error('current_password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নতুন পাসওয়ার্ড</label>
                            <input type="password" name="password" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                            @error('password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-2">নিশ্চিত করুন</label>
                            <input type="password" name="password_confirmation" class="w-full rounded-xl bg-slate-50 dark:bg-white/5 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm text-slate-800 dark:text-white focus:outline-none focus:ring-2 focus:ring-violet-400">
                        </div>
                        <div class="sm:col-span-2">
                            <button type="submit" class="px-6 py-3 rounded-xl text-sm font-semibold text-slate-700 dark:text-slate-200 ring-1 ring-slate-200 dark:ring-slate-700 hover:bg-slate-50 dark:hover:bg-white/5 transition cursor-pointer">
                                পাসওয়ার্ড পরিবর্তন করুন
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
