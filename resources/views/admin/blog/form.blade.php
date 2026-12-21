@php $isEdit = $post->exists; @endphp

<x-admin-layout :title="$title">
    <form
        method="POST"
        action="{{ $isEdit ? route('admin.blog.update', $post) : route('admin.blog.store') }}"
        enctype="multipart/form-data"
        class="space-y-6"
    >
        @csrf
        @if ($isEdit) @method('PUT') @endif

        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 sm:p-8">
            <div class="grid sm:grid-cols-2 gap-5">
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">শিরোনাম</label>
                    <input type="text" name="title" value="{{ old('title', $post->title) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">স্লাগ (URL) — খালি রাখলে অটো তৈরি হবে</label>
                    <input type="text" name="slug" value="{{ old('slug', $post->slug) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ট্যাগ / ক্যাটাগরি</label>
                    <input type="text" name="tag" value="{{ old('tag', $post->tag) }}" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">সংক্ষিপ্ত বিবরণ (Excerpt)</label>
                    <textarea name="excerpt" rows="2" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('excerpt', $post->excerpt) }}</textarea>
                </div>
                <div class="sm:col-span-2">
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">বিস্তারিত লেখা</label>
                    <textarea name="body" rows="10" required class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('body', $post->body) }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">লেখক</label>
                    <input type="text" name="author" value="{{ old('author', $post->author ?? 'ফয়সাল স্যার একাডেমি') }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">প্রকাশের তারিখ</label>
                    <input type="date" name="published_at" value="{{ old('published_at', optional($post->published_at)->format('Y-m-d')) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">কভার ছবি</label>
                    <input type="file" name="image" accept="image/*" class="block w-full text-sm text-slate-500 file:mr-4 file:rounded-lg file:border-0 file:bg-violet-50 file:px-4 file:py-2.5 file:text-sm file:font-semibold file:text-violet-700 hover:file:bg-violet-100 cursor-pointer">
                    @if ($post->image)
                        <img src="{{ $post->image_url }}" alt="" class="mt-2 h-16 rounded-lg object-cover">
                    @endif
                </div>
                <div class="flex items-center gap-2 pt-6">
                    <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', $post->is_published ?? true) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    <label for="is_published" class="text-sm text-slate-700">সাইটে প্রকাশিত থাকবে</label>
                </div>
            </div>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="px-7 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                {{ $isEdit ? 'আপডেট করুন' : 'পোস্ট প্রকাশ করুন' }}
            </button>
            <a href="{{ route('admin.blog.index') }}" class="px-7 py-3 rounded-xl text-sm font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50 transition">বাতিল</a>
        </div>
    </form>
</x-admin-layout>
