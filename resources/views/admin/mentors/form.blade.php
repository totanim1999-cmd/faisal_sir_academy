<x-admin-layout :title="$title">
    <div class="max-w-xl">
        <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-7">
            <form method="POST" action="{{ $mentor->exists ? route('admin.mentors.update', $mentor) : route('admin.mentors.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf
                @if ($mentor->exists)
                    @method('PUT')
                @endif

                @if ($mentor->exists)
                    <div class="flex items-center gap-4">
                        <img src="{{ $mentor->photo_url }}" alt="{{ $mentor->name }}" class="h-16 w-16 rounded-full object-cover ring-1 ring-slate-200">
                    </div>
                @endif

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ছবি</label>
                    <input type="file" name="photo" accept="image/*" class="w-full text-sm">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">নাম</label>
                    <input type="text" name="name" value="{{ old('name', $mentor->name) }}" required autofocus class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('name')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">পদবি (যেমন: গণিত শিক্ষক)</label>
                    <input type="text" name="designation" value="{{ old('designation', $mentor->designation) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">অভিজ্ঞতার বছর</label>
                    <input type="number" name="experience_years" value="{{ old('experience_years', $mentor->experience_years) }}" min="0" max="100" placeholder="যেমন: ৯" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                    @error('experience_years')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">শিক্ষকতার বিষয় (কমা দিয়ে আলাদা করুন)</label>
                    <input type="text" name="subjects" value="{{ old('subjects', $mentor->subjects) }}" placeholder="যেমন: গণিত, পদার্থবিজ্ঞান, আইসিটি" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">শিক্ষাগত যোগ্যতা</label>
                    <input type="text" name="qualification" value="{{ old('qualification', $mentor->qualification) }}" placeholder="যেমন: এম.এসসি (গণিত), ঢাকা বিশ্ববিদ্যালয়" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">সংক্ষিপ্ত পরিচিতি</label>
                    <textarea name="short_bio" rows="4" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">{{ old('short_bio', $mentor->short_bio) }}</textarea>
                </div>

                <div>
                    <label class="block text-sm font-medium text-slate-700 mb-1.5">ক্রম (ঐচ্ছিক)</label>
                    <input type="number" name="order" value="{{ old('order', $mentor->order) }}" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
                </div>

                <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
                    <input type="checkbox" name="is_published" value="1" {{ old('is_published', $mentor->exists ? $mentor->is_published : true) ? 'checked' : '' }} class="rounded border-slate-300 text-violet-600 focus:ring-violet-400">
                    প্রকাশিত
                </label>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="inline-flex items-center gap-2 px-6 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                        সংরক্ষণ করুন
                    </button>
                    <a href="{{ route('admin.mentors.index') }}" class="text-sm font-medium text-slate-500 hover:text-slate-700">বাতিল</a>
                </div>
            </form>
        </div>
    </div>
</x-admin-layout>
