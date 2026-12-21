<x-admin-layout :title="$title">
    <div class="max-w-2xl space-y-6">
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">ব্যক্তিগত তথ্য</h2>
            <form method="POST" action="{{ route('admin.profile.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">নাম</label>
                    <input type="text" name="name" value="{{ old('name', $admin->name) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('name') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ইমেইল</label>
                    <input type="email" name="email" value="{{ old('email', $admin->email) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('email') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                    তথ্য আপডেট করুন
                </button>
            </form>
        </div>

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <h2 class="font-semibold text-slate-900">পাসওয়ার্ড পরিবর্তন</h2>
            <form method="POST" action="{{ route('admin.profile.password.update') }}" class="mt-5 space-y-5">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">বর্তমান পাসওয়ার্ড</label>
                    <input type="password" name="current_password" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('current_password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                </div>
                <div class="grid sm:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">নতুন পাসওয়ার্ড</label>
                        <input type="password" name="password" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                        @error('password') <p class="mt-1.5 text-xs text-red-500">{{ $message }}</p> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1.5">নিশ্চিত করুন</label>
                        <input type="password" name="password_confirmation" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    </div>
                </div>
                <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition cursor-pointer">
                    পাসওয়ার্ড পরিবর্তন করুন
                </button>
            </form>
        </div>
    </div>
</x-admin-layout>
