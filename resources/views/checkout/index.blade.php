@extends('layouts.app')

@section('title', 'Checkout — NexaGlam')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <div class="mb-8">
        <h1 class="font-editorial text-3xl sm:text-4xl font-extrabold text-[#141416]">Secure Checkout</h1>
        <p class="text-xs text-[#71717A] mt-1">Order verification & delivery address</p>
    </div>

    <form action="{{ route('checkout.pay') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14">
            
            <!-- Address Form (7 cols) -->
            <div class="lg:col-span-7 space-y-8">
                
                <!-- Saved Addresses Selection -->
                @if($savedAddresses->count() > 0)
                    <div class="bg-white rounded-3xl p-6 sm:p-8 border border-black/5 shadow-sm space-y-4">
                        <div class="flex items-center justify-between pb-3 border-b border-black/5">
                            <h2 class="text-sm font-bold uppercase tracking-wider text-[#141416]">1. Saved Delivery Addresses</h2>
                            <span class="text-xs text-[#C29D59] font-semibold">{{ $savedAddresses->count() }} on file</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                            @foreach($savedAddresses as $addr)
                                <label class="relative flex flex-col p-4 rounded-2xl border cursor-pointer transition-all {{ $addr->id === $defaultAddress->id ? 'border-[#141416] bg-[#FCFBF9] shadow-sm' : 'border-black/10 hover:border-black/30' }}">
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="flex items-center gap-2">
                                            <input type="radio" name="saved_address_id" value="{{ $addr->id }}" 
                                                   {{ $addr->id === $defaultAddress->id ? 'checked' : '' }} 
                                                   onchange="toggleNewAddressForm(false)"
                                                   class="text-[#141416] focus:ring-[#C29D59]">
                                            <span class="text-xs font-bold text-[#141416]">{{ $addr->recipient_name }}</span>
                                        </div>
                                        @if($addr->is_default)
                                            <span class="text-[10px] font-bold bg-[#141416] text-[#FCFBF9] px-2 py-0.5 rounded-full uppercase">Default</span>
                                        @endif
                                    </div>
                                    <p class="text-xs text-[#71717A] leading-relaxed">
                                        {{ $addr->address_line_1 }}<br>
                                        @if($addr->address_line_2) {{ $addr->address_line_2 }}<br> @endif
                                        {{ $addr->city }}, {{ $addr->state }} — {{ $addr->postal_code }}
                                    </p>
                                    <p class="text-[11px] font-medium text-[#141416] mt-2">Ph: {{ $addr->phone }}</p>
                                </label>
                            @endforeach
                        </div>

                        <div class="pt-2">
                            <label class="flex items-center gap-2 text-xs font-semibold text-[#141416] cursor-pointer">
                                <input type="radio" name="saved_address_id" value="" 
                                       {{ $savedAddresses->isEmpty() ? 'checked' : '' }}
                                       onchange="toggleNewAddressForm(true)"
                                       class="text-[#141416] focus:ring-[#C29D59]">
                                <span>Deliver to a new address</span>
                            </label>
                        </div>
                    </div>
                @endif

                <!-- New Address Entry Form -->
                <div id="new-address-container" class="bg-white rounded-3xl p-6 sm:p-8 border border-black/5 shadow-sm space-y-5 {{ $savedAddresses->count() > 0 ? 'hidden' : '' }}">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-[#141416] pb-3 border-b border-black/5">
                        {{ $savedAddresses->count() > 0 ? 'Enter New Delivery Details' : '1. Delivery Address' }}
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#141416] mb-1.5 uppercase tracking-wider">Full Name *</label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name', auth()->user()->name) }}" 
                                   placeholder="Full recipient name"
                                   class="w-full px-4 py-3 bg-[#FCFBF9] border border-black/10 rounded-xl text-xs text-[#141416] focus:outline-none focus:border-[#C29D59]">
                            @error('recipient_name') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#141416] mb-1.5 uppercase tracking-wider">Mobile Number *</label>
                            <input type="text" name="phone" value="{{ old('phone', auth()->user()->phone ?? '+91 ') }}" 
                                   placeholder="+91 99999 99999"
                                   class="w-full px-4 py-3 bg-[#FCFBF9] border border-black/10 rounded-xl text-xs text-[#141416] focus:outline-none focus:border-[#C29D59]">
                            @error('phone') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#141416] mb-1.5 uppercase tracking-wider">Address Line 1 (Flat, House, Building) *</label>
                        <input type="text" name="address_line_1" value="{{ old('address_line_1') }}" 
                               placeholder="Building name, flat number, street"
                               class="w-full px-4 py-3 bg-[#FCFBF9] border border-black/10 rounded-xl text-xs text-[#141416] focus:outline-none focus:border-[#C29D59]">
                        @error('address_line_1') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-[#141416] mb-1.5 uppercase tracking-wider">Address Line 2 (Area, Landmark)</label>
                        <input type="text" name="address_line_2" value="{{ old('address_line_2') }}" 
                               placeholder="Nearby landmark or area"
                               class="w-full px-4 py-3 bg-[#FCFBF9] border border-black/10 rounded-xl text-xs text-[#141416] focus:outline-none focus:border-[#C29D59]">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-[#141416] mb-1.5 uppercase tracking-wider">City *</label>
                            <input type="text" name="city" value="{{ old('city') }}" placeholder="City"
                                   class="w-full px-4 py-3 bg-[#FCFBF9] border border-black/10 rounded-xl text-xs text-[#141416] focus:outline-none focus:border-[#C29D59]">
                            @error('city') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#141416] mb-1.5 uppercase tracking-wider">State *</label>
                            <input type="text" name="state" value="{{ old('state') }}" placeholder="State"
                                   class="w-full px-4 py-3 bg-[#FCFBF9] border border-black/10 rounded-xl text-xs text-[#141416] focus:outline-none focus:border-[#C29D59]">
                            @error('state') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-[#141416] mb-1.5 uppercase tracking-wider">PIN Code *</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code') }}" placeholder="Postal code"
                                   class="w-full px-4 py-3 bg-[#FCFBF9] border border-black/10 rounded-xl text-xs text-[#141416] focus:outline-none focus:border-[#C29D59]">
                            @error('postal_code') <p class="text-red-500 text-[11px] mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>

                    <div class="pt-2">
                        <label class="flex items-center gap-2 text-xs text-[#141416] cursor-pointer">
                            <input type="checkbox" name="save_address" value="1" checked class="rounded text-[#141416] focus:ring-[#C29D59]">
                            <span>Save this address for future purchases</span>
                        </label>
                    </div>
                </div>

                <!-- Payment Method Notice -->
                <div class="bg-white rounded-3xl p-6 border border-black/5 shadow-sm space-y-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-[#141416]">2. Payment Method</h2>
                    <div class="p-4 rounded-2xl bg-[#FCFBF9] border border-[#C29D59] flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-[#141416] text-[#C29D59] flex items-center justify-center font-bold text-sm">
                                R
                            </div>
                            <div>
                                <p class="text-xs font-bold text-[#141416]">Razorpay Payment Gateway</p>
                                <p class="text-[11px] text-[#71717A]">UPI, Cards, Net Banking, EMI &bull; Test Mode Active</p>
                            </div>
                        </div>
                        <span class="text-xs font-extrabold text-emerald-600 bg-emerald-50 px-2.5 py-1 rounded-full">Secure</span>
                    </div>
                </div>

            </div>

            <!-- Order Summary Column (5 cols) -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-6 sm:p-8 border border-black/5 shadow-lg sticky top-28 space-y-6">
                    <h2 class="font-editorial text-xl font-bold text-[#141416] pb-4 border-b border-black/5">
                        Order Summary
                    </h2>

                    <!-- Items Preview -->
                    <div class="space-y-3 max-h-60 overflow-y-auto pr-1">
                        @foreach($cart->items as $item)
                            <div class="flex items-center gap-3 text-xs">
                                <img src="{{ $item->product->primary_image }}" alt="{{ $item->product->name }}" 
                                     class="w-12 h-14 object-cover rounded-lg bg-[#F4F1EA] shrink-0">
                                <div class="flex-1 min-w-0">
                                    <p class="font-bold text-[#141416] truncate">{{ $item->product->name }}</p>
                                    <p class="text-[#71717A] text-[11px]">
                                        Qty: {{ $item->quantity }} @if($item->size)&bull; {{ $item->size }}@endif @if($item->color)&bull; {{ $item->color }}@endif
                                    </p>
                                </div>
                                <span class="font-bold text-[#141416]">₹{{ number_format($item->subtotal, 2) }}</span>
                            </div>
                        @endforeach
                    </div>

                    <!-- Price Calculations -->
                    <div class="space-y-3 text-xs pt-4 border-t border-black/5">
                        <div class="flex justify-between text-[#71717A]">
                            <span>Subtotal</span>
                            <span class="font-bold text-[#141416]">₹{{ number_format($totals['subtotal'], 2) }}</span>
                        </div>

                        @if($totals['discount'] > 0)
                            <div class="flex justify-between text-emerald-600 font-semibold">
                                <span>Discounts</span>
                                <span>&minus;₹{{ number_format($totals['discount'], 2) }}</span>
                            </div>
                        @endif

                        <div class="flex justify-between text-[#141416]">
                            <span>Shipping</span>
                            @if($totals['shipping'] == 0)
                                <span class="font-bold text-emerald-600 uppercase">FREE</span>
                            @else
                                <span class="font-bold">₹{{ number_format($totals['shipping'], 2) }}</span>
                            @endif
                        </div>

                        <div class="flex justify-between text-[#71717A]">
                            <span>GST Taxes</span>
                            <span>Included</span>
                        </div>

                        <div class="pt-4 border-t border-black/10 flex justify-between items-baseline">
                            <span class="text-sm font-bold uppercase tracking-wider text-[#141416]">Total Amount</span>
                            <span class="font-editorial text-2xl font-extrabold text-[#141416]">
                                ₹{{ number_format($totals['grand_total'], 2) }}
                            </span>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-4 bg-[#141416] hover:bg-black text-[#FCFBF9] text-xs font-bold uppercase tracking-widest rounded-2xl shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                            <span>Proceed to Pay ₹{{ number_format($totals['grand_total'], 2) }}</span>
                            <span>&rarr;</span>
                        </button>
                    </div>

                    <p class="text-center text-[10px] text-[#71717A]">
                        By proceeding, you will be redirected to the Razorpay Test Payment checkout interface.
                    </p>
                </div>
            </div>

        </div>
    </form>

</div>

<script>
    function toggleNewAddressForm(show) {
        const container = document.getElementById('new-address-container');
        if (show) {
            container.classList.remove('hidden');
        } else {
            container.classList.add('hidden');
        }
    }
</script>
@endsection