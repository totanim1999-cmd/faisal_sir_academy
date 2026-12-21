<x-admin-layout :title="$title">
    {{-- ============ WELCOME BANNER ============ --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-brand px-6 sm:px-8 py-8 sm:py-10">
        <div class="absolute inset-0 opacity-10 bg-dot-grid" style="filter:invert(1)"></div>
        <div class="absolute -top-10 -right-10 h-48 w-48 rounded-full bg-white/10 blur-3xl"></div>
        <div class="relative flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div>
                <p class="text-white/70 text-sm">{{ now()->translatedFormat('l, d F Y') }}</p>
                <h2 class="mt-1 text-2xl sm:text-3xl font-bold text-white">স্বাগতম, {{ $admin->name ?? 'Admin' }} 👋</h2>
                <p class="mt-2 text-white/80 text-sm max-w-lg">আজকের কার্যক্রমের সারসংক্ষেপ এবং সাম্প্রতিক অর্ডার ও শিক্ষার্থীদের তথ্য নিচে দেখুন।</p>
            </div>
            <a href="{{ route('admin.courses.create') }}" class="shrink-0 inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-violet-700 bg-white hover:bg-slate-50 shadow-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                নতুন কোর্স
            </a>
        </div>
    </div>

    {{-- ============ PRIMARY STATS ============ --}}
    <div class="mt-6 grid sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach ([
            ['label' => 'মোট আয় (পরিশোধিত)', 'value' => '৳ ' . number_format($stats['revenue']), 'icon' => 'M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33', 'iconClass' => 'bg-pink-50 text-pink-600'],
            ['label' => 'মোট অর্ডার', 'value' => number_format($stats['orders']), 'sub' => $stats['pendingOrders'] . ' পেন্ডিং', 'icon' => 'M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 1.981-4.665 2.57-7.108a1.125 1.125 0 00-1.11-1.358H5.25M7.5 14.25L5.106 5.272M6 18.75a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z', 'iconClass' => 'bg-amber-50 text-amber-600'],
            ['label' => 'মোট শিক্ষার্থী', 'value' => number_format($stats['students']), 'sub' => number_format($stats['enrollments']) . ' এনরোলমেন্ট', 'icon' => 'M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z', 'iconClass' => 'bg-emerald-50 text-emerald-600'],
            ['label' => 'মোট কোর্স', 'value' => number_format($stats['courses']), 'sub' => $stats['categories'] . ' ক্যাটাগরি', 'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'iconClass' => 'bg-violet-50 text-violet-600'],
        ] as $stat)
            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div class="h-11 w-11 rounded-xl {{ $stat['iconClass'] }} flex items-center justify-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $stat['icon'] }}"/></svg>
                    </div>
                    @isset($stat['sub'])
                        <span class="text-xs font-medium text-slate-400">{{ $stat['sub'] }}</span>
                    @endisset
                </div>
                <p class="mt-4 text-2xl font-bold text-slate-900">{{ $stat['value'] }}</p>
                <p class="mt-1 text-sm text-slate-500">{{ $stat['label'] }}</p>
            </div>
        @endforeach
    </div>

    {{-- ============ SECONDARY STATS + ALERTS ============ --}}
    <div class="mt-5 grid sm:grid-cols-2 gap-5">
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-5 flex items-center justify-around divide-x divide-slate-100">
            <div class="text-center px-3">
                <p class="text-lg font-bold text-slate-900">{{ number_format($stats['blogPosts']) }}</p>
                <p class="text-xs text-slate-500 mt-0.5">ব্লগ পোস্ট</p>
            </div>
            <div class="text-center px-3">
                <p class="text-lg font-bold text-slate-900">{{ number_format($stats['categories']) }}</p>
                <p class="text-xs text-slate-500 mt-0.5">ক্যাটাগরি</p>
            </div>
            <div class="text-center px-3">
                <p class="text-lg font-bold text-slate-900">{{ number_format($stats['enrollments']) }}</p>
                <p class="text-xs text-slate-500 mt-0.5">এনরোলমেন্ট</p>
            </div>
        </div>

        @if ($stats['unreadMessages'] > 0)
            <a href="{{ route('admin.messages.index') }}" class="rounded-2xl bg-amber-50 ring-1 ring-amber-200 px-6 py-4 text-amber-800 hover:bg-amber-100 transition flex items-center justify-between">
                <span class="flex items-center gap-3 font-medium text-sm">
                    <span class="h-9 w-9 rounded-xl bg-amber-100 flex items-center justify-center shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a5.969 5.969 0 01-.474-.065 4.48 4.48 0 00.978-2.025c.09-.4-.092-.787-.397-1.06C3.669 16.427 3 14.586 3 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
                    </span>
                    আপনার {{ $stats['unreadMessages'] }}টি অপঠিত মেসেজ আছে
                </span>
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        @else
            <div class="rounded-2xl bg-emerald-50 ring-1 ring-emerald-100 px-6 py-4 text-emerald-700 flex items-center gap-3">
                <span class="h-9 w-9 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4.5 w-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                </span>
                <span class="font-medium text-sm">সব মেসেজ পড়া হয়ে গেছে, নতুন কিছু নেই।</span>
            </div>
        @endif
    </div>

    {{-- ============ QUICK ACTIONS ============ --}}
    <div class="mt-8">
        <h3 class="font-semibold text-slate-900 mb-4">দ্রুত পরিচালনা</h3>
        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-4">
            @foreach ([
                ['route' => 'admin.courses.create', 'label' => 'নতুন কোর্স', 'icon' => 'M12 4.5v15m7.5-7.5h-15', 'iconClass' => 'bg-violet-50 text-violet-600'],
                ['route' => 'admin.categories.create', 'label' => 'নতুন ক্যাটাগরি', 'icon' => 'M12 4.5v15m7.5-7.5h-15', 'iconClass' => 'bg-fuchsia-50 text-fuchsia-600'],
                ['route' => 'admin.blog.create', 'label' => 'নতুন ব্লগ পোস্ট', 'icon' => 'M12 4.5v15m7.5-7.5h-15', 'iconClass' => 'bg-emerald-50 text-emerald-600'],
                ['route' => 'admin.coupons.create', 'label' => 'নতুন কুপন', 'icon' => 'M12 4.5v15m7.5-7.5h-15', 'iconClass' => 'bg-amber-50 text-amber-600'],
                ['route' => 'admin.home-content.edit', 'label' => 'হোম কন্টেন্ট', 'icon' => 'M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25', 'iconClass' => 'bg-sky-50 text-sky-600'],
                ['route' => 'admin.site-settings.edit', 'label' => 'সাইট সেটিংস', 'icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.955.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.019-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.28z', 'iconClass' => 'bg-slate-100 text-slate-600'],
            ] as $action)
                <a href="{{ route($action['route']) }}" class="group rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-5 flex flex-col items-center text-center gap-3 hover:shadow-md hover:-translate-y-0.5 hover:ring-violet-200 transition">
                    <span class="h-11 w-11 rounded-xl {{ $action['iconClass'] }} flex items-center justify-center group-hover:scale-110 transition">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $action['icon'] }}"/></svg>
                    </span>
                    <span class="text-xs font-semibold text-slate-700">{{ $action['label'] }}</span>
                </a>
            @endforeach
        </div>
    </div>

    {{-- ============ RECENT ORDERS + STUDENTS ============ --}}
    <div class="mt-8 grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900">সাম্প্রতিক অর্ডার</h3>
                <a href="{{ route('admin.orders.index') }}" class="text-sm font-medium text-violet-700 hover:text-violet-800">সব দেখুন</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-slate-500 border-b border-slate-100">
                            <th class="px-6 py-3 font-medium">অর্ডার নম্বর</th>
                            <th class="px-6 py-3 font-medium">গ্রাহক</th>
                            <th class="px-6 py-3 font-medium">পরিমাণ</th>
                            <th class="px-6 py-3 font-medium">স্ট্যাটাস</th>
                            <th class="px-6 py-3 font-medium"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="px-6 py-3.5 font-medium text-slate-800">{{ $order->order_number }}</td>
                                <td class="px-6 py-3.5 text-slate-600">{{ $order->name }}</td>
                                <td class="px-6 py-3.5 text-slate-600">৳ {{ number_format($order->total) }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold
                                        @if ($order->status === 'paid') bg-emerald-100 text-emerald-700
                                        @elseif ($order->status === 'cancelled') bg-red-100 text-red-700
                                        @else bg-amber-100 text-amber-700 @endif">
                                        @if ($order->status === 'paid') পরিশোধিত
                                        @elseif ($order->status === 'cancelled') বাতিল
                                        @else পেন্ডিং @endif
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <a href="{{ route('admin.orders.show', $order) }}" class="text-violet-700 hover:text-violet-800 font-medium">বিস্তারিত</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">কোনো অর্ডার নেই</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
            <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
                <h3 class="font-semibold text-slate-900">নতুন শিক্ষার্থী</h3>
                <a href="{{ route('admin.students.index') }}" class="text-sm font-medium text-violet-700 hover:text-violet-800">সব দেখুন</a>
            </div>
            <div class="divide-y divide-slate-100">
                @forelse ($recentStudents as $student)
                    <a href="{{ route('admin.students.show', $student) }}" class="flex items-center gap-3 px-6 py-3.5 hover:bg-slate-50/60 transition">
                        <span class="h-9 w-9 rounded-full bg-gradient-brand text-white text-sm font-bold flex items-center justify-center shrink-0">
                            {{ mb_substr($student->name, 0, 1) }}
                        </span>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-slate-800 truncate">{{ $student->name }}</p>
                            <p class="text-xs text-slate-400 truncate">{{ $student->enrollments_count }}টি কোর্সে ভর্তি</p>
                        </div>
                    </a>
                @empty
                    <p class="px-6 py-8 text-center text-slate-400 text-sm">এখনো কোনো শিক্ষার্থী নেই</p>
                @endforelse
            </div>
        </div>
    </div>
</x-admin-layout>
