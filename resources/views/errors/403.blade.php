@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft min-h-screen flex flex-col">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative flex-1 flex items-center justify-center px-4 py-16">
            <div class="reveal max-w-md text-center">
                <span class="mx-auto h-16 w-16 rounded-full bg-amber-50 dark:bg-amber-500/15 text-amber-600 dark:text-amber-400 flex items-center justify-center">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/></svg>
                </span>
                <h1 class="mt-6 text-2xl font-bold text-slate-900 dark:text-white">এই কন্টেন্ট লক করা</h1>
                <p class="mt-3 text-slate-600 dark:text-slate-400">
                    {{ $exception->getMessage() ?: 'এই পেজ দেখার অনুমতি আপনার নেই।' }}
                </p>
                <a href="{{ url('/') }}#courses" class="btn-flash mt-7 inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                    কোর্সসমূহ দেখুন
                </a>
            </div>
        </div>

        @include('partials.footer')
    </section>
@endsection
