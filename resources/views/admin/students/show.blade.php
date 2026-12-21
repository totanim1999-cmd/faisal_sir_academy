<x-admin-layout :title="$title">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <h2 class="font-semibold text-slate-900">ভর্তি হওয়া কোর্সসমূহ</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($student->enrollments as $enrollment)
                        <div class="flex items-center justify-between text-sm border-b border-slate-50 pb-3">
                            <div>
                                <p class="text-slate-800 font-medium">{{ $enrollment->course?->title ?? 'মুছে ফেলা কোর্স' }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">এনরোল: {{ $enrollment->enrolled_at?->format('d M, Y') }}</p>
                            </div>
                            @if ($enrollment->course)
                                <a href="{{ route('courses.show', $enrollment->course) }}" target="_blank" class="text-violet-700 hover:text-violet-800 font-medium text-xs">দেখুন</a>
                            @endif
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">এখনো কোনো কোর্সে ভর্তি হননি</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <h2 class="font-semibold text-slate-900">অর্ডার হিস্টোরি</h2>
                <div class="mt-4 space-y-3">
                    @forelse ($student->orders as $order)
                        <div class="flex items-center justify-between text-sm border-b border-slate-50 pb-3">
                            <div>
                                <p class="text-slate-800 font-medium">{{ $order->order_number }}</p>
                                <p class="text-xs text-slate-400 mt-0.5">{{ $order->created_at->format('d M, Y') }} · {{ $order->payment_method_label }}</p>
                            </div>
                            <div class="text-right">
                                <p class="font-medium text-slate-800">৳ {{ number_format($order->total) }}</p>
                                <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold
                                    @if ($order->status === 'paid') bg-emerald-100 text-emerald-700
                                    @elseif ($order->status === 'cancelled') bg-red-100 text-red-700
                                    @else bg-amber-100 text-amber-700 @endif">
                                    @if ($order->status === 'paid') পরিশোধিত
                                    @elseif ($order->status === 'cancelled') বাতিল
                                    @else পেন্ডিং @endif
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">এখনো কোনো অর্ডার নেই</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <div class="flex items-center gap-3">
                    <span class="h-12 w-12 rounded-full bg-gradient-brand text-white font-bold flex items-center justify-center text-lg shrink-0">
                        {{ mb_substr($student->name, 0, 1) }}
                    </span>
                    <div>
                        <p class="font-semibold text-slate-900">{{ $student->name }}</p>
                        <p class="text-xs text-slate-400">রেজিস্ট্রেশন নম্বর: {{ $student->registration_number ?? '—' }}</p>
                    </div>
                </div>

                <div class="mt-5 space-y-2.5 text-sm text-slate-600 border-t border-slate-100 pt-5">
                    <p><span class="text-slate-400">ইমেইল:</span> {{ $student->email }}</p>
                    <p><span class="text-slate-400">মোবাইল:</span> {{ $student->phone ?? '—' }}</p>
                    <p><span class="text-slate-400">রেজিস্ট্রেশনের তারিখ:</span> {{ $student->created_at->format('d M, Y — h:i A') }}</p>
                    <p><span class="text-slate-400">মোট কোর্স:</span> {{ $student->enrollments->count() }}টি</p>
                    <p><span class="text-slate-400">মোট অর্ডার:</span> {{ $student->orders->count() }}টি</p>
                </div>
            </div>
        </div>
    </div>
</x-admin-layout>
