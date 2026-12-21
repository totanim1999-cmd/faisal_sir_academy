<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseCurriculumLesson;
use App\Models\LessonMaterial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LessonMaterialController extends Controller
{
    public function store(Request $request, Course $course, CourseCurriculumLesson $lesson): RedirectResponse
    {
        abort_unless($lesson->module->course_id === $course->id, 404);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'file' => ['required', 'file', 'mimes:pdf', 'max:10240'],
        ], [], ['title' => 'শিরোনাম', 'file' => 'পিডিএফ ফাইল']);

        $path = $request->file('file')->store('lesson-materials', 'public');

        LessonMaterial::create([
            'lesson_id' => $lesson->id,
            'title' => $data['title'],
            'file_path' => $path,
        ]);

        return back()->with('status', 'পিডিএফ যোগ করা হয়েছে।');
    }

    public function destroy(Course $course, LessonMaterial $material): RedirectResponse
    {
        abort_unless($material->lesson->module->course_id === $course->id, 404);

        \Illuminate\Support\Facades\Storage::disk('public')->delete($material->file_path);
        $material->delete();

        return back()->with('status', 'পিডিএফ মুছে ফেলা হয়েছে।');
    }
}
