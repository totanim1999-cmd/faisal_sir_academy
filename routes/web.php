<?php

use App\Http\Controllers\Admin\BlogPostController as AdminBlogPostController;
use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\Admin\CouponController as AdminCouponController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\HomeContentController;
use App\Http\Controllers\Admin\MentorController as AdminMentorController;
use App\Http\Controllers\Admin\OrderController as AdminOrderController;
use App\Http\Controllers\Admin\StudentController as AdminStudentController;
use App\Http\Controllers\Admin\ExamController as AdminExamController;
use App\Http\Controllers\Admin\LessonMaterialController;
use App\Http\Controllers\Admin\PaymentSettingController;
use App\Http\Controllers\Admin\ProfileController as AdminProfileController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\SmsSettingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\StudentDashboardController;
use App\Models\BlogPost;
use App\Models\Category;
use App\Models\Course;
use App\Models\Faq;
use App\Models\HomeContent;
use App\Models\HomeStat;
use App\Models\Mentor;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home', [
        'courses' => Course::with(['category', 'activeCoupon'])->where('is_published', true)->orderBy('order')->get(),
        'categories' => Category::orderBy('order')->orderBy('name')->get(),
        'homeContent' => HomeContent::current(),
        'homeStats' => HomeStat::orderBy('order')->get(),
        'testimonials' => Testimonial::orderBy('order')->get(),
        'faqs' => Faq::orderBy('order')->get(),
    ]);
})->name('home');

Route::get('/mentor', function () {
    return view('mentor', [
        'title' => 'মেন্টর পরিচিতি — ফয়সাল স্যার একাডেমি',
        'description' => 'ফয়সাল স্যারের শিক্ষকতা জীবন, পাঠদান পদ্ধতি এবং কোন কোন শ্রেণি ও বিষয়ে সহায়তা করেন তার বিস্তারিত পরিচিতি।',
        'courses' => Course::with('category')->where('is_published', true)->orderBy('order')->get(),
    ]);
})->name('mentor');

Route::get('/teachers', function () {
    return view('teachers', [
        'title' => 'শিক্ষক প্যানেল — ফয়সাল স্যার একাডেমি',
        'description' => 'ফয়সাল স্যার একাডেমির অভিজ্ঞ শিক্ষক ও মেন্টরদের পরিচিতি।',
        'mentors' => Mentor::where('is_published', true)->orderBy('order')->orderBy('name')->withCount('courses')->get(),
    ]);
})->name('teachers');

Route::get('/contact', function () {
    return view('contact', [
        'title' => 'যোগাযোগ করুন — ফয়সাল স্যার একাডেমি',
        'description' => 'কোর্স, ভর্তি বা যেকোনো প্রশ্নে ফয়সাল স্যার একাডেমির সাথে যোগাযোগ করুন।',
    ]);
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{post}', [BlogController::class, 'show'])->name('blog.show');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course}', [CourseController::class, 'show'])->name('courses.show');

// ---- lesson player: public route, but LessonController itself enforces enrollment/free-preview access ----
Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show'])->name('lessons.show');

// ---- auth (public forms already built in resources/views/auth) ----
Route::get('/login', fn () => view('auth.login', ['title' => 'লগইন — ফয়সাল স্যার একাডেমি']))->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', fn () => view('auth.register', ['title' => 'ভর্তি হোন — ফয়সাল স্যার একাডেমি']))->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::get('/register/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('register.verify-otp');
Route::post('/register/verify-otp', [AuthController::class, 'verifyOtp'])->name('register.verify-otp.submit');
Route::post('/register/resend-otp', [AuthController::class, 'resendOtp'])->name('register.resend-otp');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---- forgot password (phone OTP based, mirrors registration flow) ----
Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.forgot');
Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->name('password.forgot.send');
Route::get('/forgot-password/verify', [AuthController::class, 'showResetPassword'])->name('password.reset.verify');
Route::post('/forgot-password/verify', [AuthController::class, 'resetPassword'])->name('password.reset.submit');
Route::post('/forgot-password/resend-otp', [AuthController::class, 'resendResetOtp'])->name('password.reset.resend-otp');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/courses', [StudentDashboardController::class, 'courses'])->name('dashboard.courses');
    Route::get('/dashboard/orders', [StudentDashboardController::class, 'orders'])->name('dashboard.orders');
    Route::get('/dashboard/profile', [StudentDashboardController::class, 'profile'])->name('dashboard.profile');
    Route::put('/dashboard/profile', [StudentDashboardController::class, 'updateProfile'])->name('dashboard.profile.update');
    Route::put('/dashboard/password', [StudentDashboardController::class, 'updatePassword'])->name('dashboard.password.update');

    // ---- LMS: exams (enrollment-gated) ----
    Route::get('/courses/{course}/exams', [ExamController::class, 'index'])->name('exams.index');
    Route::get('/exams/{exam}/take', [ExamController::class, 'take'])->name('exams.take');
    Route::post('/exams/{exam}/take', [ExamController::class, 'submit'])->name('exams.submit');
    Route::get('/exams/{exam}/result', [ExamController::class, 'result'])->name('exams.result');

    // ---- checkout requires an account (no guest checkout) ----
    Route::get('/checkout', [CheckoutController::class, 'show'])->name('checkout.show');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
    Route::post('/checkout/coupon', [CheckoutController::class, 'applyCoupon'])->name('checkout.coupon');
    Route::get('/order/{order}', [CheckoutController::class, 'success'])->name('checkout.success');
});

