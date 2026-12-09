<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Payments;
use App\Models\Product;
use App\Models\User;

class AdminController extends Controller
{
    public function dashboard()
    {
        $grossSales = Order::where('payment_status', 'paid')->sum('total_price');
        $totalOrders = Order::count();
        $successfulPayments = Payments::where('status', 'success')->count();
        $pendingPayments = Order::where('payment_status', 'pending')->count();
        $totalCustomers = User::where('role', 'customer')->count();

        $recentOrders = Order::with(['user', 'items', 'latestPayment'])
            ->latest()
            ->take(6)
            ->get();

        $lowStockProducts = Product::with('category')
            ->where('stock_quantity', '<=', 20)
            ->orderBy('stock_quantity', 'asc')
            ->take(6)
            ->get();

        $topProducts = Product::with('category')
            ->where('is_featured', true)
            ->take(6)
            ->get();

        return view('admin.dashboard', compact(
            'grossSales',
            'totalOrders',
            'successfulPayments',
            'pendingPayments',
            'totalCustomers',
            'recentOrders',
            'lowStockProducts',
            'topProducts'
        ));
    }
}
