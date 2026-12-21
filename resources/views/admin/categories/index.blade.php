<x-admin-layout :title="$title">
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">মোট {{ $categories->total() }}টি ক্যাটাগরি</p>
        <a href="{{ route('admin.categories.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            নতুন ক্যাটাগরি
        </a>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">নাম</th>
                        <th class="px-6 py-3 font-medium">স্লাগ</th>
                        <th class="px-6 py-3 font-medium">ক্রম</th>
                        <th class="px-6 py-3 font-medium">কোর্স সংখ্যা</th>
                        <th class="px-6 py-3 font-medium text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $category->name }}</td>
                            <td class="px-6 py-3.5 text-slate-500">{{ $category->slug }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $category->order }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $category->courses_count }}</td>
                            <td class="px-6 py-3.5 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="text-violet-700 hover:text-violet-800 font-medium">সম্পাদনা</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত এই ক্যাটাগরিটি মুছে ফেলতে চান?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium cursor-pointer">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">এখনো কোনো ক্যাটাগরি যোগ করা হয়নি</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $categories->links() }}</div>
</x-admin-layout>
