@extends('layouts.app')

@section('content')
    @include('partials.announcement')

    {{-- ============ HERO ============ --}}
    <section class="relative overflow-hidden bg-gradient-brand-soft">
        <div class="absolute inset-0 bg-dot-grid [mask-image:radial-gradient(ellipse_60%_60%_at_50%_0%,black,transparent)]"></div>
        <div class="absolute -top-24 -right-24 h-96 w-96 rounded-full bg-emerald-200/40 dark:bg-emerald-500/10 blur-3xl"></div>
        <div class="absolute -bottom-32 -left-24 h-96 w-96 rounded-full bg-violet-200/50 dark:bg-violet-600/20 blur-3xl"></div>

        @include('partials.header')

        <div class="relative mx-auto max-w-7xl px-4 pt-16 pb-24 lg:pt-20 lg:pb-32 grid lg:grid-cols-2 gap-14 items-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-white dark:bg-slate-800/80 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300 shadow-sm ring-1 ring-violet-100 dark:ring-violet-800/60">
                    আপনার মেন্টর
                </span>

                <p class="mt-6 text-lg font-medium text-slate-500 dark:text-slate-400">আসসালামু আলাইকুম 👋</p>

                <h1 class="mt-2 text-4xl sm:text-5xl lg:text-[3.2rem] font-bold leading-tight text-slate-900 dark:text-white">
                    আমি <span class="text-gradient-animated">ফয়সাল স্যার</span>
                </h1>
                <p class="mt-3 text-sm font-medium text-slate-500 dark:text-slate-400">শিক্ষক • মেন্টর • ফয়সাল স্যার একাডেমি প্রতিষ্ঠাতা</p>

                <p class="mt-6 text-lg text-slate-600 dark:text-slate-400 leading-relaxed max-w-xl">
                    দীর্ঘ বছর ধরে শিক্ষার্থীদের সাথে কাজ করার অভিজ্ঞতা থেকে জেনেছি, জটিল বিষয়ও সহজ ভাষায় ব্যাখ্যা করলে যে কেউ শিখতে পারে। নবম-দশম থেকে শুরু করে উচ্চ মাধ্যমিক ও ভার্সিটি ভর্তি প্রস্তুতি — প্রতিটি ধাপে শিক্ষার্থীর পাশে থেকে সঠিক গাইডলাইনে দক্ষতা অর্জনে সাহায্য করাই আমার লক্ষ্য।
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-4">
                    <a href="{{ url('/') }}#courses" class="btn-flash inline-flex items-center gap-2 px-7 py-3.5 rounded-full text-white font-semibold bg-gradient-brand shadow-glow hover:shadow-pink-200 dark:hover:shadow-pink-900/40 hover:-translate-y-0.5 transition">
                        সকল কোর্স দেখুন
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="#contact" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold text-slate-700 dark:text-slate-200 bg-white dark:bg-slate-800 border-2 border-slate-200 dark:border-slate-700 hover:border-violet-300 dark:hover:border-violet-500 hover:text-violet-700 dark:hover:text-violet-400 transition">
                        যোগাযোগ করুন
                    </a>
                </div>
            </div>

            <div class="relative reveal" style="transition-delay:.15s">
                <div class="absolute -inset-3 rounded-[2.5rem] bg-gradient-to-br from-violet-200 to-pink-200 dark:from-violet-800/40 dark:to-pink-800/30 -rotate-3 opacity-60"></div>
                <div class="relative mx-auto max-w-sm aspect-[4/5] rounded-[2rem] shadow-2xl shadow-violet-100 dark:shadow-black/40 overflow-hidden ring-1 ring-slate-100 dark:ring-slate-700/60">
                    <img src="{{ asset('images/instructor-about.jpg') }}" alt="ফয়সাল স্যার" class="absolute inset-0 h-full w-full object-cover">
                </div>
            </div>
        </div>

        {{-- ============ STATS STRIP ============ --}}
        <div class="relative z-10 -mt-12 lg:-mt-14 px-4">
            <div class="reveal mx-auto max-w-6xl bg-white dark:bg-slate-800 rounded-3xl shadow-glow ring-1 ring-slate-100 dark:ring-slate-700/60 grid grid-cols-2 lg:grid-cols-4 divide-x divide-y lg:divide-y-0 divide-slate-100 dark:divide-slate-700/60">
                @foreach ([
                    ['icon' => 'M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347M8.242 5.482A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342A50.532 50.532 0 0012 5.882a50.532 50.532 0 00-3.758 3.6z', 'num' => '৯+', 'label' => 'বছরের অভিজ্ঞতা'],
                    ['icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z', 'num' => '২০,০০০+', 'label' => 'শিক্ষার্থী'],
                    ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'num' => '৫০+', 'label' => 'কোর্স ও লেসন'],
                    ['icon' => 'M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.958a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.368 2.447a1 1 0 00-.363 1.118l1.287 3.957c.3.922-.755 1.688-1.538 1.118l-3.367-2.446a1 1 0 00-1.176 0l-3.367 2.446c-.783.57-1.838-.196-1.538-1.118l1.287-3.957a1 1 0 00-.363-1.118L2.063 9.385c-.783-.57-.38-1.81.588-1.81h4.163a1 1 0 00.95-.69l1.285-3.958z', 'num' => '৪.৯ / ৫', 'label' => 'গড় রেটিং', 'fill' => true],
                ] as $stat)
                    <div class="flex items-center gap-4 p-6 lg:p-7">
                        <div class="h-11 w-11 rounded-xl bg-violet-50 dark:bg-violet-500/15 flex items-center justify-center text-violet-700 dark:text-violet-400 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="{{ $stat['fill'] ?? false ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/></svg>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-slate-900 dark:text-white">{{ $stat['num'] }}</p>
                            <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $stat['label'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ কে, কেন, কীভাবে ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal max-w-3xl">
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 dark:bg-violet-500/15 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300">
                    🧭 কে, কেন, কীভাবে?
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    গল্পটা শুরু হয়েছিল <span class="text-gradient-brand">শেখানোর ভালো লাগা থেকে</span>
                </h2>
            </div>

            <div class="mt-10 grid lg:grid-cols-5 gap-10 lg:gap-14 items-start">
                <div class="reveal lg:col-span-3 space-y-4 text-slate-600 dark:text-slate-400 leading-relaxed">
                    <p>
                        আমি <span class="font-semibold text-slate-800 dark:text-slate-200">মোহাম্মদ ফয়সাল (Faysal Sir)</span> — পেশায় একজন শিক্ষক ও শিক্ষা উদ্যোক্তা। গত ৯+ বছর ধরে শিক্ষার্থীদের গণিত, পদার্থবিজ্ঞান, আইসিটি ও অন্যান্য একাডেমিক বিষয়ে পাঠদান করে আসছি।
                    </p>
                    <p>
                        শুধু ক্লাস নেওয়া নয় — একজন শিক্ষার্থী যেন ভয় কাটিয়ে বিষয়কে বুঝতে পারে, নিজের ওপর বিশ্বাস তৈরি করতে পারে এবং পরীক্ষায় ভালো করতে পারে, সেটাই আমার শিক্ষকতার মূল লক্ষ্য।
                    </p>
                    <p>
                        দীর্ঘদিনের শিক্ষকতা অভিজ্ঞতায় ১৫,০০০+ শিক্ষার্থীকে সরাসরি পড়ানোর সুযোগ হয়েছে। পাশাপাশি অনলাইন প্ল্যাটফর্মের মাধ্যমে আরও বেশি শিক্ষার্থীর কাছে মানসম্মত শিক্ষা পৌঁছে দেওয়ার চেষ্টা করছি।
                    </p>
                    <p>
                        বর্তমানে আমি FAYSAL'S Academic and Admission Care-এর Director এবং FAYSAL SIR ACADEMY-এর CEO হিসেবে শিক্ষা কার্যক্রম পরিচালনা করছি। একই সঙ্গে বিভিন্ন শিক্ষা প্রতিষ্ঠানে শিক্ষকতা ও অনলাইন শিক্ষাদানের সঙ্গে যুক্ত আছি।
                    </p>
                    <p>
                        আমার কাছে শিক্ষকতা শুধু একটি পেশা নয় — একজন শিক্ষার্থীর সম্ভাবনাকে সঠিক পথে এগিয়ে দেওয়ার দায়িত্ব।
                    </p>

                    <div class="pt-4">
                        <h3 class="font-semibold text-slate-900 dark:text-white">বর্তমান পরিচয়</h3>
                        <div class="mt-4 grid sm:grid-cols-2 gap-3">
                            @foreach ([
                                'Educator',
                                'Mathematics Instructor',
                                'Physics Instructor',
                                'ICT Instructor',
                                'Academic & Admission Mentor',
                                'Founder — FAYSAL SIR ACADEMY',
                                "Director — FAYSAL'S Academic & Admission Care",
                                'Online Educator & Content Creator',
                            ] as $identity)
                                <div class="flex items-center gap-2.5 rounded-xl bg-white dark:bg-slate-800 ring-1 ring-slate-200 dark:ring-slate-700 px-4 py-3 text-sm font-medium text-slate-700 dark:text-slate-300">
                                    <span class="h-5 w-5 rounded-full bg-violet-50 dark:bg-violet-500/20 text-violet-600 dark:text-violet-400 flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                                    </span>
                                    {{ $identity }}
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="reveal lg:col-span-2 lg:sticky lg:top-24 space-y-6" style="transition-delay:.1s">
                    <div class="rounded-2xl bg-gradient-brand-soft ring-1 ring-violet-100 dark:ring-violet-800/40 p-7">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-violet-200 dark:text-violet-500/30" fill="currentColor" viewBox="0 0 24 24"><path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z"/></svg>
                        <p class="mt-3 text-sm font-medium text-violet-700 dark:text-violet-300">শিক্ষার্থীদের জন্য আমার মূল লক্ষ্য</p>
                        <p class="mt-2 text-xl font-bold text-slate-900 dark:text-white leading-snug">
                            ভয় নয়, বুঝে শেখা — আর শেখাকে সাফল্যে রূপ দেওয়া।
                        </p>
                    </div>

                    <div class="rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-7">
                        <div class="flex items-center gap-4">
                            <img src="{{ asset('images/instructor-about.jpg') }}" alt="ফয়সাল স্যার" class="h-16 w-16 rounded-2xl object-cover ring-1 ring-slate-100 dark:ring-slate-700/60 shrink-0">
                            <div>
                                <p class="font-semibold text-slate-900 dark:text-white">মোহাম্মদ ফয়সাল</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400">Faysal Sir</p>
                            </div>
                        </div>
                        <div class="mt-5 pt-5 border-t border-slate-100 dark:border-slate-700/60 grid grid-cols-2 gap-4 text-center">
                            <div>
                                <p class="text-xl font-bold text-slate-900 dark:text-white">৯+</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">বছরের অভিজ্ঞতা</p>
                            </div>
                            <div>
                                <p class="text-xl font-bold text-slate-900 dark:text-white">১৫,০০০+</p>
                                <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">শিক্ষার্থী</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ যাত্রা ============ --}}
    <section class="py-20 lg:py-28 bg-slate-50 dark:bg-white/[0.03]">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 dark:bg-emerald-500/15 px-4 py-1.5 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                    📈 এক নজরে যাত্রাটা
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    যেভাবে শুরু হয়েছিল <span class="text-gradient-brand">এই পথচলা</span>
                </h2>
            </div>

            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach ([
                    ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'শিক্ষার্থী জীবন', 'desc' => 'নিজে শিক্ষার্থী থাকাকালীন বুঝেছিলাম, ভালো গাইডলাইন পেলে কঠিন বিষয়ও কতটা সহজ হয়ে যায়।'],
                    ['icon' => 'M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931z', 'title' => 'প্রাইভেট টিউশন', 'desc' => 'ছোট পরিসরে প্রাইভেট পড়ানো দিয়ে শুরু, শিক্ষার্থীদের রেজাল্টে পরিবর্তন দেখেই আত্মবিশ্বাস বেড়েছিল।'],
                    ['icon' => 'M4.26 10.147a60.436 60.436 0 00-.491 6.347A48.627 48.627 0 0112 20.904a48.627 48.627 0 018.232-4.41 60.46 60.46 0 00-.491-6.347M8.242 5.482A50.697 50.697 0 0112 13.489a50.702 50.702 0 017.74-3.342A50.532 50.532 0 0012 5.882a50.532 50.532 0 00-3.758 3.6z', 'title' => 'প্রাতিষ্ঠানিক শিক্ষকতা', 'desc' => 'কোচিং ও প্রাতিষ্ঠানিক পরিবেশে পড়ানোর অভিজ্ঞতা থেকে তৈরি হয় নিজস্ব পাঠদান পদ্ধতি।'],
                    ['icon' => 'M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z', 'title' => 'ফয়সাল স্যার একাডেমি', 'desc' => 'একটি ব্যাচ বা এলাকার মধ্যে সীমাবদ্ধ না রেখে, অনলাইনে সবার কাছে মানসম্মত শিক্ষা পৌঁছে দিতেই একাডেমির যাত্রা শুরু।'],
                ] as $i => $step)
                    <div class="reveal relative rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6" style="transition-delay:{{ $i * 0.08 }}s">
                        <div class="h-11 w-11 rounded-xl bg-gradient-brand flex items-center justify-center text-white mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $step['icon'] }}"/></svg>
                        </div>
                        <h3 class="font-semibold text-slate-900 dark:text-white">{{ $step['title'] }}</h3>
                        <p class="mt-2 text-sm text-slate-600 dark:text-slate-400 leading-relaxed">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ কোন কোন বিষয়ে সাহায্য করি ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 dark:bg-violet-500/15 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300">
                    📚 কোন কোন বিষয়ে সাহায্য করি
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    শ্রেণিভিত্তিক <span class="text-gradient-brand">বিষয়সমূহ</span>
                </h2>
                <p class="mt-4 text-slate-600 dark:text-slate-400">
                    নবম-দশম থেকে উচ্চ মাধ্যমিক পর্যন্ত, নিচের বিষয়গুলো নিয়ে নিয়মিত ক্লাস ও গাইডলাইন দিয়ে থাকি।
                </p>
            </div>

            <div class="mt-14 grid md:grid-cols-2 gap-6 max-w-4xl mx-auto">
                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-7">
                    <h3 class="font-semibold text-lg text-slate-900 dark:text-white flex items-center gap-3">
                        <span class="h-9 w-9 rounded-full bg-violet-50 dark:bg-violet-500/20 flex items-center justify-center text-violet-600 dark:text-violet-400 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                        </span>
                        নবম-দশম (এসএসসি ও দাখিল)
                    </h3>
                    <div class="mt-5 flex flex-wrap gap-2.5">
                        @foreach (['গণিত', 'পদার্থবিজ্ঞান', 'ইংরেজি', 'রসায়ন'] as $subject)
                            <span class="px-4 py-1.5 rounded-full text-sm font-medium bg-violet-50 dark:bg-violet-500/15 text-violet-700 dark:text-violet-300">{{ $subject }}</span>
                        @endforeach
                    </div>
                </div>

                <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-7" style="transition-delay:.08s">
                    <h3 class="font-semibold text-lg text-slate-900 dark:text-white flex items-center gap-3">
                        <span class="h-9 w-9 rounded-full bg-emerald-50 dark:bg-emerald-500/20 flex items-center justify-center text-emerald-600 dark:text-emerald-400 shrink-0">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v5.714a2.25 2.25 0 01-.659 1.591L5 14.5M9.75 3.104c-.251.023-.501.05-.75.082m.75-.082a24.301 24.301 0 014.5 0m0 0v5.714c0 .597.237 1.17.659 1.591L19.8 15.3M14.25 3.104c.251.023.501.05.75.082M19.8 15.3l-1.57.393A9.065 9.065 0 0112 15a9.065 9.065 0 00-6.23-.693L5 14.5m14.8.8l1.402 1.402c1.232 1.232.65 3.318-1.067 3.611A48.309 48.309 0 0112 21c-2.773 0-5.491-.235-8.135-.687-1.718-.293-2.3-2.379-1.067-3.61L5 14.5"/></svg>
                        </span>
                        একাদশ-দ্বাদশ (এইচএসসি ও আলিম)
                    </h3>
                    <div class="mt-5 flex flex-wrap gap-2.5">
                        @foreach (['বিজ্ঞান বিভাগের বিষয়সমূহ', 'আইসিটি', 'ইংরেজি'] as $subject)
                            <span class="px-4 py-1.5 rounded-full text-sm font-medium bg-emerald-50 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400">{{ $subject }}</span>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="reveal mt-10 max-w-4xl mx-auto rounded-2xl bg-slate-50 dark:bg-white/[0.03] ring-1 ring-slate-100 dark:ring-slate-700/60 p-7 text-center">
                <p class="font-semibold text-slate-800 dark:text-slate-100">যেসব শ্রেণি ও পরীক্ষার শিক্ষার্থীদের নিয়ে কাজ করি</p>
                <div class="mt-4 flex flex-wrap justify-center gap-2.5">
                    @foreach (['নবম-দশম', 'এসএসসি', 'দাখিল', 'একাদশ', 'দ্বাদশ', 'এইচএসসি', 'আলিম', 'ভার্সিটি ভর্তি প্রস্তুতি'] as $level)
                        <span class="px-4 py-1.5 rounded-full text-sm font-medium bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 ring-1 ring-slate-200 dark:ring-slate-700">{{ $level }}</span>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============ কীভাবে পড়াই ============ --}}
    <section class="py-20 lg:py-28 bg-slate-50 dark:bg-white/[0.03]">
        <div class="mx-auto max-w-5xl px-4 text-center">
            <div class="reveal">
                <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 dark:bg-emerald-500/15 px-4 py-1.5 text-sm font-medium text-emerald-600 dark:text-emerald-400">
                    🏅 কীভাবে পড়াই
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    কথা নয়, <span class="text-gradient-brand">ফলাফলেই বিশ্বাসী</span>
                </h2>

                <div class="mt-10 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
                    @foreach ([
                        'ধাপে ধাপে কারিকুলাম',
                        'প্র্যাকটিক্যাল প্রবলেম সলভিং',
                        'নিয়মিত মূল্যায়ন ও ফিডব্যাক',
                        'শিক্ষার্থী-কেন্দ্রিক পাঠদান',
                    ] as $i => $point)
                        <div class="reveal rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm p-6" style="transition-delay:{{ $i * 0.08 }}s">
                            <span class="mx-auto h-10 w-10 rounded-full bg-gradient-brand flex items-center justify-center text-white">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                            </span>
                            <p class="mt-4 font-semibold text-sm text-slate-800 dark:text-slate-100">{{ $point }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- ============ QUOTE ============ --}}
    <section class="py-20 lg:py-24">
        <div class="reveal mx-auto max-w-3xl px-4 text-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-9 w-9 text-violet-100 dark:text-violet-500/20" fill="currentColor" viewBox="0 0 24 24"><path d="M9.983 3v7.391c0 5.704-3.731 9.57-8.983 10.609l-.995-2.151c2.432-.917 3.995-3.638 3.995-5.849h-4v-10h9.983zm14.017 0v7.391c0 5.704-3.748 9.571-9 10.609l-.996-2.151c2.433-.917 3.996-3.638 3.996-5.849h-3.983v-10h9.983z"/></svg>
            <p class="mt-6 text-xl sm:text-2xl font-semibold text-slate-800 dark:text-slate-100 leading-relaxed">
                "শেখা তখনই কার্যকর হয়, যখন একজন শিক্ষার্থী নিজে বুঝতে পারে — এই বিষয়টা আমিও পারব।"
            </p>
            <p class="mt-5 text-sm font-medium text-slate-500 dark:text-slate-400">— ফয়সাল স্যার, প্রতিষ্ঠাতা, ফয়সাল স্যার একাডেমি</p>
        </div>
    </section>

    {{-- ============ কোর্সসমূহ ============ --}}
    <section class="py-20 lg:py-28 bg-slate-50 dark:bg-white/[0.03]">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal text-center max-w-2xl mx-auto">
                <span class="inline-flex items-center gap-2 rounded-full bg-violet-50 dark:bg-violet-500/15 px-4 py-1.5 text-sm font-medium text-violet-700 dark:text-violet-300">
                    🎬 জনপ্রিয় কোর্সসমূহ
                </span>
                <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-slate-900 dark:text-white">
                    আমার সাথে <span class="text-gradient-brand">শেখা শুরু করুন</span>
                </h2>
            </div>

            <div class="mt-14 grid sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @forelse ($courses as $course)
                    <div class="reveal group rounded-2xl bg-white dark:bg-slate-800 ring-1 ring-slate-100 dark:ring-slate-700/60 shadow-sm hover:shadow-xl hover:shadow-violet-100 dark:hover:shadow-black/40 overflow-hidden transition hover:-translate-y-1" style="transition-delay:{{ $loop->index * 0.08 }}s">
                        <div class="relative h-40 overflow-hidden">
                            <img src="{{ $course->image_url }}" alt="{{ $course->title }}" class="absolute inset-0 h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            <span class="absolute top-4 left-4 bg-white/90 backdrop-blur text-slate-700 text-xs font-semibold px-3 py-1 rounded-full">{{ $course->category?->name }}</span>
                        </div>
                        <div class="p-6">
                            <h3 class="font-semibold text-slate-900 dark:text-white leading-snug min-h-[3rem]">{{ $course->title }}</h3>
                            <div class="mt-5 pt-5 border-t border-slate-100 dark:border-slate-700/60 flex items-center justify-between">
                                <span class="text-lg font-bold text-slate-900 dark:text-white">৳ {{ bn_number(number_format($course->price)) }}</span>
                                <a href="{{ route('courses.show', $course) }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-white bg-slate-900 dark:bg-violet-600 hover:bg-violet-700 dark:hover:bg-violet-500 px-4 py-2 rounded-full transition">
                                    বিস্তারিত
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="col-span-full text-center text-slate-500 dark:text-slate-400">শীঘ্রই নতুন কোর্স যুক্ত হবে।</p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- ============ CTA ============ --}}
    <section class="py-20 lg:py-28">
        <div class="mx-auto max-w-7xl px-4">
            <div class="reveal relative overflow-hidden rounded-[2.5rem] bg-gradient-brand px-8 py-16 sm:px-16 text-center">
                <div class="absolute inset-0 opacity-10 bg-dot-grid" style="filter:invert(1)"></div>
                <div class="absolute -top-16 -right-16 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="absolute -bottom-16 -left-16 h-64 w-64 rounded-full bg-white/10 blur-3xl"></div>
                <div class="relative">
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/15 px-4 py-1.5 text-sm font-medium text-white">
                        🌟 পরের অধ্যায়টা আপনার
                    </span>
                    <h2 class="mt-5 text-3xl sm:text-4xl font-bold text-white max-w-2xl mx-auto leading-tight">
                        এবার আপনার শেখার পালা — একসাথে শুরু করি?
                    </h2>
                    <p class="mt-4 text-white/85 max-w-xl mx-auto">
                        নবম-দশম থেকে ভার্সিটি ভর্তি প্রস্তুতি — যেখানেই থেমে আছেন, সঠিক গাইডলাইন নিয়ে আজই এগিয়ে যান।
                    </p>
                    <div class="mt-8 flex flex-wrap items-center justify-center gap-4">
                        <a href="{{ url('/') }}#courses" class="px-7 py-3.5 rounded-full font-semibold bg-white text-violet-700 hover:bg-slate-50 shadow-lg hover:-translate-y-0.5 transition">
                            সকল কোর্স দেখুন
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @include('partials.footer')
@endsection
