@extends('layouts.app')

@section('title', 'Client Profile — NexaGlam')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

    <!-- Header & Account Tabs -->
    <div class="mb-8 pb-6 border-b border-[#ddd7cc] flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#5d6144]">MEMBERSHIP IDENTITY</span>
            <h1 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                CLIENT PROFILE
            </h1>
        </div>

        <!-- Navigation Tabs -->
        <div class="flex items-center gap-3 text-xs font-bold uppercase tracking-wider">
            <a href="{{ route('account.profile') }}" class="px-4 py-2 bg-[#171717] text-white rounded-lg">Profile & Security</a>
            <a href="{{ route('account.addresses') }}" class="px-4 py-2 bg-[#ebe8e1] hover:bg-[#ddd7cc] text-[#171717] rounded-lg transition-colors">Addresses</a>
            <a href="{{ route('orders.index') }}" class="px-4 py-2 bg-[#ebe8e1] hover:bg-[#ddd7cc] text-[#171717] rounded-lg transition-colors">Order History</a>
        </div>
    </div>

    <!-- Pending Contact Change OTP Verification Banner -->
    @if(session('pending_new_email'))
        <div class="mb-6 p-6 bg-amber-50 border border-amber-200 rounded-2xl shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-amber-900 text-sm uppercase tracking-wider">CONFIRM NEW EMAIL ADDRESS</h3>
                    <p class="text-xs text-amber-800">
                        Enter the 6-digit verification code dispatched to <strong>{{ session('pending_new_email') }}</strong> to confirm this change.
                    </p>
                </div>
            </div>
            <form action="{{ route('account.verify.contact.change') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="hidden" name="type" value="email">
                <input type="text" name="code" maxlength="6" pattern="[0-9]{6}" required placeholder="6-digit code"
                       class="px-4 py-2.5 text-center font-mono text-sm bg-white border border-amber-300 rounded-xl focus:outline-none focus:border-amber-600 sm:w-48">
                <button type="submit" class="px-6 py-2.5 bg-amber-800 hover:bg-amber-900 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all">
                    CONFIRM EMAIL CHANGE
                </button>
            </form>
        </div>
    @endif

    @if(session('pending_new_phone'))
        <div class="mb-6 p-6 bg-amber-50 border border-amber-200 rounded-2xl shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-amber-900 text-sm uppercase tracking-wider">CONFIRM NEW MOBILE NUMBER</h3>
                    <p class="text-xs text-amber-800">
                        Enter the 6-digit SMS code dispatched to <strong>{{ session('pending_new_phone') }}</strong> to confirm this change.
                    </p>
                </div>
            </div>
            <form action="{{ route('account.verify.contact.change') }}" method="POST" class="flex flex-col sm:flex-row gap-3">
                @csrf
                <input type="hidden" name="type" value="phone">
                <input type="text" name="code" maxlength="6" pattern="[0-9]{6}" required placeholder="6-digit SMS code"
                       class="px-4 py-2.5 text-center font-mono text-sm bg-white border border-amber-300 rounded-xl focus:outline-none focus:border-amber-600 sm:w-48">
                <button type="submit" class="px-6 py-2.5 bg-amber-800 hover:bg-amber-900 text-white font-bold text-xs uppercase tracking-wider rounded-xl transition-all">
                    CONFIRM MOBILE CHANGE
                </button>
            </form>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Left: Personal Information (7 cols) -->
        <div class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-6">
            <div>
                <h2 class="font-['Syne'] text-xl font-bold uppercase text-[#171717]">PERSONAL DETAILS</h2>
                <p class="text-xs text-[#747878]">Keep your contact and verification records updated.</p>
            </div>

            <!-- Contact Verification Status Summary -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 p-4 bg-[#fcf9f2] rounded-xl border border-[#e8e4d9]">
                <div class="flex items-center justify-between">
                    <span class="text-xs text-[#525252]">Email Verification:</span>
                    @if($user->hasVerifiedEmail())
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            Verified
                        </span>
                    @else
                        <a href="{{ route('user.verify.email.notice') }}" class="text-[11px] font-bold text-amber-700 underline">Verify Now &rarr;</a>
                    @endif
                </div>

                <div class="flex items-center justify-between">
                    <span class="text-xs text-[#525252]">Mobile Verification:</span>
                    @if($user->hasVerifiedPhone())
                        <span class="inline-flex items-center gap-1 text-[11px] font-bold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full border border-emerald-200">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            Verified
                        </span>
                    @else
                        <a href="{{ route('user.verify.phone.notice') }}" class="text-[11px] font-bold text-amber-700 underline">Verify Now &rarr;</a>
                    @endif
                </div>
            </div>

            <form action="{{ route('account.profile.update') }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Full Name *</label>
                    <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Email Address *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                    <p class="text-[11px] text-[#8c8f8f] mt-1">Changing email requires OTP verification before activation.</p>
                    @error('email')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Phone Number</label>
                        <input type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]"
                               placeholder="+91 98765 43210">
                        <p class="text-[11px] text-[#8c8f8f] mt-1">Changing phone requires SMS OTP verification.</p>
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Age</label>
                        <input type="number" name="age" min="16" max="110" value="{{ old('age', $user->age) }}"
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Date of Birth</label>
                    <input type="date" name="date_of_birth" value="{{ old('date_of_birth', $user->date_of_birth ? $user->date_of_birth->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                </div>

                <div class="pt-2">
                    <button type="submit" 
                            class="px-6 py-3 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-widest rounded-xl transition-all">
                        SAVE PROFILE DETAILS
                    </button>
                </div>
            </form>
        </div>

        <!-- Right: Security / Password (5 cols) -->
        <div class="lg:col-span-5 space-y-6">
            <div class="bg-white p-6 sm:p-8 rounded-2xl border border-[#ddd7cc] shadow-sm space-y-6">
                <div>
                    <h2 class="font-['Syne'] text-xl font-bold uppercase text-[#171717]">SECURITY CIPHER</h2>
                    <p class="text-xs text-[#747878]">Update your account password.</p>
                </div>

                <form action="{{ route('account.password.update') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Current Password *</label>
                        <input type="password" name="current_password" required
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                        @error('current_password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">New Password *</label>
                        <input type="password" name="password" required
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                        @error('password')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-[#171717] mb-1.5">Confirm New Password *</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-4 py-3 text-xs bg-[#fcf9f2] border border-[#ddd7cc] rounded-xl focus:bg-white focus:outline-none focus:border-[#171717]">
                    </div>

                    <div class="pt-2">
                        <button type="submit" 
                                class="w-full py-3 bg-[#5d6144] hover:bg-[#4d5138] text-white text-xs font-bold uppercase tracking-widest rounded-xl transition-all">
                            UPDATE PASSWORD
                        </button>
                    </div>
                </form>
            </div>

            <!-- Account Meta Box -->
            <div class="p-5 rounded-2xl bg-[#ebe8e1] border border-[#ddd7cc] space-y-2 text-xs">
                <p class="font-bold uppercase tracking-wider text-[#171717]">ACCOUNT METADATA</p>
                <p class="text-[#444748]"><strong>Role:</strong> <span class="capitalize">{{ $user->role }}</span></p>
                <p class="text-[#444748]"><strong>Member Since:</strong> {{ $user->created_at->format('M d, Y') }}</p>
                <p class="text-[#444748]"><strong>Encrypted ID:</strong> #NX-{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>

    </div>

</div>
@endsection
