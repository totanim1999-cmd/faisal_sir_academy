<x-admin-layout :title="$title">
    <div class="flex items-center justify-between mb-6">
        <p class="text-sm text-slate-500">মোট {{ $posts->total() }}টি পোস্ট</p>
        <a href="{{ route('admin.blog.create') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
            নতুন পোস্ট
        </a>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">পোস্ট</th>
                        <th class="px-6 py-3 font-medium">ট্যাগ</th>
                        <th class="px-6 py-3 font-medium">প্রকাশের তারিখ</th>
                        <th class="px-6 py-3 font-medium">অবস্থা</th>
                        <th class="px-6 py-3 font-medium text-right">অ্যাকশন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($posts as $post)
                        <tr>
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    <img src="{{ $post->image_url }}" alt="" class="h-10 w-14 rounded-lg object-cover shrink-0">
                                    <span class="font-medium text-slate-800">{{ $post->title }}</span>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $post->tag }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $post->published_at?->format('d M, Y') }}</td>
                            <td class="px-6 py-3.5">
                                @if ($post->is_published)
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">প্রকাশিত</span>
                                @else
                                    <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-slate-100 text-slate-600">অপ্রকাশিত</span>
                                @endif
                            </td>
                            <td class="px-6 py-3.5 text-right space-x-3 whitespace-nowrap">
                                <a href="{{ route('blog.show', $post) }}" target="_blank" class="text-slate-500 hover:text-slate-700 font-medium">দেখুন</a>
                                <a href="{{ route('admin.blog.edit', $post) }}" class="text-violet-700 hover:text-violet-800 font-medium">সম্পাদনা</a>
                                <form method="POST" action="{{ route('admin.blog.destroy', $post) }}" class="inline" onsubmit="return confirm('আপনি কি নিশ্চিত?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-700 font-medium cursor-pointer">মুছুন</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">এখনো কোনো পোস্ট নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
</x-admin-layout>
