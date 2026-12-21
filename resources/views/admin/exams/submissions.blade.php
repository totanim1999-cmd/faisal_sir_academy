<x-admin-layout :title="$title">
    <div class="mb-6 rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm p-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h2 class="font-semibold text-lg text-slate-900">{{ $exam->title }}</h2>
            <p class="text-sm text-slate-500 mt-0.5">{{ $exam->course->title ?? '' }} · মোট সাবমিশন {{ bn_number($submissions->count()) }}টি</p>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('admin.exams.submissions.export.excel', $exam) }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition">Excel</a>
            <a href="{{ route('admin.exams.submissions.export.pdf', $exam) }}" class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 ring-1 ring-slate-200 hover:bg-slate-50 transition">PDF</a>
            @if ($exam->results_published)
                <form method="POST" action="{{ route('admin.exams.unpublish-results', $exam) }}">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 ring-1 ring-slate-200 hover:bg-slate-50 transition cursor-pointer">
                        ফলাফল আড়াল করুন
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('admin.exams.publish-results', $exam) }}">
                    @csrf
                    <button type="submit" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-gradient-brand shadow-lg shadow-violet-200 hover:opacity-95 transition cursor-pointer">
                        ফলাফল প্রকাশ করুন
                    </button>
                </form>
            @endif
        </div>
    </div>

    <div class="rounded-2xl bg-white ring-1 ring-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-left text-slate-500 border-b border-slate-100">
                        <th class="px-6 py-3 font-medium">র‍্যাংক</th>
                        <th class="px-6 py-3 font-medium">শিক্ষার্থী</th>
                        <th class="px-6 py-3 font-medium">নম্বর</th>
                        <th class="px-6 py-3 font-medium">শতাংশ</th>
                        <th class="px-6 py-3 font-medium">সাবমিট করেছেন</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($submissions as $submission)
                        <tr>
                            <td class="px-6 py-3.5 font-semibold text-slate-700">{{ bn_number($loop->iteration) }}</td>
                            <td class="px-6 py-3.5">
                                <p class="font-medium text-slate-800">{{ $submission->user->name ?? '—' }}</p>
                                <p class="text-xs text-slate-500">{{ $submission->user->email ?? '' }}</p>
                            </td>
                            <td class="px-6 py-3.5 text-slate-700 font-semibold">{{ bn_number($submission->score) }} / {{ bn_number($submission->total) }}</td>
                            <td class="px-6 py-3.5 text-slate-600">{{ bn_number(round($submission->total ? $submission->score / $submission->total * 100 : 0)) }}%</td>
                            <td class="px-6 py-3.5 text-slate-500 text-xs">{{ bn_number($submission->submitted_at->format('d M, Y h:i A')) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-8 text-center text-slate-400">এখনো কেউ পরীক্ষা দেয়নি</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-admin-layout>
