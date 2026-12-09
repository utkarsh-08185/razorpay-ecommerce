@extends('layouts.app')

@section('title', 'Order Confirmed #' . $order->order_number . ' — NexaGlam')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-black/5 shadow-xl text-center space-y-6">
        
        <!-- Success Badge -->
        <div class="w-20 h-20 bg-emerald-50 text-emerald-600 rounded-full flex items-center justify-center mx-auto border border-emerald-100 shadow-sm animate-bounce-short">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
        </div>

        <div>
            <span class="text-xs uppercase font-bold tracking-widest text-emerald-600">Payment Verified via Razorpay</span>
            <h1 class="font-editorial text-3xl sm:text-5xl font-extrabold text-[#141416] mt-1">Order Confirmed!</h1>
            <p class="text-xs text-[#71717A] mt-2 max-w-md mx-auto leading-relaxed">
                Thank you for your order. We are preparing your wardrobe pieces for express dispatch.
            </p>
        </div>

        <!-- Key Metadata Chips -->
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-4 border-y border-black/5 text-left text-xs">
            <div>
                <p class="text-[#71717A]">Order Number</p>
                <p class="font-mono font-bold text-[#141416] text-sm mt-0.5">{{ $order->order_number }}</p>
            </div>
            <div>
                <p class="text-[#71717A]">Payment Status</p>
                <span class="inline-block mt-0.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase bg-emerald-100 text-emerald-800">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
            <div>
                <p class="text-[#71717A]">Razorpay Payment ID</p>
                <p class="font-mono font-semibold text-[#141416] truncate mt-0.5" title="{{ $order->latestPayment->razorpay_payment_id ?? 'N/A' }}">
                    {{ $order->latestPayment->razorpay_payment_id ?? 'Verified' }}
                </p>
            </div>
            <div>
                <p class="text-[#71717A]">Grand Total</p>
                <p class="font-bold text-[#141416] text-sm mt-0.5">₹{{ number_format($order->total_price, 2) }}</p>
            </div>
        </div>

        <!-- Order Items List -->
        <div class="text-left space-y-4">
            <h3 class="text-xs uppercase font-bold tracking-wider text-[#141416]">Items Purchased</h3>
            <div class="divide-y divide-black/5 rounded-2xl bg-[#FCFBF9] border border-black/5 p-4 space-y-3">
                @foreach($order->items as $item)
                    <div class="pt-3 first:pt-0 flex items-center justify-between gap-4 text-xs">
                        <div class="flex items-center gap-3">
                            @if($item->image)
                                <img src="{{ $item->image }}" alt="{{ $item->product_name }}" class="w-12 h-14 object-cover rounded-lg bg-[#F4F1EA]">
                            @endif
                            <div>
                                <p class="font-bold text-[#141416]">{{ $item->product_name }}</p>
                                <p class="text-[#71717A] text-[11px]">
                                    Qty: {{ (int) $item->quantity }} @if($item->size)&bull; Size: {{ $item->size }}@endif @if($item->color)&bull; Color: {{ $item->color }}@endif
                                </p>
                            </div>
                        </div>
                        <span class="font-bold text-[#141416]">₹{{ number_format($item->total, 2) }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Delivery Snapshot -->
        <div class="text-left bg-[#F4F1EA] rounded-2xl p-4 border border-black/5 text-xs">
            <h4 class="font-bold uppercase tracking-wider text-[#141416] mb-1">Delivering To</h4>
            <p class="text-[#141416] font-semibold">{{ $order->recipient_name }} &bull; {{ $order->phone }}</p>
            <p class="text-[#71717A] mt-0.5">
                {{ $order->address_line_1 }}@if($order->address_line_2), {{ $order->address_line_2 }}@endif, {{ $order->city }}, {{ $order->state }} &mdash; {{ $order->postal_code }}
            </p>
        </div>

        <!-- Action CTAs -->
        <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('orders.show', $order->id) }}" 
               class="w-full sm:w-auto px-8 py-3.5 bg-[#141416] hover:bg-black text-[#FCFBF9] text-xs font-bold uppercase tracking-widest rounded-xl transition-all shadow-md">
                View In Order History &rarr;
            </a>
            <a href="{{ route('shop') }}" 
               class="w-full sm:w-auto px-8 py-3.5 bg-white border border-black/15 text-[#141416] hover:bg-[#F4F1EA] text-xs font-bold uppercase tracking-widest rounded-xl transition-all">
                Continue Shopping
            </a>
        </div>

    </div>

</div>
@endsection
