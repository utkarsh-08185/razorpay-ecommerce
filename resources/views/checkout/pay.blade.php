<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Processing Payment — NexaGlam</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FCFBF9] text-[#141416] antialiased min-h-screen flex items-center justify-center p-4">

    <div class="max-w-md w-full bg-white rounded-3xl p-8 border border-black/5 shadow-2xl text-center space-y-6">
        
        <!-- Brand Wordmark -->
        <div>
            <span class="font-editorial text-2xl font-bold tracking-tight text-[#141416]">NEXAGLAM</span>
            <p class="text-[10px] tracking-widest text-[#71717A] uppercase mt-0.5">Secure Razorpay Gateway</p>
        </div>

        <!-- Animated Pulse Spinner -->
        <div class="py-4 flex justify-center">
            <div class="relative w-20 h-20">
                <div class="absolute inset-0 rounded-full border-4 border-[#C29D59]/20 animate-ping"></div>
                <div class="w-20 h-20 rounded-full border-4 border-[#141416] border-t-[#C29D59] animate-spin flex items-center justify-center">
                    <span class="font-editorial font-bold text-xs text-[#141416]">₹</span>
                </div>
            </div>
        </div>

        <!-- Order Summary Card -->
        <div class="bg-[#F4F1EA] rounded-2xl p-4 text-xs space-y-2 border border-black/5">
            <div class="flex justify-between text-[#71717A]">
                <span>Order Reference:</span>
                <span class="font-mono font-bold text-[#141416]">{{ $order->order_number }}</span>
            </div>
            <div class="flex justify-between text-[#71717A]">
                <span>Razorpay Order ID:</span>
                <span class="font-mono font-semibold text-[#141416]">{{ $razorPayOrder->id }}</span>
            </div>
            <div class="flex justify-between text-[#71717A]">
                <span>Recipient:</span>
                <span class="font-semibold text-[#141416]">{{ $order->recipient_name }}</span>
            </div>
            <div class="pt-2 border-t border-black/10 flex justify-between items-baseline font-bold text-sm text-[#141416]">
                <span>Total Amount:</span>
                <span class="text-base text-[#141416]">₹{{ number_format($order->total_price, 2) }}</span>
            </div>
        </div>

        <!-- Primary Action Button (in case browser blocked auto-popup) -->
        <div class="space-y-3 pt-2">
            <button id="rzp-button1" 
                    class="w-full py-4 bg-[#141416] hover:bg-black text-[#FCFBF9] text-xs font-bold uppercase tracking-widest rounded-2xl shadow-xl transition-all duration-300 flex items-center justify-center gap-2">
                <span>Open Razorpay Test Gateway</span>
                <span>&rarr;</span>
            </button>
            <a href="{{ route('checkout.failure', $order->id) }}?error=cancelled" 
               class="inline-block text-xs text-[#71717A] hover:text-red-600 transition-colors">
                Cancel and return to store
            </a>
        </div>

        <!-- Razorpay Test Mode Helper -->
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-left text-[11px] text-amber-900 space-y-1">
            <p class="font-bold flex items-center gap-1.5 text-amber-800">
                <svg class="w-3.5 h-3.5 text-amber-600 shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/></svg>
                Razorpay Test Mode Instructions:
            </p>
            <p>&bull; Select <strong>Cards</strong>, <strong>UPI</strong>, or <strong>Netbanking</strong> in the Razorpay test modal.</p>
            <p>&bull; Use any test card or click <strong>Success</strong> in the simulated test prompt to complete.</p>
        </div>

    </div>

    <!-- Official Razorpay Checkout Script -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    <script>
        var options = {
            "key": "{{ config('services.payments.razorpay.key') }}",
            "amount": "{{ (int) round($order->total_price * 100) }}",
            "currency": "{{ $razorPayOrder->currency ?? 'INR' }}",
            "name": "NexaGlam",
            "description": "Order #{{ $order->order_number }}",
            "image": "https://images.unsplash.com/photo-1608248597359-54890c29d91f?w=200&auto=format&fit=crop&q=80",
            "order_id": "{{ $razorPayOrder->id }}",
            "callback_url": "{{ route('checkout.verify-payment') }}",
            "prefill": {
                "name": "{{ $order->recipient_name }}",
                "email": "{{ auth()->user()?->email ?? ($order->user?->email ?? '') }}",
                "contact": "{{ $order->phone }}"
            },
            "theme": {
                "color": "#141416"
            },
            "modal": {
                "ondismiss": function() {
                    window.location.href = "{{ route('checkout.failure', $order->id) }}?error=cancelled";
                }
            }
        };

        var rzp1 = new Razorpay(options);

        // Auto open when loaded
        window.onload = function() {
            setTimeout(function() {
                try {
                    rzp1.open();
                } catch(e) {
                    console.log('Auto open blocked by browser popup protection', e);
                }
            }, 600);
        };

        document.getElementById('rzp-button1').onclick = function(e){
            e.preventDefault();
            rzp1.open();
        };
    </script>
</body>
</html>