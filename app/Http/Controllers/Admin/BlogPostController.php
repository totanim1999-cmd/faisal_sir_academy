<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    public function index(): View
    {
        return view('admin.blog.index', [
            'title' => 'ব্লগ পোস্ট',
            'posts' => BlogPost::latest('published_at')->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.form', [
            'title' => 'নতুন ব্লগ পোস্ট',
            'post' => new BlogPost(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->save($request, new BlogPost());

        return redirect()->route('admin.blog.index')->with('status', 'পোস্ট তৈরি করা হয়েছে।');
    }

    public function edit(BlogPost $post): View
    {
        return view('admin.blog.form', [
            'title' => 'পোস্ট সম্পাদনা',
            'post' => $post,
        ]);
    }

    public function update(Request $request, BlogPost $post): RedirectResponse
    {
        $this->save($request, $post);

        return redirect()->route('admin.blog.index')->with('status', 'পোস্ট আপডেট করা হয়েছে।');
    }

    public function destroy(BlogPost $post): RedirectResponse
    {
        $post->delete();

        return back()->with('status', 'পোস্ট মুছে ফেলা হয়েছে।');
    }

    protected function save(Request $request, BlogPost $post): void
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'tag' => ['required', 'string', 'max:100'],
            'excerpt' => ['required', 'string', 'max:500'],
            'body' => ['required', 'string'],
            'image' => ['nullable', 'image', 'max:4096'],
            'author' => ['nullable', 'string', 'max:255'],
            'is_published' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
        ]);

        $slug = $data['slug'] ? Str::slug($data['slug']) : Str::slug($data['title']);
        $original = $slug;
        $i = 1;
        while (BlogPost::where('slug', $slug)->where('id', '!=', $post->id)->exists()) {
            $slug = $original . '-' . $i++;
        }

        $post->fill([
            'title' => $data['title'],
            'slug' => $slug,
            'tag' => $data['tag'],
            'excerpt' => $data['excerpt'],
            'body' => $data['body'],
            'author' => $data['author'] ?? 'ফয়সাল স্যার একাডেমি',
            'is_published' => $request->boolean('is_published'),
            'published_at' => $data['published_at'] ?? now(),
        ]);

        if ($request->hasFile('image')) {
            $post->image = $request->file('image')->store('blog', 'public');
        }

        $post->save();
    }
}
