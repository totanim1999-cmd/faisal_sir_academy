<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Enrollment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class StudentDashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        [$orders, $myCourses] = $this->ordersAndCourses($user);

        return view('student.dashboard', [
            'title' => 'আমার ড্যাশবোর্ড — ফয়সাল স্যার একাডেমি',
            'user' => $user,
            'orders' => $orders,
            'myCourses' => $myCourses,
        ]);
    }

    public function courses(): View
    {
        $user = Auth::user();
        [, $myCourses] = $this->ordersAndCourses($user);

        return view('student.courses', [
            'title' => 'আমার কোর্স — ফয়সাল স্যার একাডেমি',
            'user' => $user,
            'myCourses' => $myCourses,
        ]);
    }

    public function orders(): View
    {
        $user = Auth::user();
        [$orders] = $this->ordersAndCourses($user);

        return view('student.orders', [
            'title' => 'অর্ডার হিস্টোরি — ফয়সাল স্যার একাডেমি',
            'user' => $user,
            'orders' => $orders,
        ]);
    }

    public function profile(): View
    {
        return view('student.profile', [
            'title' => 'প্রোফাইল — ফয়সাল স্যার একাডেমি',
            'user' => Auth::user(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ], [], ['name' => 'নাম', 'phone' => 'মোবাইল নম্বর']);

        $user->update($data);

        return back()->with('status', 'প্রোফাইল আপডেট করা হয়েছে।');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $data = $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ], [], ['current_password' => 'বর্তমান পাসওয়ার্ড', 'password' => 'নতুন পাসওয়ার্ড']);

        if (! Hash::check($data['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'বর্তমান পাসওয়ার্ড সঠিক নয়।']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        return back()->with('status', 'পাসওয়ার্ড পরিবর্তন করা হয়েছে।');
    }

    /**
     * @return array{0: \Illuminate\Support\Collection, 1: \Illuminate\Support\Collection}
     */
    protected function ordersAndCourses($user): array
    {
        $orders = Order::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->with('items.course')
            ->latest()
            ->get();

        $myCourses = Enrollment::where('user_id', $user->id)
            ->with('course.curriculumModules.lessons')
            ->get()
            ->pluck('course')
            ->filter();

        return [$orders, $myCourses];
    }
}
