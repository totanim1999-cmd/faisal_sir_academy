<x-admin-layout :title="$title">
    <form method="POST" action="{{ route('admin.site-settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-6">
        @csrf
        @method('PUT')

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">সাইট পরিচিতি</h2>
            <div class="mt-5 grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">সাইটের নাম</label>
                    <input type="text" name="site_name" value="{{ old('site_name', $settings->site_name) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ট্যাগলাইন</label>
                    <input type="text" name="tagline" value="{{ old('tagline', $settings->tagline) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">মেটা বিবরণ (SEO)</label>
                    <textarea name="meta_description" rows="2" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('meta_description', $settings->meta_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">লোগো</label>
                    <input type="file" name="logo" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-violet-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-violet-700 hover:file:bg-violet-100 cursor-pointer">
                    <img src="{{ $settings->logo_url }}" alt="" class="mt-3 h-12 rounded-lg bg-slate-900 p-2 object-contain">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ফেভিকন (ব্রাউজার ট্যাব আইকন)</label>
                    <input type="file" name="favicon" accept="image/png,image/jpeg,image/svg+xml,image/x-icon" class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-violet-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-violet-700 hover:file:bg-violet-100 cursor-pointer">
                    @if ($settings->favicon_url)
                        <img src="{{ $settings->favicon_url }}" alt="" class="mt-3 h-12 w-12 rounded-lg ring-1 ring-slate-200 bg-white p-2 object-contain">
                    @else
                        <p class="mt-3 text-xs text-slate-400">এখনো কাস্টম ফেভিকন যোগ করা হয়নি — ডিফল্ট ফেভিকন ব্যবহার হচ্ছে।</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">যোগাযোগ তথ্য</h2>
            <div class="mt-5 grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ইমেইল</label>
                    <input type="email" name="contact_email" value="{{ old('contact_email', $settings->contact_email) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ফোন নম্বর</label>
                    <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings->contact_phone) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">অতিরিক্ত ফোন নম্বর (ঐচ্ছিক)</label>
                    <input type="text" name="contact_phone_2" value="{{ old('contact_phone_2', $settings->contact_phone_2) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ঠিকানা</label>
                    <input type="text" name="contact_address" value="{{ old('contact_address', $settings->contact_address) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">হোয়াটসঅ্যাপ ফ্লোটিং বাটন</h2>
            <p class="mt-1 text-sm text-slate-500">নম্বর দিলে সাইটের সব পেজে একটি ফ্লোটিং হোয়াটসঅ্যাপ আইকন দেখাবে। খালি রাখলে আইকন দেখাবে না।</p>
            <div class="mt-5 grid sm:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">হোয়াটসঅ্যাপ নম্বর (কান্ট্রি কোডসহ)</label>
                    <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings->whatsapp_number) }}" placeholder="৮৮০১XXXXXXXXX" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">আইকনের অবস্থান</label>
                    <select name="whatsapp_position" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        <option value="right" {{ old('whatsapp_position', $settings->whatsapp_position) === 'right' ? 'selected' : '' }}>ডান পাশ</option>
                        <option value="left" {{ old('whatsapp_position', $settings->whatsapp_position) === 'left' ? 'selected' : '' }}>বাম পাশ</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">সোশ্যাল মিডিয়া লিংক</h2>
            <div class="mt-5 grid sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ফেসবুক</label>
                    <input type="text" name="facebook_url" value="{{ old('facebook_url', $settings->facebook_url) }}" placeholder="https://facebook.com/..." class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ইউটিউব</label>
                    <input type="text" name="youtube_url" value="{{ old('youtube_url', $settings->youtube_url) }}" placeholder="https://youtube.com/@..." class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ইনস্টাগ্রাম</label>
                    <input type="text" name="instagram_url" value="{{ old('instagram_url', $settings->instagram_url) }}" placeholder="https://instagram.com/..." class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">ফুটার</h2>
            <div class="mt-5 grid gap-5">
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ফুটার বিবরণ</label>
                    <textarea name="footer_description" rows="2" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('footer_description', $settings->footer_description) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">কপিরাইট টেক্সট (© {{ date('Y') }} এর পরে যা দেখাবে)</label>
                    <input type="text" name="copyright_text" value="{{ old('copyright_text', $settings->copyright_text) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
            </div>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <h2 class="font-semibold text-slate-900">ঘোষণা ব্যানার</h2>
                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="announcement_enabled" value="1" {{ old('announcement_enabled', $settings->announcement_enabled) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    চালু
                </label>
            </div>
            <div class="mt-5">
                <label class="block text-sm font-medium text-slate-700 mb-1.5">টেক্সট (হোম পেজের উপরে ব্যানারে দেখাবে)</label>
                <input type="text" name="announcement_text" value="{{ old('announcement_text', $settings->announcement_text) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </div>
        </div>

        <button type="submit" class="px-7 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
            সেটিংস সংরক্ষণ করুন
        </button>
    </form>
</x-admin-layout>
