@extends('layouts.admin')

@section('title', 'Return Log #' . $returnLog->return_number . ' — NexaGlam Admin')
@section('header_title', 'Return & Refund Audit Details')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-editorial text-2xl font-bold text-[#141416]">Return #{{ $returnLog->return_number }}</h2>
            <p class="text-xs text-[#71717A]">Created: {{ $returnLog->created_at->format('M d, Y h:i A') }} &bull; Source: <span class="capitalize font-bold">{{ $returnLog->cancelled_by }}</span></p>
        </div>
        <a href="{{ route('admin.returns.index') }}" class="text-xs font-bold text-[#71717A] hover:text-[#141416]">&larr; Back to Return Logs</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Refund & Order Details (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Refund Summary Box -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Razorpay Financial Reversal Summary</h3>
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 p-4 bg-[#F4F1EA] rounded-xl text-xs">
                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#71717A]">Refund Amount</span>
                        <span class="text-lg font-bold text-emerald-700">₹{{ number_format($returnLog->refund_amount, 2) }}</span>
                    </div>

                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#71717A]">Refund Status</span>
                        <span class="inline-block mt-1 px-2.5 py-0.5 rounded text-[11px] font-bold uppercase 
                            {{ in_array($returnLog->status, ['processed', 'completed']) ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $returnLog->formatted_status }}
                        </span>
                    </div>

                    <div>
                        <span class="block text-[11px] font-bold uppercase tracking-wider text-[#71717A]">Inventory Restocked</span>
                        <span class="inline-block mt-1 font-bold text-xs text-emerald-700">
                            {{ $returnLog->restocked ? '✓ Inventory Replenished' : 'Pending Restock' }}
                        </span>
                    </div>
                </div>

                <div class="space-y-2 text-xs pt-2">
                    <div class="flex justify-between py-1 border-b border-black/5">
                        <span class="text-[#71717A]">Cancellation Reason</span>
                        <span class="font-bold text-[#141416]">{{ $returnLog->reason ?? 'None specified' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-black/5">
                        <span class="text-[#71717A]">Associated Order</span>
                        @if($returnLog->order)
                            <a href="{{ route('admin.orders.show', $returnLog->order->id) }}" class="font-bold text-[#C29D59] hover:underline">
                                Order #{{ $returnLog->order->order_number }} &rarr;
                            </a>
                        @else
                            <span class="text-[#71717A]">N/A</span>
                        @endif
                    </div>
                    <div class="flex justify-between py-1 border-b border-black/5">
                        <span class="text-[#71717A]">Razorpay Payment ID</span>
                        <span class="font-mono font-bold text-[#141416]">{{ $returnLog->razorpay_payment_id ?? 'N/A' }}</span>
                    </div>
                    <div class="flex justify-between py-1 border-b border-black/5">
                        <span class="text-[#71717A]">Razorpay Refund ID</span>
                        <span class="font-mono font-bold text-emerald-700">{{ $returnLog->razorpay_refund_id ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            <!-- Returned Order Items -->
            @if($returnLog->order && $returnLog->order->items)
                <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                    <h3 class="font-editorial text-base font-bold text-[#141416]">Articles Cancelled & Restocked</h3>
                    <div class="divide-y divide-black/5">
                        @foreach($returnLog->order->items as $item)
                            <div class="py-3 flex items-center justify-between gap-4 text-xs">
                                <div class="flex items-center gap-3">
                                    @if($item->product && $item->product->primary_image)
                                        <img src="{{ $item->product->primary_image }}" alt="" class="w-12 h-14 rounded-lg object-cover bg-[#F4F1EA]">
                                    @endif
                                    <div>
                                        <p class="font-bold text-[#141416]">{{ $item->product_name }}</p>
                                        <p class="text-[11px] text-[#71717A] font-mono">
                                            SKU: {{ $item->variant_sku ?? 'N/A' }}
                                            @if($item->size)&bull; Size: {{ strtoupper($item->size) }}@endif
                                            @if($item->color)&bull; Color: {{ ucfirst($item->color) }}@endif
                                        </p>
                                        <p class="text-[11px] text-[#71717A]">Restocked Quantity: +{{ $item->quantity }} units</p>
                                    </div>
                                </div>
                                <span class="font-bold text-sm text-[#141416]">₹{{ number_format($item->total_price, 2) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <!-- Raw Gateway Audit Payload -->
            @if($returnLog->gateway_response)
                <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-3">
                    <h3 class="font-editorial text-base font-bold text-[#141416]">Gateway Response Payload (Audit Trail)</h3>
                    <pre class="p-4 bg-[#141416] text-[#C29D59] rounded-xl text-[11px] font-mono overflow-x-auto">{{ json_encode($returnLog->gateway_response, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            @endif

        </div>

        <!-- Right: Client & Actions (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <!-- Client Profile Card -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-3 text-xs">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Client Account</h3>
                <div class="space-y-1 text-[#71717A]">
                    <p class="font-bold text-[#141416] text-sm">{{ $returnLog->user?->name ?? $returnLog->order?->recipient_name ?? 'Guest User' }}</p>
                    <p>{{ $returnLog->user?->email }}</p>
                    @if($returnLog->user?->phone)
                        <p>Phone: {{ $returnLog->user->phone }}</p>
                    @endif
                    @if($returnLog->user)
                        <a href="{{ route('admin.users.show', $returnLog->user->id) }}" class="inline-block pt-2 font-bold text-[#C29D59] hover:underline">
                            Inspect Client Profile &rarr;
                        </a>
                    @endif
                </div>
            </div>

            <!-- Quick Navigation Actions -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-3">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Quick Actions</h3>
                
                @if($returnLog->order)
                    <a href="{{ route('admin.orders.show', $returnLog->order->id) }}" class="block w-full py-2.5 text-center bg-[#141416] hover:bg-black text-white text-xs font-bold uppercase rounded-xl transition-colors">
                        Inspect Order #{{ $returnLog->order->order_number }}
                    </a>
                @endif

                <a href="{{ route('admin.returns.index') }}" class="block w-full py-2.5 text-center bg-[#F4F1EA] hover:bg-[#EAE4D7] text-[#141416] text-xs font-bold uppercase rounded-xl transition-colors">
                    Back to Return Logs
                </a>
            </div>

        </div>

    </div>

</div>
@endsection
