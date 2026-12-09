@extends('layouts.app')

@section('title', 'Payment Incomplete — NexaGlam')

@section('content')
<div class="max-w-xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    
    <div class="bg-white rounded-3xl p-8 sm:p-12 border border-black/5 shadow-xl text-center space-y-6">
        
        <!-- Warning / Failure Badge -->
        <div class="w-20 h-20 bg-amber-50 text-amber-600 rounded-full flex items-center justify-center mx-auto border border-amber-200 shadow-sm">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
        </div>

        <div>
            <span class="text-xs uppercase font-bold tracking-widest text-amber-700">Transaction Not Completed</span>
            <h1 class="font-editorial text-3xl sm:text-4xl font-extrabold text-[#141416] mt-1">Payment Unsuccessful</h1>
            <p class="text-xs text-[#71717A] mt-2 max-w-sm mx-auto leading-relaxed">
                The payment process was either cancelled or could not be verified by the gateway. Your order items remain saved.
            </p>
        </div>

        @if($order)
            <div class="bg-[#F4F1EA] rounded-2xl p-4 text-xs space-y-2 border border-black/5 text-left">
                <div class="flex justify-between text-[#71717A]">
                    <span>Order Reference:</span>
                    <span class="font-mono font-bold text-[#141416]">{{ $order->order_number }}</span>
                </div>
                <div class="flex justify-between text-[#71717A]">
                    <span>Pending Payable:</span>
                    <span class="font-bold text-[#141416]">₹{{ number_format($order->total_price, 2) }}</span>
                </div>
                <div class="flex justify-between text-[#71717A]">
                    <span>Status:</span>
                    <span class="font-semibold text-amber-700 uppercase">{{ $order->payment_status }}</span>
                </div>
            </div>

            <!-- Retry Action -->
            <div class="space-y-3 pt-2">
                <form action="{{ route('orders.retry', $order->id) }}" method="POST">
                    @csrf
                    <button type="submit" 
                            class="w-full py-4 bg-[#141416] hover:bg-black text-[#FCFBF9] text-xs font-bold uppercase tracking-widest rounded-2xl shadow-xl transition-all duration-300">
                        Retry Payment with Razorpay &rarr;
                    </button>
                </form>

                <div class="flex items-center justify-center gap-4 text-xs">
                    <a href="{{ route('cart.index') }}" class="text-[#71717A] hover:text-[#141416] font-semibold underline">
                        Return to Shopping Bag
                    </a>
                    <span>&bull;</span>
                    <a href="{{ route('contact') }}" class="text-[#71717A] hover:text-[#141416] font-semibold underline">
                        Need Assistance?
                    </a>
                </div>
            </div>
        @else
            <div class="pt-4">
                <a href="{{ route('cart.index') }}" 
                   class="inline-block px-8 py-3.5 bg-[#141416] text-[#FCFBF9] text-xs font-bold uppercase tracking-widest rounded-xl">
                    Back To Shopping Bag
                </a>
            </div>
        @endif

    </div>

</div>
@endsection
