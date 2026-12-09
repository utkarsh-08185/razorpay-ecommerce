@extends('layouts.app')

@section('title', 'Verify Email — NexaGlam Client Concierge')

@section('content')
<div class="min-h-[75vh] flex items-center justify-center py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8 bg-white p-8 sm:p-10 rounded-2xl border border-[#ddd7cc] shadow-xl">
        
        <!-- Header -->
        <div class="text-center space-y-2">
            <span class="text-[10px] font-extrabold uppercase tracking-[0.25em] text-[#5d6144]">EMAIL VERIFICATION</span>
            <h2 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                VERIFY EMAIL
            </h2>
            <p class="text-xs text-[#747878] leading-relaxed">
                We have sent an unpredictable six-digit verification code to:
            </p>
            <div class="inline-block bg-[#fcf9f2] border border-[#e5e0d4] rounded-lg px-3 py-1 font-mono text-xs font-bold text-[#171717]">
                {{ $maskedEmail }}
            </div>
        </div>

        <!-- Expiration & Security Banner -->
        <div class="bg-[#faf9f5] border border-[#e6e2d8] rounded-xl p-3 flex items-center justify-between text-xs text-[#525252]">
            <div class="flex items-center gap-2">
                <svg class="w-4 h-4 text-[#5d6144]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span>Code expires in:</span>
            </div>
            <span id="expiry-timer" class="font-mono font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">
                05:00
            </span>
        </div>

        @if($errors->any())
            <div class="p-3 bg-red-50 border border-red-200 rounded-xl text-xs text-red-700 space-y-1">
                @foreach($errors->all() as $error)
                    <p class="font-medium flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                        </svg>
                        <span>{{ $error }}</span>
                    </p>
                @endforeach
            </div>
        @endif

        <!-- Form with 6-digit input -->
        <form id="otp-form" action="{{ route('verification.email.submit') }}" method="POST" class="space-y-6">
            @csrf
            <input type="hidden" name="code" id="full-otp-input">

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-center text-[#171717] mb-3">
                    Enter 6-Digit Code
                </label>
                <div class="flex justify-between gap-2 max-w-xs mx-auto">
                    @for($i = 0; $i < 6; $i++)
                        <input type="text" maxlength="1" inputmode="numeric" pattern="[0-9]"
                               class="otp-digit w-11 h-13 text-center text-xl font-mono font-bold bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717] focus:ring-1 focus:ring-[#171717] transition-all"
                               data-index="{{ $i }}" autocomplete="off">
                    @endfor
                </div>
                <p id="otp-error-msg" class="text-center text-xs text-red-600 font-medium mt-2 hidden"></p>
            </div>

            <button type="submit" id="submit-btn"
                    class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                <span id="btn-text">VERIFY & ACTIVATE ACCOUNT &rarr;</span>
                <svg id="btn-spinner" class="animate-spin w-4 h-4 hidden" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                </svg>
            </button>
        </form>

        <!-- Resend Section with Cooldown Timer -->
        <div class="pt-4 border-t border-[#ddd7cc] text-center space-y-3">
            <p class="text-xs text-[#747878]">
                Didn't receive the email or code expired?
            </p>
            <form action="{{ route('verification.email.resend') }}" method="POST" id="resend-form">
                @csrf
                <button type="submit" id="resend-btn" 
                        class="text-xs font-bold uppercase tracking-wider text-[#171717] hover:text-[#5d6144] underline disabled:opacity-50 disabled:no-underline disabled:cursor-not-allowed">
                    <span id="resend-label">RESEND EMAIL CODE</span>
                </button>
            </form>
            <div class="text-[11px] text-[#8c8f8f]">
                <a href="{{ route('register') }}" class="hover:underline">Cancel and register with another email</a>
            </div>
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const digits = document.querySelectorAll('.otp-digit');
    const fullInput = document.getElementById('full-otp-input');
    const form = document.getElementById('otp-form');
    const submitBtn = document.getElementById('submit-btn');
    const btnText = document.getElementById('btn-text');
    const btnSpinner = document.getElementById('btn-spinner');
    const resendBtn = document.getElementById('resend-btn');
    const resendLabel = document.getElementById('resend-label');
    const expiryTimerEl = document.getElementById('expiry-timer');

    // Auto-focus first digit
    if (digits.length > 0) digits[0].focus();

    function updateFullCode() {
        let code = '';
        digits.forEach(d => code += d.value);
        fullInput.value = code;
        return code;
    }

    digits.forEach((input, index) => {
        input.addEventListener('input', (e) => {
            const val = e.target.value.replace(/[^0-9]/g, '');
            e.target.value = val;
            if (val && index < digits.length - 1) {
                digits[index + 1].focus();
            }
            const code = updateFullCode();
            if (code.length === 6) {
                form.requestSubmit();
            }
        });

        input.addEventListener('keydown', (e) => {
            if (e.key === 'Backspace' && !e.target.value && index > 0) {
                digits[index - 1].focus();
            }
        });

        input.addEventListener('paste', (e) => {
            e.preventDefault();
            const pasted = (e.clipboardData || window.clipboardData).getData('text').trim().replace(/[^0-9]/g, '');
            if (pasted.length > 0) {
                for (let i = 0; i < digits.length; i++) {
                    digits[i].value = pasted[i] || '';
                }
                const code = updateFullCode();
                if (code.length === 6) {
                    digits[5].focus();
                    form.requestSubmit();
                } else if (pasted.length < digits.length) {
                    digits[pasted.length].focus();
                }
            }
        });
    });

    form.addEventListener('submit', function (e) {
        const code = updateFullCode();
        if (code.length !== 6) {
            e.preventDefault();
            alert('Please enter all 6 digits of your verification code.');
            return;
        }
        submitBtn.disabled = true;
        btnText.textContent = 'VERIFYING...';
        btnSpinner.classList.remove('hidden');
    });

    // 5-Minute Authoritative Countdown (Frontend Display)
    let expirySeconds = {{ $ttlSeconds ?? 300 }};
    const expiryInterval = setInterval(() => {
        expirySeconds--;
        if (expirySeconds <= 0) {
            clearInterval(expiryInterval);
            expiryTimerEl.textContent = 'EXPIRED';
            expiryTimerEl.className = 'font-mono font-bold text-red-700 bg-red-50 px-2 py-0.5 rounded border border-red-200';
        } else {
            const mins = Math.floor(expirySeconds / 60);
            const secs = expirySeconds % 60;
            expiryTimerEl.textContent = `${String(mins).padStart(2, '0')}:${String(secs).padStart(2, '0')}`;
        }
    }, 1000);

    // 60-Second Resend Cooldown Timer
    let cooldown = {{ $cooldownSeconds ?? 0 }};
    function updateCooldown() {
        if (cooldown > 0) {
            resendBtn.disabled = true;
            resendLabel.textContent = `RESEND IN ${cooldown}s`;
            cooldown--;
            setTimeout(updateCooldown, 1000);
        } else {
            resendBtn.disabled = false;
            resendLabel.textContent = 'RESEND EMAIL CODE';
        }
    }
    updateCooldown();
});
</script>
@endsection
