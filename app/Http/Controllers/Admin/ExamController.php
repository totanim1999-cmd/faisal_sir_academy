<?php

namespace App\Http\Controllers\Admin;

use App\Exports\ExamSubmissionsExport;
use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Exam;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;

class ExamController extends Controller
{
    public function index(): View
    {
        return view('admin.exams.index', [
            'title' => 'পরীক্ষাসমূহ',
            'exams' => Exam::with('course')->withCount(['questions', 'submissions'])->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.exams.form', [
            'title' => 'নতুন পরীক্ষা',
            'exam' => new Exam(['questions' => collect()]),
            'courses' => Course::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $exam = new Exam();
        $this->save($request, $exam);

        return redirect()->route('admin.exams.index')->with('status', 'পরীক্ষা তৈরি করা হয়েছে।');
    }

    public function edit(Exam $exam): View
    {
        $exam->load('questions');

        return view('admin.exams.form', [
            'title' => 'পরীক্ষা সম্পাদনা',
            'exam' => $exam,
            'courses' => Course::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Exam $exam): RedirectResponse
    {
        $this->save($request, $exam);

        return redirect()->route('admin.exams.index')->with('status', 'পরীক্ষা আপডেট করা হয়েছে।');
    }

    public function destroy(Exam $exam): RedirectResponse
    {
        $exam->delete();

        return back()->with('status', 'পরীক্ষা মুছে ফেলা হয়েছে।');
    }

    public function submissions(Exam $exam): View
    {
        return view('admin.exams.submissions', [
            'title' => $exam->title . ' — ফলাফল',
            'exam' => $exam,
            'submissions' => $exam->submissions()->with('user')->orderByDesc('score')->get(),
        ]);
    }

    public function exportSubmissionsExcel(Exam $exam)
    {
        return Excel::download(new ExamSubmissionsExport($exam), 'exam-'.$exam->id.'-results.xlsx');
    }

    public function exportSubmissionsPdf(Exam $exam): Response
    {
        $submissions = $exam->submissions()->with('user')->orderByDesc('score')->get();

        return Pdf::loadView('admin.exams.submissions-pdf', [
            'exam' => $exam,
            'submissions' => $submissions,
        ])->download('exam-'.$exam->id.'-results.pdf');
    }

    public function publishResults(Exam $exam): RedirectResponse
    {
        $exam->update(['results_published' => true]);

        return back()->with('status', 'ফলাফল শিক্ষার্থীদের জন্য প্রকাশ করা হয়েছে।');
    }

    public function unpublishResults(Exam $exam): RedirectResponse
    {
        $exam->update(['results_published' => false]);

        return back()->with('status', 'ফলাফল আড়াল করা হয়েছে।');
    }

    protected function save(Request $request, Exam $exam): void
    {
        $data = $request->validate([
            'course_id' => ['required', 'exists:courses,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'duration_minutes' => ['nullable', 'integer', 'min:1'],
            'is_published' => ['nullable', 'boolean'],
            'questions' => ['required', 'array', 'min:1'],
            'questions.*.id' => ['nullable', 'integer'],
            'questions.*.question' => ['required', 'string'],
            'questions.*.options' => ['required', 'array', 'min:2'],
            'questions.*.options.*' => ['required', 'string'],
            'questions.*.correct_option' => ['required', 'integer', 'min:0'],
        ], [], [
            'course_id' => 'কোর্স',
            'title' => 'শিরোনাম',
        ]);

        $exam->fill([
            'course_id' => $data['course_id'],
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'duration_minutes' => $data['duration_minutes'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ]);
        $exam->save();

        $submittedIds = [];
        foreach ($data['questions'] as $qIndex => $q) {
            $options = array_values(array_filter($q['options'], fn ($o) => trim($o) !== ''));
            if (empty($options) || $q['correct_option'] >= count($options)) {
                continue;
            }

            $questionId = $q['id'] ?? null;
            $question = $questionId ? $exam->questions()->find($questionId) : null;
            if (! $question) {
                $question = $exam->questions()->make();
            }
            $question->question = $q['question'];
            $question->options = $options;
            $question->correct_option = $q['correct_option'];
            $question->order = $qIndex;
            $question->save();
            $submittedIds[] = $question->id;
        }

        $exam->questions()->whereNotIn('id', $submittedIds ?: [0])->delete();
    }
}
