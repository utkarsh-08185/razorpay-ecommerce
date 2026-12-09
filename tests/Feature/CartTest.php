<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\User;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Tests\TestCase;

class CartTest extends TestCase
{
    use RefreshDatabase;

    protected Product $product;
    protected ProductVariant $variant;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create([
            'name' => 'Linen Shirts',
            'slug' => 'linen-shirts',
            'description' => 'Pure French flax linen.',
            'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800',
            'is_active' => true,
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'French Linen Camp Collar Shirt',
            'slug' => 'french-linen-camp-collar-shirt',
            'sku' => 'NX-SHIRT-001',
            'selling_price' => 3499.00,
            'marked_price' => 5499.00,
            'stock_quantity' => 20,
            'description' => 'Pure breathable flax linen.',
            'fabric_details' => '100% French Flax Linen',
            'images' => ['https://images.unsplash.com/photo-1521572267360-ee0c2909d518?w=800'],
            'is_featured' => true,
            'is_active' => true,
        ]);

        $this->variant = ProductVariant::create([
            'product_id' => $this->product->id,
            'sku' => 'NX-SHIRT-001-M-NAT',
            'size' => 'M',
            'color' => 'Natural Ecru',
            'stock_quantity' => 10,
            'is_active' => true,
        ]);

        $this->user = User::create([
            'name' => 'Aditya Roy',
            'email' => 'aditya@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'is_active' => true,
        ]);
    }

    public function test_user_can_add_item_to_cart_and_view_bag(): void
    {
        $response = $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
            'size' => 'M',
            'color' => 'Natural Ecru',
            'quantity' => 2,
        ]);

        $response->assertRedirect(route('cart.index'));
        $response->assertSessionHas('success');

        $cartResponse = $this->actingAs($this->user)->get(route('cart.index'));
        $cartResponse->assertStatus(200);
        $cartResponse->assertSee('French Linen Camp Collar Shirt');
        $cartResponse->assertSee('6,998'); // 2 * 3499
    }

    public function test_can_update_cart_quantity(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $cart = Cart::where('user_id', $this->user->id)->first();
        $item = $cart->items()->first();

        $response = $this->actingAs($this->user)->patch(route('cart.update', $item->id), [
            'quantity' => 3,
        ]);

        $response->assertSessionHas('success');
        $this->assertEquals(3, $item->fresh()->quantity);
    }

    public function test_can_remove_item_from_cart(): void
    {
        $this->actingAs($this->user)->post(route('cart.add'), [
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);

        $cart = Cart::where('user_id', $this->user->id)->first();
        $item = $cart->items()->first();

        $response = $this->actingAs($this->user)->delete(route('cart.remove', $item->id));

        $response->assertSessionHas('success');
        $this->assertDatabaseMissing('cart_items', ['id' => $item->id]);
    }

    public function test_guest_cart_merges_into_user_cart(): void
    {
        $sessionId = session()->getId();
        $guestCart = Cart::create([
            'session_id' => $sessionId,
            'user_id' => null,
        ]);

        $guestCart->items()->create([
            'product_id' => $this->product->id,
            'variant_id' => $this->variant->id,
            'size' => 'M',
            'color' => 'Natural Ecru',
            'price' => $this->product->selling_price,
            'quantity' => 2,
        ]);

        $cartService = app(CartService::class);
        $cartService->mergeGuestCart($this->user->id);

        $userCart = Cart::where('user_id', $this->user->id)->first();
        $this->assertNotNull($userCart);
        $this->assertEquals(1, $userCart->items()->count());
        $this->assertEquals(2, $userCart->items()->first()->quantity);
        $this->assertDatabaseMissing('carts', ['id' => $guestCart->id]);
    }
}
