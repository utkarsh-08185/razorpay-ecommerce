@extends('layouts.app')

@section('title', 'Shopping Bag — NexaGlam')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    
    <!-- Title -->
    <div class="flex items-end justify-between border-b border-black/10 pb-6 mb-8">
        <div>
            <h1 class="font-editorial text-3xl sm:text-4xl font-extrabold text-[#141416]">Shopping Bag</h1>
            <p class="text-xs text-[#71717A] mt-1">{{ $totals['total_items'] }} items selected</p>
        </div>
        @if(!$cart->items->isEmpty())
            <form action="{{ route('cart.clear') }}" method="POST">
                @csrf
                <button type="submit" onclick="return confirm('Are you sure you want to clear your shopping bag?')"
                        class="text-xs text-[#71717A] hover:text-red-600 transition-colors">
                    Clear Entire Bag
                </button>
            </form>
        @endif
    </div>

    @if($cart->items->isEmpty())
        <!-- Empty Bag State -->
        <div class="bg-white rounded-3xl p-16 text-center border border-black/5 max-w-xl mx-auto my-12 shadow-sm">
            <div class="w-16 h-16 rounded-full bg-[#F4F1EA] text-[#71717A] flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <h2 class="font-editorial text-2xl font-bold text-[#141416]">Your Shopping Bag Is Empty</h2>
            <p class="text-xs text-[#71717A] mt-2 mb-8 max-w-sm mx-auto leading-relaxed">
                Discover our latest drop of heavyweight oversized tees, breathable linen shirts, and modular cargo trousers.
            </p>
            <a href="{{ route('shop') }}" 
               class="px-8 py-4 bg-[#141416] hover:bg-black text-[#FCFBF9] text-xs font-bold uppercase tracking-widest rounded-2xl shadow-xl transition-all">
                Explore The Wardrobe &rarr;
            </a>
        </div>
    @else
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
            
            <!-- Items Column (7 cols) -->
            <div class="lg:col-span-7 space-y-4">
                
                <!-- Free Shipping Progress -->
                @if($totals['subtotal'] < 999)
                    <div class="bg-[#F4F1EA] rounded-2xl p-4 border border-black/5 text-xs text-[#141416]">
                        <div class="flex justify-between font-semibold mb-1.5">
                            <span>Add ₹{{ number_format(999 - $totals['subtotal'], 2) }} more for Free Express Delivery</span>
                            <span>{{ round(($totals['subtotal'] / 999) * 100) }}%</span>
                        </div>
                        <div class="w-full bg-black/10 rounded-full h-1.5 overflow-hidden">
                            <div class="bg-[#C29D59] h-1.5 rounded-full" style="width: {{ min(100, ($totals['subtotal'] / 999) * 100) }}%"></div>
                        </div>
                    </div>
                @else
                    <div class="bg-emerald-50 text-emerald-800 rounded-2xl p-3.5 border border-emerald-200 text-xs font-semibold flex items-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>Congratulations! You qualify for Free Express Shipping.</span>
                    </div>
                @endif

                <!-- Items Loop -->
                @foreach($cart->items as $item)
                    <div class="bg-white rounded-2xl p-4 sm:p-5 border border-black/5 shadow-sm flex gap-4 sm:gap-6 items-center">
                        <!-- Image -->
                        <a href="{{ route('products.show', $item->product->slug) }}" class="w-20 sm:w-24 aspect-[3/4] rounded-xl overflow-hidden bg-[#F4F1EA] shrink-0">
                            <img src="{{ $item->product->primary_image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        </a>

                        <!-- Info -->
                        <div class="flex-1 min-w-0">
                            <div class="flex items-start justify-between gap-2">
                                <div>
                                    <h3 class="font-bold text-sm text-[#141416] hover:text-[#C29D59] transition-colors truncate">
                                        <a href="{{ route('products.show', $item->product->slug) }}">{{ $item->product->name }}</a>
                                    </h3>
                                    <div class="flex items-center gap-3 text-xs text-[#71717A] mt-1">
                                        @if($item->size)
                                            <span>Size: <strong class="text-[#141416]">{{ $item->size }}</strong></span>
                                        @endif
                                        @if($item->color)
                                            <span>Color: <strong class="text-[#141416]">{{ $item->color }}</strong></span>
                                        @endif
                                    </div>
                                </div>

                                <!-- Remove Button -->
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-[#71717A] hover:text-red-600 p-1 transition-colors" title="Remove item">
                                        &times;
                                    </button>
                                </form>
                            </div>

                            <!-- Price and Quantity Row -->
                            <div class="flex items-center justify-between mt-4">
                                <div class="flex items-center border border-black/10 rounded-xl bg-[#FCFBF9] p-0.5">
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}">
                                        <button type="submit" class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-[#141416] hover:bg-[#F4F1EA]">&minus;</button>
                                    </form>
                                    <span class="w-8 text-center text-xs font-bold">{{ $item->quantity }}</span>
                                    <form action="{{ route('cart.update', $item->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}">
                                        <button type="submit" class="w-7 h-7 rounded-lg flex items-center justify-center text-xs font-bold text-[#141416] hover:bg-[#F4F1EA]">&plus;</button>
                                    </form>
                                </div>

                                <div class="text-right">
                                    <p class="font-extrabold text-sm sm:text-base text-[#141416]">₹{{ number_format($item->subtotal, 2) }}</p>
                                    <p class="text-[10px] text-[#71717A]">₹{{ number_format($item->price, 2) }} each</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Order Summary Column (5 cols) -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-black/5 shadow-lg sticky top-28 space-y-6">
                    <h2 class="font-editorial text-xl font-bold text-[#141416] pb-4 border-b border-black/5">
                        Order Summary
                    </h2>

                    <div class="space-y-3.5 text-xs">
                        <div class="flex justify-between text-[#71717A]">
                            <span>Marked MRP Total</span>
                            <span class="line-through">₹{{ number_format($totals['original_total'], 2) }}</span>
                        </div>

                        @if($totals['discount'] > 0)
                            <div class="flex justify-between text-emerald-600 font-semibold">
                                <span>Catalogue Discount</span>
                                <span>&minus;₹{{ number_format($totals['discount'], 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-[#141416]">
                            <span>Subtotal</span>
                            <span class="font-bold">₹{{ number_format($totals['subtotal'], 2) }}</span>
                        </div>

                        <div class="flex justify-between text-[#141416]">
                            <span>Shipping</span>
                            @if($totals['shipping'] == 0)
                                <span class="font-bold text-emerald-600 uppercase tracking-wide">FREE</span>
                            @else
                                <span class="font-bold">₹{{ number_format($totals['shipping'], 2) }}</span>
                            @endif
                        </div>

                        <div class="flex justify-between text-[#71717A]">
                            <span>Estimated Taxes</span>
                            <span>Included (GST)</span>
                        </div>

                        <div class="pt-4 border-t border-black/10 flex justify-between items-baseline">
                            <div>
                                <span class="text-sm font-bold uppercase tracking-wider text-[#141416]">Payable Amount</span>
                                <p class="text-[10px] text-[#71717A]">In Indian Rupees (INR, ₹)</p>
                            </div>
                            <span class="font-editorial text-2xl font-extrabold text-[#141416]">
                                ₹{{ number_format($totals['grand_total'], 2) }}
                            </span>
                        </div>
                    </div>

                    <div class="pt-2">
                        <a href="{{ route('checkout.index') }}" 
                           class="w-full py-4 bg-[#141416] hover:bg-black text-[#FCFBF9] text-xs font-bold uppercase tracking-widest rounded-2xl shadow-xl transition-all duration-300 flex items-center justify-center gap-2 group">
                            <span>Proceed To Checkout</span>
                            <span class="group-hover:translate-x-1 transition-transform">&rarr;</span>
                        </a>
                    </div>

                    <!-- Payment Assurance Badge -->
                    <div class="pt-2 text-center text-[11px] text-[#71717A] flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M2.166 4.999A11.954 11.954 0 0010 1.944 11.954 11.954 0 0017.834 5c.11.65.166 1.32.166 2.001 0 5.225-3.34 9.67-8 11.317C5.34 16.67 2 12.225 2 7c0-.682.057-1.35.166-2.001zm11.541 3.708a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        <span>Protected by Razorpay Test Payments & SHA-256</span>
                    </div>
                </div>
            </div>

        </div>
    @endif

</div>
@endsection
