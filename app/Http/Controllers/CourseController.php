<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('order')->orderBy('name')->get();
        $selectedCategory = $categories->firstWhere('slug', $request->query('category'));

        $courses = Course::with(['category', 'activeCoupon'])
            ->where('is_published', true)
            ->when($selectedCategory, fn ($query) => $query->where('category_id', $selectedCategory->id))
            ->orderBy('order')
            ->paginate(9)
            ->withQueryString();

        return view('courses', [
            'courses' => $courses,
            'categories' => $categories,
            'selectedCategory' => $selectedCategory,
            'title' => 'কোর্সসমূহ — ফয়সাল স্যার একাডেমি',
        ]);
    }

    public function show(Course $course): View
    {
        abort_unless($course->is_published, 404);

        $course->load([
            'category',
            'mentors',
            'activeCoupon',
            'learningPoints',
            'curriculumModules.lessons',
            'reviews',
            'exams' => fn ($q) => $q->where('is_published', true),
        ]);
        $isEnrolled = $course->isEnrolledBy(Auth::user());

        return view('course-detail', [
            'course' => $course,
            'isEnrolled' => $isEnrolled,
            'firstLesson' => $isEnrolled ? $course->curriculumModules->first()?->lessons->first() : null,
            'title' => $course->title . ' — ফয়সাল স্যার একাডেমি',
            'description' => $course->description,
        ]);
    }
}
