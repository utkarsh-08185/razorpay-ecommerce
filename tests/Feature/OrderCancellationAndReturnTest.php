<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItems;
use App\Models\Payments;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\ReturnLog;
use App\Models\User;
use App\Services\RazorpayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class OrderCancellationAndReturnTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $customerUser;
    protected Product $product;
    protected ProductVariant $variant;
    protected Category $category;

    protected function setUp(): void
    {
        parent::setUp();

        Config::set('services.payments.razorpay.key', 'rzp_test_sampleKey');
        Config::set('services.payments.razorpay.secret', 'test_secret_key_12345');

        $this->app->singleton(RazorpayService::class, function () {
            return new RazorpayService();
        });

        $this->adminUser = User::create([
            'name' => 'Master Administrator',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('1234567890'),
            'role' => 'admin',
            'phone' => '+919876543210',
            'phone_normalized' => '+919876543210',
            'is_active' => true,
        ]);
        $this->adminUser->email_verified_at = now();
        $this->adminUser->save();

        $this->customerUser = User::create([
            'name' => 'Aditya Verma',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('1234567890'),
            'role' => 'customer',
            'phone' => '+919876500000',
            'phone_normalized' => '+919876500000',
            'is_active' => true,
        ]);
        $this->customerUser->email_verified_at = now();
        $this->customerUser->save();

        $this->category = Category::create([
            'name' => 'Suits & Tailoring',
            'slug' => 'suits-tailoring',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $this->category->id,
            'name' => 'Vicuna Tuxedo Jacket',
            'slug' => 'vicuna-tuxedo-jacket',
            'sku' => 'VIC-TUX-001',
            'description' => 'Fine bespoke vicuna wool tailored jacket with silk lapels.',
            'marked_price' => 25000,
            'selling_price' => 20000,
            'stock_quantity' => 10,
            'is_active' => true,
            'is_featured' => true,
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'VIC-TUX-BLK-40R',
            'size' => '40R',
            'color' => 'Black',
            'stock_quantity' => 5,
            'is_active' => true,
        ]);
    }

    public function test_admin_login_reroutes_directly_to_admin_dashboard(): void
    {
        $response = $this->post(route('login'), [
            'email' => 'admin@gmail.com',
            'password' => '1234567890',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($this->adminUser);
    }

    public function test_authenticated_admin_visiting_login_redirects_to_admin_dashboard(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('login'));
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_customer_can_cancel_paid_order_and_triggers_razorpay_refund_and_return_log(): void
    {
        // 1. Create paid order
        $order = Order::create([
            'user_id' => $this->customerUser->id,
            'reference_id' => 'NW-TEST-88991',
            'subtotal' => 20000,
            'total_price' => 20000,
            'status' => 'completed',
            'payment_status' => 'paid',
            'recipient_name' => 'Aditya Verma',
            'phone' => '+919876500000',
            'address_line_1' => 'Marine Drive 102',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400020',
        ]);

        OrderItems::create([
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
            'product_name' => $this->product->name,
            'sku' => $this->variant->sku,
            'price' => 20000,
            'quantity' => 2,
            'total' => 40000,
            'status' => 'processing',
        ]);

        $payment = Payments::create([
            'order_id' => $order->id,
            'reference_id' => 'PR-TEST-88991',
            'gateway' => 'razorpay',
            'razorpay_order_id' => 'order_test_88991',
            'razorpay_payment_id' => 'pay_test_88991',
            'currency' => 'INR',
            'amount' => 20000,
            'status' => 'success',
            'verified_at' => now(),
        ]);

        // Customer cancels order
        $response = $this->actingAs($this->customerUser)
            ->post(route('orders.cancel', $order->id), [
                'reason' => 'Changed my style preference',
            ]);

        $response->assertSessionHas('success');

        // Check Order was updated
        $order->refresh();
        $this->assertEquals('cancelled', $order->status);
        $this->assertEquals('refunded', $order->payment_status);

        // Check Payment was updated
        $payment->refresh();
        $this->assertEquals('refunded', $payment->status);
        $this->assertNotNull($payment->razorpay_refund_id);
        $this->assertEquals(20000.00, (float) $payment->refund_amount);
        $this->assertNotNull($payment->refunded_at);

        // Check ReturnLog record was created in database
        $returnLog = ReturnLog::where('order_id', $order->id)->first();
        $this->assertNotNull($returnLog);
        $this->assertEquals($order->id, $returnLog->order_id);
        $this->assertEquals($this->customerUser->id, $returnLog->user_id);
        $this->assertEquals('customer', $returnLog->cancelled_by);
        $this->assertEquals('Changed my style preference', $returnLog->reason);
        $this->assertEquals(20000.00, (float) $returnLog->refund_amount);
        $this->assertEquals('processed', $returnLog->status);
        $this->assertNotNull($returnLog->razorpay_refund_id);
        $this->assertTrue($returnLog->restocked);
    }

    public function test_order_cancellation_restocks_inventory(): void
    {
        $initialProductStock = $this->product->stock_quantity; // 10
        $initialVariantStock = $this->variant->stock_quantity; // 5

        $order = Order::create([
            'user_id' => $this->customerUser->id,
            'reference_id' => 'NW-TEST-RESTOCK',
            'subtotal' => 20000,
            'total_price' => 20000,
            'status' => 'pending',
            'payment_status' => 'pending',
            'recipient_name' => 'Aditya Verma',
            'phone' => '+919876500000',
            'address_line_1' => 'Bandra West',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400050',
        ]);

        OrderItems::create([
            'order_id' => $order->id,
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
            'product_name' => $this->product->name,
            'sku' => $this->variant->sku,
            'price' => 20000,
            'quantity' => 3,
            'total' => 60000,
            'status' => 'pending',
        ]);

        $this->actingAs($this->customerUser)
            ->post(route('orders.cancel', $order->id));

        $this->product->refresh();
        $this->variant->refresh();

        $this->assertEquals($initialProductStock + 3, $this->product->stock_quantity);
        $this->assertEquals($initialVariantStock + 3, $this->variant->stock_quantity);
    }

    public function test_admin_can_cancel_order_via_status_update_and_generates_return_log(): void
    {
        $order = Order::create([
            'user_id' => $this->customerUser->id,
            'reference_id' => 'NW-TEST-ADMINCANCEL',
            'subtotal' => 20000,
            'total_price' => 20000,
            'status' => 'pending',
            'payment_status' => 'paid',
            'recipient_name' => 'Aditya Verma',
            'phone' => '+919876500000',
            'address_line_1' => 'Colaba',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400005',
        ]);

        Payments::create([
            'order_id' => $order->id,
            'reference_id' => 'PR-TEST-ADMIN',
            'gateway' => 'razorpay',
            'razorpay_order_id' => 'order_test_admin',
            'razorpay_payment_id' => 'pay_test_admin',
            'currency' => 'INR',
            'amount' => 20000,
            'status' => 'success',
            'verified_at' => now(),
        ]);

        $response = $this->actingAs($this->adminUser)
            ->patch(route('admin.orders.update-status', $order->id), [
                'status' => 'cancelled',
                'cancel_reason' => 'Quality check failure at atelier',
            ]);

        $response->assertSessionHas('success');

        $order->refresh();
        $this->assertEquals('cancelled', $order->status);
        $this->assertEquals('refunded', $order->payment_status);

        $returnLog = ReturnLog::where('order_id', $order->id)->first();
        $this->assertNotNull($returnLog);
        $this->assertEquals('admin', $returnLog->cancelled_by);
        $this->assertEquals('Quality check failure at atelier', $returnLog->reason);
        $this->assertEquals('processed', $returnLog->status);
    }

    public function test_admin_can_view_return_logs_index_and_show(): void
    {
        $order = Order::create([
            'user_id' => $this->customerUser->id,
            'reference_id' => 'NW-TEST-RETURN-VIEW',
            'subtotal' => 20000,
            'total_price' => 20000,
            'status' => 'cancelled',
            'payment_status' => 'refunded',
            'recipient_name' => 'Aditya Verma',
            'phone' => '+919876500000',
            'address_line_1' => 'Colaba',
            'city' => 'Mumbai',
            'state' => 'Maharashtra',
            'postal_code' => '400005',
        ]);

        $returnLog = ReturnLog::create([
            'order_id' => $order->id,
            'user_id' => $this->customerUser->id,
            'return_number' => 'RET-261009-TEST1',
            'reason' => 'Customer requested refund',
            'refund_amount' => 20000,
            'currency' => 'INR',
            'status' => 'processed',
            'razorpay_payment_id' => 'pay_test_view',
            'razorpay_refund_id' => 'rfnd_test_view123',
            'restocked' => true,
            'cancelled_by' => 'customer',
        ]);

        // Customer cannot access admin returns
        $this->actingAs($this->customerUser)
            ->get(route('admin.returns.index'))
            ->assertStatus(403);

        // Admin can access returns list
        $response = $this->actingAs($this->adminUser)->get(route('admin.returns.index'));
        $response->assertStatus(200);
        $response->assertSee('RET-261009-TEST1');
        $response->assertSee('rfnd_test_view123');

        // Admin can access return details
        $detailResponse = $this->actingAs($this->adminUser)->get(route('admin.returns.show', $returnLog->id));
        $detailResponse->assertStatus(200);
        $detailResponse->assertSee('RET-261009-TEST1');
        $detailResponse->assertSee('Customer requested refund');
    }
}
