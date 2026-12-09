@extends('layouts.admin')

@section('title', 'Orders & Fulfillment — NexaGlam Admin')
@section('header_title', 'Client Orders & Logistics')

@section('content')
<div class="space-y-6">

    <!-- Filters Bar -->
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap items-center gap-3 bg-white p-4 rounded-2xl border border-black/5 shadow-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by order ref, client name, phone..." 
               class="px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416] flex-1 min-w-[220px]">
        
        <select name="status" class="px-3 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
            <option value="">All Fulfillment Statuses</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>

        <select name="payment_status" class="px-3 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
            <option value="">All Payment Statuses</option>
            <option value="paid" {{ request('payment_status') === 'paid' ? 'selected' : '' }}>Paid</option>
            <option value="pending" {{ request('payment_status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ request('payment_status') === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>

        <button type="submit" class="px-5 py-2.5 bg-[#141416] text-white text-xs font-bold uppercase rounded-xl hover:bg-black transition-colors">
            Filter
        </button>

        @if(request()->hasAny(['q', 'status', 'payment_status']))
            <a href="{{ route('admin.orders.index') }}" class="px-3 py-2.5 text-xs text-[#71717A] hover:text-[#141416]">Clear</a>
        @endif
    </form>

    <!-- Orders Table -->
    <div class="bg-white rounded-2xl border border-black/5 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F1EA] text-[#71717A] uppercase font-bold text-[10px] tracking-wider">
                    <tr>
                        <th class="p-4">Order Ref</th>
                        <th class="p-4">Client</th>
                        <th class="p-4">Destination</th>
                        <th class="p-4">Articles</th>
                        <th class="p-4">Total</th>
                        <th class="p-4">Payment</th>
                        <th class="p-4">Fulfillment</th>
                        <th class="p-4">Placed At</th>
                        <th class="p-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($orders as $order)
                        <tr class="hover:bg-[#F4F1EA]/50 transition-colors">
                            <td class="p-4 font-mono font-bold text-[#141416]">#{{ $order->order_number }}</td>
                            <td class="p-4">
                                <p class="font-semibold text-[#141416]">{{ $order->recipient_name }}</p>
                                <p class="text-[10px] text-[#71717A]">{{ $order->user?->email }}</p>
                            </td>
                            <td class="p-4 text-[#71717A]">
                                {{ $order->city }}, {{ $order->state }} &bull; {{ $order->postal_code }}
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-0.5 bg-[#F4F1EA] rounded text-[10px] font-bold text-[#141416]">
                                    {{ $order->items->count() }} items
                                </span>
                            </td>
                            <td class="p-4 font-bold text-[#141416]">
                                ₹{{ number_format($order->total_price, 2) }}
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $order->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                    {{ $order->payment_status }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase bg-gray-100 text-[#141416]">
                                    {{ $order->status }}
                                </span>
                            </td>
                            <td class="p-4 text-[#71717A] text-[11px]">
                                {{ $order->created_at->format('M d, Y') }}
                            </td>
                            <td class="p-4 text-right">
                                <a href="{{ route('admin.orders.show', $order->id) }}" 
                                   class="px-3 py-1.5 bg-[#141416] hover:bg-black text-white text-[11px] font-bold uppercase rounded-lg transition-colors inline-block">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="p-8 text-center text-xs text-[#71717A]">No orders found matching criteria.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($orders->hasPages())
            <div class="p-4 border-t border-black/5">
                {{ $orders->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