// ---- cart (browsing/adding to cart stays open to guests; checkout above requires login) ----
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/{course}', [CartController::class, 'add'])->name('cart.add');
Route::delete('/cart/{course}', [CartController::class, 'remove'])->name('cart.remove');

// ---- admin panel (fully separate auth guard — admins are never rows in the users table) ----
Route::get('/admin/login', function () {
    if (auth('admin')->check()) {
        return redirect()->route('admin.dashboard');
    }

    return view('admin.login', ['title' => 'অ্যাডমিন লগইন']);
})->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.attempt');
Route::post('/admin/logout', [AuthController::class, 'adminLogout'])->name('admin.logout');

Route::prefix('admin')->name('admin.')->middleware('auth:admin')->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('categories', AdminCategoryController::class)->except(['show']);
    Route::resource('mentors', AdminMentorController::class)->except(['show']);

    Route::resource('courses', AdminCourseController::class)->except(['show']);
    Route::resource('blog', AdminBlogPostController::class)->parameters(['blog' => 'post'])->except(['show']);

    Route::post('courses/{course}/lessons/{lesson}/materials', [LessonMaterialController::class, 'store'])->name('courses.lessons.materials.store');
    Route::delete('courses/{course}/materials/{material}', [LessonMaterialController::class, 'destroy'])->name('courses.materials.destroy');

    Route::resource('exams', AdminExamController::class)->except(['show']);
    Route::get('exams/{exam}/submissions', [AdminExamController::class, 'submissions'])->name('exams.submissions');
    Route::get('exams/{exam}/submissions/export/excel', [AdminExamController::class, 'exportSubmissionsExcel'])->name('exams.submissions.export.excel');
    Route::get('exams/{exam}/submissions/export/pdf', [AdminExamController::class, 'exportSubmissionsPdf'])->name('exams.submissions.export.pdf');
    Route::post('exams/{exam}/publish-results', [AdminExamController::class, 'publishResults'])->name('exams.publish-results');
    Route::post('exams/{exam}/unpublish-results', [AdminExamController::class, 'unpublishResults'])->name('exams.unpublish-results');

    Route::get('students', [AdminStudentController::class, 'index'])->name('students.index');
    Route::get('students/export/excel', [AdminStudentController::class, 'exportExcel'])->name('students.export.excel');
    Route::get('students/export/pdf', [AdminStudentController::class, 'exportPdf'])->name('students.export.pdf');
    Route::get('students/{student}', [AdminStudentController::class, 'show'])->name('students.show');

    Route::get('orders', [AdminOrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [AdminOrderController::class, 'show'])->name('orders.show');
    Route::put('orders/{order}/status', [AdminOrderController::class, 'updateStatus'])->name('orders.status');
    Route::delete('orders/{order}', [AdminOrderController::class, 'destroy'])->name('orders.destroy');

    Route::resource('coupons', AdminCouponController::class)->except(['show']);

    Route::get('messages', [AdminContactMessageController::class, 'index'])->name('messages.index');
    Route::get('messages/{message}', [AdminContactMessageController::class, 'show'])->name('messages.show');
    Route::delete('messages/{message}', [AdminContactMessageController::class, 'destroy'])->name('messages.destroy');

    Route::get('payment-settings', [PaymentSettingController::class, 'edit'])->name('payment-settings.edit');
    Route::put('payment-settings', [PaymentSettingController::class, 'update'])->name('payment-settings.update');

    Route::get('sms-settings', [SmsSettingController::class, 'edit'])->name('sms-settings.edit');
    Route::put('sms-settings', [SmsSettingController::class, 'update'])->name('sms-settings.update');
    Route::post('sms-settings/test', [SmsSettingController::class, 'sendTest'])->name('sms-settings.test');

    Route::get('site-settings', [SiteSettingController::class, 'edit'])->name('site-settings.edit');
    Route::put('site-settings', [SiteSettingController::class, 'update'])->name('site-settings.update');

    Route::get('home-content', [HomeContentController::class, 'edit'])->name('home-content.edit');
    Route::put('home-content', [HomeContentController::class, 'update'])->name('home-content.update');

    Route::get('profile', [AdminProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [AdminProfileController::class, 'updateProfile'])->name('profile.update');
    Route::put('profile/password', [AdminProfileController::class, 'updatePassword'])->name('profile.password.update');
});
