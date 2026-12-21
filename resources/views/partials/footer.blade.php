<footer id="contact" class="bg-slate-900 text-slate-300">
    <div class="border-b border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-12 flex flex-col lg:flex-row items-center justify-between gap-6">
            <div class="text-center lg:text-right ltr:lg:text-left">
                <h3 class="text-xl font-bold text-white">নিউজলেটার সাবস্ক্রাইব করুন</h3>
                <p class="mt-1.5 text-sm text-slate-400">নতুন কোর্স ও অফারের খবর সবার আগে পেতে যুক্ত থাকুন।</p>
            </div>
            <form class="w-full lg:w-auto flex items-center gap-2 bg-white/5 ring-1 ring-white/10 rounded-full p-1.5 max-w-md">
                <input type="email" placeholder="আপনার ইমেইল লিখুন" class="flex-1 bg-transparent px-4 py-2 text-sm text-white placeholder:text-slate-500 focus:outline-none">
                <button type="submit" class="btn-flash shrink-0 px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-brand hover:opacity-95 transition cursor-pointer">
                    সাবস্ক্রাইব
                </button>
            </form>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-4 py-16 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
        <div class="lg:col-span-1">
            <img src="{{ $siteSettings->logo_url }}" alt="{{ $siteSettings->site_name }}" class="h-12 w-auto mb-4 brightness-110">
            <p class="text-sm leading-relaxed text-slate-400">
                {{ $siteSettings->footer_description }}
            </p>
            <div class="flex items-center gap-3 mt-5">
                @foreach ([
                    ['name' => 'facebook', 'url' => $siteSettings->facebook_url, 'path' => 'M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.987C18.343 21.128 22 16.991 22 12z'],
                    ['name' => 'youtube', 'url' => $siteSettings->youtube_url, 'path' => 'M23.498 6.186a2.999 2.999 0 0 0-2.112-2.124C19.505 3.5 12 3.5 12 3.5s-7.505 0-9.386.562A2.999 2.999 0 0 0 .502 6.186 31.34 31.34 0 0 0 0 12a31.34 31.34 0 0 0 .502 5.814 2.999 2.999 0 0 0 2.112 2.124C4.495 20.5 12 20.5 12 20.5s7.505 0 9.386-.562a2.999 2.999 0 0 0 2.112-2.124A31.34 31.34 0 0 0 24 12a31.34 31.34 0 0 0-.502-5.814ZM9.75 15.568V8.432L15.818 12 9.75 15.568Z'],
                    ['name' => 'instagram', 'url' => $siteSettings->instagram_url, 'path' => 'M12 2.163c3.204 0 3.584.012 4.85.07 1.17.055 1.805.249 2.227.415.56.217.96.477 1.38.896.42.42.68.82.896 1.38.166.422.36 1.057.415 2.227.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.055 1.17-.249 1.805-.415 2.227-.217.56-.477.96-.896 1.38-.42.42-.82.68-1.38.896-.422.166-1.057.36-2.227.415-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.055-1.805-.249-2.227-.415-.56-.217-.96-.477-1.38-.896-.42-.42-.68-.82-.896-1.38-.166-.422-.36-1.057-.415-2.227-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.055-1.17.249-1.805.415-2.227.217-.56.477-.96.896-1.38.42-.42.82-.68 1.38-.896.422-.166 1.057-.36 2.227-.415 1.266-.058 1.646-.07 4.85-.07M12 0C8.741 0 8.332.014 7.052.072 5.775.13 4.905.333 4.14.63c-.788.306-1.459.716-2.126 1.384C1.347 2.681.937 3.352.63 4.14.333 4.905.131 5.775.072 7.052.014 8.332 0 8.741 0 12s.014 3.668.072 4.948c.058 1.277.261 2.147.558 2.913.306.788.716 1.459 1.384 2.126.667.667 1.338 1.077 2.126 1.384.766.297 1.636.499 2.913.558C8.332 23.986 8.741 24 12 24s3.668-.014 4.948-.072c1.277-.059 2.147-.261 2.913-.558.788-.307 1.459-.717 2.126-1.384.667-.667 1.077-1.338 1.384-2.126.297-.766.499-1.636.558-2.913.058-1.28.072-1.689.072-4.948s-.014-3.668-.072-4.948c-.059-1.277-.261-2.147-.558-2.913-.307-.788-.717-1.459-1.384-2.126C20.319 1.347 19.648.937 18.86.63c-.766-.297-1.636-.499-2.913-.558C14.668.014 14.259 0 12 0Zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324ZM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8Zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881Z'],
                ] as $social)
                    @if ($social['url'])
                        <a href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['name'] }}" class="h-9 w-9 flex items-center justify-center rounded-full bg-white/10 hover:bg-gradient-brand transition text-white">
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="h-4 w-4 fill-current"><path d="{{ $social['path'] }}"/></svg>
                        </a>
                    @endif
                @endforeach
            </div>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-4">কুইক লিংক</h4>
            <ul class="space-y-2.5 text-sm">
                <li><a href="{{ url('/') }}" class="hover:text-emerald-400 transition">হোম</a></li>
                <li><a href="{{ route('courses.index') }}" class="hover:text-emerald-400 transition">সকল কোর্স</a></li>
                <li><a href="{{ url('/mentor') }}" class="hover:text-emerald-400 transition">মেন্টর</a></li>
                <li><a href="{{ request()->is('/') ? '#faq' : url('/') . '#faq' }}" class="hover:text-emerald-400 transition">প্রশ্নোত্তর</a></li>
                <li><a href="{{ url('/blog') }}" class="hover:text-emerald-400 transition">ব্লগ</a></li>
                <li><a href="{{ url('/contact') }}" class="hover:text-emerald-400 transition">যোগাযোগ</a></li>
            </ul>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-4">কোর্স ক্যাটাগরি</h4>
            <ul class="space-y-2.5 text-sm">
                @forelse ($navCategories ?? [] as $cat)
                    <li><a href="{{ route('courses.index', ['category' => $cat->slug]) }}" class="hover:text-emerald-400 transition">{{ $cat->name }} কোর্স</a></li>
                @empty
                    <li><a href="{{ route('courses.index') }}" class="hover:text-emerald-400 transition">সকল কোর্স</a></li>
                @endforelse
            </ul>
        </div>

        <div>
            <h4 class="text-white font-semibold mb-4">যোগাযোগ</h4>
            <ul class="space-y-3 text-sm">
                @if ($siteSettings->contact_email)
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        {{ $siteSettings->contact_email }}
                    </li>
                @endif
                @if ($siteSettings->contact_phone)
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $siteSettings->contact_phone }}
                    </li>
                @endif
                @if ($siteSettings->contact_phone_2)
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        {{ $siteSettings->contact_phone_2 }}
                    </li>
                @endif
                @if ($siteSettings->contact_address)
                    <li class="flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        {{ $siteSettings->contact_address }}
                    </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-5 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} {{ $siteSettings->copyright_text }}</p>
            <p>
                Designed &amp; Developed by
                <a href="https://softforests.com/" target="_blank" rel="noopener" class="font-semibold text-slate-300 hover:text-white transition">Soft Forest</a>
            </p>
        </div>
    </div>
</footer>
