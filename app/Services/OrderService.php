<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItems;
use App\Models\Payments;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ReturnLog;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class OrderService
{
    protected RazorpayService $razorpayService;

    public function __construct(RazorpayService $razorpayService)
    {
        $this->razorpayService = $razorpayService;
    }
    /**
     * Create order from active cart.
     */
    public function createOrderFromCart(User $user, array $addressData, Cart $cart, array $totals): Order
    {
        return DB::transaction(function () use ($user, $addressData, $cart, $totals) {
            $referenceId = 'NW-' . date('ymd') . '-' . strtoupper(Str::random(5));

            $order = Order::create([
                'user_id' => $user->id,
                'reference_id' => $referenceId,
                'subtotal' => $totals['subtotal'],
                'total_discount' => $totals['discount'],
                'total_tax' => $totals['tax'],
                'shipping_total' => $totals['shipping'],
                'total_price' => $totals['grand_total'],
                'status' => 'pending',
                'payment_status' => 'pending',
                'recipient_name' => $addressData['recipient_name'],
                'phone' => $addressData['phone'],
                'address_line_1' => $addressData['address_line_1'],
                'address_line_2' => $addressData['address_line_2'] ?? null,
                'city' => $addressData['city'],
                'state' => $addressData['state'],
                'postal_code' => $addressData['postal_code'],
                'country' => $addressData['country'] ?? 'India',
                'notes' => $addressData['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $product = $item->product;
                $variant = $item->variant;
                $unitPrice = $variant && $variant->price_override ? $variant->price_override : $product->selling_price;
                $lineTotal = $unitPrice * $item->quantity;

                OrderItems::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'variant_id' => $variant ? $variant->id : null,
                    'product_name' => $product->name,
                    'sku' => $variant ? $variant->sku : $product->sku,
                    'size' => $item->size,
                    'color' => $item->color,
                    'image' => $product->primary_image,
                    'price' => $unitPrice,
                    'quantity' => $item->quantity,
                    'discount' => max(0, $product->marked_price - $unitPrice),
                    'tax' => 0,
                    'total' => $lineTotal,
                    'status' => 'pending',
                ]);
            }

            return $order;
        });
    }

    /**
     * Mark order as paid and safely decrement stock.
     */
    public function markOrderPaid(Order $order, string $razorpayPaymentId, string $razorpayOrderId, ?string $signature = null): Payments
    {
        return DB::transaction(function () use ($order, $razorpayPaymentId, $razorpayOrderId, $signature) {
            // Check if already processed to ensure idempotency
            $payment = Payments::where('razorpay_payment_id', $razorpayPaymentId)->first();

            if (! $payment) {
                $payment = Payments::where('order_id', $order->id)
                    ->where('razorpay_order_id', $razorpayOrderId)
                    ->latest()
                    ->first();
            }

            if (! $payment) {
                $payment = new Payments();
                $payment->order_id = $order->id;
                $payment->reference_id = 'PR-' . time() . mt_rand(1000, 9999);
                $payment->currency = 'INR';
                $payment->amount = $order->total_price;
            }

            $alreadyPaid = ($order->payment_status === 'paid');

            $payment->razorpay_order_id = $razorpayOrderId;
            $payment->razorpay_payment_id = $razorpayPaymentId;
            $payment->razorpay_signature = $signature;
            $payment->status = 'success';
            $payment->verified_at = now();
            $payment->save();

            // Update order status
            $order->payment_status = 'paid';
            $order->status = 'completed'; // or 'confirmed'
            $order->save();

            // Update order items status
            $order->items()->update(['status' => 'processing']);

            // Decrement inventory only once
            if (! $alreadyPaid) {
                foreach ($order->items as $item) {
                    if ($item->variant_id) {
                        $variant = ProductVariant::find($item->variant_id);
                        if ($variant) {
                            $variant->decrement('stock_quantity', (int) $item->quantity);
                        }
                    }

                    if ($item->product_id) {
                        $product = Product::find($item->product_id);
                        if ($product) {
                            $product->decrement('stock_quantity', (int) $item->quantity);
                        }
                    }
                }
            }

            return $payment;
        });
    }

    /**
     * Mark order payment failed.
     */
    public function markOrderPaymentFailed(Order $order, ?string $razorpayOrderId = null, ?string $errorCode = null, ?string $errorDesc = null): Payments
    {
        $payment = Payments::where('order_id', $order->id)
            ->where('razorpay_order_id', $razorpayOrderId)
            ->latest()
            ->first();

        if (! $payment) {
            $payment = new Payments();
            $payment->order_id = $order->id;
            $payment->reference_id = 'PR-' . time() . mt_rand(1000, 9999);
            $payment->currency = 'INR';
            $payment->amount = $order->total_price;
        }

        $payment->razorpay_order_id = $razorpayOrderId;
        $payment->status = 'failed';
        $payment->error_code = $errorCode;
        $payment->error_description = $errorDesc;
        $payment->save();

        $order->payment_status = 'failed';
        $order->save();

        return $payment;
    }

    /**
     * Cancel an order, initiate Razorpay refund if paid, restore inventory, and create a return log.
     *
     * @param Order $order
     * @param string $cancelledBy 'customer' or 'admin'
     * @param string|null $reason
     * @param User|null $actor
     * @return array
     */
    public function cancelOrder(Order $order, string $cancelledBy = 'customer', ?string $reason = null, ?User $actor = null): array
    {
        if ($order->status === 'cancelled') {
            return [
                'success' => false,
                'message' => "Order #{$order->order_number} is already cancelled.",
                'order' => $order,
            ];
        }

        if (in_array($order->status, ['shipped', 'delivered']) && $cancelledBy !== 'admin') {
            return [
                'success' => false,
                'message' => "Cannot cancel an order that has already been {$order->status}. Please contact concierge support.",
                'order' => $order,
            ];
        }

        return DB::transaction(function () use ($order, $cancelledBy, $reason, $actor) {
            // Find successful payment if any
            $payment = Payments::where('order_id', $order->id)
                ->where('status', 'success')
                ->latest()
                ->first();

            if (! $payment) {
                $payment = $order->latestPayment;
            }

            $isPaid = ($order->payment_status === 'paid' || ($payment && $payment->status === 'success' && ! empty($payment->razorpay_payment_id)));
            $refundResult = null;
            $refundAmount = $isPaid ? (float) $order->total_price : 0.00;
            $refundId = null;

            if ($isPaid && $payment && ! empty($payment->razorpay_payment_id)) {
                $notes = [
                    'order_number' => $order->order_number,
                    'cancelled_by' => $cancelledBy,
                    'reason' => $reason ?: 'Order cancelled',
                ];

                $refundResult = $this->razorpayService->initiateRefund(
                    $payment->razorpay_payment_id,
                    $refundAmount,
                    $notes
                );

                if ($refundResult['success']) {
                    $refundId = $refundResult['refund_id'];

                    // Update payment record in database
                    $payment->status = 'refunded';
                    $payment->razorpay_refund_id = $refundId;
                    $payment->refund_amount = $refundAmount;
                    $payment->refunded_at = now();
                    $payment->save();

                    // Update order payment status
                    $order->payment_status = 'refunded';
                } else {
                    Log::error("Razorpay refund failed during cancellation for Order #{$order->order_number}: " . ($refundResult['error'] ?? 'Unknown error'));
                    $order->payment_status = 'refund_failed';
                }
            } else {
                // Not paid yet or payment previously failed
                $order->payment_status = 'cancelled';
                if ($payment && $payment->status !== 'success') {
                    $payment->status = 'failed';
                    $payment->save();
                }
            }

            // Update order status
            $order->status = 'cancelled';
            $order->save();

            // Update items
            $order->items()->update(['status' => 'cancelled']);

            // Restore product and variant inventory
            foreach ($order->items as $item) {
                if ($item->variant_id) {
                    ProductVariant::where('id', $item->variant_id)->increment('stock_quantity', (int) $item->quantity);
                }
                if ($item->product_id) {
                    Product::where('id', $item->product_id)->increment('stock_quantity', (int) $item->quantity);
                }
            }

            // Create return / refund audit log
            $returnLogStatus = 'completed';
            if ($isPaid) {
                $returnLogStatus = ($refundResult && $refundResult['success']) ? 'processed' : 'failed';
            }

            $returnLog = ReturnLog::create([
                'order_id' => $order->id,
                'user_id' => $order->user_id,
                'payment_id' => $payment?->id,
                'return_number' => 'RET-' . date('ymd') . '-' . strtoupper(Str::random(5)),
                'reason' => $reason ?: ($cancelledBy === 'admin' ? 'Order cancelled by administrator' : 'Order cancelled by customer'),
                'refund_amount' => $refundAmount,
                'currency' => 'INR',
                'status' => $returnLogStatus,
                'razorpay_payment_id' => $payment?->razorpay_payment_id,
                'razorpay_refund_id' => $refundId,
                'gateway_status' => $refundResult['status'] ?? null,
                'gateway_response' => $refundResult['raw'] ?? null,
                'restocked' => true,
                'cancelled_by' => $cancelledBy,
                'notes' => $reason,
            ]);

            $message = $isPaid && $refundId
                ? "Order #{$order->order_number} has been cancelled. A refund of ₹" . number_format($refundAmount, 2) . " has been initiated on Razorpay (Refund ID: {$refundId}) and updated in the database."
                : "Order #{$order->order_number} has been cancelled and logged successfully.";

            return [
                'success' => true,
                'message' => $message,
                'order' => $order->fresh(['items', 'latestPayment', 'returnLogs']),
                'return_log' => $returnLog,
                'refund_initiated' => $isPaid,
                'razorpay_refund_id' => $refundId,
            ];
        });
    }
}
