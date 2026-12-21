<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(): View
    {
        return view('admin.categories.index', [
            'title' => 'ক্যাটাগরি',
            'categories' => Category::withCount('courses')->orderBy('order')->orderBy('name')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.categories.form', [
            'title' => 'নতুন ক্যাটাগরি',
            'category' => new Category(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new Category());

        return redirect()->route('admin.categories.index')->with('status', 'ক্যাটাগরি তৈরি করা হয়েছে।');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.form', [
            'title' => 'ক্যাটাগরি সম্পাদনা',
            'category' => $category,
        ]);
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $this->save($request, $category);

        return redirect()->route('admin.categories.index')->with('status', 'ক্যাটাগরি আপডেট করা হয়েছে।');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->courses()->exists()) {
            return back()->withErrors(['category' => 'এই ক্যাটাগরিতে কোর্স আছে বলে মুছে ফেলা যাবে না। আগে কোর্সগুলো অন্য ক্যাটাগরিতে সরান।']);
        }

        $category->delete();

        return back()->with('status', 'ক্যাটাগরি মুছে ফেলা হয়েছে।');
    }

    protected function save(Request $request, Category $category): void
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'order' => ['nullable', 'integer'],
        ], [], ['name' => 'নাম']);

        $slug = Str::slug($data['name']);
        $original = $slug;
        $i = 1;
        while (Category::where('slug', $slug)->where('id', '!=', $category->id)->exists()) {
            $slug = $original . '-' . $i++;
        }

        $category->fill([
            'name' => $data['name'],
            'slug' => $slug,
            'order' => $data['order'] ?? 0,
        ])->save();
    }
}
