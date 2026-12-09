<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\Payments;
use App\Models\User;
use App\Services\RazorpayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RazorpayTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;
    protected Order $order;
    protected Payments $payment;
    protected string $secret = 'test_secret_key_12345';

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.payments.razorpay.key', 'rzp_test_sampleKey');
        Config::set('services.payments.razorpay.secret', $this->secret);

        // Rebind RazorpayService with the testing secret
        $this->app->singleton(RazorpayService::class, function () {
            return new RazorpayService();
        });

        $this->user = User::create([
            'name' => 'Karan Kapoor',
            'email' => 'karan@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);

        $this->order = Order::create([
            'user_id' => $this->user->id,
            'reference_id' => 'ORD-TEST-1001',
            'subtotal' => 4999.00,
            'total_price' => 4999.00,
            'status' => 'pending',
            'payment_status' => 'pending',
            'recipient_name' => 'Karan Kapoor',
            'phone' => '+919876543210',
            'address_line_1' => 'Flat 4B, Indiranagar',
            'city' => 'Bengaluru',
            'state' => 'Karnataka',
            'postal_code' => '560038',
            'country' => 'India',
        ]);

        $this->payment = Payments::create([
            'order_id' => $this->order->id,
            'reference_id' => 'PMT-TEST-1001',
            'gateway' => 'razorpay',
            'razorpay_order_id' => 'order_test_998877',
            'currency' => 'INR',
            'amount' => 4999.00,
            'status' => 'pending',
        ]);
    }

    public function test_razorpay_valid_signature_is_verified(): void
    {
        $razorpayOrderId = 'order_test_998877';
        $razorpayPaymentId = 'pay_test_554433';
        $validSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $this->secret);

        $service = app(RazorpayService::class);
        $isValid = $service->verifyPaymentSignature(
            $razorpayOrderId,
            $razorpayPaymentId,
            $validSignature
        );

        $this->assertTrue($isValid);
    }

    public function test_razorpay_tampered_signature_is_rejected(): void
    {
        $razorpayOrderId = 'order_test_998877';
        $razorpayPaymentId = 'pay_test_554433';
        $tamperedSignature = 'invalid_tampered_signature_hex_value';

        $service = app(RazorpayService::class);
        $isValid = $service->verifyPaymentSignature(
            $razorpayOrderId,
            $razorpayPaymentId,
            $tamperedSignature
        );

        $this->assertFalse($isValid);
    }

    public function test_verify_payment_endpoint_marks_order_and_payment_paid(): void
    {
        $razorpayOrderId = 'order_test_998877';
        $razorpayPaymentId = 'pay_test_554433';
        $validSignature = hash_hmac('sha256', $razorpayOrderId . '|' . $razorpayPaymentId, $this->secret);

        $response = $this->post(route('checkout.verify-payment'), [
            'razorpay_order_id' => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'razorpay_signature' => $validSignature,
        ]);

        $response->assertRedirect(route('checkout.success', $this->order->id));

        $this->assertEquals('paid', $this->order->fresh()->payment_status);
        $this->assertEquals('success', $this->payment->fresh()->status);
        $this->assertEquals($razorpayPaymentId, $this->payment->fresh()->razorpay_payment_id);
    }
}
