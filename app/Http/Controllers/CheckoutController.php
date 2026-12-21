<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\PaymentSetting;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'চেকআউট করার আগে কার্টে অন্তত একটি কোর্স যোগ করুন।');
        }

        $subtotal = Cart::subtotal();
        $coupon = $this->couponFromSession($request);
        $discount = $coupon ? $coupon->discountFor($this->eligibleSubtotal($coupon, $items)) : 0;

        return view('checkout', [
            'items' => $items,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => max(0, $subtotal - $discount),
            'coupon' => $coupon,
            'paymentMethods' => PaymentSetting::current()->availableMethods(),
            'title' => 'চেকআউট — ফয়সাল স্যার একাডেমি',
        ]);
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string']]);

        $coupon = Coupon::where('code', $request->string('code'))->first();

        if (! $coupon || ! $coupon->isValid()) {
            return back()->withErrors(['code' => 'কুপন কোডটি সঠিক নয় অথবা মেয়াদোত্তীর্ণ।']);
        }

        if (! $coupon->appliesToCourseIds(Cart::items()->pluck('id')->all())) {
            return back()->withErrors(['code' => 'এই কুপনটি আপনার কার্টের কোর্সের জন্য প্রযোজ্য নয়।']);
        }

        $request->session()->put('coupon_code', $coupon->code);

        return back()->with('status', 'কুপন প্রয়োগ করা হয়েছে।');
    }

    public function store(Request $request): RedirectResponse
    {
        $items = Cart::items();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index');
        }

        $paymentMethods = PaymentSetting::current()->availableMethods();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'guardian_name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:255'],
            'institution_name' => ['required', 'string', 'max:255'],
            'payment_method' => ['required', 'string', 'in:' . implode(',', array_keys($paymentMethods))],
            'sender_number' => ['nullable', 'string', 'max:30'],
            'transaction_id' => ['nullable', 'string', 'max:100'],
        ], [], [
            'name' => 'নাম',
            'guardian_name' => 'পিতা/মায়ের নাম',
            'email' => 'ইমেইল',
            'phone' => 'ফোন নম্বর',
            'whatsapp_number' => 'হোয়াটসঅ্যাপ নম্বর',
            'address' => 'ঠিকানা',
            'institution_name' => 'প্রতিষ্ঠানের নাম',
            'payment_method' => 'পেমেন্ট পদ্ধতি',
            'sender_number' => 'সেন্ডার নম্বর',
            'transaction_id' => 'ট্রানজেকশন আইডি',
        ]);

        if ($paymentMethods[$data['payment_method']]['manual'] ?? false) {
            $request->validate([
                'sender_number' => ['required', 'string', 'max:30'],
                'transaction_id' => ['required', 'string', 'max:100'],
            ], [], ['sender_number' => 'সেন্ডার নম্বর', 'transaction_id' => 'ট্রানজেকশন আইডি']);
        }

        $subtotal = Cart::subtotal();
        $coupon = $this->couponFromSession($request);
        $discount = $coupon ? $coupon->discountFor($this->eligibleSubtotal($coupon, $items)) : 0;
        $total = max(0, $subtotal - $discount);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'user_id' => $request->user()->id,
            'name' => $data['name'],
            'guardian_name' => $data['guardian_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'whatsapp_number' => $data['whatsapp_number'] ?? null,
            'address' => $data['address'],
            'institution_name' => $data['institution_name'],
            'payment_method' => $data['payment_method'],
            'sender_number' => $data['sender_number'] ?? null,
            'transaction_id' => $data['transaction_id'] ?? null,
            'coupon_code' => $coupon?->code,
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach ($items as $course) {
            $order->items()->create([
                'course_id' => $course->id,
                'title' => $course->title,
                'price' => $course->price,
            ]);
        }

        Cart::clear();
        $request->session()->forget('coupon_code');

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 403);

        return view('checkout-success', [
            'order' => $order->load('items'),
            'title' => 'অর্ডার সম্পন্ন হয়েছে — ফয়সাল স্যার একাডেমি',
        ]);
    }

    protected function couponFromSession(Request $request): ?Coupon
    {
        $code = $request->session()->get('coupon_code');
        if (! $code) {
            return null;
        }

        $coupon = Coupon::where('code', $code)->first();

        return $coupon && $coupon->isValid() ? $coupon : null;
    }

    protected function eligibleSubtotal(Coupon $coupon, Collection $items): int
    {
        if (! $coupon->course_id) {
            return (int) $items->sum('price');
        }

        return (int) ($items->firstWhere('id', $coupon->course_id)?->price ?? 0);
    }
}
