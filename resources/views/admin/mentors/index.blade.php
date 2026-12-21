<x-admin-layout :title="$title">
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">মোট {{ $mentors->total() }}জন শিক্ষক</p>
        <a href="{{ route('admin.mentors.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            নতুন শিক্ষক
        </a>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">ছবি</th>
                        <th class="px-6 py-3 font-medium">নাম</th>
                        <th class="px-6 py-3 font-medium">পদবি</th>
                        <th class="px-6 py-3 font-medium">কোর্স সংখ্যা</th>
                        <th class="px-6 py-3 font-medium">প্রকাশিত</th>
                        <th class="px-6 py-3 font-medium text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($mentors as $mentor)
                        <tr>
                            <td class="px-6 py-3.5">
                                <img src="{{ $mentor->photo_url }}" alt="{{ $mentor->name }}" class="h-10 w-10 rounded-full object-cover ring-1 ring-slate-200">
                            </td>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $mentor->name }}</td>
                            <td class="px-6 py-3.5 text-slate-500">{{ $mentor->designation }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $mentor->courses_count }}</td>
                            <td class="px-6 py-3.5">
                                @if ($mentor->is_published)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700">প্রকাশিত</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-500">অপ্রকাশিত</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.mentors.edit', $mentor) }}" class="text-violet-700 hover:text-violet-800 font-medium">সম্পাদনা</a>
                                <form method="POST" action="{{ route('admin.mentors.destroy', $mentor) }}" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত এই শিক্ষককে মুছে ফেলতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium cursor-pointer">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">এখনো কোনো শিক্ষক যোগ করা হয়নি</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $mentors->links() }}</div>
</x-admin-layout>
