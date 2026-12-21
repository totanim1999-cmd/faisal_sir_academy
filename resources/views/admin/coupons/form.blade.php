@php $isEdit = $coupon->exists; @endphp

<x-admin-layout :title="$title">
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.coupons.update', $coupon) : route('admin.coupons.store') }}"
        class="max-w-xl space-y-6"
    >
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8 space-y-5">
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">কুপন কোড</label>
                <input type="text" name="code" value="{{ old('code', $coupon->code) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm uppercase focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">নির্দিষ্ট কোর্স (ঐচ্ছিক — খালি রাখলে সব কোর্সে প্রযোজ্য)</label>
                <select name="course_id" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    <option value="">সব কোর্সে প্রযোজ্য</option>
                    @foreach ($courses as $c)
                        <option value="{{ $c->id }}" @selected(old('course_id', $coupon->course_id) == $c->id)>{{ $c->title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ছাড়ের ধরন</label>
                    <select name="discount_type" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <option value="percent" {{ old('discount_type', $coupon->discount_type) === 'percent' ? 'selected' : '' }}>শতাংশ (%)</option>
                        <option value="fixed" {{ old('discount_type', $coupon->discount_type) === 'fixed' ? 'selected' : '' }}>নির্দিষ্ট টাকা (৳)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ছাড়ের পরিমাণ</label>
                    <input type="number" name="discount_value" value="{{ old('discount_value', $coupon->discount_value) }}" required min="1" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-slate-700 mb-1.5">মেয়াদ শেষের তারিখ (ঐচ্ছিক)</label>
                <input type="date" name="expires_at" value="{{ old('expires_at', optional($coupon->expires_at)->format('Y-m-d')) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active" value="1" {{ old('is_active', $coupon->is_active ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                <label for="is_active" class="text-sm text-slate-700">সক্রিয়</label>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-7 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                {{ $isEdit ? 'আপডেট করুন' : 'কুপন তৈরি করুন' }}
            </button>
            <a href="{{ route('admin.coupons.index') }}" class="px-7 py-3 rounded-xl text-sm font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50 transition">বাতিল</a>
        </div>
    </form>
</x-admin-layout>
