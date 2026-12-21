<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mentor;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class MentorController extends Controller
{
    public function index(): View
    {
        return view('admin.mentors.index', [
            'title' => 'শিক্ষকগণ',
            'mentors' => Mentor::withCount('courses')->orderBy('order')->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.mentors.form', [
            'title' => 'নতুন শিক্ষক',
            'mentor' => new Mentor(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new Mentor());

        return redirect()->route('admin.mentors.index')->with('status', 'শিক্ষক যোগ করা হয়েছে।');
    }

    public function edit(Mentor $mentor): View
    {
        return view('admin.mentors.form', [
            'title' => 'শিক্ষক সম্পাদনা',
            'mentor' => $mentor,
        ]);
    }

    public function update(Request $request, Mentor $mentor): RedirectResponse
    {
        $this->save($request, $mentor);

        return redirect()->route('admin.mentors.index')->with('status', 'শিক্ষকের তথ্য আপডেট করা হয়েছে।');
    }

    public function destroy(Mentor $mentor): RedirectResponse
    {
        if ($mentor->courses()->exists()) {
            return back()->withErrors(['mentor' => 'এই শিক্ষকের সাথে কোর্স যুক্ত আছে বলে মুছে ফেলা যাবে না। আগে কোর্সগুলো থেকে শিক্ষক সরান।']);
        }

        $mentor->delete();

        return back()->with('status', 'শিক্ষক মুছে ফেলা হয়েছে।');
    }

    protected function save(Request $request, Mentor $mentor): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'designation' => ['nullable', 'string', 'max:150'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:100'],
            'subjects' => ['nullable', 'string', 'max:255'],
            'qualification' => ['nullable', 'string', 'max:255'],
            'short_bio' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:4096'],
            'is_published' => ['nullable', 'boolean'],
            'order' => ['nullable', 'integer'],
        ], [], ['name' => 'নাম']);

        $slug = Str::slug($data['name']);
        $original = $slug;
        $i = 1;
        while (Mentor::where('slug', $slug)->where('id', '!=', $mentor->id)->exists()) {
            $slug = $original.'-'.$i++;
        }

        $mentor->fill([
            'name' => $data['name'],
            'slug' => $slug,
            'designation' => $data['designation'] ?? null,
            'experience_years' => $data['experience_years'] ?? null,
            'subjects' => $data['subjects'] ?? null,
            'qualification' => $data['qualification'] ?? null,
            'short_bio' => $data['short_bio'] ?? null,
            'is_published' => $request->boolean('is_published'),
            'order' => $data['order'] ?? 0,
        ]);

        if ($request->hasFile('photo')) {
            $mentor->photo = $request->file('photo')->store('mentors', 'public');
        }

        $mentor->save();
    }
}
