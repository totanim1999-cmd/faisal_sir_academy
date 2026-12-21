<x-admin-layout :title="$title">
    <p class="text-sm text-slate-500 mb-6">মোট {{ $messages->total() }}টি মেসেজ</p>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">নাম</th>
                        <th class="px-6 py-3 font-medium">ইমেইল</th>
                        <th class="px-6 py-3 font-medium">বিষয়</th>
                        <th class="px-6 py-3 font-medium">তারিখ</th>
                        <th class="px-6 py-3 font-medium"></th>
                        <th class="px-6 py-3 font-medium text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($messages as $message)
                        <tr class="{{ $message->is_read ? '' : 'bg-violet-50/40' }}">
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $message->name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $message->email }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $message->subject ?: '—' }}</td>
                            <td class="px-6 py-3.5 text-slate-500 text-xs">{{ $message->created_at->format('d M, Y') }}</td>
                            <td class="px-6 py-3.5">
                                @unless ($message->is_read)
                                    <span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-violet-100 text-violet-700">নতুন</span>
                                @endunless
                            </td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.messages.show', $message) }}" class="text-violet-700 hover:text-violet-800 font-medium">দেখুন</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">কোনো মেসেজ নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $messages->links() }}</div>
</x-admin-layout>
