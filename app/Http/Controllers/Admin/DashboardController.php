<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'title' => 'ড্যাশবোর্ড',
            'admin' => Auth::guard('admin')->user(),
            'stats' => [
                'courses' => Course::count(),
                'categories' => Category::count(),
                'students' => User::count(),
                'blogPosts' => BlogPost::count(),
                'orders' => Order::count(),
                'pendingOrders' => Order::where('status', 'pending')->count(),
                'revenue' => Order::where('status', 'paid')->sum('total'),
                'enrollments' => Enrollment::count(),
                'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            ],
            'recentOrders' => Order::latest()->take(5)->get(),
            'recentStudents' => User::withCount('enrollments')->latest()->take(5)->get(),
        ]);
    }
}
