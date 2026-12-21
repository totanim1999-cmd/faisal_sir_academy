<x-admin-layout :title="$title">
    <form method="POST" action="{{ route('admin.payment-settings.update') }}" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        {{-- personal numbers --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">পার্সোনাল নম্বর (ম্যানুয়াল Send Money)</h2>
            <p class="mt-1 text-sm text-slate-500">গ্রাহক এই নম্বরে সরাসরি Send Money করবে, তারপর ট্রানজেকশন আইডি দিয়ে অর্ডার করবে। আপনি অ্যাডমিন প্যানেল থেকে অর্ডার যাচাই করে "পরিশোধিত" মার্ক করবেন।</p>

            <div class="mt-5 space-y-4">
                @foreach ([
                    ['key' => 'bkash_personal', 'label' => 'বিকাশ পার্সোনাল নম্বর'],
                    ['key' => 'nagad_personal', 'label' => 'নগদ পার্সোনাল নম্বর'],
                    ['key' => 'rocket_personal', 'label' => 'রকেট পার্সোনাল নম্বর'],
                ] as $field)
                    <div class="flex items-center gap-4">
                        <div class="flex-1">
                            <label class="block text-sm font-medium text-slate-700 mb-1.5">{{ $field['label'] }}</label>
                            <input type="text" name="{{ $field['key'] }}_number" value="{{ old($field['key'] . '_number', $settings->{$field['key'] . '_number'}) }}" placeholder="০১XXXXXXXXX" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        </div>
                        <label class="flex items-center gap-2 text-sm text-slate-600 shrink-0 pt-6 cursor-pointer">
                            <input type="checkbox" name="{{ $field['key'] }}_enabled" value="1" {{ old($field['key'] . '_enabled', $settings->{$field['key'] . '_enabled'}) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                            চালু
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- bkash merchant --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">বিকাশ মার্চেন্ট (Checkout API)</h2>
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="bkash_merchant_enabled" value="1" {{ old('bkash_merchant_enabled', $settings->bkash_merchant_enabled) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    চালু
                </label>
            </div>
            <p class="mt-1 text-sm text-slate-500">bKash থেকে merchant account পেলে এখানে credentials বসিয়ে দিন — স্বয়ংক্রিয় পেমেন্ট চালু হয়ে যাবে।</p>
            <div class="mt-5 grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Username</label>
                    <input type="text" name="bkash_merchant_username" value="{{ old('bkash_merchant_username', $settings->bkash_merchant_username) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Password</label>
                    <input type="password" name="bkash_merchant_password" value="{{ old('bkash_merchant_password', $settings->bkash_merchant_password) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">App Key</label>
                    <input type="text" name="bkash_merchant_app_key" value="{{ old('bkash_merchant_app_key', $settings->bkash_merchant_app_key) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">App Secret</label>
                    <input type="password" name="bkash_merchant_app_secret" value="{{ old('bkash_merchant_app_secret', $settings->bkash_merchant_app_secret) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
            </div>
        </div>

        {{-- nagad merchant --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">নগদ মার্চেন্ট</h2>
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="nagad_merchant_enabled" value="1" {{ old('nagad_merchant_enabled', $settings->nagad_merchant_enabled) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    চালু
                </label>
            </div>
            <div class="mt-5 grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Merchant ID</label>
                    <input type="text" name="nagad_merchant_id" value="{{ old('nagad_merchant_id', $settings->nagad_merchant_id) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div></div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Public Key</label>
                    <textarea name="nagad_merchant_public_key" rows="2" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('nagad_merchant_public_key', $settings->nagad_merchant_public_key) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Private Key</label>
                    <textarea name="nagad_merchant_private_key" rows="2" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('nagad_merchant_private_key', $settings->nagad_merchant_private_key) }}</textarea>
                </div>
            </div>
        </div>

        {{-- sslcommerz --}}
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">SSLCommerz</h2>
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="sslcommerz_enabled" value="1" {{ old('sslcommerz_enabled', $settings->sslcommerz_enabled) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    চালু
                </label>
            </div>
            <div class="mt-5 grid sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Store ID</label>
                    <input type="text" name="sslcommerz_store_id" value="{{ old('sslcommerz_store_id', $settings->sslcommerz_store_id) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">Store Password</label>
                    <input type="password" name="sslcommerz_store_password" value="{{ old('sslcommerz_store_password', $settings->sslcommerz_store_password) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="sslcommerz_sandbox" value="1" {{ old('sslcommerz_sandbox', $settings->sslcommerz_sandbox) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    Sandbox (টেস্ট) মোড
                </label>
            </div>
        </div>

        <button type="submit" class="px-7 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
            সেটিংস সংরক্ষণ করুন
        </button>
    </form>
</x-admin-layout>
