<x-admin-layout :title="$title">
    <div class="flex items-center justify-between mb-6 gap-4">
        <p class="text-sm text-slate-500">মোট {{ $students->total() }} জন শিক্ষার্থী</p>
        <div class="flex items-center gap-3 flex-1 max-w-xl">
            <form method="GET" class="flex-1">
                <input type="text" name="q" value="{{ $search }}" placeholder="নাম, ইমেইল, ফোন বা রেজিস্ট্রেশন নম্বর দিয়ে খুঁজুন" class="w-full rounded-xl ring-1 ring-slate-200 px-4 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-violet-400">
            </form>
            <a href="{{ route('admin.students.export.excel', request()->query()) }}" class="shrink-0 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition">Excel</a>
            <a href="{{ route('admin.students.export.pdf', request()->query()) }}" class="shrink-0 px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition">PDF</a>
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">রেজিস্ট্রেশন নম্বর</th>
                        <th class="px-6 py-3 font-medium">নাম</th>
                        <th class="px-6 py-3 font-medium">ইমেইল</th>
                        <th class="px-6 py-3 font-medium">ফোন</th>
                        <th class="px-6 py-3 font-medium">কোর্স সংখ্যা</th>
                        <th class="px-6 py-3 font-medium">রেজিস্ট্রেশনের তারিখ</th>
                        <th class="px-6 py-3 font-medium text-right"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-6 py-3.5 text-slate-600 font-mono text-xs">{{ $student->registration_number ?? '—' }}</td>
                            <td class="px-6 py-3.5 font-medium text-slate-800">{{ $student->name }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $student->email }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $student->phone ?? '—' }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ $student->enrollments_count }}</td>
                            <td class="px-6 py-3.5 text-slate-500 text-xs">{{ $student->created_at->format('d M, Y — h:i A') }}</td>
                            <td class="px-6 py-3.5 text-right">
                                <a href="{{ route('admin.students.show', $student) }}" class="text-violet-700 hover:text-violet-800 font-medium">বিস্তারিত</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-6 py-8 text-center text-slate-400">কোনো শিক্ষার্থী নেই</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">{{ $students->links() }}</div>
</x-admin-layout>
