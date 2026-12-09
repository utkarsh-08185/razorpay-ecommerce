@extends('layouts.app')

@section('title', 'My Orders — NexaGlam')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    
    <div class="mb-8">
        <h1 class="font-editorial text-3xl sm:text-4xl font-extrabold text-[#141416]">Order History</h1>
        <p class="text-xs text-[#71717A] mt-1">Review past wardrobe purchases and active shipments</p>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-black/5 shadow-sm space-y-4">
                    <!-- Order Header -->
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-4 border-b border-black/5 gap-3">
                        <div class="flex items-center gap-4">
                            <div>
                                <p class="text-[10px] uppercase font-bold tracking-widest text-[#71717A]">Order Number</p>
                                <p class="font-mono font-bold text-sm text-[#141416]">{{ $order->order_number }}</p>
                            </div>
                            <div class="hidden sm:block border-l border-black/10 h-8"></div>
                            <div class="hidden sm:block">
                                <p class="text-[10px] uppercase font-bold tracking-widest text-[#71717A]">Placed On</p>
                                <p class="text-xs font-semibold text-[#141416]">{{ $order->created_at->format('d M Y, h:i A') }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <!-- Payment Status Badge -->
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider 
                                {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : ($order->payment_status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                Payment: {{ $order->payment_status ?? 'Pending' }}
                            </span>

                            <!-- Fulfillment Status Badge -->
                            <span class="px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#F4F1EA] text-[#141416]">
                                Status: {{ ucfirst($order->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Items Preview & Total -->
                    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                        <!-- Items Thumbnails & Details -->
                        <div class="flex-1 space-y-2">
                            @foreach($order->items as $item)
                                <div class="flex items-center gap-3 text-xs">
                                    @if($item->image)
                                        <img src="{{ $item->image }}" alt="{{ $item->product_name }}" class="w-10 h-12 object-cover rounded-lg bg-[#F4F1EA] shrink-0">
                                    @endif
                                    <div>
                                        <p class="font-bold text-[#141416]">{{ $item->product_name }}</p>
                                        <p class="text-[11px] text-[#71717A]">
                                            Qty: {{ (int) $item->quantity }} @if($item->size)&bull; Size: {{ $item->size }}@endif @if($item->color)&bull; Color: {{ $item->color }}@endif
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <!-- Amount & Action -->
                        <div class="flex items-center justify-between lg:justify-end gap-6 border-t lg:border-t-0 pt-3 lg:pt-0 border-black/5">
                            <div class="lg:text-right">
                                <p class="text-[10px] uppercase font-bold tracking-widest text-[#71717A]">Total Paid</p>
                                <p class="font-bold text-base text-[#141416]">₹{{ number_format($order->total_price, 2) }}</p>
                            </div>

                            <div class="flex items-center gap-2">
                                @if($order->payment_status !== 'paid' && $order->status !== 'cancelled')
                                    <form action="{{ route('orders.retry', $order->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-4 py-2 bg-[#C29D59] hover:bg-[#A17F3E] text-[#141416] text-xs font-bold uppercase tracking-wider rounded-xl transition-colors">
                                            Pay Now
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('orders.show', $order->id) }}" 
                                   class="px-4 py-2 bg-[#141416] hover:bg-black text-[#FCFBF9] text-xs font-bold uppercase tracking-wider rounded-xl transition-colors">
                                    View Details &rarr;
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="pt-6 flex justify-center">
                {{ $orders->links() }}
            </div>
        </div>
    @else
        <div class="bg-white rounded-3xl p-16 text-center border border-black/5 max-w-lg mx-auto shadow-sm">
            <svg class="w-12 h-12 text-[#71717A] mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            <h2 class="font-editorial text-2xl font-bold text-[#141416]">No Orders Placed Yet</h2>
            <p class="text-xs text-[#71717A] mt-2 mb-6">Explore our curated collections and place your first order.</p>
            <a href="{{ route('shop') }}" class="px-6 py-3 bg-[#141416] text-[#FCFBF9] text-xs font-bold uppercase tracking-wider rounded-xl">
                Browse Collection
            </a>
        </div>
    @endif

</div>
@endsection
