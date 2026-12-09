@extends('layouts.admin')

@section('title', 'Razorpay Payment Logs — NexaGlam Admin')
@section('header_title', 'Razorpay Gateway Audit Trail')

@section('content')
<div class="space-y-6">

    <!-- Filters Bar -->
    <form action="{{ route('admin.payments.index') }}" method="GET" class="flex flex-wrap items-center gap-3 bg-white p-4 rounded-2xl border border-black/5 shadow-xs">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by payment ref, Razorpay order/payment ID..." 
               class="px-4 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none focus:border-[#141416] flex-1 min-w-[240px]">
        
        <select name="status" class="px-3 py-2.5 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
            <option value="">All Payment Gateway Statuses</option>
            <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success (Paid)</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>

        <button type="submit" class="px-5 py-2.5 bg-[#141416] text-white text-xs font-bold uppercase rounded-xl hover:bg-black transition-colors">
            Filter
        </button>

        @if(request()->hasAny(['q', 'status']))
            <a href="{{ route('admin.payments.index') }}" class="px-3 py-2.5 text-xs text-[#71717A] hover:text-[#141416]">Clear</a>
        @endif
    </form>

    <!-- Payments Table -->
    <div class="bg-white rounded-2xl border border-black/5 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-xs">
                <thead class="bg-[#F4F1EA] text-[#71717A] uppercase font-bold text-[10px] tracking-wider">
                    <tr>
                        <th class="p-4">Payment Ref</th>
                        <th class="p-4">Razorpay Order ID</th>
                        <th class="p-4">Razorpay Payment ID</th>
                        <th class="p-4">Associated Order</th>
                        <th class="p-4">Client</th>
                        <th class="p-4">Amount (INR)</th>
                        <th class="p-4">Status</th>
                        <th class="p-4 text-right">Timestamp</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($payments as $pmt)
                        <tr class="hover:bg-[#F4F1EA]/50 transition-colors">
                            <td class="p-4 font-mono font-bold text-[#141416]">{{ $pmt->reference_id }}</td>
                            <td class="p-4 font-mono text-[11px] text-[#71717A]">{{ $pmt->razorpay_order_id ?? 'N/A' }}</td>
                            <td class="p-4 font-mono text-[11px] text-emerald-700">{{ $pmt->razorpay_payment_id ?? 'N/A' }}</td>
                            <td class="p-4">
                                @if($pmt->order)
                                    <a href="{{ route('admin.orders.show', $pmt->order->id) }}" class="font-bold text-[#141416] hover:text-[#C29D59]">
                                        #{{ $pmt->order->order_number }}
                                    </a>
                                @else
                                    <span class="text-[#71717A]">Orphaned</span>
                                @endif
                            </td>
                            <td class="p-4 text-[#71717A]">
                                {{ $pmt->order?->user?->name ?? 'Guest Client' }}
                            </td>
                            <td class="p-4 font-bold text-[#141416]">
                                ₹{{ number_format($pmt->amount, 2) }}
                            </td>
                            <td class="p-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase {{ $pmt->status === 'success' ? 'bg-emerald-100 text-emerald-800' : ($pmt->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $pmt->status }}
                                </span>
                            </td>
                            <td class="p-4 text-right text-[11px] text-[#71717A]">
                                {{ $pmt->created_at->format('M d, Y h:i A') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-8 text-center text-xs text-[#71717A]">No payment gateway logs found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($payments->hasPages())
            <div class="p-4 border-t border-black/5">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
