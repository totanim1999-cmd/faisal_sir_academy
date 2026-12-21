<x-admin-layout :title="$title">
    <div class="grid lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <h2 class="font-semibold text-slate-900">অর্ডারের আইটেম</h2>
                <div class="mt-4 space-y-3">
                    @foreach ($order->items as $item)
                        <div class="flex items-center justify-between text-sm border-b border-slate-50 pb-3">
                            <span class="text-slate-700">{{ $item->title }}</span>
                            <span class="font-medium text-slate-800">৳ {{ number_format($item->price) }}</span>
                        </div>
                    @endforeach
                </div>
                <div class="mt-4 space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-slate-500">সাবটোটাল</span>
                        <span class="text-slate-700">৳ {{ number_format($order->subtotal) }}</span>
                    </div>
                    @if ($order->discount > 0)
                        <div class="flex items-center justify-between">
                            <span class="text-slate-500">ছাড় @if($order->coupon_code) ({{ $order->coupon_code }}) @endif</span>
                            <span class="text-emerald-600">- ৳ {{ number_format($order->discount) }}</span>
                        </div>
                    @endif
                    <div class="flex items-center justify-between text-base pt-2 border-t border-slate-100">
                        <span class="font-semibold text-slate-900">সর্বমোট</span>
                        <span class="font-bold text-slate-900">৳ {{ number_format($order->total) }}</span>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <h2 class="font-semibold text-slate-900">পেমেন্ট তথ্য</h2>
                <div class="mt-4 grid sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-slate-500">পদ্ধতি</p>
                        <p class="font-medium text-slate-800 mt-0.5">{{ $order->payment_method_label }}</p>
                    </div>
                    @if ($order->sender_number)
                        <div>
                            <p class="text-slate-500">সেন্ডার নম্বর</p>
                            <p class="font-medium text-slate-800 mt-0.5">{{ $order->sender_number }}</p>
                        </div>
                    @endif
                    @if ($order->transaction_id)
                        <div>
                            <p class="text-slate-500">ট্রানজেকশন আইডি</p>
                            <p class="font-medium text-slate-800 mt-0.5">{{ $order->transaction_id }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <h2 class="font-semibold text-slate-900">গ্রাহকের তথ্য</h2>
                <div class="mt-4 space-y-2.5 text-sm text-slate-600">
                    <p><span class="text-slate-400">নাম:</span> {{ $order->name }}</p>
                    @if ($order->guardian_name)
                        <p><span class="text-slate-400">পিতা/মায়ের নাম:</span> {{ $order->guardian_name }}</p>
                    @endif
                    <p><span class="text-slate-400">মোবাইল:</span> {{ $order->phone }}</p>
                    @if ($order->whatsapp_number)
                        <p><span class="text-slate-400">হোয়াটসঅ্যাপ:</span> {{ $order->whatsapp_number }}</p>
                    @endif
                    @if ($order->email)
                        <p><span class="text-slate-400">ইমেইল:</span> {{ $order->email }}</p>
                    @endif
                    @if ($order->institution_name)
                        <p><span class="text-slate-400">প্রতিষ্ঠান:</span> {{ $order->institution_name }}</p>
                    @endif
                    @if ($order->address)
                        <p><span class="text-slate-400">ঠিকানা:</span> {{ $order->address }}</p>
                    @endif
                </div>
            </div>

            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <h2 class="font-semibold text-slate-900">স্ট্যাটাস আপডেট করুন</h2>
                <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="mt-4 space-y-3">
                    @csrf
                    @method('PUT')
                    <select name="status" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>পেন্ডিং</option>
                        <option value="paid" {{ $order->status === 'paid' ? 'selected' : '' }}>পরিশোধিত</option>
                        <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>বাতিল</option>
                    </select>
                    <button type="submit" class="w-full px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                        আপডেট করুন
                    </button>
                </form>
            </div>

            <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-7">
                <h2 class="font-semibold text-slate-900">অর্ডার মুছে ফেলুন</h2>
                <p class="mt-1.5 text-xs text-slate-500">এই অর্ডারটি স্থায়ীভাবে মুছে যাবে। শিক্ষার্থীর কোর্স এক্সেস (যদি থাকে) বহাল থাকবে।</p>
                <form method="POST" action="{{ route('admin.orders.destroy', $order) }}" class="mt-4" onsubmit="return confirm('আপনি কি নিশ্চিত এই অর্ডারটি মুছে ফেলতে চান?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-5 py-2.5 rounded-xl text-sm font-semibold text-red-600 ring-1 ring-red-200 hover:bg-red-50 transition cursor-pointer">
                        অর্ডার মুছুন
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-admin-layout>
