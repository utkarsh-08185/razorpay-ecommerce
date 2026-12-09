@extends('layouts.app')

@section('title', 'Delivery Addresses — NexaGlam')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header & Account Tabs -->
    <div class="mb-8 pb-6 border-b border-[#ddd7cc] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#5d6144]">LOGISTICS DISPATCH</span>
            <h1 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                DELIVERY ADDRESSES
            </h1>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-wider">
            <a href="{{ route('account.profile') }}" class="px-4 py-2 bg-[#ebe8e1] hover:bg-[#ddd7cc] text-[#171717] rounded-lg transition-colors">Profile & Security</a>
            <a href="{{ route('account.addresses') }}" class="px-4 py-2 bg-[#171717] text-white rounded-lg">Addresses</a>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-[#ebe8e1] hover:bg-[#ddd7cc] text-[#171717] rounded-lg transition-colors">Order History</a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Existing Addresses (7 cols) -->
        <div class="lg:col-span-7 space-y-4">
            <h2 class="font-['Syne'] text-xl font-bold uppercase text-[#171717]">SAVED ADDRESSES</h2>

            @if($addresses->count() > 0)
                <div class="space-y-4">
                    @foreach($addresses as $addr)
                        <div class="p-6 rounded-2xl bg-white border {{ $addr->is_default ? 'border-[#171717] ring-1 ring-[#171717]' : 'border-[#ddd7cc]' }} shadow-sm space-y-3 relative">
                            @if($addr->is_default)
                                <span class="inline-block px-2.5 py-0.5 bg-[#171717] text-white text-[9px] font-extrabold uppercase tracking-widest rounded">
                                    DEFAULT DELIVERY DESTINATION
                                </span>
                            @endif

                            <div class="space-y-1">
                                <h3 class="text-sm font-bold text-[#171717] uppercase">{{ $addr->recipient_name }}</h3>
                                <p class="text-xs text-[#444748]">{{ $addr->address_line_1 }}</p>
                                @if($addr->address_line_2)
                                    <p class="text-xs text-[#444748]">{{ $addr->address_line_2 }}</p>
                                @endif
                                <p class="text-xs text-[#444748] font-medium">{{ $addr->city }}, {{ $addr->state }} &mdash; {{ $addr->postal_code }}</p>
                                <p class="text-xs text-[#747878]">Phone: {{ $addr->phone }} &bull; {{ $addr->country }}</p>
                            </div>

                            <div class="flex items-center gap-3 pt-3 border-t border-[#ddd7cc] text-xs">
                                @if(!$addr->is_default)
                                    <form action="{{ route('account.addresses.default', $addr->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="font-bold text-[#5d6144] hover:text-[#171717] uppercase tracking-wider">
                                            SET AS DEFAULT
                                        </button>
                                    </form>
                                    <span class="text-[#ddd7cc]">&bull;</span>
                                @endif

                                <form action="{{ route('account.addresses.delete', $addr->id) }}" method="POST" onsubmit="return confirm('Remove this address?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-bold text-red-700 hover:text-red-900 uppercase tracking-wider">
                                        REMOVE
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="p-8 text-center bg-white rounded-2xl border border-[#ddd7cc] text-xs text-[#747878]">
                    No addresses on file yet. Add your preferred Indian shipping destination below.
                </div>
            @endif
        </div>

        <!-- Right: Add New Address Form (5 cols) -->
        <div class="lg:col-span-5 bg-white p-6 sm:p-8 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-6">
            <div>
                <h2 class="font-['Syne'] text-xl font-bold uppercase text-[#171717]">ADD NEW ADDRESS</h2>
                <p class="text-xs text-[#747878]">Ensure accurate 6-digit postal PIN code for delivery.</p>
            </div>

            <form action="{{ route('account.addresses.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Recipient Name *</label>
                    <input type="text" name="recipient_name" required value="{{ old('recipient_name') }}"
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Phone Number *</label>
                    <input type="tel" name="phone" required value="{{ old('phone') }}"
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Address Line 1 (Flat, House, Street) *</label>
                    <input type="text" name="address_line_1" required value="{{ old('address_line_1') }}"
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Address Line 2 (Landmark, Colony)</label>
                    <input type="text" name="address_line_2" value="{{ old('address_line_2') }}"
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">City *</label>
                        <input type="text" name="city" required value="{{ old('city') }}"
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">State *</label>
                        <input type="text" name="state" required value="{{ old('state') }}"
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Postal PIN Code *</label>
                        <input type="text" name="postal_code" required maxlength="6" value="{{ old('postal_code') }}"
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Country</label>
                        <input type="text" name="country" value="India" readonly
                               class="w-full px-4 py-3 text-xs bg-[#ebe8e1] border border-[#ddd7cc] rounded-xl text-[#747878]">
                    </div>
                </div>

                <div>
                    <label class="flex items-center gap-2 cursor-pointer text-xs text-[#1c1c18]">
                        <input type="checkbox" name="is_default" value="1" class="w-4 h-4 rounded border-[#ddd7cc] text-[#171717] focus:ring-[#171717]">
                        <span>Set as default delivery address</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-3.5 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-widest rounded-xl transition-all">
                        SAVE ADDRESS
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
