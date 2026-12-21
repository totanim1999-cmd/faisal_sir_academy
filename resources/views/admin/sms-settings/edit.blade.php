<x-admin-layout :title="$title">
    <div class="max-w-3xl space-y-6">
        <form method="POST" action="{{ route('admin.sms-settings.update') }}" class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            @csrf
            @method('PUT')

            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">Bulk SMS BD</h2>
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="is_enabled" value="1" {{ old('is_enabled', $settings->is_enabled) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    চালু
                </label>
            </div>
            <p class="mt-1 text-sm text-slate-500">রেজিস্ট্রেশনের সময় OTP পাঠাতে Bulk SMS BD একাউন্টের API Key ও Sender ID এখানে বসান। চালু না করা পর্যন্ত OTP শুধু সার্ভার লগে দেখা যাবে (টেস্টিং এর জন্য)।</p>

            <div class="mt-5 grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">API Key</label>
                    <input type="text" name="api_key" value="{{ old('api_key', $settings->api_key) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Sender ID</label>
                    <input type="text" name="sender_id" value="{{ old('sender_id', $settings->sender_id) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
            </div>

            <button type="submit" class="mt-6 px-7 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                সেটিংস সংরক্ষণ করুন
            </button>
        </form>

        <form method="POST" action="{{ route('admin.sms-settings.test') }}" class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            @csrf
            <h2 class="font-semibold text-slate-900">টেস্ট এসএমএস পাঠান</h2>
            <p class="mt-1 text-sm text-slate-500">সেটিংস সংরক্ষণের পর এখানে একটি নম্বর দিয়ে যাচাই করুন কাজ করছে কিনা।</p>
            <div class="mt-4 flex flex-col sm:flex-row gap-3">
                <input type="text" name="test_phone" placeholder="০১XXXXXXXXX" value="{{ old('test_phone') }}" class="flex-1 rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition cursor-pointer shrink-0">
                    টেস্ট পাঠান
                </button>
            </div>
        </form>
    </div>
</x-admin-layout>
