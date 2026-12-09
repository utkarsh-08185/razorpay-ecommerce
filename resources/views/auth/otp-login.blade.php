@extends('layouts.app')

@section('title', 'OTP Sign In — NexaGlam Client Concierge')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 sm:p-10 rounded-2xl border border-[#ddd7cc] shadow-xl">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#5d6144]">PASSWORDLESS ACCESS</span>
            <h2 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                OTP SIGN IN
            </h2>
            <p class="text-xs text-[#747878] leading-relaxed">
                Enter your verified email or mobile number to receive a secure, single-use 6-digit access code.
            </p>
        </div>

        @if(session('error'))
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p class="font-medium">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Form -->
        <form class="space-y-5" action="{{ route('login.otp.send') }}" method="POST">
            @csrf

            <div>
                <label for="identifier" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">
                    Email Address or Mobile Number
                </label>
                <input id="identifier" name="identifier" type="text" required 
                       value="{{ old('identifier') }}" 
                       class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] @error('identifier') border-red-500 @enderror"
                       placeholder="e.g. customer@gmail.com or +91 99250 70310">
                <p class="text-[11px] text-[#8c8f8f] mt-1.5">
                    If entering a mobile number, include country code (e.g. +91).
                </p>
            </div>

            <button type="submit" 
                    class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300">
                SEND VERIFICATION CODE &rarr;
            </button>
        </form>

        <!-- Switch to Password Login -->
        <div class="text-center pt-2 border-t border-[#ddd7cc] space-y-2">
            <p class="text-xs text-[#747878]">
                Prefer to use your password?
                <a href="{{ route('login') }}" class="font-bold text-[#171717] hover:text-[#5d6144] underline tracking-wider uppercase ml-1">
                    PASSWORD SIGN IN
                </a>
            </p>
            <p class="text-xs text-[#747878]">
                Need an account?
                <a href="{{ route('register') }}" class="font-bold text-[#171717] hover:text-[#5d6144] underline tracking-wider uppercase ml-1">
                    REGISTER
                </a>
            </p>
        </div>

    </div>
</div>
@endsection
