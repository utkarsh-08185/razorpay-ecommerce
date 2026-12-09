<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->get();
        $featuredProducts = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->where('is_featured', true)
            ->take(8)
            ->get();

        $newArrivals = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->latest()
            ->take(8)
            ->get();

        $bestSellers = Product::with(['category', 'variants'])
            ->where('is_active', true)
            ->orderBy('stock_quantity', 'asc') // active products in high demand
            ->take(8)
            ->get();

        return view('home', compact('categories', 'featuredProducts', 'newArrivals', 'bestSellers'));
    }

    public function about()
    {
        return view('pages.about');
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        return back()->with('success', 'Thank you for reaching out to NexaGlam Concierge. Our dermal specialists and skincare concierge will respond within 24 hours.');
    }
}
