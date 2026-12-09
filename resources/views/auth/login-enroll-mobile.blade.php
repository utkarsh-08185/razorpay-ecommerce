@extends('layouts.app')

@section('title', 'Mobile Number Required — NexaGlam Client Concierge')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 sm:p-10 rounded-2xl border border-[#ddd7cc] shadow-xl">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#5d6144]">
                STEP 2 OF 2 &bull; MOBILE REGISTRATION
            </span>
            <h2 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                MOBILE NUMBER
            </h2>
            <p class="text-xs text-[#747878] leading-relaxed">
                Dual-channel security requires a verified mobile number. Please provide your phone number to receive a 6-digit SMS verification code.
            </p>
        </div>

        @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p class="font-medium">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('login.enroll.mobile.submit') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="phone" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">
                    Mobile Number (with country code)
                </label>
                <input id="phone" name="phone" type="tel" required 
                       value="{{ old('phone') }}" 
                       placeholder="+91 98765 43210"
                       class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                <p class="text-[11px] text-[#8c8f8f] mt-1.5">
                    Default country code for India is +91.
                </p>
            </div>

            <button type="submit" 
                    class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300">
                SEND SMS VERIFICATION CODE &rarr;
            </button>
        </form>

        <div class="text-center pt-2 border-t border-[#ddd7cc]">
            <a href="{{ route('login') }}" class="text-xs text-[#747878] hover:underline">
                &larr; Cancel and return to sign in
            </a>
        </div>

    </div>
</div>
@endsection
