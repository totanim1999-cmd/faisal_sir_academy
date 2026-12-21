<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Coupon;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CouponController extends Controller
{
    public function index(): View
    {
        return view('admin.coupons.index', [
            'title' => 'কুপন',
            'coupons' => Coupon::with('course')->latest()->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.coupons.form', [
            'title' => 'নতুন কুপন',
            'coupon' => new Coupon(),
            'courses' => Course::orderBy('title')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        Coupon::create($data);

        return redirect()->route('admin.coupons.index')->with('status', 'কুপন তৈরি করা হয়েছে।');
    }

    public function edit(Coupon $coupon): View
    {
        return view('admin.coupons.form', [
            'title' => 'কুপন সম্পাদনা',
            'coupon' => $coupon,
            'courses' => Course::orderBy('title')->get(),
        ]);
    }

    public function update(Request $request, Coupon $coupon): RedirectResponse
    {
        $coupon->update($this->validated($request, $coupon));

        return redirect()->route('admin.coupons.index')->with('status', 'কুপন আপডেট করা হয়েছে।');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('status', 'কুপন মুছে ফেলা হয়েছে।');
    }

    protected function validated(Request $request, ?Coupon $coupon = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:50', 'unique:coupons,code' . ($coupon ? ',' . $coupon->id : '')],
            'course_id' => ['nullable', 'exists:courses,id'],
            'discount_type' => ['required', 'in:percent,fixed'],
            'discount_value' => ['required', 'integer', 'min:1'],
            'is_active' => ['nullable', 'boolean'],
            'expires_at' => ['nullable', 'date'],
        ]);

        $data['code'] = strtoupper($data['code']);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
