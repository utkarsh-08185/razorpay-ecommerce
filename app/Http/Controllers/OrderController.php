<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Payments;
use App\Services\OrderService;
use App\Services\RazorpayService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    protected RazorpayService $razorpayService;
    protected OrderService $orderService;

    public function __construct(RazorpayService $razorpayService, OrderService $orderService)
    {
        $this->razorpayService = $razorpayService;
        $this->orderService = $orderService;
    }

    public function index()
    {
        $orders = Auth::user()->orders()
            ->with(['items', 'latestPayment', 'latestReturnLog'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['items', 'payments', 'returnLogs'])->findOrFail($id);

        if ($order->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to order details.');
        }

        return view('orders.show', compact('order'));
    }

    public function retry($id)
    {
        $order = Order::findOrFail($id);

        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($order->payment_status === 'paid') {
            return redirect()->route('orders.show', $order->id)->with('info', 'This order has already been paid.');
        }

        try {
            $razorPayOrder = $this->razorpayService->createOrder(
                $order->reference_id . '-R' . time(),
                (float) $order->total_price,
                'INR'
            );

            Payments::create([
                'order_id' => $order->id,
                'reference_id' => 'PR-' . time() . mt_rand(1000, 9999),
                'gateway' => 'razorpay',
                'razorpay_order_id' => $razorPayOrder->id,
                'currency' => 'INR',
                'amount' => $order->total_price,
                'status' => 'pending',
            ]);

            return view('checkout.pay', compact('razorPayOrder', 'order'));
        } catch (Exception $e) {
            return back()->with('error', 'Unable to restart payment: ' . $e->getMessage());
        }
    }

    public function cancel(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        if ($order->user_id !== Auth::id() && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        $reason = $request->input('reason', 'Order cancelled by customer');
        $result = $this->orderService->cancelOrder($order, 'customer', $reason, Auth::user());

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }
}
