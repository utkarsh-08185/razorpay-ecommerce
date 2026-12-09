<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }

    public function index()
    {
        $cart = $this->cartService->getCart();
        $totals = $this->cartService->calculateTotals($cart);

        return view('cart.index', compact('cart', 'totals'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'size' => ['nullable', 'string'],
            'color' => ['nullable', 'string'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        $quantity = $request->input('quantity', 1);
        $result = $this->cartService->addItem(
            (int) $request->product_id,
            $request->size,
            $request->color,
            $quantity
        );

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return redirect()->route('cart.index')->with('success', $result['message']);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:50'],
        ]);

        $result = $this->cartService->updateQuantity((int) $id, (int) $request->quantity);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result, $result['success'] ? 200 : 422);
        }

        if (! $result['success']) {
            return back()->with('error', $result['message']);
        }

        return back()->with('success', $result['message']);
    }

    public function remove(Request $request, $id)
    {
        $result = $this->cartService->removeItem((int) $id);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json($result);
        }

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        $this->cartService->clearCart();
        return redirect()->route('cart.index')->with('success', 'Shopping bag cleared.');
    }

    public function badge()
    {
        $cart = $this->cartService->getCart();
        $totals = $this->cartService->calculateTotals($cart);

        return response()->json([
            'count' => $totals['total_items'],
            'subtotal' => $totals['subtotal'],
            'formatted_subtotal' => '₹' . number_format($totals['subtotal'], 2),
        ]);
    }
}
