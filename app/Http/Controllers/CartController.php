<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Support\Cart;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('cart', [
            'items' => Cart::items(),
            'subtotal' => Cart::subtotal(),
            'title' => 'কার্ট — ফয়সাল স্যার একাডেমি',
        ]);
    }

    public function add(Request $request, Course $course): RedirectResponse
    {
        Cart::add($course->id);

        if ($request->boolean('buy_now')) {
            return redirect()->route('checkout.show');
        }

        return back()->with('status', 'কোর্সটি কার্টে যোগ করা হয়েছে।');
    }

    public function remove(Course $course): RedirectResponse
    {
        Cart::remove($course->id);

        return back()->with('status', 'কোর্সটি কার্ট থেকে সরানো হয়েছে।');
    }
}
