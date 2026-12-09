@extends('layouts.admin')

@section('title', 'Manage Order #' . $order->order_number . ' — NexaGlam Admin')
@section('header_title', 'Order Fulfillment Details')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-editorial text-2xl font-bold text-[#141416]">Order #{{ $order->order_number }}</h2>
            <p class="text-xs text-[#71717A]">Reference ID: {{ $order->reference_id }} &bull; Placed: {{ $order->created_at->format('M d, Y h:i A') }}</p>
        </div>
        <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#71717A] hover:text-[#141416]">&larr; Back to All Orders</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Items & Pricing (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Items Table -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Articles in Order ({{ $order->items->count() }})</h3>
                <div class="divide-y divide-black/5">
                    @foreach($order->items as $item)
                        <div class="py-3 flex items-center justify-between gap-4 text-xs">
                            <div class="flex items-center gap-3">
                                @if($item->product)
                                    <img src="{{ $item->product->primary_image }}" alt="" class="w-12 h-14 rounded-lg object-cover bg-[#F4F1EA]">
                                @endif
                                <div>
                                    <p class="font-bold text-[#141416]">{{ $item->product_name }}</p>
                                    <p class="text-[11px] text-[#71717A] font-mono">
                                        SKU: {{ $item->variant_sku ?? 'N/A' }} 
                                        @if($item->color)&bull; Color: <span class="capitalize">{{ $item->color }}</span>@endif
                                        @if($item->size)&bull; Size: <span class="uppercase">{{ $item->size }}</span>@endif
                                    </p>
                                    <p class="text-[11px] text-[#71717A]">Qty: {{ $item->quantity }} &times; ₹{{ number_format($item->unit_price, 2) }}</p>
                                </div>
                            </div>
                            <span class="font-bold text-sm text-[#141416]">₹{{ number_format($item->total_price, 2) }}</span>
                        </div>
                    @endforeach
                </div>

                <!-- Price Ledger -->
                <div class="pt-4 border-t border-black/5 space-y-2 text-xs">
                    <div class="flex justify-between text-[#71717A]">
                        <span>Subtotal</span>
                        <span>₹{{ number_format($order->subtotal ?? $order->total_price, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-[#71717A]">
                        <span>Logistics</span>
                        <span>{{ ($order->shipping_fee ?? 0) > 0 ? '₹' . number_format($order->shipping_fee, 2) : 'Free' }}</span>
                    </div>
                    <div class="flex justify-between text-[#71717A]">
                        <span>GST Included</span>
                        <span>₹{{ number_format($order->tax_amount ?? 0, 2) }}</span>
                    </div>
                    <div class="flex justify-between font-bold text-sm text-[#141416] pt-2 border-t border-black/5">
                        <span>Total Realized Value</span>
                        <span class="text-base text-emerald-700">₹{{ number_format($order->total_price, 2) }}</span>
                    </div>
                </div>
            </div>

            <!-- Razorpay Payment History -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Razorpay Payment Gateway Audit</h3>
                <div class="space-y-3">
                    @forelse($order->payments as $pmt)
                        <div class="p-3 bg-[#F4F1EA] rounded-xl border border-black/5 text-xs space-y-1.5">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-[#141416]">Reference: {{ $pmt->reference_id }}</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                    {{ $pmt->status === 'success' ? 'bg-emerald-100 text-emerald-800' : ($pmt->status === 'refunded' ? 'bg-purple-100 text-purple-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $pmt->status }}
                                </span>
                            </div>
                            <p class="font-mono text-[11px] text-[#71717A]">Order ID: {{ $pmt->razorpay_order_id }}</p>
                            @if($pmt->razorpay_payment_id)
                                <p class="font-mono text-[11px] text-emerald-700">Payment ID: {{ $pmt->razorpay_payment_id }}</p>
                            @endif
                            @if($pmt->razorpay_refund_id)
                                <p class="font-mono text-[11px] text-purple-700 font-bold">Razorpay Refund ID: {{ $pmt->razorpay_refund_id }}</p>
                                <p class="text-[10px] text-purple-800">Refund Amount: ₹{{ number_format($pmt->refund_amount ?? $pmt->amount, 2) }} @if($pmt->refunded_at)&bull; Refunded: {{ $pmt->refunded_at->format('M d, Y h:i A') }}@endif</p>
                            @endif
                            <p class="text-[10px] text-[#71717A]">Currency: {{ $pmt->currency }} &bull; Amount: ₹{{ number_format($pmt->amount, 2) }} &bull; Date: {{ $pmt->created_at->format('M d, Y h:i A') }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-[#71717A]">No gateway records logged.</p>
                    @endforelse
                </div>
            </div>

            <!-- Return & Refund Audit Logs -->
            @if($order->returnLogs && $order->returnLogs->count() > 0)
                <div class="bg-white p-6 rounded-2xl border border-purple-200 bg-purple-50/20 shadow-xs space-y-4">
                    <div class="flex items-center justify-between">
                        <h3 class="font-editorial text-base font-bold text-purple-900 flex items-center gap-2">
                            <span>Return & Reversal Logs</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-purple-100 text-purple-800 uppercase">
                                {{ $order->returnLogs->count() }} Record(s)
                            </span>
                        </h3>
                    </div>

                    <div class="space-y-3">
                        @foreach($order->returnLogs as $returnLog)
                            <div class="p-4 bg-white rounded-xl border border-purple-100 text-xs space-y-2 shadow-xs">
                                <div class="flex justify-between items-center">
                                    <span class="font-bold text-[#141416]">Ref: {{ $returnLog->return_number }}</span>
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                        {{ in_array($returnLog->status, ['processed', 'completed']) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $returnLog->formatted_status }}
                                    </span>
                                </div>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-[11px] text-[#71717A]">
                                    <div>
                                        <p>Refund Amount: <span class="font-bold text-emerald-700">₹{{ number_format($returnLog->refund_amount, 2) }}</span></p>
                                        <p>Initiated By: <span class="capitalize font-bold text-[#141416]">{{ $returnLog->cancelled_by }}</span></p>
                                    </div>
                                    <div>
                                        <p>Razorpay Refund ID: <span class="font-mono font-bold text-purple-700">{{ $returnLog->razorpay_refund_id ?? 'N/A' }}</span></p>
                                        <p>Restocked: <span class="font-bold text-emerald-700">{{ $returnLog->restocked ? '✓ Yes' : 'No' }}</span></p>
                                    </div>
                                </div>
                                @if($returnLog->reason)
                                    <p class="text-[11px] text-[#71717A] italic bg-[#F4F1EA] p-2 rounded-lg">Reason: {{ $returnLog->reason }}</p>
                                @endif
                                <div class="pt-1 flex justify-between items-center text-[10px] text-[#71717A]">
                                    <span>Logged: {{ $returnLog->created_at->format('M d, Y h:i A') }}</span>
                                    <a href="{{ route('admin.returns.show', $returnLog->id) }}" class="font-bold text-[#C29D59] hover:underline">
                                        View Full Audit &rarr;
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>

        <!-- Right: Status Update & Client Logistics (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Update Fulfillment Status Form -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Fulfillment Status</h3>
                
                <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#71717A] mb-1.5">Change Status</label>
                        <select name="status" id="admin_order_status" class="w-full px-3 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
                            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing (Tailoring/QC)</option>
                            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped (Dispatched)</option>
                            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered (Complete)</option>
                            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#71717A] mb-1.5">Cancellation Reason (If Cancelling)</label>
                        <input type="text" name="cancel_reason" placeholder="e.g. Client requested via telephone..." 
                               class="w-full px-3 py-2 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
                        <p class="text-[10px] text-[#71717A] mt-1">Cancelling an order automatically initiates a full Razorpay refund (if paid), logs a return entry, and restocks inventory.</p>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-[#141416] hover:bg-black text-white text-xs font-bold uppercase tracking-wider rounded-xl transition-colors">
                        Update Status
                    </button>
                </form>
            </div>

            <!-- Client Info & Destination -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-3 text-xs">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Shipping Destination</h3>
                <div class="space-y-1 text-[#71717A]">
                    <p class="font-bold text-[#141416] text-sm">{{ $order->recipient_name }}</p>
                    <p>{{ $order->address_line_1 }}</p>
                    @if($order->address_line_2)<p>{{ $order->address_line_2 }}</p>@endif
                    <p>{{ $order->city }}, {{ $order->state }} &mdash; {{ $order->postal_code }}</p>
                    <p>{{ $order->country }}</p>
                    <p class="pt-1 font-bold text-[#141416]">Phone: {{ $order->phone }}</p>
                </div>
            </div>

            <!-- Client Account Profile -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-3 text-xs">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Client Account</h3>
                <div class="space-y-1 text-[#71717A]">
                    <p class="font-bold text-[#141416]">{{ $order->user?->name ?? 'Guest User' }}</p>
                    <p>{{ $order->user?->email }}</p>
                    @if($order->user)
                        <a href="{{ route('admin.users.show', $order->user->id) }}" class="inline-block pt-1 font-bold text-[#C29D59] hover:underline">
                            Inspect Client Profile &rarr;
                        </a>
                    @endif
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
