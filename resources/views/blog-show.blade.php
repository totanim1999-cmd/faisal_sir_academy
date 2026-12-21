@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-3xl px-4 pt-14 pb-16">
            <div class="reveal text-xs sm:text-sm text-slate-500 dark:text-slate-400 flex items-center gap-2">
                <a href="{{ url('/') }}" class="hover:text-violet-700 dark:hover:text-violet-400">হোম</a>
                <span>/</span>
                <a href="{{ route('blog.index') }}" class="hover:text-violet-700 dark:hover:text-violet-400">ব্লগ</a>
            </div>

            <span class="reveal mt-5 inline-block px-3 py-1 rounded-full text-xs font-semibold bg-white dark:bg-slate-800 text-violet-700 dark:text-violet-300 ring-1 ring-violet-100 dark:ring-violet-800/60">{{ $post->tag }}</span>

            <h1 class="reveal mt-4 text-3xl sm:text-4xl font-bold leading-tight text-slate-900 dark:text-white">
                {{ $post->title }}
            </h1>
            <p class="reveal mt-3 text-sm text-slate-500 dark:text-slate-400">{{ $post->author }} · {{ bn_number($post->published_at?->translatedFormat('d F, Y')) }}</p>
        </div>
    </section>

    <section class="py-14 lg:py-16">
        <div class="mx-auto max-w-3xl px-4">
            <div class="reveal rounded-2xl overflow-hidden aspect-video ring-1 ring-slate-100 dark:ring-slate-700/60">
                <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="h-full w-full object-cover">
            </div>

            <div class="reveal mt-10 prose prose-slate dark:prose-invert max-w-none prose-headings:font-bold prose-a:text-violet-700 dark:prose-a:text-violet-400">
                {!! nl2br(e($post->body)) !!}
            </div>

            <div class="reveal mt-12 pt-8 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                <a href="{{ route('blog.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    সকল পোস্ট
                </a>
                <a href="{{ url('/') }}#courses" class="btn-flash inline-flex items-center gap-2 px-6 py-3 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:-translate-y-0.5 transition">
                    কোর্সসমূহ দেখুন
                </a>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
