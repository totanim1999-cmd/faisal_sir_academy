<div
    x-data="{
        mobileOpen: false,
        dark: document.documentElement.classList.contains('dark'),
        toggleTheme() {
            this.dark = !this.dark;
            document.documentElement.classList.toggle('dark', this.dark);
            localStorage.setItem('theme', this.dark ? 'dark' : 'light');
        }
    }"
    x-effect="document.body.classList.toggle('overflow-hidden', mobileOpen)"
>
    {{-- Header (transparent, blends with hero background) --}}
    <header class="relative z-20">
        <div class="mx-auto max-w-7xl px-4">
            <div class="flex items-center justify-between h-20">
                <a href="{{ url('/') }}" class="flex items-center shrink-0">
                    <img src="{{ $siteSettings->logo_url }}" alt="{{ $siteSettings->site_name }}" class="h-12 w-auto">
                </a>

                <nav class="hidden lg:flex items-center gap-8 text-[15px] font-medium text-slate-700 dark:text-slate-300">
                    <a href="{{ url('/') }}" class="{{ request()->is('/') ? 'text-violet-700 dark:text-violet-400 font-semibold' : 'hover:text-violet-700 dark:hover:text-violet-400 transition' }}">হোম</a>

                    <div class="relative" x-data="{ coursesOpen: false }" @mouseenter="coursesOpen = true" @mouseleave="coursesOpen = false" @click.outside="coursesOpen = false">
                        <button @click="coursesOpen = true" class="flex items-center gap-1 hover:text-violet-700 dark:hover:text-violet-400 transition cursor-pointer">
                            কোর্সসমূহ
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 transition-transform" :class="coursesOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                        </button>
                        <div
                            x-show="coursesOpen"
                            x-transition
                            x-cloak
                            class="absolute top-full left-0 pt-3 w-56 z-30"
                        >
                            <div class="rounded-2xl bg-white dark:bg-slate-800 shadow-xl ring-1 ring-slate-100 dark:ring-slate-700/60 py-2 text-sm">
                                <a href="{{ route('courses.index') }}" @click="coursesOpen = false" class="block px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-violet-700 dark:hover:text-violet-400 transition">সকল কোর্স</a>
                                @foreach ($navCategories ?? [] as $cat)
                                    <a href="{{ route('courses.index', ['category' => $cat->slug]) }}" @click="coursesOpen = false" class="block px-4 py-2 hover:bg-slate-50 dark:hover:bg-slate-700/50 hover:text-violet-700 dark:hover:text-violet-400 transition">{{ $cat->name }}</a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <a href="{{ url('/mentor') }}" class="{{ request()->is('mentor') ? 'text-violet-700 dark:text-violet-400 font-semibold' : 'hover:text-violet-700 dark:hover:text-violet-400 transition' }}">মেন্টর</a>
                    <a href="{{ url('/teachers') }}" class="{{ request()->is('teachers') ? 'text-violet-700 dark:text-violet-400 font-semibold' : 'hover:text-violet-700 dark:hover:text-violet-400 transition' }}">শিক্ষক প্যানেল</a>
                    <a href="{{ url('/blog') }}" class="{{ request()->is('blog') ? 'text-violet-700 dark:text-violet-400 font-semibold' : 'hover:text-violet-700 dark:hover:text-violet-400 transition' }}">ব্লগ</a>
                    <a href="{{ url('/contact') }}" class="{{ request()->is('contact') ? 'text-violet-700 dark:text-violet-400 font-semibold' : 'hover:text-violet-700 dark:hover:text-violet-400 transition' }}">যোগাযোগ</a>
                </nav>

                <div class="hidden lg:flex items-center gap-3">
                    <button
                        @click="toggleTheme"
                        class="p-2.5 rounded-full border border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-white/5 backdrop-blur-sm text-slate-700 dark:text-slate-200 hover:border-violet-300 dark:hover:border-violet-500 transition cursor-pointer"
                        aria-label="থিম পরিবর্তন করুন"
                    >
                        <svg x-show="!dark" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364 6.364l-1.06-1.06M6.696 6.696l-1.06-1.06m12.728 0l-1.06 1.06M6.696 17.304l-1.06 1.06M16.5 12a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                        <svg x-show="dark" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.7-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/></svg>
                    </button>

                    <a href="{{ url('/cart') }}" class="relative p-2.5 rounded-full border border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-white/5 backdrop-blur-sm text-slate-700 dark:text-slate-200 hover:border-violet-300 dark:hover:border-violet-500 transition" aria-label="কার্ট">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.981-4.665 2.57-7.108a1.125 1.125 0 00-1.11-1.358H5.25M7.5 14.25L5.106 5.272M6 18.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/></svg>
                        @if (($cartCount ?? 0) > 0)
                            <span class="absolute -top-1 -right-1 h-4 w-4 rounded-full bg-gradient-brand text-white text-[10px] font-bold flex items-center justify-center">{{ bn_number($cartCount) }}</span>
                        @endif
                    </a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="px-5 py-2.5 rounded-full text-sm font-semibold text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:border-violet-300 dark:hover:border-violet-500 hover:text-violet-700 dark:hover:text-violet-400 bg-white/60 dark:bg-white/5 backdrop-blur-sm transition">
                            আমার ড্যাশবোর্ড
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-flash px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 dark:shadow-violet-900/50 hover:shadow-pink-200 dark:hover:shadow-pink-900/40 hover:opacity-95 transition cursor-pointer">
                                লগআউট
                            </button>
                        </form>
                    @else
                        <a href="{{ url('/login') }}" class="px-5 py-2.5 rounded-full text-sm font-semibold text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 hover:border-violet-300 dark:hover:border-violet-500 hover:text-violet-700 dark:hover:text-violet-400 bg-white/60 dark:bg-white/5 backdrop-blur-sm transition">
                            লগইন
                        </a>
                        <a href="{{ url('/register') }}" class="btn-flash px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 dark:shadow-violet-900/50 hover:shadow-pink-200 dark:hover:shadow-pink-900/40 hover:opacity-95 transition">
                            ভর্তি হোন
                        </a>
                    @endauth
                </div>

                <div class="flex items-center gap-2 lg:hidden">
                    <button
                        @click="toggleTheme"
                        class="p-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-white/5 backdrop-blur-sm text-slate-700 dark:text-slate-200 cursor-pointer"
                        aria-label="থিম পরিবর্তন করুন"
                    >
                        <svg x-show="!dark" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1.5m0 15V21m9-9h-1.5M4.5 12H3m15.364 6.364l-1.06-1.06M6.696 6.696l-1.06-1.06m12.728 0l-1.06 1.06M6.696 17.304l-1.06 1.06M16.5 12a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0z"/></svg>
                        <svg x-show="dark" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="currentColor" viewBox="0 0 24 24"><path fill-rule="evenodd" d="M9.528 1.718a.75.75 0 01.162.819A8.97 8.97 0 009 6a9 9 0 009 9 8.97 8.97 0 003.463-.69.75.75 0 01.981.98 10.503 10.503 0 01-9.694 6.46c-5.799 0-10.5-4.7-10.5-10.5 0-4.368 2.667-8.112 6.46-9.694a.75.75 0 01.818.162z" clip-rule="evenodd"/></svg>
                    </button>
                    <button @click="mobileOpen = true" class="p-2 rounded-lg border border-slate-200 dark:border-slate-700 bg-white/60 dark:bg-white/5 backdrop-blur-sm text-slate-700 dark:text-slate-200 cursor-pointer" aria-label="মেনু">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </header>

    {{-- Mobile off-canvas menu --}}
    <div x-show="mobileOpen" x-transition.opacity @click="mobileOpen = false" class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden" x-cloak></div>

    <div
        x-show="mobileOpen"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="fixed inset-y-0 right-0 z-50 w-[80%] max-w-xs bg-white dark:bg-slate-900 shadow-2xl lg:hidden flex flex-col"
        x-cloak
    >
        <div class="flex items-center justify-between h-20 px-5 border-b border-slate-100 dark:border-slate-800 shrink-0">
            <img src="{{ $siteSettings->logo_url }}" alt="{{ $siteSettings->site_name }}" class="h-10 w-auto">
            <button @click="mobileOpen = false" class="p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 transition cursor-pointer" aria-label="বন্ধ করুন">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-5 py-4 flex flex-col text-slate-700 dark:text-slate-300 font-medium">
            <a @click="mobileOpen = false" href="{{ url('/') }}" class="py-3.5 border-b border-slate-50 dark:border-slate-800 {{ request()->is('/') ? 'text-violet-700 dark:text-violet-400 font-semibold' : '' }}">হোম</a>

            <div class="border-b border-slate-50 dark:border-slate-800" x-data="{ mobileCoursesOpen: false }">
                <button @click="mobileCoursesOpen = !mobileCoursesOpen" class="w-full flex items-center justify-between py-3.5 cursor-pointer">
                    কোর্সসমূহ
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition-transform" :class="mobileCoursesOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/></svg>
                </button>
                <div x-show="mobileCoursesOpen" x-transition x-cloak class="pb-3 flex flex-col text-sm text-slate-500 dark:text-slate-400">
                    <a @click="mobileOpen = false" href="{{ route('courses.index') }}" class="py-2">সকল কোর্স</a>
                    @foreach ($navCategories ?? [] as $cat)
                        <a @click="mobileOpen = false" href="{{ route('courses.index', ['category' => $cat->slug]) }}" class="py-2">{{ $cat->name }}</a>
                    @endforeach
                </div>
            </div>

            <a @click="mobileOpen = false" href="{{ url('/mentor') }}" class="py-3.5 border-b border-slate-50 dark:border-slate-800 {{ request()->is('mentor') ? 'text-violet-700 dark:text-violet-400 font-semibold' : '' }}">মেন্টর</a>
            <a @click="mobileOpen = false" href="{{ url('/teachers') }}" class="py-3.5 border-b border-slate-50 dark:border-slate-800 {{ request()->is('teachers') ? 'text-violet-700 dark:text-violet-400 font-semibold' : '' }}">শিক্ষক প্যানেল</a>
            <a @click="mobileOpen = false" href="{{ url('/blog') }}" class="py-3.5 border-b border-slate-50 dark:border-slate-800 {{ request()->is('blog') ? 'text-violet-700 dark:text-violet-400 font-semibold' : '' }}">ব্লগ</a>
            <a @click="mobileOpen = false" href="{{ url('/contact') }}" class="py-3.5 border-b border-slate-50 dark:border-slate-800 {{ request()->is('contact') ? 'text-violet-700 dark:text-violet-400 font-semibold' : '' }}">যোগাযোগ</a>
            <a @click="mobileOpen = false" href="{{ url('/cart') }}" class="py-3.5">কার্ট @if (($cartCount ?? 0) > 0) ({{ bn_number($cartCount) }}) @endif</a>
        </nav>

        <div class="p-5 border-t border-slate-100 dark:border-slate-800 flex flex-col gap-3 shrink-0">
            @auth
                <a @click="mobileOpen = false" href="{{ route('dashboard') }}" class="text-center px-5 py-2.5 rounded-full text-sm font-semibold text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700">আমার ড্যাশবোর্ড</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-flash w-full text-center px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-brand cursor-pointer">লগআউট</button>
                </form>
            @else
                <a @click="mobileOpen = false" href="{{ url('/login') }}" class="text-center px-5 py-2.5 rounded-full text-sm font-semibold text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700">লগইন</a>
                <a @click="mobileOpen = false" href="{{ url('/register') }}" class="btn-flash text-center px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-brand">ভর্তি হোন</a>
            @endauth
        </div>
    </div>
</div>
