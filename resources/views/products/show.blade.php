@extends('layouts.app')

@section('title', $product->name . ' — NexaGlam')
@section('meta_description', Str::limit($product->description, 150))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">

    <!-- Editorial Breadcrumb Navigation (Stitch Style) -->
    <nav class="flex items-center gap-2 text-[11px] font-bold uppercase tracking-[0.18em] text-[#747878] mb-8 pb-4 border-b border-[#ddd7cc]/40">
        <a href="{{ route('home') }}" class="hover:text-[#171717] transition-colors">HOME</a>
        <span class="text-[#ddd7cc]">&bull;</span>
        <a href="{{ route('shop') }}" class="hover:text-[#171717] transition-colors">CATALOGUE</a>
        <span class="text-[#ddd7cc]">&bull;</span>
        <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-[#171717] transition-colors">{{ $product->category->name }}</a>
        <span class="text-[#ddd7cc]">&bull;</span>
        <span class="text-[#171717] tracking-wider truncate">{{ $product->sku }}</span>
    </nav>

    <!-- Main Product Grid: 12 Columns -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-14 items-start">
        
        <!-- Left: Studio Image Gallery (7 cols) -->
        <div class="lg:col-span-7 space-y-4 lg:sticky lg:top-28">
            <!-- Hero Showcase Image -->
            <div class="relative aspect-[3/4] bg-[#f6f3ec] rounded-2xl overflow-hidden border border-[#ddd7cc] group shadow-sm">
                <img id="main-product-image" 
                     src="{{ $product->primary_image }}" 
                     alt="{{ $product->name }}" 
                     class="w-full h-full object-cover object-center transition-all duration-700 group-hover:scale-105">

                <!-- Editorial Badges -->
                <div class="absolute top-4 left-4 flex flex-col gap-2 pointer-events-none">
                    @if($product->discount_percentage > 0)
                        <span class="bg-[#171717] text-[#fcf9f2] text-[10px] font-extrabold uppercase px-3 py-1 rounded tracking-[0.16em] shadow-sm">
                            -{{ $product->discount_percentage }}% DROP
                        </span>
                    @endif
                    @if($product->is_featured)
                        <span class="bg-[#5d6144] text-[#fcf9f2] text-[10px] font-extrabold uppercase px-3 py-1 rounded tracking-[0.16em]">
                            ATELIER SELECTION
                        </span>
                    @endif
                </div>

                <!-- Floating Lab Purity Pill -->
                <div class="absolute top-4 right-4 bg-white/90 backdrop-blur-md px-3 py-1.5 rounded-full border border-black/10 flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-wider text-[#171717] shadow-sm">
                    <span class="material-symbols-outlined text-[14px] text-[#5d6144]">biotech</span>
                    <span>CLINICAL PURITY</span>
                </div>

                <!-- Model Stats Pill -->
                <div class="absolute bottom-4 left-4 bg-black/75 backdrop-blur-md px-3.5 py-1.5 rounded-md text-[10px] font-mono tracking-widest text-[#fcf9f2]">
                    DERMATOLOGICALLY TESTED &bull; VEGAN &bull; CRUELTY-FREE
                </div>
            </div>

            <!-- Numbered Thumbnail Strip (01 FRONT, 02 PROFILE, etc.) -->
            @php
                $gallery = is_array($product->images) && count($product->images) > 0 ? $product->images : [$product->primary_image];
                $labels = ['01 FRONT VIEW', '02 PROFILE', '03 DETAIL', '04 TEXTURE'];
            @endphp
            <div class="grid grid-cols-4 gap-3 sm:gap-4">
                @foreach($gallery as $idx => $img)
                    <button type="button" 
                            onclick="switchGalleryImage('{{ $img }}', this)" 
                            class="thumb-btn text-left group relative aspect-[3/4] rounded-xl overflow-hidden bg-[#f6f3ec] border-2 {{ $idx === 0 ? 'border-[#171717]' : 'border-[#ddd7cc]' }} hover:border-[#171717] transition-all">
                        <img src="{{ $img }}" alt="{{ $product->name }} thumb {{ $idx+1 }}" class="w-full h-full object-cover">
                        <span class="absolute bottom-1.5 left-1.5 bg-black/70 backdrop-blur-sm px-1.5 py-0.5 rounded text-[8px] font-bold text-white uppercase tracking-wider hidden sm:inline-block">
                            {{ $labels[$idx] ?? '0' . ($idx+1) . ' VIEW' }}
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <!-- Right: Purchasing Controls & Atelier Specifications (5 cols) -->
        <div class="lg:col-span-5 flex flex-col space-y-7">
            
            <!-- Header Section -->
            <div class="space-y-3 pb-6 border-b border-[#ddd7cc]">
                <div class="flex items-center justify-between text-[11px] font-bold uppercase tracking-[0.2em] text-[#747878]">
                    <span>COLLECTION 2026 &bull; {{ $product->category->name }}</span>
                    @if($product->is_in_stock)
                        <span class="text-emerald-700 flex items-center gap-1 font-semibold">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600 inline-block animate-pulse"></span>
                            IN ATELIER STOCK
                        </span>
                    @else
                        <span class="text-red-700 font-semibold">OUT OF STOCK</span>
                    @endif
                </div>

                <h1 class="font-['Syne'] text-3xl sm:text-4xl font-extrabold uppercase text-[#171717] tracking-tight leading-tight">
                    {{ $product->name }}
                </h1>

                <!-- Pricing Display -->
                <div class="flex items-baseline gap-3 pt-1">
                    <span class="font-['Syne'] text-3xl sm:text-4xl font-extrabold text-[#171717]">
                        ₹{{ number_format($product->selling_price, 2) }}
                    </span>
                    @if($product->marked_price > $product->selling_price)
                        <span class="font-['Syne'] text-lg text-[#747878] line-through font-semibold">
                            ₹{{ number_format($product->marked_price, 2) }}
                        </span>
                        <span class="bg-[#ebe8e1] text-[#5d6144] text-[11px] font-extrabold px-2.5 py-1 rounded tracking-wider uppercase">
                            SAVE ₹{{ number_format($product->marked_price - $product->selling_price, 0) }}
                        </span>
                    @endif
                </div>
                <p class="text-[11px] font-semibold text-[#747878] tracking-wider uppercase">
                    INCLUSIVE OF ALL TAXES &bull; FREE EXPRESS LOGISTICS OVER ₹999
                </p>
            </div>

            <!-- Purchasing Form -->
            <form id="add-to-cart-form" action="{{ route('cart.add') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">

                <!-- Color Selection Swatches -->
                @if(count($product->available_colors) > 0)
                    <div>
                        <div class="flex items-center justify-between text-xs font-bold uppercase tracking-[0.16em] mb-3">
                            <span class="text-[#171717]">FINISH / COLOR:</span>
                            <span id="active-color-text" class="text-[#5d6144] tracking-wider">{{ $product->available_colors[0] }}</span>
                        </div>
                        <div class="flex flex-wrap gap-2.5">
                            @foreach($product->available_colors as $index => $color)
                                <label class="cursor-pointer">
                                    <input type="radio" name="color" value="{{ $color }}" {{ $index === 0 ? 'checked' : '' }} 
                                           onchange="document.getElementById('active-color-text').innerText = this.value"
                                           class="sr-only peer">
                                    <div class="px-4 py-2 rounded-lg border border-[#ddd7cc] peer-checked:border-[#171717] peer-checked:bg-[#171717] peer-checked:text-white bg-white text-[#1c1c18] text-xs font-bold uppercase tracking-wider transition-all hover:border-[#171717] shadow-xs">
                                        {{ $color }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Size / Volume Selection Grid -->
                @if(count($product->available_sizes) > 0)
                    <div>
                        <div class="flex items-center justify-between text-xs font-bold uppercase tracking-[0.16em] mb-3">
                            <span class="text-[#171717]">SELECT VOLUME / SIZE:</span>
                            <button type="button" onclick="document.getElementById('size-guide-modal').classList.remove('hidden')" 
                                     class="text-[11px] text-[#5d6144] hover:text-[#171717] underline uppercase tracking-wider flex items-center gap-1 font-semibold">
                                <span class="material-symbols-outlined text-[14px]">straighten</span>
                                REGIMEN GUIDE
                            </button>
                        </div>
                        <div class="grid grid-cols-5 gap-2">
                            @foreach($product->available_sizes as $index => $size)
                                <label class="cursor-pointer">
                                    <input type="radio" name="size" value="{{ $size }}" {{ $index === 0 ? 'checked' : '' }} 
                                           class="sr-only peer">
                                    <div class="py-3 text-center rounded-lg border border-[#ddd7cc] peer-checked:border-[#171717] peer-checked:bg-[#171717] peer-checked:text-white bg-white text-[#1c1c18] font-bold text-xs uppercase tracking-wider transition-all hover:border-[#171717] shadow-xs">
                                        {{ $size }}
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        <div class="mt-2.5 flex items-center gap-2 text-[11px] font-semibold text-[#747878]">
                            <span class="material-symbols-outlined text-[15px] text-[#5d6144]">inventory_2</span>
                            <span>Limited batch formulation — {{ $product->stock_quantity }} units available</span>
                        </div>
                    </div>
                @endif

                <!-- Quantity Selection -->
                <div>
                    <label class="block text-xs font-bold uppercase tracking-[0.16em] text-[#171717] mb-2">QUANTITY:</label>
                    <div class="inline-flex items-center border border-[#ddd7cc] rounded-lg bg-white p-1">
                        <button type="button" onclick="let q = document.getElementById('qty-input'); if(q.value > 1) q.value--;" 
                                class="w-8 h-8 rounded flex items-center justify-center font-bold text-[#171717] hover:bg-[#ebe8e1] transition-colors">&minus;</button>
                        <input type="number" id="qty-input" name="quantity" value="1" min="1" max="10" 
                                class="w-12 text-center text-xs font-bold border-none focus:outline-none bg-transparent">
                        <button type="button" onclick="let q = document.getElementById('qty-input'); if(q.value < 10) q.value++;" 
                                class="w-8 h-8 rounded flex items-center justify-center font-bold text-[#171717] hover:bg-[#ebe8e1] transition-colors">&plus;</button>
                    </div>
                </div>

                <!-- CTA Action Buttons -->
                <div class="space-y-3 pt-2">
                    <button type="submit" id="add-to-cart-btn" 
                            class="w-full py-4 bg-[#171717] hover:bg-black text-[#fcf9f2] text-xs font-bold uppercase tracking-[0.2em] rounded-xl shadow-lg transition-all duration-300 flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined text-[18px]">shopping_bag</span>
                        <span id="btn-label">ADD TO SHOPPING BAG</span>
                    </button>

                    <button type="button" onclick="buyNowHandler()" 
                            class="w-full py-3.5 bg-[#ebe8e1] hover:bg-[#ddd7cc] text-[#171717] text-xs font-bold uppercase tracking-[0.2em] rounded-xl transition-all duration-300 flex items-center justify-center gap-2 border border-[#ddd7cc]">
                        <span class="material-symbols-outlined text-[18px]">bolt</span>
                        <span>EXPRESS CHECKOUT (1-CLICK)</span>
                    </button>
                </div>
            </form>

            <!-- 6-Digit Indian Postal PIN Delivery Checker -->
            <div class="p-4 rounded-xl bg-white border border-[#ddd7cc] shadow-xs space-y-2.5">
                <div class="flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#171717]">
                    <span class="material-symbols-outlined text-[18px] text-[#5d6144]">local_shipping</span>
                    <span>CHECK INDIAN PIN CODE AVAILABILITY</span>
                </div>
                <div class="flex gap-2">
                    <input type="text" id="pincode-input" maxlength="6" placeholder="Enter 6-digit PIN (e.g. 110001)" 
                           class="flex-1 px-3 py-2 text-xs font-semibold bg-[#fcf9f2] border border-[#ddd7cc] rounded uppercase focus:bg-white focus:outline-none focus:border-[#171717]">
                    <button type="button" onclick="checkPincode()" 
                            class="px-4 py-2 bg-[#171717] text-white text-xs font-bold uppercase tracking-wider rounded hover:bg-black transition-colors">
                        CHECK
                    </button>
                </div>
                <div id="pincode-result" class="text-[11px] font-medium text-[#747878] hidden">
                    <!-- Populated via JS -->
                </div>
            </div>

            <!-- Editorial Accordions (Stitch Desktop Product Detail Reference) -->
            <div class="divide-y divide-[#ddd7cc] border-t border-b border-[#ddd7cc]">
                
                <!-- Accordion 01: Formulation & Botanical Ingredients -->
                <div class="py-4">
                    <button type="button" onclick="toggleAccordion('acc-fabric', this)" 
                            class="w-full flex items-center justify-between text-left text-xs font-bold uppercase tracking-[0.16em] text-[#171717] hover:text-[#5d6144] transition-colors">
                        <span>01. ACTIVE INGREDIENTS &amp; BIO-FORMULATION</span>
                        <span class="material-symbols-outlined text-[18px] transform transition-transform duration-200">expand_more</span>
                    </button>
                    <div id="acc-fabric" class="mt-3 text-xs text-[#444748] leading-relaxed space-y-2 hidden">
                        <p>{{ $product->fabric_details ?? 'Clinically engineered with pure active compounds and cold-pressed botanical lipids. Zero parabens, mineral oils, or synthetic fillers.' }}</p>
                        <ul class="list-disc list-inside space-y-1 text-[#747878] pt-1">
                            <li>Pharmaceutical-grade active concentration</li>
                            <li>Tested on sensitive and tropical skin barriers</li>
                            <li>UV-protective amber glass packaging</li>
                            <li>Formulated and crafted in Bharat</li>
                        </ul>
                    </div>
                </div>

                <!-- Accordion 02: Regimen & Ritual -->
                <div class="py-4">
                    <button type="button" onclick="toggleAccordion('acc-fit', this)" 
                            class="w-full flex items-center justify-between text-left text-xs font-bold uppercase tracking-[0.16em] text-[#171717] hover:text-[#5d6144] transition-colors">
                        <span>02. RITUAL &amp; APPLICATION GUIDE</span>
                        <span class="material-symbols-outlined text-[18px] transform transition-transform duration-200">expand_more</span>
                    </button>
                    <div id="acc-fit" class="mt-3 text-xs text-[#444748] leading-relaxed space-y-2 hidden">
                        <p>{{ $product->description }}</p>
                        <p class="text-[#747878]">
                            Warm 2 to 3 drops or a dime-sized amount between your fingertips and gently press into freshly cleansed face, neck, or body. Follow with your preferred NexaGlam moisturizer and broad-spectrum sunscreen in daytime.
                        </p>
                    </div>
                </div>

                <!-- Accordion 03: 7-Day Doorstep Guarantee -->
                <div class="py-4">
                    <button type="button" onclick="toggleAccordion('acc-shipping', this)" 
                            class="w-full flex items-center justify-between text-left text-xs font-bold uppercase tracking-[0.16em] text-[#171717] hover:text-[#5d6144] transition-colors">
                        <span>03. 7-DAY PACKAGING ASSURANCE &amp; PICKUP</span>
                        <span class="material-symbols-outlined text-[18px] transform transition-transform duration-200">expand_more</span>
                    </button>
                    <div id="acc-shipping" class="mt-3 text-xs text-[#444748] leading-relaxed space-y-1.5 hidden">
                        <p>Enjoy our risk-free client promise:</p>
                        <p class="text-[#747878]">
                            &bull; <strong>Complimentary Express Shipping:</strong> On all orders above ₹999 across India.<br>
                            &bull; <strong>7-Day Product Guarantee:</strong> Seamless replacement or reverse courier pickup from 19,000+ Indian PIN codes.<br>
                            &bull; <strong>Instant Refund:</strong> Processed straight back to your original payment method via Razorpay once verified.
                        </p>
                    </div>
                </div>

            </div>        </div>

        </div>
    </div>

    <!-- Curated Pairings / Complete The Look Section (Stitch Reference) -->
    @if(isset($relatedProducts) && $relatedProducts->count() > 0)
        <div class="mt-24 pt-12 border-t border-[#ddd7cc]">
            <div class="flex items-center justify-between mb-8">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.25em] text-[#747878] block">STYLING DIRECTIVE</span>
                    <h2 class="font-['Syne'] text-2xl sm:text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                        CURATED PAIRINGS
                    </h2>
                </div>
                <a href="{{ route('shop') }}" class="text-xs font-bold uppercase tracking-wider text-[#171717] hover:text-[#5d6144] flex items-center gap-1">
                    <span>VIEW FULL ARCHIVE</span>
                    <span class="material-symbols-outlined text-[16px]">arrow_forward</span>
                </a>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                @foreach($relatedProducts as $rel)
                    <div class="group flex flex-col bg-white rounded-xl p-3 border border-[#ddd7cc] hover:shadow-xl transition-all duration-300">
                        <a href="{{ route('products.show', $rel->slug) }}" class="relative aspect-[3/4] rounded-lg overflow-hidden bg-[#f6f3ec] block">
                            <img src="{{ $rel->primary_image }}" alt="{{ $rel->name }}" class="w-full h-full object-cover object-center group-hover:scale-105 transition-transform duration-700">
                            @if($rel->discount_percentage > 0)
                                <span class="absolute top-2.5 left-2.5 bg-[#171717] text-[#fcf9f2] text-[9px] font-extrabold px-2 py-0.5 rounded uppercase tracking-wider">
                                    -{{ $rel->discount_percentage }}%
                                </span>
                            @endif
                        </a>
                        <div class="pt-3 pb-1">
                            <p class="text-[10px] font-bold text-[#747878] uppercase tracking-wider">{{ $rel->category->name }}</p>
                            <a href="{{ route('products.show', $rel->slug) }}" class="font-bold text-xs text-[#171717] hover:text-[#5d6144] line-clamp-1 mt-0.5 uppercase">
                                {{ $rel->name }}
                            </a>
                            <p class="font-['Syne'] text-xs font-extrabold text-[#171717] mt-1">₹{{ number_format($rel->selling_price, 0) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>

<!-- Regimen Guide Modal -->
<div id="size-guide-modal" class="fixed inset-0 z-50 bg-black/70 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-[#fcf9f2] max-w-lg w-full rounded-2xl shadow-2xl border border-[#ddd7cc] p-6 space-y-4">
        <div class="flex items-center justify-between border-b border-[#ddd7cc] pb-3">
            <div>
                <h3 class="font-['Syne'] text-lg font-extrabold uppercase text-[#171717]">REGIMEN &amp; VOLUME DIRECTIVE</h3>
                <p class="text-[10px] uppercase tracking-widest text-[#747878]">Active Formulation Usage &amp; Longevity</p>
            </div>
            <button type="button" onclick="document.getElementById('size-guide-modal').classList.add('hidden')" class="p-1 text-[#747878] hover:text-[#171717]">
                <span class="material-symbols-outlined text-[22px]">close</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-[#ebe8e1] uppercase font-bold text-[10px] tracking-wider text-[#171717]">
                    <tr>
                        <th class="p-2.5">Volume</th>
                        <th class="p-2.5">Daily Dose</th>
                        <th class="p-2.5">Estimated Duration</th>
                        <th class="p-2.5">Best Application</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#ddd7cc]">
                    <tr><td class="p-2.5 font-bold">15ml</td><td class="p-2.5">1-2 Drops</td><td class="p-2.5">30 Days</td><td class="p-2.5">Eye Contour &amp; Targeted</td></tr>
                    <tr><td class="p-2.5 font-bold">30ml</td><td class="p-2.5">2-3 Drops</td><td class="p-2.5">60 Days</td><td class="p-2.5">Daily Morning / Evening</td></tr>
                    <tr><td class="p-2.5 font-bold">50ml</td><td class="p-2.5">Dime Size</td><td class="p-2.5">75-90 Days</td><td class="p-2.5">Full Face &amp; Décolletage</td></tr>
                    <tr><td class="p-2.5 font-bold">100ml+</td><td class="p-2.5">Pump Press</td><td class="p-2.5">90-120 Days</td><td class="p-2.5">Scalp, Body &amp; Barrier</td></tr>
                </tbody>
            </table>
        </div>

        <p class="text-[11px] text-[#747878] leading-relaxed">
            NexaGlam formulations contain maximum clinical active payloads. A conservative 2-3 drops or pea-sized amount delivers optimal dermal bioavailability. Always patch test behind the ear 24 hours prior to initial regimen use.
        </p>

        <button type="button" onclick="document.getElementById('size-guide-modal').classList.add('hidden')" 
                class="w-full py-2.5 bg-[#171717] text-white text-xs font-bold uppercase tracking-widest rounded-lg">
            Got It
        </button>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function switchGalleryImage(url, btn) {
        document.getElementById('main-product-image').src = url;
        document.querySelectorAll('.thumb-btn').forEach(b => {
            b.classList.remove('border-[#171717]');
            b.classList.add('border-[#ddd7cc]');
        });
        btn.classList.remove('border-[#ddd7cc]');
        btn.classList.add('border-[#171717]');
    }

    function toggleAccordion(id, btn) {
        const target = document.getElementById(id);
        const icon = btn.querySelector('.material-symbols-outlined');
        if (target.classList.contains('hidden')) {
            target.classList.remove('hidden');
            icon.classList.add('rotate-180');
        } else {
            target.classList.add('hidden');
            icon.classList.remove('rotate-180');
        }
    }

    function checkPincode() {
        const pin = document.getElementById('pincode-input').value.trim();
        const res = document.getElementById('pincode-result');
        res.classList.remove('hidden');

        if (!/^\d{6}$/.test(pin)) {
            res.innerHTML = '<span class="text-red-700 font-bold">&times; Please enter a valid 6-digit Indian postal PIN code.</span>';
            return;
        }

        // Indian metro pin codes detection
        const metros = ['110', '400', '560', '700', '600', '500', '380', '411', '122', '201'];
        const prefix = pin.substring(0, 3);
        const isMetro = metros.includes(prefix);

        const days = isMetro ? 2 : 4;
        const estDate = new Date();
        estDate.setDate(estDate.getDate() + days);
        const dateStr = estDate.toLocaleDateString('en-IN', { weekday: 'short', month: 'short', day: 'numeric' });

        res.innerHTML = `
            <div class="p-2.5 bg-emerald-50 border border-emerald-200 rounded-lg text-emerald-900">
                <p class="font-bold">&check; Express Delivery to ${pin} by ${dateStr}</p>
                <p class="text-[10px] text-emerald-700">Prepaid orders ship free &bull; Cash on Delivery available &bull; 7-day doorstep pickup</p>
            </div>
        `;
    }

    // AJAX Add to Bag
    document.getElementById('add-to-cart-form').addEventListener('submit', function (e) {
        e.preventDefault();
        const form = this;
        const btn = document.getElementById('add-to-cart-btn');
        const label = document.getElementById('btn-label');
        const originalText = label.innerText;

        label.innerText = 'ALLOCATING TO BAG...';
        btn.disabled = true;

        fetch(form.action, {
            method: 'POST',
            body: new FormData(form),
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                label.innerText = 'ADDED TO SHOPPING BAG!';
                if (window.syncCartBadge) window.syncCartBadge();
                setTimeout(() => {
                    label.innerText = originalText;
                    btn.disabled = false;
                }, 2000);
            } else {
                alert(data.message || 'Error adding piece to bag.');
                label.innerText = originalText;
                btn.disabled = false;
            }
        })
        .catch(err => {
            console.error(err);
            form.submit();
        });
    });

    function buyNowHandler() {
        const form = document.getElementById('add-to-cart-form');
        const formData = new FormData(form);

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(r => r.json())
        .then(data => {
            if (data.success) {
                window.location.href = "{{ route('checkout.index') }}";
            } else {
                alert(data.message || 'Error proceeding to checkout.');
            }
        })
        .catch(() => {
            form.submit();
        });
    }
</script>
@endpush
