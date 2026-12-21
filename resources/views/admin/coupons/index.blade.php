<x-admin-layout :title="$title">
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">মোট {{ $coupons->total() }}টি কুপন</p>
        <a href="{{ route('admin.coupons.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            নতুন কুপন
        </a>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">কোড</th>
                        <th class="px-6 py-3 font-medium">কোর্স</th>
                        <th class="px-6 py-3 font-medium">ছাড়</th>
                        <th class="px-6 py-3 font-medium">মেয়াদ</th>
                        <th class="px-6 py-3 font-medium">অবস্থা</th>
                        <th class="px-6 py-3 font-medium text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($coupons as $coupon)
                        <tr>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $coupon->code }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $coupon->course->title ?? 'সব কোর্স' }}</td>
                            <td class="px-6 py-3.5 text-slate-600">
                                {{ $coupon->discount_type === 'percent' ? $coupon->discount_value . '%' : '৳ ' . number_format($coupon->discount_value) }}
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $coupon->expires_at?->format('d M, Y') ?? 'অসীম' }}</td>
                            <td class="px-6 py-3.5">
                                @if ($coupon->is_active)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">সক্রিয়</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">নিষ্ক্রিয়</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.coupons.edit', $coupon) }}" class="text-violet-700 hover:text-violet-800 font-medium">সম্পাদনা</a>
                                <form method="POST" action="{{ route('admin.coupons.destroy', $coupon) }}" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium cursor-pointer">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">এখনো কোনো কুপন নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $coupons->links() }}</div>
</x-admin-layout>
