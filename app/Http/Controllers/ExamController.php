<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Exam;
use App\Models\ExamSubmission;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ExamController extends Controller
{
    public function index(Course $course): View
    {
        abort_unless($course->isEnrolledBy(Auth::user()), 403, 'এই কোর্সের পরীক্ষা দেখার জন্য আপনাকে কোর্সটি কিনতে হবে।');

        $exams = $course->exams()->where('is_published', true)->withCount('questions')->latest()->get();
        $user = Auth::user();
        $submissions = ExamSubmission::where('user_id', $user->id)
            ->whereIn('exam_id', $exams->pluck('id'))
            ->get()
            ->keyBy('exam_id');

        return view('student.exams.index', [
            'title' => 'পরীক্ষাসমূহ — ' . $course->title,
            'course' => $course,
            'exams' => $exams,
            'submissions' => $submissions,
        ]);
    }

    public function take(Exam $exam): View|RedirectResponse
    {
        $user = Auth::user();
        $course = $exam->course;

        abort_unless($course->isEnrolledBy($user), 403, 'এই পরীক্ষা দেওয়ার জন্য আপনাকে কোর্সটি কিনতে হবে।');
        abort_unless($exam->is_published, 404);

        if ($exam->submissionFor($user)) {
            return redirect()->route('exams.result', $exam)->with('status', 'আপনি ইতিমধ্যে এই পরীক্ষা সম্পন্ন করেছেন।');
        }

        return view('student.exams.take', [
            'title' => $exam->title,
            'exam' => $exam->load('questions'),
            'course' => $course,
        ]);
    }

    public function submit(Request $request, Exam $exam): RedirectResponse
    {
        $user = Auth::user();
        $course = $exam->course;

        abort_unless($course->isEnrolledBy($user), 403);
        abort_unless($exam->is_published, 404);

        if ($exam->submissionFor($user)) {
            return redirect()->route('exams.result', $exam);
        }

        $questions = $exam->questions;
        $answers = $request->input('answers', []);

        $score = 0;
        $saved = [];
        foreach ($questions as $question) {
            $selected = isset($answers[$question->id]) ? (int) $answers[$question->id] : null;
            $saved[$question->id] = $selected;
            if ($selected === (int) $question->correct_option) {
                $score++;
            }
        }

        ExamSubmission::create([
            'exam_id' => $exam->id,
            'user_id' => $user->id,
            'answers' => $saved,
            'score' => $score,
            'total' => $questions->count(),
            'submitted_at' => now(),
        ]);

        return redirect()->route('exams.result', $exam)->with('status', 'পরীক্ষা সাবমিট করা হয়েছে।');
    }

    public function result(Exam $exam): View
    {
        $user = Auth::user();
        abort_unless($exam->course->isEnrolledBy($user), 403);

        $submission = $exam->submissionFor($user) ?? ExamSubmission::where('exam_id', $exam->id)->where('user_id', $user->id)->first();
        abort_unless($submission, 404);

        return view('student.exams.result', [
            'title' => $exam->title . ' — ফলাফল',
            'exam' => $exam,
            'submission' => $submission,
        ]);
    }
}
