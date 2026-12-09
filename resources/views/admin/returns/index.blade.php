@extends('layouts.admin')

@section('title', 'Return & Refund Logs — NexaGlam Admin')
@section('header_title', 'Return & Refund Audit Logs')

@section('content')
<div class="space-y-6">

    <!-- Top Summary Metrics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-black/5 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#71717A]">Total Return Logs</p>
            <p class="text-2xl font-bold font-editorial text-[#141416] mt-1">{{ $returnLogs->total() }}</p>
            <p class="text-[11px] text-[#71717A] mt-1">Cancelled & Refund Requests</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-black/5 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#71717A]">Total Refund Value</p>
            <p class="text-2xl font-bold font-editorial text-emerald-700 mt-1">₹{{ number_format($returnLogs->sum('refund_amount'), 2) }}</p>
            <p class="text-[11px] text-[#71717A] mt-1">Current Page Volume</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-black/5 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#71717A]">Razorpay Processed</p>
            <p class="text-2xl font-bold font-editorial text-[#C29D59] mt-1">
                {{ $returnLogs->where('status', 'processed')->count() + $returnLogs->where('status', 'completed')->count() }}
            </p>
            <p class="text-[11px] text-[#71717A] mt-1">Automated Reversals</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-black/5 shadow-xs">
            <p class="text-[11px] font-bold uppercase tracking-wider text-[#71717A]">Inventory Restocked</p>
            <p class="text-2xl font-bold font-editorial text-[#141416] mt-1">{{ $returnLogs->where('restocked', true)->count() }}</p>
            <p class="text-[11px] text-[#71717A] mt-1">SKUs Replenished</p>
        </div>
    </div>

    <!-- Filters & Search -->
    <div class="bg-white p-5 rounded-2xl border border-black/5 shadow-xs">
        <form method="GET" action="{{ route('admin.returns.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            
            <div class="md:col-span-5">
                <input type="text" name="q" value="{{ request('q') }}" 
                       placeholder="Search return #, order ref, Razorpay refund ID, or client..." 
                       class="w-full px-3.5 py-2 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
            </div>

            <div class="md:col-span-3">
                <select name="status" class="w-full px-3.5 py-2 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
                    <option value="">All Statuses</option>
                    <option value="processed" {{ request('status') === 'processed' ? 'selected' : '' }}>Processed (Refunded)</option>
                    <option value="completed" {{ request('status') === 'completed' ? 'selected' : '' }}>Completed (No payment deducted)</option>
                    <option value="initiated" {{ request('status') === 'initiated' ? 'selected' : '' }}>Initiated</option>
                    <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
                </select>
            </div>

            <div class="md:col-span-2">
                <select name="cancelled_by" class="w-full px-3.5 py-2 text-xs bg-[#F4F1EA] border border-black/10 rounded-xl focus:bg-white focus:outline-none">
                    <option value="">All Sources</option>
                    <option value="customer" {{ request('cancelled_by') === 'customer' ? 'selected' : '' }}>Customer</option>
                    <option value="admin" {{ request('cancelled_by') === 'admin' ? 'selected' : '' }}>Administrator</option>
                </select>
            </div>

            <div class="md:col-span-2 flex items-center gap-2">
                <button type="submit" class="flex-1 py-2 bg-[#141416] hover:bg-black text-white text-xs font-bold uppercase rounded-xl transition-colors">
                    Filter
                </button>
                @if(request()->anyFilled(['q', 'status', 'cancelled_by']))
                    <a href="{{ route('admin.returns.index') }}" class="px-3 py-2 text-xs text-[#71717A] hover:text-[#141416]">Clear</a>
                @endif
            </div>

        </form>
    </div>

    <!-- Return Logs Table -->
    <div class="bg-white rounded-2xl border border-black/5 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-xs">
                <thead>
                    <tr class="border-b border-black/5 bg-[#F4F1EA]/60 text-[10px] uppercase font-bold tracking-wider text-[#71717A]">
                        <th class="py-3 px-4">Return Reference</th>
                        <th class="py-3 px-4">Order & Client</th>
                        <th class="py-3 px-4">Refund Amount</th>
                        <th class="py-3 px-4">Razorpay Refund ID</th>
                        <th class="py-3 px-4">Initiated By</th>
                        <th class="py-3 px-4">Status</th>
                        <th class="py-3 px-4">Restocked</th>
                        <th class="py-3 px-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-black/5">
                    @forelse($returnLogs as $log)
                        <tr class="hover:bg-[#F4F1EA]/30 transition-colors">
                            <td class="py-3.5 px-4 font-mono font-bold text-[#141416]">
                                <div>{{ $log->return_number }}</div>
                                <div class="text-[10px] font-normal text-[#71717A] font-sans">{{ $log->created_at->format('M d, Y h:i A') }}</div>
                            </td>

                            <td class="py-3.5 px-4">
                                @if($log->order)
                                    <a href="{{ route('admin.orders.show', $log->order->id) }}" class="font-bold text-[#141416] hover:underline">
                                        #{{ $log->order->order_number }}
                                    </a>
                                    <div class="text-[11px] text-[#71717A]">{{ $log->user?->name ?? $log->order->recipient_name }}</div>
                                @else
                                    <span class="text-[#71717A]">Order Removed</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 font-bold text-[#141416]">
                                @if($log->refund_amount > 0)
                                    <span class="text-emerald-700">₹{{ number_format($log->refund_amount, 2) }}</span>
                                @else
                                    <span class="text-[#71717A]">₹0.00 (Unpaid)</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 font-mono text-[11px]">
                                @if($log->razorpay_refund_id)
                                    <span class="text-emerald-700 font-bold">{{ $log->razorpay_refund_id }}</span>
                                @elseif($log->refund_amount > 0)
                                    <span class="text-amber-700">Pending / Failed</span>
                                @else
                                    <span class="text-[#71717A]">N/A</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $log->cancelled_by === 'admin' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }}">
                                    {{ $log->cancelled_by }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase 
                                    {{ in_array($log->status, ['processed', 'completed']) ? 'bg-emerald-100 text-emerald-800' : ($log->status === 'failed' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">
                                    {{ $log->formatted_status }}
                                </span>
                            </td>

                            <td class="py-3.5 px-4">
                                @if($log->restocked)
                                    <span class="text-emerald-700 font-bold">&check; Yes</span>
                                @else
                                    <span class="text-[#71717A]">&times; No</span>
                                @endif
                            </td>

                            <td class="py-3.5 px-4 text-right">
                                <a href="{{ route('admin.returns.show', $log->id) }}" class="inline-block px-3 py-1 bg-[#141416] hover:bg-black text-white text-[11px] font-bold uppercase rounded-lg transition-colors">
                                    Details &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 text-center text-[#71717A] text-xs">
                                No return or cancellation logs recorded yet.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($returnLogs->hasPages())
            <div class="p-4 border-t border-black/5 bg-[#F4F1EA]/30">
                {{ $returnLogs->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
