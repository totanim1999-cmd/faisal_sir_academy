@if ($siteSettings->announcement_enabled && $siteSettings->announcement_text)
    <div x-data="{ announceOpen: true }">
        <div x-show="announceOpen" x-transition class="banner-flash bg-gradient-brand text-white text-sm">
            <div class="mx-auto max-w-7xl px-9 sm:px-4 py-2 flex items-center justify-center gap-2 relative">
                <svg xmlns="http://www.w3.org/2000/svg" class="animate-pulse h-4 w-4 shrink-0 hidden sm:block" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V6a2 2 0 10-2 2h2zm-8 3h16v3H4v-3zm1 3h14v6a1 1 0 01-1 1H6a1 1 0 01-1-1v-6z"/></svg>
                <p class="text-center font-medium leading-snug text-xs sm:text-sm">
                    {{ $siteSettings->announcement_text }}
                </p>
                <button @click="announceOpen = false" class="absolute right-2 sm:right-4 inline-flex text-white/80 hover:text-white cursor-pointer" aria-label="বন্ধ করুন">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>
@endif
