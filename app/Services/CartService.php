<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

class CartService
{
    /**
     * Get or create the active cart.
     */
    public function getCart(): Cart
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(['user_id' => Auth::id()]);
        }

        $sessionId = Session::getId();
        return Cart::firstOrCreate([
            'session_id' => $sessionId,
            'user_id' => null,
        ]);
    }

    /**
     * Merge guest cart into user cart upon login.
     */
    public function mergeGuestCart(int $userId): void
    {
        $sessionId = Session::getId();
        $guestCart = Cart::where('session_id', $sessionId)->whereNull('user_id')->first();

        if (! $guestCart) {
            return;
        }

        $userCart = Cart::firstOrCreate(['user_id' => $userId]);

        foreach ($guestCart->items as $item) {
            $existing = CartItem::where('cart_id', $userCart->id)
                ->where('product_id', $item->product_id)
                ->where('size', $item->size)
                ->where('color', $item->color)
                ->first();

            if ($existing) {
                $existing->quantity += $item->quantity;
                $existing->save();
            } else {
                $item->cart_id = $userCart->id;
                $item->save();
            }
        }

        $guestCart->delete();
    }

    /**
     * Add an item to the cart.
     */
    public function addItem(int $productId, ?string $size = null, ?string $color = null, int $quantity = 1): array
    {
        $product = Product::with('variants')->findOrFail($productId);

        if (! $product->is_active) {
            return ['success' => false, 'message' => 'Product is not available.'];
        }

        // Validate variant / stock
        $variant = null;
        if ($size && $color) {
            $variant = $product->variants()
                ->where('size', $size)
                ->where('color', $color)
                ->first();

            if ($variant && $variant->stock_quantity < $quantity) {
                return ['success' => false, 'message' => "Only {$variant->stock_quantity} left in stock for this variant."];
            }
        }

        if (! $variant && $product->stock_quantity < $quantity) {
            return ['success' => false, 'message' => "Only {$product->stock_quantity} units available in stock."];
        }

        $price = $variant && $variant->price_override ? $variant->price_override : $product->selling_price;
        $cart = $this->getCart();

        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $product->id)
            ->where('size', $size)
            ->where('color', $color)
            ->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantity;
            $maxStock = $variant ? $variant->stock_quantity : $product->stock_quantity;
            if ($maxStock < $newQuantity) {
                return ['success' => false, 'message' => "Cannot add more. Maximum available stock is {$maxStock}."];
            }
            $cartItem->quantity = $newQuantity;
            $cartItem->price = $price;
            $cartItem->save();
        } else {
            $cartItem = CartItem::create([
                'cart_id' => $cart->id,
                'product_id' => $product->id,
                'variant_id' => $variant ? $variant->id : null,
                'size' => $size,
                'color' => $color,
                'quantity' => $quantity,
                'price' => $price,
            ]);
        }

        return [
            'success' => true,
            'message' => "{$product->name} added to cart.",
            'total_items' => $cart->items()->sum('quantity'),
            'subtotal' => $this->calculateTotals($cart)['subtotal'],
        ];
    }

    /**
     * Update quantity of an item.
     */
    public function updateQuantity(int $itemId, int $quantity): array
    {
        $cart = $this->getCart();
        $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $itemId)->first();

        if (! $cartItem) {
            return ['success' => false, 'message' => 'Cart item not found.'];
        }

        if ($quantity <= 0) {
            $cartItem->delete();
            return [
                'success' => true,
                'message' => 'Item removed.',
                'total_items' => $cart->items()->sum('quantity'),
                'subtotal' => $this->calculateTotals($cart)['subtotal'],
            ];
        }

        // Check stock
        if ($cartItem->variant && $cartItem->variant->stock_quantity < $quantity) {
            return ['success' => false, 'message' => "Maximum available stock is {$cartItem->variant->stock_quantity}."];
        }

        if (! $cartItem->variant && $cartItem->product && $cartItem->product->stock_quantity < $quantity) {
            return ['success' => false, 'message' => "Maximum available stock is {$cartItem->product->stock_quantity}."];
        }

        $cartItem->quantity = $quantity;
        $cartItem->save();

        return [
            'success' => true,
            'message' => 'Cart updated.',
            'total_items' => $cart->items()->sum('quantity'),
            'subtotal' => $this->calculateTotals($cart)['subtotal'],
            'item_subtotal' => $cartItem->subtotal,
        ];
    }

    /**
     * Remove an item from the cart.
     */
    public function removeItem(int $itemId): array
    {
        $cart = $this->getCart();
        $cartItem = CartItem::where('cart_id', $cart->id)->where('id', $itemId)->first();

        if ($cartItem) {
            $cartItem->delete();
        }

        return [
            'success' => true,
            'message' => 'Item removed from cart.',
            'total_items' => $cart->items()->sum('quantity'),
            'subtotal' => $this->calculateTotals($cart)['subtotal'],
        ];
    }

    /**
     * Clear all items in cart.
     */
    public function clearCart(): void
    {
        $cart = $this->getCart();
        $cart->items()->delete();
    }

    /**
     * Calculate verified server-side totals.
     */
    public function calculateTotals(?Cart $cart = null): array
    {
        if (! $cart) {
            $cart = $this->getCart();
        }

        $cart->load(['items.product', 'items.variant']);

        $subtotal = 0.0;
        $originalTotal = 0.0;
        $totalItems = 0;

        foreach ($cart->items as $item) {
            // Fresh price check from DB
            $unitPrice = $item->variant && $item->variant->price_override
                ? (float) $item->variant->price_override
                : (float) $item->product->selling_price;

            $markedPrice = (float) $item->product->marked_price;

            $subtotal += $unitPrice * $item->quantity;
            $originalTotal += $markedPrice * $item->quantity;
            $totalItems += $item->quantity;
        }

        $discount = max(0.0, $originalTotal - $subtotal);

        // Free shipping on all orders over ₹999 or flat ₹99
        $shipping = ($subtotal > 999 || $subtotal == 0) ? 0.0 : 99.0;
        $tax = 0.0; // All taxes included in selling price for D2C fashion in India (GST inclusive)
        $grandTotal = $subtotal + $shipping;

        return [
            'subtotal' => round($subtotal, 2),
            'original_total' => round($originalTotal, 2),
            'discount' => round($discount, 2),
            'shipping' => round($shipping, 2),
            'tax' => round($tax, 2),
            'grand_total' => round($grandTotal, 2),
            'total_items' => $totalItems,
        ];
    }
}
