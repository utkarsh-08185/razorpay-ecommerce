<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Order;
use App\Models\Payments;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\RazorpayService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected OrderService $orderService;
    protected RazorpayService $razorpayService;

    public function __construct(
        CartService $cartService,
        OrderService $orderService,
        RazorpayService $razorpayService
    ) {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->razorpayService = $razorpayService;
    }

    public function index()
    {
        if (! Auth::check()) {
            return redirect()->route('login')->with('info', 'Please log in or create an account to proceed to checkout.');
        }

        if (! Auth::user()->hasVerifiedContactMethods()) {
            $route = Auth::user()->hasVerifiedEmail() ? 'user.verify.phone.notice' : 'user.verify.email.notice';
            return redirect()->route($route)->with('warning', 'Please verify your contact methods before proceeding to checkout.');
        }

        $cart = $this->cartService->getCart();

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('warning', 'Your shopping bag is empty.');
        }

        $totals = $this->cartService->calculateTotals($cart);
        $savedAddresses = Auth::user()->addresses;
        $defaultAddress = $savedAddresses->where('is_default', true)->first() ?? $savedAddresses->first();

        return view('checkout.index', compact('cart', 'totals', 'savedAddresses', 'defaultAddress'));
    }

    public function pay(Request $request)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (! Auth::user()->hasVerifiedContactMethods()) {
            $route = Auth::user()->hasVerifiedEmail() ? 'user.verify.phone.notice' : 'user.verify.email.notice';
            return redirect()->route($route)->with('warning', 'Please verify your contact methods before placing orders.');
        }

        $cart = $this->cartService->getCart();
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your shopping bag is empty.');
        }

        // Validate address
        $request->validate([
            'saved_address_id' => ['nullable', 'exists:addresses,id'],
            'recipient_name' => ['required_without:saved_address_id', 'nullable', 'string', 'max:255'],
            'phone' => ['required_without:saved_address_id', 'nullable', 'string', 'max:20'],
            'address_line_1' => ['required_without:saved_address_id', 'nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['required_without:saved_address_id', 'nullable', 'string', 'max:100'],
            'state' => ['required_without:saved_address_id', 'nullable', 'string', 'max:100'],
            'postal_code' => ['required_without:saved_address_id', 'nullable', 'string', 'max:20'],
            'save_address' => ['nullable', 'boolean'],
        ]);

        $user = Auth::user();
        $addressData = [];

        if ($request->filled('saved_address_id')) {
            $address = Address::where('user_id', $user->id)->findOrFail($request->saved_address_id);
            $addressData = [
                'recipient_name' => $address->recipient_name,
                'phone' => $address->phone,
                'address_line_1' => $address->address_line_1,
                'address_line_2' => $address->address_line_2,
                'city' => $address->city,
                'state' => $address->state,
                'postal_code' => $address->postal_code,
                'country' => $address->country,
            ];
        } else {
            $addressData = [
                'recipient_name' => $request->recipient_name,
                'phone' => $request->phone,
                'address_line_1' => $request->address_line_1,
                'address_line_2' => $request->address_line_2,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'country' => 'India',
            ];

            if ($request->boolean('save_address')) {
                Address::create(array_merge($addressData, [
                    'user_id' => $user->id,
                    'is_default' => $user->addresses()->count() === 0,
                ]));
            }
        }

        // Recalculate verified server-side totals
        $totals = $this->cartService->calculateTotals($cart);

        // Create internal Order with pending status
        $order = $this->orderService->createOrderFromCart($user, $addressData, $cart, $totals);

        try {
            // Create Razorpay Order
            $razorPayOrder = $this->razorpayService->createOrder(
                $order->reference_id,
                (float) $order->total_price,
                'INR'
            );

            // Record initial payment attempt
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
            Log::error('Checkout initiation failed: ' . $e->getMessage());
            return redirect()->route('checkout.index')->with('error', 'Unable to initiate payment: ' . $e->getMessage());
        }
    }

    public function verifyPayment(Request $request)
    {
        $razorpayPaymentId = $request->input('razorpay_payment_id');
        $razorpayOrderId = $request->input('razorpay_order_id');
        $razorpaySignature = $request->input('razorpay_signature');
        $error = $request->input('error');

        // Check if Razorpay returned an error in payload
        if ($error || empty($razorpayPaymentId)) {
            $errorCode = is_array($error) ? ($error['code'] ?? 'PAYMENT_FAILED') : 'PAYMENT_FAILED';
            $errorDesc = is_array($error) ? ($error['description'] ?? 'Payment cancelled or failed.') : 'Payment was not completed.';

            $order = null;
            if ($razorpayOrderId) {
                $payment = Payments::where('razorpay_order_id', $razorpayOrderId)->first();
                if ($payment) {
                    $order = $payment->order;
                    $this->orderService->markOrderPaymentFailed($order, $razorpayOrderId, $errorCode, $errorDesc);
                }
            }

            $orderId = $order ? $order->id : 0;
            return redirect()->route('checkout.failure', ['order' => $orderId])->with('error', $errorDesc);
        }

        // Verify Razorpay signature server-side
        $isValid = $this->razorpayService->verifyPaymentSignature(
            $razorpayOrderId,
            $razorpayPaymentId,
            $razorpaySignature
        );

        if (! $isValid) {
            Log::warning('Razorpay payment signature mismatch.', [
                'order_id' => $razorpayOrderId,
                'payment_id' => $razorpayPaymentId,
            ]);

            $payment = Payments::where('razorpay_order_id', $razorpayOrderId)->first();
            if ($payment) {
                $this->orderService->markOrderPaymentFailed($payment->order, $razorpayOrderId, 'SIGNATURE_MISMATCH', 'Signature verification failed.');
                return redirect()->route('checkout.failure', ['order' => $payment->order_id])
                    ->with('error', 'Payment verification failed. Invalid signature.');
            }

            return redirect()->route('cart.index')->with('error', 'Payment verification failed.');
        }

        // Find internal order
        $payment = Payments::where('razorpay_order_id', $razorpayOrderId)->first();
        if (! $payment) {
            Log::error("Payment record not found for Razorpay Order: {$razorpayOrderId}");
            return redirect()->route('home')->with('error', 'Payment recorded but order mapping missing. Please contact support.');
        }

        $order = $payment->order;

        // Idempotently confirm order, update statuses, decrement inventory
        $this->orderService->markOrderPaid($order, $razorpayPaymentId, $razorpayOrderId, $razorpaySignature);

        // Clear user's shopping bag
        $this->cartService->clearCart();

        return redirect()->route('checkout.success', ['order' => $order->id])
            ->with('success', 'Payment verified successfully! Your order has been placed.');
    }

    public function success($orderId)
    {
        $order = Order::with(['items', 'latestPayment', 'user'])->findOrFail($orderId);

        // Authorization check
        if (Auth::check() && Auth::id() !== $order->user_id && ! Auth::user()->isAdmin()) {
            abort(403, 'Unauthorized access to order.');
        }

        return view('checkout.success', compact('order'));
    }

    public function failure($orderId)
    {
        $order = Order::with(['items', 'latestPayment'])->find($orderId);

        // If order doesn't exist, redirect to cart
        if (! $order) {
            return redirect()->route('cart.index')->with('error', 'Payment was not completed.');
        }

        // Authorization check
        if (Auth::check() && Auth::id() !== $order->user_id && ! Auth::user()->isAdmin()) {
            abort(403);
        }

        return view('checkout.failure', compact('order'));
    }
}
