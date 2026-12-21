<x-admin-layout :title="$title">
    <div class="max-w-xl">
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-7">
            <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" class="space-y-5">
                @csrf
                @if ($category->exists)
                    @method('PUT')
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">নাম</label>
                    <input type="text" name="name" value="{{ old('name', $category->name) }}" required autofocus class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ক্রম (ঐচ্ছিক)</label>
                    <input type="number" name="order" value="{{ old('order', $category->order) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                        সংরক্ষণ করুন
                    </button>
                    <a href="{{ route('admin.categories.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
