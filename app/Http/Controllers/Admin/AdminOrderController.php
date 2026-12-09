<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\Request;

class AdminOrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        $query = Order::with(['user', 'items', 'latestPayment', 'latestReturnLog']);

        if ($request->filled('q')) {
            $search = '%' . trim($request->q) . '%';
            $query->where(function ($q) use ($search) {
                $q->where('reference_id', 'like', $search)
                  ->orWhere('recipient_name', 'like', $search)
                  ->orWhere('phone', 'like', $search)
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', $search)->orWhere('email', 'like', $search);
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        return view('admin.orders.index', compact('orders'));
    }

    public function show($id)
    {
        $order = Order::with(['user', 'items.product', 'items.variant', 'payments', 'returnLogs'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:pending,completed,processing,shipped,delivered,cancelled'],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->status === 'cancelled') {
            if ($order->status === 'cancelled') {
                return back()->with('info', "Order #{$order->order_number} is already marked as cancelled.");
            }

            $reason = $request->input('cancel_reason', 'Order cancelled by administrator via control panel');
            $result = $this->orderService->cancelOrder($order, 'admin', $reason, $request->user());

            if (! $result['success']) {
                return back()->with('error', $result['message']);
            }

            return back()->with('success', $result['message']);
        }

        // Security rule: Never mark payment_status as paid here. Only fulfillment status changes.
        $order->status = $request->status;
        $order->save();

        return back()->with('success', "Order #{$order->order_number} status updated to " . ucfirst($order->status) . '.');
    }
}
