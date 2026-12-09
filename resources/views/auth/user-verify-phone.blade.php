@extends('layouts.app')

@section('title', 'Verify Mobile — NexaGlam Client Concierge')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 sm:p-10 rounded-2xl border border-[#ddd7cc] shadow-xl">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#5d6144]">ACTION REQUIRED</span>
            <h2 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                VERIFY MOBILE
            </h2>
            <p class="text-xs text-[#747878] leading-relaxed">
                To access checkout, payment, and orders, please verify your mobile number:
            </p>
            <div class="inline-block bg-[#fcf9f2] border border-[#e5e0d4] rounded-lg px-3 py-1 font-mono text-xs font-bold text-[#171717]">
                {{ $maskedPhone }}
            </div>
        </div>

        @if(session('info'))
            <div class="p-3 bg-blue-50 border border-blue-200 rounded-xl text-xs text-blue-700">
                {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p class="font-medium">{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Trigger or Form -->
        <div class="space-y-4">
            <form action="{{ route('user.verify.phone.send') }}" method="POST">
                @csrf
                <button type="submit" 
                        class="w-full py-3.5 bg-[#fcf9f2] hover:bg-[#ebe8e1] border border-[#ddd7cc] text-[#171717] text-xs font-bold uppercase tracking-wider rounded-xl transition-all">
                    SEND VERIFICATION SMS TO MOBILE
                </button>
            </form>

            <form action="{{ route('user.verify.phone.submit') }}" method="POST" class="space-y-4 pt-2">
                @csrf
                <div>
                    <label for="code" class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">
                        6-Digit SMS Verification Code
                    </label>
                    <input id="code" name="code" type="text" maxlength="6" pattern="[0-9]{6}" required
                           placeholder="Enter 6-digit code"
                           class="w-full px-4 py-3 text-sm font-mono tracking-widest text-center bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                </div>

                <button type="submit" 
                        class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300">
                    CONFIRM MOBILE VERIFICATION
                </button>
            </form>
        </div>

        <div class="text-center pt-2 border-t border-[#ddd7cc]">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="text-xs text-[#747878] hover:text-[#171717] underline uppercase tracking-wider">
                    Sign out
                </button>
            </form>
        </div>

    </div>
</div>
@endsection
