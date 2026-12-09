@extends('layouts.app')

@section('title', 'Register — Join NexaGlam Guild')

@section('content')
<div class="min-h-[80vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-lg w-full space-y-8 bg-white p-8 sm:p-10 rounded-2xl border border-[#ddd7cc] shadow-xl">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#5d6144]">NEW MEMBERSHIP</span>
            <h2 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                JOIN NEXAGLAM
            </h2>
            <p class="text-xs text-[#747878] leading-relaxed">
                Create your client profile for express checkout, private archive drops, and priority concierge fulfillment.
            </p>
        </div>

        <!-- Verification Notice Badge -->
        <div class="p-3 bg-[#faf9f5] rounded-xl border border-[#e6e2d8] flex items-start gap-3 text-xs text-[#525252]">
            <svg class="w-4 h-4 text-[#5d6144] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <div class="leading-relaxed">
                <span class="font-bold text-[#171717]">Email Verification:</span>
                We will dispatch a secure 6-digit verification code to your email to activate your account.
            </div>
        </div>

        <!-- Form -->
        <form class="space-y-4" action="{{ route('register') }}" method="POST">
            @csrf

            <!-- Name -->
            <div>
                <label for="name" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Full Name *</label>
                <input id="name" name="name" type="text" required value="{{ old('name') }}" 
                       class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('name') border-red-500 @enderror"
                       placeholder="e.g. Aryan Malhotra">
                @error('name')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Email Address *</label>
                <input id="email" name="email" type="email" required value="{{ old('email') }}" 
                       class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('email') border-red-500 @enderror"
                       placeholder="you@domain.com">
                @error('email')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Phone & Age -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Mobile Number (with Country Code) *</label>
                    <input id="phone" name="phone" type="tel" required value="{{ old('phone') }}" 
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('phone') border-red-500 @enderror"
                           placeholder="+91 98765 43210">
                    @error('phone')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="age" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Age (Years)</label>
                    <input id="age" name="age" type="number" min="16" max="110" value="{{ old('age') }}" 
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('age') border-red-500 @enderror"
                           placeholder="25">
                    @error('age')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Passwords -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Password *</label>
                    <input id="password" name="password" type="password" required 
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('password') border-red-500 @enderror"
                           placeholder="Min 8 characters">
                    @error('password')
                        <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="password_confirmation" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Confirm Password *</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required 
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]"
                           placeholder="Repeat password">
                </div>
            </div>

            <p class="text-[11px] text-[#747878] leading-relaxed pt-1">
                By joining NexaGlam, you agree to our Terms of Client Service and encrypted identity verification protocol.
            </p>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                <span>CONTINUE TO VERIFICATION</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
                </svg>
            </button>
        </form>

        <!-- Footer / Login Link -->
        <div class="text-center pt-2 border-t border-[#ddd7cc]">
            <p class="text-xs text-[#747878]">
                Already have an account? 
                <a href="{{ route('login') }}" class="font-bold text-[#171717] hover:text-[#5d6144] underline tracking-wider uppercase ml-1">
                    SIGN IN
                </a>
            </p>
        </div>

    </div>
</div>
@endsection
