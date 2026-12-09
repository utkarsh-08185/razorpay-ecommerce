@extends('layouts.app')

@section('title', 'Order #' . $order->order_number . ' — NexaGlam')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Breadcrumb & Top Bar -->
    <div class="mb-8 pb-6 border-b border-[#ddd7cc] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <nav class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.2em] text-[#747878] mb-1">
                <a href="{{ route('home') }}" class="hover:text-[#171717]">HOME</a>
                <span>&bull;</span>
                <a href="{{ route('orders.index') }}" class="hover:text-[#171717]">ORDERS</a>
                <span>&bull;</span>
                <span class="text-[#171717]">#{{ $order->order_number }}</span>
            </nav>
            <h1 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                ORDER #{{ $order->order_number }}
            </h1>
            <p class="text-xs text-[#747878] mt-1">Placed on {{ $order->created_at->format('M d, Y &bull; h:i A') }}</p>
        </div>

        <div class="flex items-center gap-2">
            <!-- Payment Badge -->
            @if($order->payment_status === 'paid')
                <span class="px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-emerald-50 text-emerald-800 border border-emerald-200 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    Payment Verified (₹{{ number_format($order->total_price, 2) }})
                </span>
            @elseif($order->payment_status === 'failed')
                <span class="px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-red-50 text-red-800 border border-red-200 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-red-600"></span>
                    Payment Failed
                </span>
            @else
                <span class="px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-amber-50 text-amber-800 border border-amber-200 flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-amber-600 animate-pulse"></span>
                    Payment Pending
                </span>
            @endif

            <!-- Fulfillment Status -->
            <span class="px-3 py-1.5 rounded-full text-[11px] font-bold uppercase tracking-wider bg-[#ebe8e1] text-[#171717] border border-[#ddd7cc]">
                Status: {{ ucfirst($order->status) }}
            </span>
        </div>
    </div>

    <!-- Fulfillment Timeline Tracker -->
    <div class="bg-white p-6 rounded-2xl border border-[#ddd7cc] shadow-sm mb-8">
        <h2 class="text-xs font-bold uppercase tracking-[0.2em] text-[#747878] mb-6">ORDER FULFILLMENT LIFECYCLE</h2>
        
        @php
            $steps = ['pending' => 'Order Placed', 'processing' => 'Tailoring & QC', 'shipped' => 'Dispatched', 'delivered' => 'Delivered'];
            $statuses = array_keys($steps);
            $currentIndex = array_search($order->status === 'completed' ? 'delivered' : $order->status, $statuses);
            if ($order->status === 'cancelled') $currentIndex = -1;
        @endphp

        @if($order->status === 'cancelled')
            @php $latestReturn = $order->returnLogs ? $order->returnLogs->first() : null; @endphp
            <div class="p-5 bg-red-50 border border-red-200 rounded-xl space-y-3">
                <div class="flex items-center gap-2 text-red-900 font-bold text-sm">
                    <span class="material-symbols-outlined text-[20px] text-red-600">cancel</span>
                    <span>This order has been cancelled</span>
                </div>
                
                @if($latestReturn && $latestReturn->refund_amount > 0)
                    <div class="p-3 bg-white rounded-lg border border-red-100 text-xs text-[#171717] space-y-1">
                        <div class="flex justify-between items-center font-bold">
                            <span>Razorpay Refund Reversal</span>
                            <span class="text-emerald-700">₹{{ number_format($latestReturn->refund_amount, 2) }}</span>
                        </div>
                        @if($latestReturn->razorpay_refund_id)
                            <p class="font-mono text-[11px] text-[#747878]">Refund Reference ID: <span class="font-bold text-[#171717]">{{ $latestReturn->razorpay_refund_id }}</span></p>
                        @endif
                        <p class="text-[11px] text-[#747878]">Status: <span class="uppercase font-bold text-emerald-800">{{ $latestReturn->status }}</span> &bull; Reversal typically credits to original payment method within 3-5 business days.</p>
                    </div>
                @else
                    <p class="text-xs text-red-800">No payment deduction was recorded for this order, or it was cancelled prior to payment confirmation.</p>
                @endif
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 relative">
                @foreach($steps as $key => $label)
                    @php $idx = array_search($key, $statuses); @endphp
                    <div class="flex flex-col items-center text-center">
                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-bold text-xs mb-2 {{ $idx <= $currentIndex ? 'bg-[#171717] text-white shadow-md' : 'bg-[#ebe8e1] text-[#747878]' }}">
                            @if($idx < $currentIndex)
                                &check;
                            @else
                                {{ $idx + 1 }}
                            @endif
                        </div>
                        <span class="text-xs font-bold uppercase tracking-wider {{ $idx <= $currentIndex ? 'text-[#171717]' : 'text-[#747878]' }}">{{ $label }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Order Items & Timeline (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Items List -->
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-6">
                <h2 class="font-['Syne'] text-xl font-bold uppercase text-[#171717]">ARTICLES INCLUDED ({{ $order->items->count() }})</h2>

                <div class="divide-y divide-[#ddd7cc]">
                    @foreach($order->items as $item)
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="space-y-1">
                                <h3 class="text-sm font-bold uppercase text-[#171717]">{{ $item->product_name }}</h3>
                                <p class="text-xs text-[#747878] font-mono">
                                    SKU: {{ $item->variant_sku ?? 'NX-CORE' }} 
                                    @if($item->color)&bull; Color: <span class="capitalize">{{ $item->color }}</span>@endif
                                    @if($item->size)&bull; Size: <span class="uppercase">{{ $item->size }}</span>@endif
                                </p>
                                <p class="text-xs text-[#444748]">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->unit_price, 2) }}</p>
                            </div>

                            <div class="text-right">
                                <span class="font-['Syne'] text-base font-extrabold text-[#171717]">
                                    ₹{{ number_format($item->total_price, 2) }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Price Summary -->
                <div class="pt-4 border-t border-[#ddd7cc] space-y-2 text-xs">
                    <div class="flex justify-between text-[#747878]">
                        <span>Subtotal</span>
                        <span class="font-mono">₹{{ number_format($order->subtotal ?? $order->total_price, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-[#747878]">
                        <span>Shipping & Logistics</span>
                        <span class="font-mono">{{ ($order->shipping_fee ?? 0) > 0 ? '₹' . number_format($order->shipping_fee, 2) : 'COMPLIMENTARY' }}</span>
                    </div>
                    <div class="flex justify-between text-[#747878]">
                        <span>GST & Subcontinent Surcharge (Included)</span>
                        <span class="font-mono">₹{{ number_format($order->tax_amount ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-base font-bold text-[#171717] pt-2 border-t border-[#ddd7cc]">
                        <span>Total Paid / Payable</span>
                        <span class="font-['Syne'] text-lg font-extrabold">₹{{ number_format($order->total_price, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Razorpay Gateway Audit Trail -->
            @if($order->payments && $order->payments->count() > 0)
                <div class="bg-white p-6 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-4">
                    <h2 class="font-['Syne'] text-base font-bold uppercase text-[#171717]">RAZORPAY PAYMENT LOGS</h2>
                    <div class="space-y-3">
                        @foreach($order->payments as $pmt)
                            <div class="p-3 bg-[#fcf9f2] rounded-xl border border-[#ddd7cc] text-xs space-y-1">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-[#171717]">Transaction Ref: {{ $pmt->reference_id }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $pmt->status === 'success' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $pmt->status }}
                                    </span>
                                </div>
                                <p class="text-[#747878] font-mono text-[11px]">Razorpay Order ID: {{ $pmt->razorpay_order_id ?? 'N/A' }}</p>
                                @if($pmt->razorpay_payment_id)
                                    <p class="text-emerald-700 font-mono text-[11px]">Razorpay Payment ID: {{ $pmt->razorpay_payment_id }}</p>
                                @endif
                                <p class="text-[#747878] text-[10px]">Logged at: {{ $pmt->created_at->format('M d, Y h:i A') }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        <!-- Right: Shipping Destination & Actions (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Shipping Info -->
            <div class="bg-white p-6 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-3">
                <h3 class="font-['Syne'] text-sm font-bold uppercase text-[#171717]">DELIVERY DESTINATION</h3>
                <div class="text-xs space-y-1 text-[#444748]">
                    <p class="font-bold text-[#171717]">{{ $order->recipient_name }}</p>
                    <p>{{ $order->address_line_1 }}</p>
                    @if($order->address_line_2)<p>{{ $order->address_line_2 }}</p>@endif
                    <p>{{ $order->city }}, {{ $order->state }} &mdash; {{ $order->postal_code }}</p>
                    <p>Phone: {{ $order->phone }}</p>
                </div>
            </div>

            <!-- Actions Box -->
            <div class="bg-white p-6 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-3">
                <h3 class="font-['Syne'] text-sm font-bold uppercase text-[#171717]">ACTIONS</h3>

                @if($order->payment_status !== 'paid' && $order->status !== 'cancelled')
                    <form action="{{ route('orders.retry', $order->id) }}" method="POST">
                        @csrf
                        <button type="submit" 
                                class="w-full py-3 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-widest rounded-xl transition-all shadow-md flex items-center justify-center gap-1.5">
                            <span class="material-symbols-outlined text-[16px]">payments</span>
                            <span>RETRY RAZORPAY PAYMENT</span>
                        </button>
                    </form>
                @endif

                @if(!in_array($order->status, ['shipped', 'delivered', 'cancelled']))
                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this order? If payment was already completed, an automated full refund will be initiated on Razorpay.')" class="space-y-2">
                        @csrf
                        <input type="text" name="reason" placeholder="Cancellation reason (optional)..." 
                               class="w-full px-3 py-1.5 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-lg focus:outline-none focus:border-[#171717]">
                        <button type="submit" 
                                class="w-full py-2.5 bg-white border border-red-300 hover:bg-red-50 text-red-700 text-xs font-bold uppercase tracking-wider rounded-xl transition-all">
                            CANCEL ORDER
                        </button>
                    </form>
                @endif

                <a href="{{ route('orders.index') }}" class="block text-center py-2 text-xs font-bold uppercase tracking-wider text-[#747878] hover:text-[#171717]">
                    &larr; BACK TO ALL ORDERS
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
