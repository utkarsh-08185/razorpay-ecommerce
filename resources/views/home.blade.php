@extends('layouts.app')

@section('title', 'NexaGlam — Clinical Potency & Botanical Radiance | Luxury Skincare')

@section('content')
<div class="flex flex-col w-full">

    <!-- SECTION 1: EDITORIAL HERO (Stitch Reference) -->
    <section class="relative w-full bg-[#fcf9f2] overflow-hidden border-b border-[#ddd7cc]/60">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-8 pb-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center min-h-[600px]">
                
                <!-- Hero Left Column: Typographic & Architectural -->
                <div class="lg:col-span-7 flex flex-col justify-center space-y-6 z-10 pr-0 lg:pr-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="inline-flex items-center px-3 py-1 bg-[#ebe8e1] rounded text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.2em] text-[#1c1c18]">
                            SS/26 EDITION 01 // CELLULAR SCIENCE
                        </span>
                        <span class="text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-[#747878]">
                            [ COMPILATION 01 / FORMULATIONS ]
                        </span>
                    </div>

                    <div class="space-y-3">
                        <h1 class="font-['Syne'] text-4xl sm:text-6xl lg:text-7xl font-extrabold uppercase tracking-[-0.03em] text-[#171717] leading-[0.95]">
                            REDEFINE RADIANCE.<br>PURE CLINICAL ACTIVES.
                        </h1>
                        <p class="text-base sm:text-lg text-[#444748] max-w-lg leading-relaxed pt-1">
                            Clean scientific potency harmonized with heritage subcontinental botanicals. Concentrated multi-peptides, pure bio-hyaluronic acids, and cold-pressed elixirs crafted for radiant, resilient skin.
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-4 pt-2">
                        <a href="{{ route('shop') }}" 
                           class="px-8 py-4 bg-[#171717] text-white text-[12px] font-bold uppercase tracking-widest hover:bg-black transition-all duration-300 shadow-md flex items-center gap-2 group rounded">
                            <span>SHOP COMPILATION</span>
                            <span class="material-symbols-outlined text-[16px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                        </a>
                        <a href="#curated-regimens" 
                           class="px-8 py-4 bg-[#ebe8e1] text-[#1c1c18] text-[12px] font-bold uppercase tracking-widest hover:bg-[#e5e2db] transition-all duration-300 flex items-center gap-2 rounded">
                            <span>EXPLORE REGIMENS</span>
                        </a>
                    </div>

                    <!-- Micro Metas -->
                    <div class="pt-4 grid grid-cols-3 gap-3 sm:gap-4 max-w-md">
                        <div class="bg-[#f6f3ec] p-3 rounded border border-[#ddd7cc]/40">
                            <span class="font-['Syne'] text-xl sm:text-2xl font-bold text-[#171717] block leading-none">99.4%</span>
                            <span class="text-[9px] sm:text-[10px] font-bold uppercase text-[#747878] tracking-wider mt-1 block">BIO-ACTIVE PURITY</span>
                        </div>
                        <div class="bg-[#f6f3ec] p-3 rounded border border-[#ddd7cc]/40">
                            <span class="font-['Syne'] text-xl sm:text-2xl font-bold text-[#171717] block leading-none">0%</span>
                            <span class="text-[9px] sm:text-[10px] font-bold uppercase text-[#747878] tracking-wider mt-1 block">PARABENS &amp; SULPHATES</span>
                        </div>
                        <div class="bg-[#f6f3ec] p-3 rounded border border-[#ddd7cc]/40">
                            <span class="font-['Syne'] text-xl sm:text-2xl font-bold text-[#171717] block leading-none">100%</span>
                            <span class="text-[9px] sm:text-[10px] font-bold uppercase text-[#747878] tracking-wider mt-1 block">DERMATOLOGIST TESTED</span>
                        </div>
                    </div>
                </div>

                <!-- Hero Right Column: Visual Collage -->
                <div class="lg:col-span-5 relative mt-4 lg:mt-0">
                    <div class="relative w-full aspect-[3/4] bg-[#ebe8e1] overflow-hidden shadow-xl rounded">
                        <img src="https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=1000&auto=format&fit=crop&q=85" 
                             alt="NexaGlam 15% Vitamin C Radiance Dropper" 
                             class="w-full h-full object-cover object-center transform hover:scale-105 transition-transform duration-700">
                        
                        <!-- Frosted Floating Look Capsule -->
                        <div class="absolute bottom-4 left-4 right-4 p-4 glass-capsule rounded shadow-md flex items-center justify-between">
                            <div>
                                <span class="text-[9px] font-bold uppercase tracking-widest text-[#5d6144] block">FEATURED ELIXIR</span>
                                <span class="font-['Syne'] text-sm sm:text-base text-[#171717] font-bold block">15% Ethyl Vitamin C &bull; Radiance Dropper</span>
                            </div>
                            <span class="font-['Syne'] text-lg sm:text-xl font-bold text-[#171717]">₹1,499</span>
                        </div>
                    </div>

                    <!-- Overlapping Origin Badge -->
                    <div class="hidden sm:block absolute -bottom-6 -left-8 bg-white p-4 rounded shadow-xl border border-[#ddd7cc] max-w-[190px]">
                        <span class="text-[9px] font-bold uppercase text-[#747878] tracking-wider block">FORMULATION ATELIER</span>
                        <span class="text-xs font-bold text-[#171717] mt-1 block">Clinically Tested in New Delhi &amp; Mumbai</span>
                        <div class="flex items-center gap-1 mt-2 text-[#5d6144]">
                            <span class="material-symbols-outlined text-[14px]">verified</span>
                            <span class="text-[9px] font-bold tracking-widest uppercase">DERMATOLOGIST APPROVED</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Architectural Marquee Ticker -->
        <div class="w-full bg-[#e5e2db] py-3 overflow-hidden select-none border-y border-[#ddd7cc]">
            <div class="flex whitespace-nowrap animate-marquee items-center gap-8 text-[#1c1c18] text-[11px] font-bold uppercase tracking-[0.2em]">
                <span>CLINICAL MULTI-PEPTIDES</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144]"></span>
                <span>BOTANICAL HYALURONIC</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144]"></span>
                <span>COLD-PRESSED BOTANICALS</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144]"></span>
                <span>100% CRUELTY-FREE</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144]"></span>
                <span>ZERO PARABENS &amp; SULPHATES</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144]"></span>
                <span>DERMATOLOGICALLY TESTED</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144]"></span>
                <span>RECYCLABLE AMBER GLASS</span>
                <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144]"></span>
                <span>SWISS CELLULAR ACTIVES</span>
            </div>
        </div>
    </section>

    <!-- SECTION 2: NEW DROPS // FEATURED GRID (Stitch Reference) -->
    <section class="w-full bg-[#fcf9f2] py-16 lg:py-20" id="featured-drops">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Section Header -->
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#747878] block mb-1">ISSUE 01 // 2026</span>
                    <h2 class="font-['Syne'] text-3xl sm:text-4xl font-extrabold uppercase tracking-tight text-[#171717]">NEW DROPS</h2>
                </div>
                <a href="{{ route('shop') }}" class="group inline-flex items-center gap-2 text-xs font-bold uppercase tracking-widest text-[#171717] hover:text-[#5d6144] transition-colors pb-1">
                    <span>VIEW ALL CATALOGUE ({{ \App\Models\Product::count() }})</span>
                    <span class="material-symbols-outlined text-[18px] group-hover:translate-x-1 transition-transform">arrow_forward</span>
                </a>
            </div>

            <!-- 4-Column Product Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($newArrivals->take(4) as $product)
                    <div class="group flex flex-col bg-[#f6f3ec] rounded p-3 transition-all duration-300 hover:shadow-lg border border-[#ddd7cc]/40">
                        <div class="relative aspect-[3/4] w-full bg-[#ebe8e1] rounded overflow-hidden">
                            <img src="{{ $product->primary_image }}" alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                            
                            <!-- Badges -->
                            <div class="absolute top-3 left-3 flex flex-col gap-1 items-start">
                                @if($loop->first)
                                    <span class="px-2 py-0.5 bg-[#5d6144] text-white text-[9px] font-bold uppercase tracking-wider rounded">
                                        BESTSELLER
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 bg-[#171717] text-white text-[9px] font-bold uppercase tracking-wider rounded">
                                        NEW DROP
                                    </span>
                                @endif

                                @if($product->discount_percentage > 0)
                                    <span class="px-2 py-0.5 bg-white text-[#171717] text-[9px] font-bold uppercase tracking-wider rounded">
                                        {{ $product->discount_percentage }}% OFF
                                    </span>
                                @endif
                            </div>

                            <!-- Quick Add Floating Trigger -->
                            <button aria-label="Quick add size" type="button"
                                    onclick="document.getElementById('size-overlay-{{ $product->id }}').classList.toggle('hidden')" 
                                    class="absolute bottom-3 right-3 w-10 h-10 bg-[#171717] text-white flex items-center justify-center rounded shadow-md hover:bg-black transition-colors">
                                <span class="material-symbols-outlined text-[20px]">add</span>
                            </button>

                            <!-- In-card Size Matrix Overlay -->
                            <div id="size-overlay-{{ $product->id }}" class="hidden absolute inset-x-2 bottom-2 bg-[#fcf9f2]/95 backdrop-blur-md p-2 rounded shadow-lg flex items-center justify-around gap-1 z-20">
                                @foreach($product->available_sizes as $sz)
                                    <form action="{{ route('cart.add') }}" method="POST" class="flex-1">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="size" value="{{ $sz }}">
                                        <input type="hidden" name="color" value="{{ $product->available_colors[0] ?? '' }}">
                                        <button type="submit" class="w-full py-1 text-center text-[10px] font-bold bg-[#ebe8e1] hover:bg-[#171717] hover:text-white rounded transition-colors uppercase">
                                            {{ $sz }}
                                        </button>
                                    </form>
                                @endforeach
                            </div>
                        </div>

                        <!-- Product Meta -->
                        <div class="pt-3 flex flex-col flex-grow justify-between">
                            <div>
                                <div class="flex items-center gap-1.5 mb-1.5">
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#f3efe6] inline-block shadow-xs"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#2a2928] inline-block shadow-xs"></span>
                                    <span class="w-2.5 h-2.5 rounded-full bg-[#5d6144] inline-block shadow-xs"></span>
                                    <span class="text-[10px] text-[#747878] ml-1 uppercase font-bold">{{ count($product->available_colors) ?: 2 }} COLOURS</span>
                                </div>
                                <h3 class="font-['Syne'] text-base font-bold text-[#171717] truncate">
                                    <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                </h3>
                                <p class="text-xs text-[#444748] truncate">{{ $product->fabric_details ?: '100% Combed Cotton' }}</p>
                            </div>

                            <div class="pt-2 flex items-baseline gap-2">
                                <span class="font-['Syne'] text-lg font-bold text-[#171717]">₹{{ number_format($product->selling_price, 0) }}</span>
                                @if($product->marked_price > $product->selling_price)
                                    <span class="text-xs text-[#747878] line-through">₹{{ number_format($product->marked_price, 0) }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </section>

    <!-- SECTION 3: CURATED INDEX // SHOP BY CATEGORY (Stitch Reference) -->
    <section class="w-full bg-[#f6f3ec] py-16 lg:py-20 border-t border-[#ddd7cc]" id="curated-regimens">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex items-baseline justify-between mb-10">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#747878] block mb-1">CATEGORIES</span>
                    <h2 class="font-['Syne'] text-3xl sm:text-4xl font-extrabold uppercase tracking-tight text-[#171717]">CURATED INDEX</h2>
                </div>
                <span class="hidden md:inline text-xs font-bold uppercase text-[#747878] tracking-wider">
                    CELLULAR REGIMENS // 01 &mdash; 04
                </span>
            </div>

            <!-- Asymmetric Editorial Grid -->
            <div class="grid grid-cols-1 md:grid-cols-12 gap-6">
                <!-- Large Hero Card: Serums -->
                <a href="{{ route('category.show', 'serums') }}" 
                   class="group md:col-span-7 relative h-[480px] sm:h-[520px] bg-[#ebe8e1] rounded overflow-hidden shadow-md flex flex-col justify-end p-8 transition-transform duration-500">
                    <img src="https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=1200&auto=format&fit=crop&q=80" 
                         alt="High-Potency Serums Category" 
                         class="absolute inset-0 w-full h-full object-cover object-center transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                    <div class="relative z-10 flex items-end justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#e5e2db] block mb-1">CLINICAL ELIXIRS</span>
                            <h3 class="font-['Syne'] text-2xl sm:text-3xl font-extrabold uppercase text-white tracking-tight">HIGH-POTENCY SERUMS</h3>
                            <p class="text-xs text-[#e5e2db] max-w-sm mt-1 leading-relaxed">
                                Multi-peptides, 15% Vitamin C, and 5-weight pure hyaluronic acid droppers.
                            </p>
                        </div>
                        <div class="w-12 h-12 rounded-full bg-[#fcf9f2] text-[#171717] flex items-center justify-center transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform">
                            <span class="material-symbols-outlined text-[22px]">north_east</span>
                        </div>
                    </div>
                </a>

                <!-- Tall Stack Card: Face Creams & Barrier -->
                <a href="{{ route('category.show', 'face') }}" 
                   class="group md:col-span-5 relative h-[480px] sm:h-[520px] bg-[#ebe8e1] rounded overflow-hidden shadow-md flex flex-col justify-end p-8">
                    <img src="https://images.unsplash.com/photo-1571781926291-c477ebfd024b?w=1000&auto=format&fit=crop&q=80" 
                         alt="Face Creams and Cleansers" 
                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/30 to-transparent"></div>
                    <div class="relative z-10 flex items-end justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#e5e2db] block mb-1">CELLULAR HYDRATION</span>
                            <h3 class="font-['Syne'] text-xl sm:text-2xl font-extrabold uppercase text-white tracking-tight">FACE &amp; BARRIER CREMES</h3>
                            <p class="text-xs text-[#e5e2db] max-w-xs mt-1 leading-relaxed">
                                5-ceramide barrier recovery balm and alpine edelweiss day gel-creams.
                            </p>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#fcf9f2] text-[#171717] flex items-center justify-center transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">north_east</span>
                        </div>
                    </div>
                </a>

                <!-- Bottom Row Left: Scalp & Hair -->
                <a href="{{ route('category.show', 'hair') }}" 
                   class="group md:col-span-6 relative h-[340px] bg-[#ebe8e1] rounded overflow-hidden shadow-md flex flex-col justify-end p-8">
                    <img src="https://images.unsplash.com/photo-1535585209827-a15fcdbc4c2d?w=1000&auto=format&fit=crop&q=80" 
                         alt="Hair & Scalp Rituals" 
                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"></div>
                    <div class="relative z-10 flex items-end justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#e5e2db] block mb-1">AYURVEDIC TRICHOLOGY</span>
                            <h3 class="font-['Syne'] text-xl font-extrabold uppercase text-white tracking-tight">SCALP &amp; HAIR RITUALS</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#fcf9f2] text-[#171717] flex items-center justify-center transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">north_east</span>
                        </div>
                    </div>
                </a>

                <!-- Bottom Row Right: Body -->
                <a href="{{ route('category.show', 'body') }}" 
                   class="group md:col-span-6 relative h-[340px] bg-[#ebe8e1] rounded overflow-hidden shadow-md flex flex-col justify-end p-8">
                    <img src="https://images.unsplash.com/photo-1599305090598-fe179d501227?w=1000&auto=format&fit=crop&q=80" 
                         alt="Body Care & Polishes" 
                         class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/20 to-transparent"></div>
                    <div class="relative z-10 flex items-end justify-between">
                        <div>
                            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#e5e2db] block mb-1">BOTANICAL SPA</span>
                            <h3 class="font-['Syne'] text-xl font-extrabold uppercase text-white tracking-tight">BODY CARE &amp; POLISHES</h3>
                        </div>
                        <div class="w-10 h-10 rounded-full bg-[#fcf9f2] text-[#171717] flex items-center justify-center transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform">
                            <span class="material-symbols-outlined text-[20px]">north_east</span>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </section>

    <!-- SECTION 4: THE CLINICAL ATELIER — EDITORIAL CAMPAIGN (Stitch Reference) -->
    <section class="w-full bg-[#171717] text-white py-20 overflow-hidden relative" id="clinical-archive">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center min-h-[540px]">
                
                <!-- Campaign Visuals -->
                <div class="lg:col-span-7 grid grid-cols-2 gap-4">
                    <div class="aspect-[3/4] bg-[#2a2928] rounded overflow-hidden shadow-2xl">
                        <img src="https://images.unsplash.com/photo-1556228720-195a672e8a03?w=800&auto=format&fit=crop&q=80" 
                             alt="Clinical Campaign Visual 1" 
                             class="w-full h-full object-cover grayscale contrast-125 hover:scale-105 transition-transform duration-700">
                    </div>
                    <div class="aspect-[3/4] bg-[#2a2928] rounded overflow-hidden shadow-2xl mt-8">
                        <img src="https://images.unsplash.com/photo-1608248543803-ba4f8c70ae0b?w=800&auto=format&fit=crop&q=80" 
                             alt="Clinical Campaign Visual 2" 
                             class="w-full h-full object-cover grayscale contrast-125 hover:scale-105 transition-transform duration-700">
                    </div>
                </div>

                <!-- Campaign Narrative -->
                <div class="lg:col-span-5 flex flex-col justify-center space-y-6 pl-0 lg:pl-6">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-[0.3em] text-[#dfe3bf] block mb-3">
                            THE CLINICAL ATELIER // VOL. 04
                        </span>
                        <blockquote class="font-['Syne'] text-2xl sm:text-3xl font-extrabold uppercase text-white leading-snug tracking-tight">
                            &ldquo;High-potency cellular science for the discerning generation.&rdquo;
                        </blockquote>
                    </div>
                    <p class="text-sm text-[#c8c6c5] leading-relaxed">
                        We discarded fillers, harsh synthetics, and empty claims. NexaGlam formulates concentrated dermatological actives balanced with therapeutic Indian botanicals. Designed to strengthen barrier resilience in tropical heat, enhance cellular renewal, and deliver effortless radiance.
                    </p>
                    <div class="flex items-center gap-6 pt-2">
                        <a href="{{ route('shop') }}" 
                           class="px-8 py-4 bg-[#fcf9f2] text-[#171717] text-xs font-bold uppercase tracking-widest hover:bg-white transition-colors rounded">
                            DISCOVER COMPILATION
                        </a>
                        <div class="flex flex-col">
                            <span class="text-[9px] font-bold text-[#c8c6c5] tracking-widest uppercase">DERMATOLOGICAL VAULT</span>
                            <span class="text-xs font-bold text-white uppercase flex items-center gap-1 mt-0.5">
                                <span class="material-symbols-outlined text-[16px] text-[#dfe3bf]">science</span>
                                NEW DELHI ATELIER
                            </span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- SECTION 5: BRAND MANIFESTO & INDIAN CRAFTSMANSHIP (Stitch Reference) -->
    <section class="w-full bg-[#fcf9f2] py-20 border-b border-[#ddd7cc]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="bg-[#ebe8e1] p-8 lg:p-12 rounded mb-12 border border-[#ddd7cc]">
                <div class="max-w-4xl space-y-3">
                    <div class="inline-flex items-center gap-2">
                        <span class="material-symbols-outlined text-[#5d6144] text-[20px]">spa</span>
                        <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#5d6144]">BHARAT BOTANICAL STANDARD</span>
                    </div>
                    <h2 class="font-['Syne'] text-2xl sm:text-4xl font-extrabold uppercase text-[#171717] leading-tight">
                        Direct from Certified Botanical Laboratories. Zero filler compromise.
                    </h2>
                    <p class="text-sm sm:text-base text-[#444748] max-w-2xl leading-relaxed">
                        Pure active vitamins, bio-fermented peptides, and cold-pressed Himalayan flora. Delivered in 100% UV-protective amber glass and recyclable packaging with zero parabens or heavy silicones.
                    </p>
                </div>
            </div>

            <!-- 4 Pillars Value Proposition Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="p-6 bg-[#f6f3ec] rounded space-y-3 border border-[#ddd7cc]/40">
                    <div class="w-10 h-10 rounded bg-[#e5e2db] flex items-center justify-center text-[#171717]">
                        <span class="material-symbols-outlined text-[24px]">biotech</span>
                    </div>
                    <h3 class="font-['Syne'] text-base uppercase font-bold text-[#171717]">Clinical Potency</h3>
                    <p class="text-xs text-[#444748] leading-relaxed">
                        Multi-molecular peptides, 15% Vitamin C, and 5 essential ceramides engineered for maximum transdermal absorption.
                    </p>
                </div>

                <div class="p-6 bg-[#f6f3ec] rounded space-y-3 border border-[#ddd7cc]/40">
                    <div class="w-10 h-10 rounded bg-[#e5e2db] flex items-center justify-center text-[#171717]">
                        <span class="material-symbols-outlined text-[24px]">verified</span>
                    </div>
                    <h3 class="font-['Syne'] text-base uppercase font-bold text-[#171717]">Zero Filler Compromise</h3>
                    <p class="text-xs text-[#444748] leading-relaxed">
                        0% parabens, 0% sulfates, 0% mineral oils, and 0% synthetic fragrance. Hypoallergenic and dermatologist validated.
                    </p>
                </div>

                <div class="p-6 bg-[#f6f3ec] rounded space-y-3 border border-[#ddd7cc]/40">
                    <div class="w-10 h-10 rounded bg-[#e5e2db] flex items-center justify-center text-[#171717]">
                        <span class="material-symbols-outlined text-[24px]">eco</span>
                    </div>
                    <h3 class="font-['Syne'] text-base uppercase font-bold text-[#171717]">Amber Glass Protection</h3>
                    <p class="text-xs text-[#444748] leading-relaxed">
                        Every active elixir bottled in pharmaceutical-grade UV amber glass to prevent oxidation and ensure peak biological potency.
                    </p>
                </div>

                <div class="p-6 bg-[#f6f3ec] rounded space-y-3 border border-[#ddd7cc]/40">
                    <div class="w-10 h-10 rounded bg-[#e5e2db] flex items-center justify-center text-[#171717]">
                        <span class="material-symbols-outlined text-[24px]">published_with_changes</span>
                    </div>
                    <h3 class="font-['Syne'] text-base uppercase font-bold text-[#171717]">7-Day Doorstep Guarantee</h3>
                    <p class="text-xs text-[#444748] leading-relaxed">
                        Instant reverse courier pickup across 18,000+ Indian PIN codes. Complete confidence in every formulation.
                    </p>
                </div>
            </div>

        </div>
    </section>

    <!-- SECTION 6: THE NEXAGLAM GUILD VIP NEWSLETTER (Stitch Reference) -->
    <section class="w-full bg-white py-16 lg:py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#f1eee7] p-8 lg:p-14 rounded relative overflow-hidden shadow-sm border border-[#ddd7cc]">
                <div class="max-w-2xl relative z-10 space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-[#e5e2db] rounded">
                        <span class="w-2 h-2 rounded-full bg-[#5d6144]"></span>
                        <span class="text-[10px] font-bold uppercase tracking-widest text-[#1c1c18]">DISCREET ACCESS</span>
                    </div>
                    <h2 class="font-['Syne'] text-2xl sm:text-4xl font-extrabold uppercase tracking-tight text-[#171717]">
                        THE NEXAGLAM GUILD // PRIVATE DROP INVITATIONS
                    </h2>
                    <p class="text-xs sm:text-sm text-[#444748] leading-relaxed">
                        Unlock 10% off your inaugural order, bespoke regimen consultations, and priority access to limited seasonal botanical releases in Delhi and Mumbai.
                    </p>
                    
                    <form class="pt-2 flex flex-col sm:flex-row gap-2 max-w-lg" onsubmit="event.preventDefault(); alert('Welcome to The NexaGlam Guild.');">
                        <input type="email" required placeholder="ENTER YOUR EMAIL ADDRESS" 
                               class="flex-1 bg-white px-4 py-3 text-xs font-bold text-[#1c1c18] placeholder:text-[#747878] uppercase tracking-wider focus:outline-none rounded border border-[#ddd7cc]">
                        <button type="submit" 
                                class="px-6 py-3 bg-[#171717] text-white text-xs font-bold uppercase tracking-widest hover:bg-black transition-colors flex items-center justify-center gap-2 rounded">
                            <span>APPLY</span>
                            <span class="material-symbols-outlined text-[18px]">arrow_forward</span>
                        </button>
                    </form>

                    <!-- Trust Badging -->
                    <div class="pt-4 flex flex-wrap items-center gap-6">
                        <div class="flex items-center gap-1.5 text-[#444748] text-[11px] font-bold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[#5d6144] text-[16px]">verified_user</span>
                            <span>RAZORPAY ENCRYPTED</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[#444748] text-[11px] font-bold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[#5d6144] text-[16px]">bolt</span>
                            <span>INSTANT UPI / GPAY</span>
                        </div>
                        <div class="flex items-center gap-1.5 text-[#444748] text-[11px] font-bold uppercase tracking-wider">
                            <span class="material-symbols-outlined text-[#5d6144] text-[16px]">local_shipping</span>
                            <span>BLUEDART EXPRESS AIR</span>
                        </div>
                    </div>
                </div>

                <!-- Ambient Monogram Outline -->
                <div class="absolute right-0 bottom-0 pointer-events-none select-none opacity-5 font-['Syne'] text-[240px] text-[#171717] leading-none uppercase -mb-8 -mr-8 font-black">
                    NG
                </div>
            </div>
        </div>
    </section>

</div>
@endsection
