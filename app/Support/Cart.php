<?php

namespace App\Support;

use App\Models\Course;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Session;

class Cart
{
    protected const SESSION_KEY = 'cart_course_ids';

    public static function ids(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public static function add(int $courseId): void
    {
        $ids = self::ids();
        if (! in_array($courseId, $ids, true)) {
            $ids[] = $courseId;
        }
        Session::put(self::SESSION_KEY, $ids);
    }

    public static function remove(int $courseId): void
    {
        $ids = array_values(array_diff(self::ids(), [$courseId]));
        Session::put(self::SESSION_KEY, $ids);
    }

    public static function clear(): void
    {
        Session::forget(self::SESSION_KEY);
    }

    public static function count(): int
    {
        return count(self::ids());
    }

    public static function items(): Collection
    {
        $ids = self::ids();
        if (empty($ids)) {
            return collect();
        }

        $courses = Course::with('category')->whereIn('id', $ids)->get()->keyBy('id');

        return collect($ids)
            ->map(fn ($id) => $courses->get($id))
            ->filter();
    }

    public static function subtotal(): int
    {
        return (int) self::items()->sum('price');
    }
}
