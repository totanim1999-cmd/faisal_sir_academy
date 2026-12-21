<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\HomeContent;
use App\Models\HomeStat;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeContentController extends Controller
{
    public function edit(): View
    {
        return view('admin.home-content.edit', [
            'title' => 'হোম পেজ কন্টেন্ট',
            'content' => HomeContent::current(),
            'stats' => HomeStat::orderBy('order')->get(),
            'testimonials' => Testimonial::orderBy('order')->get(),
            'faqs' => Faq::orderBy('order')->get(),
            'iconOptions' => HomeStat::ICONS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_badge_text' => ['nullable', 'string', 'max:255'],
            'hero_title' => ['nullable', 'string', 'max:255'],
            'hero_title_highlight' => ['nullable', 'string', 'max:255'],
            'hero_subtitle' => ['nullable', 'string', 'max:1000'],
            'hero_image' => ['nullable', 'image', 'max:4096'],
            'free_class_url' => ['nullable', 'string', 'max:255'],
            'intro_video_url' => ['nullable', 'string', 'max:255'],

            'stats' => ['nullable', 'array'],
            'stats.*.id' => ['nullable', 'integer'],
            'stats.*.icon_key' => ['nullable', 'string'],
            'stats.*.number' => ['nullable', 'string', 'max:50'],
            'stats.*.label' => ['nullable', 'string', 'max:100'],

            'testimonials' => ['nullable', 'array'],
            'testimonials.*.id' => ['nullable', 'integer'],
            'testimonials.*.name' => ['nullable', 'string', 'max:100'],
            'testimonials.*.role' => ['nullable', 'string', 'max:150'],
            'testimonials.*.text' => ['nullable', 'string'],
            'testimonials.*.rating' => ['nullable', 'integer', 'min:1', 'max:5'],

            'faqs' => ['nullable', 'array'],
            'faqs.*.id' => ['nullable', 'integer'],
            'faqs.*.question' => ['nullable', 'string', 'max:255'],
            'faqs.*.answer' => ['nullable', 'string'],
        ], [], [
            'hero_badge_text' => 'ব্যাজ টেক্সট',
            'hero_title' => 'হেডলাইন',
            'hero_title_highlight' => 'হেডলাইন (হাইলাইট অংশ)',
            'hero_subtitle' => 'সাবটাইটেল',
            'hero_image' => 'হিরো ছবি',
            'free_class_url' => 'ফ্রি ক্লাস লিংক',
            'intro_video_url' => 'ইন্ট্রো ভিডিও লিংক',
        ]);

        $content = HomeContent::current();
        $content->fill([
            'hero_badge_text' => $data['hero_badge_text'] ?? null,
            'hero_title' => $data['hero_title'] ?? null,
            'hero_title_highlight' => $data['hero_title_highlight'] ?? null,
            'hero_subtitle' => $data['hero_subtitle'] ?? null,
            'free_class_url' => $data['free_class_url'] ?? null,
            'intro_video_url' => $data['intro_video_url'] ?? null,
        ]);

        if ($request->hasFile('hero_image')) {
            $content->hero_image = $request->file('hero_image')->store('home', 'public');
        }

        $content->save();

        $this->syncRepeater(HomeStat::class, $data['stats'] ?? [], function ($row) {
            return ! empty($row['number']) && ! empty($row['label']);
        }, function ($row) {
            return [
                'icon_key' => $row['icon_key'] ?? 'courses',
                'number' => $row['number'],
                'label' => $row['label'],
            ];
        });

        $this->syncRepeater(Testimonial::class, $data['testimonials'] ?? [], function ($row) {
            return ! empty($row['name']) && ! empty($row['text']);
        }, function ($row) {
            return [
                'name' => $row['name'],
                'role' => $row['role'] ?? null,
                'text' => $row['text'],
                'rating' => $row['rating'] ?? 5,
            ];
        });

        $this->syncRepeater(Faq::class, $data['faqs'] ?? [], function ($row) {
            return ! empty($row['question']) && ! empty($row['answer']);
        }, function ($row) {
            return [
                'question' => $row['question'],
                'answer' => $row['answer'],
            ];
        });

        return back()->with('status', 'হোম পেজ কন্টেন্ট আপডেট করা হয়েছে।');
    }

    protected function syncRepeater(string $modelClass, array $rows, callable $isValid, callable $mapFields): void
    {
        $submittedIds = [];

        foreach ($rows as $index => $row) {
            if (! $isValid($row)) {
                continue;
            }

            $id = $row['id'] ?? null;
            $item = $id ? $modelClass::find($id) : null;
            if (! $item) {
                $item = new $modelClass();
            }

            $item->fill($mapFields($row));
            $item->order = $index;
            $item->save();

            $submittedIds[] = $item->id;
        }

        $modelClass::whereNotIn('id', $submittedIds ?: [0])->delete();
    }
}
