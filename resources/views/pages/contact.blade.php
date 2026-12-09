@extends('layouts.app')

@section('title', 'Client Concierge & Support — NexaGlam')
@section('meta_description', 'Connect with NexaGlam client concierge for order inquiries, skin consultations, and exchange logistics.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">

    <!-- Header -->
    <div class="max-w-2xl mx-auto text-center space-y-3 mb-16">
        <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#5d6144]">COMMUNICATIONS</span>
        <h1 class="font-['Syne'] text-3xl sm:text-4xl font-extrabold uppercase text-[#171717] tracking-tight">
            CLIENT CONCIERGE DESK
        </h1>
        <p class="text-xs text-[#747878] leading-relaxed">
            Whether inquiring regarding an active Razorpay transaction, requesting a personalized regimen consultation, or corporate gifting, our skincare specialists will respond within 24 hours.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left: Contact Information & Atelier Coordinates (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-6">
                <div>
                    <h2 class="font-['Syne'] text-xl font-bold uppercase text-[#171717]">DIRECT CHANNELS</h2>
                    <p class="text-xs text-[#747878]">Operating Monday through Saturday, 10:00 to 19:00 IST.</p>
                </div>

                <div class="space-y-4 text-xs">
                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[20px] text-[#5d6144] mt-0.5">location_on</span>
                        <div>
                            <p class="font-bold text-[#171717] uppercase">ATELIER STUDIO</p>
                            <p class="text-[#444748]">Plot 42, Shahpur Jat Design District, New Delhi 110049, Bharat</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[20px] text-[#5d6144] mt-0.5">mail</span>
                        <div>
                            <p class="font-bold text-[#171717] uppercase">ELECTRONIC DESK</p>
                            <p class="text-[#444748]">concierge@nexaglam.in &bull; orders@nexaglam.in</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[20px] text-[#5d6144] mt-0.5">call</span>
                        <div>
                            <p class="font-bold text-[#171717] uppercase">TELEPHONE &amp; WHATSAPP VIP</p>
                            <p class="text-[#444748]">+91 11 4982 3000 &bull; +91 98110 54321</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="material-symbols-outlined text-[20px] text-[#5d6144] mt-0.5">verified_user</span>
                        <div>
                            <p class="font-bold text-[#171717] uppercase">PAYMENT &amp; LOGISTICS ASSURANCE</p>
                            <p class="text-[#444748]">Secure transactions via Razorpay. Reverse pickups handled via BlueDart and Delhivery.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FAQ Mini Pill -->
            <div class="p-6 bg-[#ebe8e1] rounded-2xl border border-[#ddd7cc] space-y-2 text-xs">
                <p class="font-bold uppercase tracking-wider text-[#171717]">NEED INSTANT ORDER STATUS?</p>
                <p class="text-[#444748]">You can track fulfillment, inspect courier airway bills, or retry payments anytime directly from your order dashboard.</p>
                <a href="{{ route('orders.index') }}" class="inline-block pt-1 font-bold text-[#5d6144] hover:text-[#171717] underline uppercase tracking-wider">
                    VIEW MY ORDERS &rarr;
                </a>
            </div>
        </div>

        <!-- Right: Inquiry Form (7 cols) -->
        <div class="lg:col-span-7 bg-white p-6 sm:p-10 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-6">
            <div>
                <h2 class="font-['Syne'] text-xl font-bold uppercase text-[#171717]">TRANSMIT AN INQUIRY</h2>
                <p class="text-xs text-[#747878]">Complete the cipher below. All communications are confidential.</p>
            </div>

            <form action="{{ route('contact.submit') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Your Name *</label>
                        <input type="text" name="name" required value="{{ old('name', auth()->user()?->name) }}"
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('name') border-red-500 @enderror"
                               placeholder="e.g. Siddharth Verma">
                        @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Email Address *</label>
                        <input type="email" name="email" required value="{{ old('email', auth()->user()?->email) }}"
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('email') border-red-500 @enderror"
                               placeholder="you@domain.com">
                        @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Subject / Order Reference *</label>
                    <input type="text" name="subject" required value="{{ old('subject') }}"
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('subject') border-red-500 @enderror"
                           placeholder="e.g. Sizing Advice for French Linen Overshirt or Order #NX-1234">
                    @error('subject')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Message Content *</label>
                    <textarea name="message" rows="5" required
                              class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('message') border-red-500 @enderror"
                              placeholder="Please detail your request or feedback...">{{ old('message') }}</textarea>
                    @error('message')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300">
                        DISPATCH MESSAGE TO CONCIERGE
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>
@endsection
