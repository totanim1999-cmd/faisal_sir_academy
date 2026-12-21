@if ($paginator->hasPages())
    <nav role="navigation" aria-label="{{ __('Pagination Navigation') }}" class="flex flex-col sm:flex-row items-center justify-between gap-4">
        <p class="text-xs text-slate-500 dark:text-slate-400 order-2 sm:order-1">
            @if ($paginator->total())
                মোট {{ bn_number($paginator->total()) }}টির মধ্যে {{ bn_number($paginator->firstItem()) }}–{{ bn_number($paginator->lastItem()) }}টি দেখাচ্ছে
            @else
                {{ bn_number($paginator->count()) }}টি ফলাফল
            @endif
        </p>

        <div class="flex items-center gap-1.5 order-1 sm:order-2">
            {{-- Previous --}}
            @if ($paginator->onFirstPage())
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-full text-slate-300 dark:text-slate-600 cursor-not-allowed" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="পূর্ববর্তী" class="inline-flex items-center justify-center h-9 w-9 rounded-full text-slate-500 dark:text-slate-400 ring-1 ring-slate-200 dark:ring-slate-700 hover:text-violet-700 dark:hover:text-violet-400 hover:ring-violet-300 dark:hover:ring-violet-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </a>
            @endif

            {{-- Page numbers --}}
            <div class="hidden sm:flex items-center gap-1.5">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="inline-flex items-center justify-center h-9 w-9 text-sm text-slate-400 dark:text-slate-500">…</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="inline-flex items-center justify-center h-9 w-9 rounded-full text-sm font-semibold text-white bg-gradient-brand shadow-md shadow-violet-200 dark:shadow-violet-900/40">
                                    {{ bn_number($page) }}
                                </span>
                            @else
                                <a href="{{ $url }}" class="inline-flex items-center justify-center h-9 w-9 rounded-full text-sm font-medium text-slate-600 dark:text-slate-300 ring-1 ring-slate-200 dark:ring-slate-700 hover:text-violet-700 dark:hover:text-violet-400 hover:ring-violet-300 dark:hover:ring-violet-500 transition" aria-label="{{ bn_number($page) }} নম্বর পাতায় যান">
                                    {{ bn_number($page) }}
                                </a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            {{-- Mobile compact indicator --}}
            <span class="sm:hidden inline-flex items-center px-3 h-9 rounded-full text-sm font-medium text-slate-600 dark:text-slate-300 ring-1 ring-slate-200 dark:ring-slate-700">
                {{ bn_number($paginator->currentPage()) }} / {{ bn_number($paginator->lastPage()) }}
            </span>

            {{-- Next --}}
            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="পরবর্তী" class="inline-flex items-center justify-center h-9 w-9 rounded-full text-slate-500 dark:text-slate-400 ring-1 ring-slate-200 dark:ring-slate-700 hover:text-violet-700 dark:hover:text-violet-400 hover:ring-violet-300 dark:hover:ring-violet-500 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </a>
            @else
                <span class="inline-flex items-center justify-center h-9 w-9 rounded-full text-slate-300 dark:text-slate-600 cursor-not-allowed" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </span>
            @endif
        </div>
    </nav>
@endif
