@extends('layouts.admin')

@section('title', 'Client Profile: ' . $user->name . ' — NexaGlam Admin')
@section('header_title', 'Client Details & History')

@section('content')
<div class="space-y-6">

    <div class="flex items-center justify-between">
        <div>
            <h2 class="font-editorial text-2xl font-bold text-[#141416]">{{ $user->name }}</h2>
            <p class="text-xs text-[#71717A]">{{ $user->email }} &bull; Role: <span class="capitalize font-bold">{{ $user->role }}</span></p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="text-xs font-bold text-[#71717A] hover:text-[#141416]">&larr; Back to Users</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Client Orders & Addresses (8 cols) -->
        <div class="lg:col-span-8 space-y-6">
            
            <!-- Order History Table -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Order History ({{ $user->orders->count() }})</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-[#F4F1EA] text-[#71717A] uppercase font-bold text-[10px] tracking-wider">
                            <tr>
                                <th class="p-3">Order</th>
                                <th class="p-3">Total Value</th>
                                <th class="p-3">Payment</th>
                                <th class="p-3">Status</th>
                                <th class="p-3">Date</th>
                                <th class="p-3 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-black/5">
                            @forelse($user->orders as $ord)
                                <tr class="hover:bg-[#F4F1EA]/50 transition-colors">
                                    <td class="p-3 font-mono font-bold text-[#141416]">#{{ $ord->order_number }}</td>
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
                                    <td class="p-3 text-[#71717A] text-[11px]">{{ $ord->created_at->format('M d, Y') }}</td>
                                    <td class="p-3 text-right">
                                        <a href="{{ route('admin.orders.show', $ord->id) }}" class="text-xs font-bold text-[#141416] hover:text-[#C29D59]">
                                            Manage &rarr;
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="p-4 text-center text-xs text-[#71717A]">No orders placed by this user yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Saved Delivery Destinations -->
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Saved Delivery Destinations ({{ $user->addresses->count() }})</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @forelse($user->addresses as $addr)
                        <div class="p-4 bg-[#F4F1EA] rounded-xl border border-black/5 text-xs space-y-1">
                            <div class="flex justify-between items-center">
                                <span class="font-bold text-[#141416]">{{ $addr->recipient_name }}</span>
                                @if($addr->is_default)
                                    <span class="px-2 py-0.5 bg-[#141416] text-white text-[9px] font-bold rounded">Default</span>
                                @endif
                            </div>
                            <p class="text-[#71717A]">{{ $addr->address_line_1 }}</p>
                            @if($addr->address_line_2)<p class="text-[#71717A]">{{ $addr->address_line_2 }}</p>@endif
                            <p class="text-[#71717A]">{{ $addr->city }}, {{ $addr->state }} &mdash; {{ $addr->postal_code }}</p>
                            <p class="text-[#71717A]">Phone: {{ $addr->phone }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-[#71717A]">No addresses registered.</p>
                    @endforelse
                </div>
            </div>

        </div>

        <!-- Right: Client Summary & Security (4 cols) -->
        <div class="lg:col-span-4 space-y-6">
            
            <div class="bg-white p-6 rounded-2xl border border-black/5 shadow-xs space-y-4 text-xs">
                <h3 class="font-editorial text-base font-bold text-[#141416]">Client Metadata</h3>
                <div class="space-y-2 text-[#71717A]">
                    <p><strong class="text-[#141416]">Account ID:</strong> #NX-{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
                    <p><strong class="text-[#141416]">Contact:</strong> {{ $user->phone ?? 'Not provided' }}</p>
                    <p><strong class="text-[#141416]">Age:</strong> {{ $user->age ? $user->age . ' yrs' : 'Not specified' }}</p>
                    <p><strong class="text-[#141416]">Date of Birth:</strong> {{ $user->date_of_birth ? $user->date_of_birth->format('M d, Y') : 'Not specified' }}</p>
                    <p><strong class="text-[#141416]">Member Since:</strong> {{ $user->created_at->format('M d, Y h:i A') }}</p>
                    <p><strong class="text-[#141416]">Status:</strong> 
                        <span class="font-bold {{ $user->is_active ? 'text-emerald-700' : 'text-red-700' }}">
                            {{ $user->is_active ? 'Active' : 'Deactivated' }}
                        </span>
                    </p>
                </div>

                @if($user->id !== auth()->id())
                    <div class="pt-4 border-t border-black/5">
                        <form action="{{ route('admin.users.toggle-status', $user->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="w-full py-2.5 text-xs font-bold uppercase rounded-xl border {{ $user->is_active ? 'border-red-300 text-red-600 hover:bg-red-50' : 'border-emerald-300 text-emerald-600 hover:bg-emerald-50' }} transition-colors">
                                {{ $user->is_active ? 'Deactivate Account' : 'Activate Account' }}
                            </button>
                        </form>
                    </div>
                @endif
            </div>

        </div>

    </div>

</div>
@endsection
