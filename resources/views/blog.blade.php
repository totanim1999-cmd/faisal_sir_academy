@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-emerald-200/40 dark:bg-emerald-500/10 blur-3xl"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-3xl px-4 pt-16 pb-20 lg:pt-20 lg:pb-24 text-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    📝 ব্লগ
                </span>
                <h1 class="mt-6 text-4xl sm:text-5xl font-bold leading-tight text-slate-900 dark:text-white">
                    পড়াশোনা ও <span class="text-gradient-brand">প্রস্তুতির টিপস</span>
                </h1>
                <p class="mt-5 text-lg text-slate-600 dark:text-slate-400 leading-relaxed">
                    পরীক্ষার প্রস্তুতি, পড়াশোনার কৌশল আর শিক্ষার্থী জীবনের নানা বিষয় নিয়ে লেখা — নিয়মিত পড়ুন, নিজের প্রস্তুতি আরও শক্তিশালী করুন।
                </p>
            </div>
        </div>
    </section>

    {{-- ============ POST GRID ============ --}}
    <section class="py-16 lg:py-24">
        <div class="mx-auto max-w-7xl px-4">
            @forelse ($posts as $post)
            @if ($loop->first)
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
            @endif
                <article class="reveal group rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm hover:shadow-xl hover:shadow-violet-100 dark:hover:shadow-black/40 overflow-hidden transition hover:-translate-y-1 flex flex-col" style="transition-delay:{{ ($loop->index % 3) * 0.08 }}s">
                    <div class="relative h-44 overflow-hidden shrink-0">
                        <img src="{{ $post->image_url }}" alt="{{ $post->title }}" class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur text-slate-700 text-xs font-semibold px-3 py-1 rounded-full">{{ $post->tag }}</span>
                    </div>
                    <div class="p-6 flex-1 flex flex-col">
                        <h2 class="text-lg font-bold text-slate-900 dark:text-white leading-snug min-h-[3.5rem]">
                            <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                        </h2>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">{{ $post->author }} · {{ bn_number($post->published_at?->translatedFormat('d F, Y')) }}</p>
                        <p class="mt-3 text-sm text-slate-600 dark:text-slate-400 leading-relaxed flex-1">{{ $post->excerpt }}</p>
                        <a href="{{ route('blog.show', $post) }}" class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-violet-700 dark:text-violet-400 hover:text-violet-800 dark:hover:text-violet-300">
                            আরও পড়ুন
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </article>
            @if ($loop->last)
                </div>
            @endif
            @empty
                <p class="text-center text-slate-500 dark:text-slate-400">এখনো কোনো পোস্ট প্রকাশিত হয়নি।</p>
            @endforelse

            @if ($posts->hasPages())
                <div class="reveal pt-10">
                    {{ $posts->links() }}
                </div>
            @endif
        </div>
    </section>

    @include('partials.footer')
@endsection
