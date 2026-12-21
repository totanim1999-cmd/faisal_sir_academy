<?php

namespace App\Exports;

use App\Models\Exam;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExamSubmissionsExport implements FromCollection, WithHeadings
{
    public function __construct(protected Exam $exam) {}

    public function collection(): Collection
    {
        return $this->exam->submissions()->with('user')->orderByDesc('score')->get()
            ->values()
            ->map(fn ($submission, $index) => [
                'rank' => $index + 1,
                'name' => $submission->user->name ?? '—',
                'email' => $submission->user->email ?? '',
                'phone' => $submission->user->phone ?? '',
                'score' => $submission->score,
                'total' => $submission->total,
                'percentage' => $submission->total ? round($submission->score / $submission->total * 100) : 0,
                'submitted_at' => $submission->submitted_at->format('d M, Y h:i A'),
            ]);
    }

    public function headings(): array
    {
        return ['র‍্যাংক', 'নাম', 'ইমেইল', 'ফোন', 'প্রাপ্ত নম্বর', 'মোট নম্বর', 'শতাংশ', 'সাবমিট করেছেন'];
    }
}
