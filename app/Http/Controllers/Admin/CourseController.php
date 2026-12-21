<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Mentor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', [
            'title' => 'কোর্সসমূহ',
            'courses' => Course::with('category')->orderBy('order')->orderByDesc('id')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.form', [
            'title' => 'নতুন কোর্স',
            'course' => new Course(['learningPoints' => collect(), 'curriculumModules' => collect(), 'reviews' => collect(), 'mentors' => collect()]),
            'categories' => Category::orderBy('name')->get(),
            'mentors' => Mentor::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = new Course();
        $this->save($request, $course);

        return redirect()->route('admin.courses.edit', $course)->with('status', 'কোর্স তৈরি করা হয়েছে। এখন লেসনের পিডিএফ যোগ করতে পারবেন।');
    }

    public function edit(Course $course): View
    {
        $course->load(['learningPoints', 'curriculumModules.lessons.materials', 'reviews', 'mentors']);

        return view('admin.courses.form', [
            'title' => 'কোর্স সম্পাদনা',
            'course' => $course,
            'categories' => Category::orderBy('name')->get(),
            'mentors' => Mentor::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $this->save($request, $course);

        return redirect()->route('admin.courses.edit', $course)->with('status', 'কোর্স আপডেট করা হয়েছে।');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return back()->with('status', 'কোর্স মুছে ফেলা হয়েছে।');
    }

    protected function save(Request $request, Course $course): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'mentor_ids' => ['nullable', 'array'],
            'mentor_ids.*' => ['exists:mentors,id'],
            'description' => ['nullable', 'string'],
            'level' => ['nullable', 'string', 'max:255'],
            'duration' => ['nullable', 'string', 'max:100'],
            'schedule' => ['nullable', 'string', 'max:255'],
            'intro_video_url' => ['nullable', 'string', 'max:500'],
            'facebook_group_link' => ['nullable', 'string', 'max:500'],
            'whatsapp_group_link' => ['nullable', 'string', 'max:500'],
            'lessons_label' => ['nullable', 'string', 'max:100'],
            'students_label' => ['nullable', 'string', 'max:100'],
            'rating' => ['nullable', 'string', 'max:10'],
            'price' => ['required', 'integer', 'min:0'],
            'old_price' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', 'max:4096'],
            'badge' => ['nullable', 'string', 'max:100'],
            'is_published' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer'],
            'learning_points' => ['nullable', 'array'],
            'learning_points.*' => ['nullable', 'string'],
            'modules' => ['nullable', 'array'],
            'modules.*.id' => ['nullable', 'integer'],
            'modules.*.title' => ['nullable', 'string'],
            'modules.*.lessons' => ['nullable', 'array'],
            'modules.*.lessons.*.id' => ['nullable', 'integer'],
            'modules.*.lessons.*.title' => ['nullable', 'string'],
            'modules.*.lessons.*.video_url' => ['nullable', 'string', 'max:500'],
            'modules.*.lessons.*.is_free' => ['nullable', 'boolean'],
            'reviews' => ['nullable', 'array'],
            'reviews.*.name' => ['nullable', 'string'],
            'reviews.*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],
            'reviews.*.text' => ['nullable', 'string'],
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['title']);
        $original = $slug;
        $i = 1;
        while (Course::where('slug', $slug)->where('id', '!=', $course->id)->exists()) {
            $slug = $original . '-' . $i++;
        }

        $course->fill([
            'title' => $data['title'],
            'slug' => $slug,
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'level' => $data['level'] ?? null,
            'duration' => $data['duration'] ?? null,
            'schedule' => $data['schedule'] ?? null,
            'intro_video_url' => $data['intro_video_url'] ?? null,
            'facebook_group_link' => $data['facebook_group_link'] ?? null,
            'whatsapp_group_link' => $data['whatsapp_group_link'] ?? null,
            'lessons_label' => $data['lessons_label'] ?? null,
            'students_label' => $data['students_label'] ?? null,
            'rating' => $data['rating'] ?? '৫.০',
            'price' => $data['price'],
            'old_price' => $data['old_price'] ?? null,
            'badge' => $data['badge'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'order' => $data['order'] ?? 0,
        ]);

        if ($request->hasFile('image')) {
            $course->image = $request->file('image')->store('courses', 'public');
        }

        $course->save();

        $course->mentors()->sync($data['mentor_ids'] ?? []);

        // sync learning points
        $course->learningPoints()->delete();
        foreach (array_values(array_filter($data['learning_points'] ?? [])) as $index => $point) {
            $course->learningPoints()->create(['point' => $point, 'order' => $index]);
        }

        // sync curriculum modules + lessons (ID-aware: update in place so lesson videos/materials aren't lost)
        $submittedModuleIds = [];
        $submittedLessonIds = [];

        foreach (($data['modules'] ?? []) as $mIndex => $moduleData) {
            if (empty($moduleData['title'])) {
                continue;
            }

            $moduleId = $moduleData['id'] ?? null;
            $module = $moduleId ? $course->curriculumModules()->find($moduleId) : null;
            if (! $module) {
                $module = $course->curriculumModules()->make();
            }
            $module->title = $moduleData['title'];
            $module->order = $mIndex;
            $module->save();
            $submittedModuleIds[] = $module->id;

            foreach (($moduleData['lessons'] ?? []) as $lIndex => $lessonData) {
                if (empty($lessonData['title'])) {
                    continue;
                }

                $lessonId = $lessonData['id'] ?? null;
                $lesson = $lessonId ? $module->lessons()->find($lessonId) : null;
                if (! $lesson) {
                    $lesson = $module->lessons()->make();
                }
                $lesson->title = $lessonData['title'];
                $lesson->video_url = $lessonData['video_url'] ?? null;
                $lesson->is_free = ! empty($lessonData['is_free']);
                $lesson->order = $lIndex;
                $lesson->save();
                $submittedLessonIds[] = $lesson->id;
            }
        }

        // remove modules/lessons that were deleted in the form
        $course->curriculumModules()->whereNotIn('id', $submittedModuleIds ?: [0])->delete();
        foreach ($course->curriculumModules as $module) {
            $module->lessons()->whereNotIn('id', $submittedLessonIds ?: [0])->delete();
        }

        // sync reviews
        $course->reviews()->delete();
        foreach (($data['reviews'] ?? []) as $review) {
            if (empty($review['name']) || empty($review['text'])) {
                continue;
            }
            $course->reviews()->create([
                'name' => $review['name'],
                'rating' => $review['rating'] ?? 5,
                'text' => $review['text'],
            ]);
        }
    }
}
