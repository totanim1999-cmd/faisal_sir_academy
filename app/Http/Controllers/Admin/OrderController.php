<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('q');

        $orders = Order::when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('order_number', 'like', "%{$search}%")
                        ->orWhere('transaction_id', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.orders.index', [
            'title' => 'অর্ডারসমূহ',
            'orders' => $orders,
            'search' => $search,
        ]);
    }

    public function show(Order $order): View
    {
        return view('admin.orders.show', [
            'title' => 'অর্ডার #' . $order->order_number,
            'order' => $order->load('items'),
        ]);
    }

    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:pending,paid,cancelled'],
        ]);

        $wasPaid = $order->status === 'paid';
        $order->update($data);

        if ($data['status'] === 'paid' && ! $wasPaid && $order->user_id) {
            foreach ($order->items as $item) {
                if (! $item->course_id) {
                    continue;
                }

                Enrollment::firstOrCreate(
                    ['user_id' => $order->user_id, 'course_id' => $item->course_id],
                    ['order_id' => $order->id, 'enrolled_at' => now()]
                );
            }
        }

        $message = 'অর্ডারের স্ট্যাটাস আপডেট করা হয়েছে।';
        if ($data['status'] === 'paid' && ! $wasPaid && ! $order->user_id) {
            $message .= ' তবে এই অর্ডারটি গেস্ট চেকআউটে করা হয়েছিল বলে কোর্স এনরোলমেন্ট স্বয়ংক্রিয়ভাবে চালু হয়নি — গ্রাহককে অ্যাকাউন্ট দিয়ে লগইন করতে বলুন।';
        }

        return back()->with('status', $message);
    }

    public function destroy(Order $order): RedirectResponse
    {
        $order->delete();

        return redirect()->route('admin.orders.index')->with('status', 'অর্ডারটি মুছে ফেলা হয়েছে।');
    }
}
