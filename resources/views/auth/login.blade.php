@extends('layouts.app')

@section('title', 'Sign In — NexaGlam Client Concierge')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 sm:p-10 rounded-2xl border border-[#ddd7cc] shadow-xl">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#5d6144]">CLIENT PORTAL</span>
            <h2 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                SIGN IN
            </h2>
            <p class="text-xs text-[#747878] leading-relaxed">
                Access your orders, saved delivery addresses, and curated archive.
            </p>
        </div>

        <!-- Security Notice -->
        <div class="p-3.5 bg-[#faf9f5] rounded-xl border border-[#e6e2d8] flex items-start gap-3 text-xs text-[#525252]">
            <svg class="w-4 h-4 text-[#5d6144] mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
            </svg>
            <div class="leading-relaxed">
                <span class="font-bold text-[#171717]">Security Verification:</span>
                Sign in with your registered credentials. Client accounts verify via Email OTP.
            </div>
        </div>

        @if(session('error'))
            <div class="p-3.5 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 leading-relaxed flex items-start gap-2">
                <svg class="w-4 h-4 text-red-600 mt-0.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                </svg>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        @if(session('warning'))
            <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-800 leading-relaxed">
                {{ session('warning') }}
            </div>
        @endif

        @if(session('info'))
            <div class="p-3.5 bg-[#f4f2ec] border border-[#ded9cb] rounded-xl text-xs text-[#4c5034] leading-relaxed">
                {{ session('info') }}
            </div>
        @endif

        @if(session('success'))
            <div class="p-3 bg-emerald-50 border border-emerald-200 rounded-xl text-xs text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        <!-- Form -->
        <form class="space-y-5" action="{{ route('login') }}" method="POST">
            @csrf

            <!-- Email or Mobile -->
            <div>
                <label for="email" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">
                    Email Address or Mobile Number
                </label>
                <input id="email" name="email" type="text" autocomplete="username" required 
                       value="{{ old('email') }}" 
                       placeholder="e.g. you@domain.com or +91 98765 43210"
                       class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] transition-colors @error('email') border-red-500 @enderror">
                @error('email')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Password -->
            <div>
                <div class="flex items-center justify-between mb-1.5">
                    <label for="password" class="block text-xs font-bold uppercase tracking-wider text-[#171717]">
                        Password
                    </label>
                </div>
                <input id="password" name="password" type="password" autocomplete="current-password" required 
                       value=""
                       placeholder="Enter your account password"
                       class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] transition-colors @error('password') border-red-500 @enderror">
                @error('password')
                    <p class="mt-1 text-xs text-red-600 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Remember Me -->
            <div class="flex items-center justify-between text-xs">
                <label class="flex items-center gap-2 cursor-pointer text-[#444748]">
                    <input type="checkbox" name="remember" class="w-4 h-4 rounded border-[#ddd7cc] text-[#171717] focus:ring-[#171717]">
                    <span>Keep me logged in</span>
                </label>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                <span>CONTINUE SECURELY &rarr;</span>
            </button>
            <p class="text-[11px] text-[#747878] text-center leading-relaxed">
                Single-use 6-digit security code dispatched to your registered email
            </p>
        </form>

        <!-- Footer / Register Link -->
        <div class="text-center pt-2 border-t border-[#ddd7cc]">
            <p class="text-xs text-[#747878]">
                New to NexaGlam? 
                <a href="{{ route('register') }}" class="font-bold text-[#171717] hover:text-[#5d6144] underline tracking-wider uppercase ml-1">
                    CREATE AN ACCOUNT
                </a>
            </p>
        </div>

    </div>
</div>
@endsection
