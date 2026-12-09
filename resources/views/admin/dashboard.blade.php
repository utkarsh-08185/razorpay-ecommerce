@extends('layouts.admin')

@section('title', 'Atelier Control Panel — NexaGlam Admin')
@section('header_title', 'Studio Executive Overview')

@section('content')
<div class="space-y-8">

    <!-- KPI Metric Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Gross Sales -->
        <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#71717A]">
                <span>Gross Realized Sales</span>
                <span class="w-8 h-8 rounded-lg bg-[#F4F1EA] text-[#C29D59] flex items-center justify-center font-bold">₹</span>
            </div>
            <p class="font-editorial text-3xl font-extrabold text-[#141416]">
                ₹{{ number_format($grossSales, 2) }}
            </p>
            <p class="text-[11px] text-emerald-600 font-semibold flex items-center gap-1">
                <span>&uarr; Verified via Razorpay Gateway</span>
            </p>
        </div>

        <!-- Orders -->
        <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#71717A]">
                <span>Total Orders</span>
                <span class="w-8 h-8 rounded-lg bg-[#F4F1EA] text-[#141416] flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                </span>
            </div>
            <p class="font-editorial text-3xl font-extrabold text-[#141416]">
                {{ number_format($totalOrders) }}
            </p>
            <p class="text-[11px] text-[#71717A]">
                {{ $pendingPayments }} awaiting payment confirmation
            </p>
        </div>

        <!-- Successful Payments -->
        <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#71717A]">
                <span>Paid Transactions</span>
                <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center font-bold">&check;</span>
            </div>
            <p class="font-editorial text-3xl font-extrabold text-[#141416]">
                {{ number_format($successfulPayments) }}
            </p>
            <p class="text-[11px] text-emerald-600 font-semibold">
                SHA-256 HMAC Verified
            </p>
        </div>

        <!-- Active Customers -->
        <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-2">
            <div class="flex items-center justify-between text-xs font-bold uppercase tracking-wider text-[#71717A]">
                <span>Guild Members</span>
                <span class="w-8 h-8 rounded-lg bg-[#F4F1EA] text-[#141416] flex items-center justify-center font-bold">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </span>
            </div>
            <p class="font-editorial text-3xl font-extrabold text-[#141416]">
                {{ number_format($totalCustomers) }}
            </p>
            <p class="text-[11px] text-[#71717A]">
                Registered client profiles
            </p>
        </div>

    </div>

    <!-- 2 Column Section: Recent Orders & Stock Alert -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Recent Orders (7 cols) -->
        <div class="lg:col-span-7 bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="font-editorial text-lg font-bold text-[#141416]">Recent Orders</h2>
                    <p class="text-xs text-[#71717A]">Latest client checkouts and fulfillment statuses</p>
                </div>
                <a href="{{ route('admin.orders.index') }}" class="text-xs font-bold text-[#C29D59] hover:underline uppercase">View All &rarr;</a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-[#F4F1EA] text-[#71717A] uppercase font-bold text-[10px] tracking-wider">
                        <tr>
                            <th class="p-3">Order</th>
                            <th class="p-3">Client</th>
                            <th class="p-3">Amount</th>
                            <th class="p-3">Payment</th>
                            <th class="p-3">Status</th>
                            <th class="p-3">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-black/5">
                        @forelse($recentOrders as $ord)
                            <tr class="hover:bg-[#F4F1EA]/50 transition-colors">
                                <td class="p-3 font-mono font-bold text-[#141416]">#{{ $ord->order_number }}</td>
                                <td class="p-3">
                                    <p class="font-semibold text-[#141416]">{{ $ord->recipient_name }}</p>
                                    <p class="text-[10px] text-[#71717A]">{{ $ord->user?->email }}</p>
                                </td>
                                <td class="p-3 font-bold text-[#141416]">₹{{ number_format($ord->total_price, 2) }}</td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase {{ $ord->payment_status === 'paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                                        {{ $ord->payment_status }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <span class="px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-gray-100 text-[#141416]">
                                        {{ $ord->status }}
                                    </span>
                                </td>
                                <td class="p-3">
                                    <a href="{{ route('admin.orders.show', $ord->id) }}" class="text-xs font-bold text-[#141416] hover:text-[#C29D59]">
                                        Inspect
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-4 text-center text-xs text-[#71717A]">No orders recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Inventory Watchlist & Featured (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            
            <!-- Low Stock Warnings -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="font-editorial text-lg font-bold text-[#141416]">Atelier Inventory Watch</h2>
                        <p class="text-xs text-[#71717A]">Articles with &le; 20 units remaining in stock</p>
                    </div>
                    <a href="{{ route('admin.products.index') }}" class="text-xs font-bold text-[#C29D59] hover:underline uppercase">Manage &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse($lowStockProducts as $low)
                        <div class="p-3 rounded-xl bg-[#F4F1EA] border border-black/5 flex items-center justify-between text-xs">
                            <div class="flex items-center gap-3">
                                <img src="{{ $low->primary_image }}" alt="" class="w-10 h-10 rounded-lg object-cover">
                                <div>
                                    <p class="font-bold text-[#141416] line-clamp-1">{{ $low->name }}</p>
                                    <p class="text-[10px] text-[#71717A]">{{ $low->sku }} &bull; {{ $low->category->name }}</p>
                                </div>
                            </div>
                            <span class="px-2.5 py-1 bg-red-100 text-red-800 font-bold rounded-lg text-[10px]">
                                {{ $low->stock_quantity }} left
                            </span>
                        </div>
                    @empty
                        <p class="text-xs text-[#71717A]">All products adequately stocked.</p>
                    @endforelse
                </div>
            </div>

            <!-- Quick Action Shortcuts -->
            <div class="bg-[#141416] text-white p-6 rounded-2xl space-y-4 shadow-xl">
                <h3 class="font-editorial text-base font-bold text-white uppercase tracking-wider">Atelier Operations</h3>
                <div class="grid grid-cols-2 gap-3 text-xs">
                    <a href="{{ route('admin.products.create') }}" class="p-3 rounded-xl bg-white/10 hover:bg-[#C29D59] hover:text-[#141416] font-bold text-center transition-all block">
                        + New Product
                    </a>
                    <a href="{{ route('admin.categories.index') }}" class="p-3 rounded-xl bg-white/10 hover:bg-[#C29D59] hover:text-[#141416] font-bold text-center transition-all block">
                        Categories
                    </a>
                    <a href="{{ route('admin.payments.index') }}" class="p-3 rounded-xl bg-white/10 hover:bg-[#C29D59] hover:text-[#141416] font-bold text-center transition-all block">
                        Payment Logs
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="p-3 rounded-xl bg-white/10 hover:bg-[#C29D59] hover:text-[#141416] font-bold text-center transition-all block">
                        Client Accounts
                    </a>
                </div>
            </div>

        </div>

    </div>

</div>
@endsection
