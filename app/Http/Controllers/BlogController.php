<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = BlogPost::where('is_published', true)
            ->orderByDesc('published_at')
            ->paginate(6);

        return view('blog', [
            'posts' => $posts,
            'title' => 'ব্লগ — ফয়সাল স্যার একাডেমি',
            'description' => 'পড়াশোনা, পরীক্ষার প্রস্তুতি ও ক্যারিয়ার নিয়ে ফয়সাল স্যার একাডেমির ব্লগ।',
        ]);
    }

    public function show(BlogPost $post): View
    {
        abort_unless($post->is_published, 404);

        return view('blog-show', [
            'post' => $post,
            'title' => $post->title . ' — ফয়সাল স্যার একাডেমি ব্লগ',
            'description' => $post->excerpt,
        ]);
    }
}
