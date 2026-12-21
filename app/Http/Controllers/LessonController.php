<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CourseCurriculumLesson;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function show(Course $course, CourseCurriculumLesson $lesson): View
    {
        abort_unless($lesson->module->course_id === $course->id, 404);

        $isEnrolled = $course->isEnrolledBy(Auth::user());
        abort_unless($isEnrolled || $lesson->is_free, 403, 'এই কোর্সের লেসন দেখার জন্য আপনাকে কোর্সটি কিনতে হবে।');

        $course->load(['curriculumModules.lessons']);
        $lesson->load('materials');

        return view('student.lesson', [
            'title' => $lesson->title . ' — ' . $course->title,
            'course' => $course,
            'lesson' => $lesson,
            'isEnrolled' => $isEnrolled,
        ]);
    }
}
