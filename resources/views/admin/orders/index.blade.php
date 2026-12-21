<x-admin-layout :title="$title">
    <form method="GET" class="mb-6 max-w-sm">
        <input type="text" name="q" value="{{ $search }}" placeholder="অর্ডার নম্বর, ট্রানজেকশন আইডি, নাম বা ফোন দিয়ে খুঁজুন" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
    </form>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">অর্ডার নম্বর</th>
                        <th class="px-6 py-3 font-medium">গ্রাহক</th>
                        <th class="px-6 py-3 font-medium">পেমেন্ট পদ্ধতি</th>
                        <th class="px-6 py-3 font-medium">পরিমাণ</th>
                        <th class="px-6 py-3 font-medium">স্ট্যাটাস</th>
                        <th class="px-6 py-3 font-medium">তারিখ</th>
                        <th class="px-6 py-3 font-medium text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $order->order_number }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $order->name }}<br><span class="text-xs text-slate-400">{{ $order->phone }}</span></td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $order->payment_method_label }}</td>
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
                            <td class="px-6 py-3.5 text-slate-500 text-xs">{{ $order->created_at->format('d M, Y') }}</td>
                            <td class="px-6 py-3.5 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.orders.show', $order) }}" class="text-violet-700 hover:text-violet-800 font-medium">বিস্তারিত</a>
                                <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত এই অর্ডারটি মুছে ফেলতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium cursor-pointer">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-slate-400">কোনো অর্ডার নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
</x-admin-layout>
