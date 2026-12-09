@extends('layouts.app')

@section('title', 'Clinical Atelier & Botanical Craftsmanship — NexaGlam')
@section('meta_description', 'Discover NexaGlam: The contemporary cellular skincare atelier merging clean clinical potency, wild-harvested Himalayan botanicals, and dermatological luxury.')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">

    <!-- Hero Manifesto -->
    <div class="max-w-3xl mx-auto text-center space-y-4 mb-16">
        <span class="text-[10px] font-extrabold uppercase tracking-[0.3em] text-[#5d6144]">THE NEXAGLAM MANIFESTO</span>
        <h1 class="font-['Syne'] text-4xl sm:text-5xl lg:text-6xl font-extrabold uppercase text-[#171717] tracking-tight leading-tight">
            CELLULAR BIO-SCIENCE FOR THE SUBCONTINENT
        </h1>
        <p class="text-xs sm:text-sm text-[#444748] leading-relaxed max-w-2xl mx-auto pt-2">
            Founded between the cutting-edge laboratories of New Delhi and the tropical coastal humidity of Mumbai, NexaGlam is an independent luxury atelier challenging cosmetic fillers with concentrated clinical bio-actives and wild-harvested botanicals.
        </p>
    </div>

    <!-- Editorial 2-Col Visual Section -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-24">
        <div class="relative aspect-[4/5] rounded-3xl overflow-hidden bg-[#f6f3ec] border border-[#ddd7cc] shadow-xl">
            <img src="https://images.unsplash.com/photo-1620916566398-39f1143ab7be?w=1200&auto=format&fit=crop&q=80" 
                 alt="NexaGlam Formulation Laboratory" 
                 class="w-full h-full object-cover">
            <div class="absolute bottom-6 left-6 right-6 p-4 rounded-xl bg-black/75 backdrop-blur-md text-white text-xs">
                <p class="font-mono text-[10px] tracking-widest text-[#ebe8e1]">DELHI CELLULAR LAB 01</p>
                <p class="font-bold uppercase tracking-wider mt-1">Multi-Peptide Complexes, 15% Vitamin C & Pure Plant Squalane</p>
            </div>
        </div>

        <div class="space-y-6">
            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#747878]">PILLAR I &bull; BIO-ACTIVE INTEGRITY</span>
            <h2 class="font-['Syne'] text-3xl font-extrabold uppercase text-[#171717] tracking-tight">
                POTENCY OVER EMPTY CLAIMS
            </h2>
            <p class="text-xs text-[#444748] leading-relaxed">
                Most commercial beauty products in the subcontinent are diluted with 85% water, synthetic thickeners, and perfumed masking agents that congest tropical pores. NexaGlam formulates with maximum clinical payloads: multi-peptides, pure ethyl ascorbic acid, 5-ceramide bio-barriers, and steam-distilled Kashmiri Damask rose hydrosols.
            </p>
            <p class="text-xs text-[#444748] leading-relaxed">
                Every dropper and jar is packaged in medical-grade UV amber glass, shielding sensitive actives from photolytic degradation and ensuring fresh, biocompatible potency right to your final drop.
            </p>
            <div class="pt-4 flex items-center gap-6 text-xs font-bold uppercase tracking-wider text-[#171717]">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#5d6144]"></span>
                    0% Parabens &amp; Sulfates
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-[#5d6144]"></span>
                    100% Dermatologically Tested
                </div>
            </div>
        </div>
    </div>

    <!-- Craftsmanship Pillars Grid -->
    <div class="border-t border-[#ddd7cc] pt-16">
        <div class="text-center max-w-xl mx-auto mb-12">
            <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-[#747878]">OPERATING PRINCIPLES</span>
            <h3 class="font-['Syne'] text-2xl sm:text-3xl font-extrabold uppercase text-[#171717]">HOW WE ENGINEER EVERY REGIMEN</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="p-8 rounded-2xl bg-white border border-[#ddd7cc] shadow-sm space-y-4">
                <span class="font-['Syne'] text-3xl font-extrabold text-[#5d6144]">01</span>
                <h4 class="font-['Syne'] text-lg font-bold uppercase text-[#171717]">Subcontinental Biocompatibility</h4>
                <p class="text-xs text-[#444748] leading-relaxed">
                    Formulations are engineered for Indian dermal physiology: lightweight transdermal absorption that survives monsoon humidity, intense UV radiation, and urban particulate pollution.
                </p>
            </div>

            <div class="p-8 rounded-2xl bg-white border border-[#ddd7cc] shadow-sm space-y-4">
                <span class="font-['Syne'] text-3xl font-extrabold text-[#5d6144]">02</span>
                <h4 class="font-['Syne'] text-lg font-bold uppercase text-[#171717]">Micro-Batch Laboratory Runs</h4>
                <p class="text-xs text-[#444748] leading-relaxed">
                    To maintain strict sterility and enzymatic activity, every NexaGlam drop is compounded in small sterile runs of 200–500 units. You receive freshly stabilized formulations at peak clinical efficacy.
                </p>
            </div>

            <div class="p-8 rounded-2xl bg-white border border-[#ddd7cc] shadow-sm space-y-4">
                <span class="font-['Syne'] text-3xl font-extrabold text-[#5d6144]">03</span>
                <h4 class="font-['Syne'] text-lg font-bold uppercase text-[#171717]">Transparent Purity &amp; Service</h4>
                <p class="text-xs text-[#444748] leading-relaxed">
                    Full ingredient disclosure with exact percentage concentrations. Backed by encrypted Razorpay transactions, temperature-monitored courier dispatch, and our 7-day client promise.
                </p>
            </div>
        </div>
    </div>

    <!-- Atelier Banner CTA -->
    <div class="mt-20 p-10 sm:p-14 rounded-3xl bg-[#171717] text-white flex flex-col sm:flex-row items-center justify-between gap-8">
        <div class="space-y-2 text-center sm:text-left">
            <span class="text-[10px] font-bold tracking-[0.25em] text-[#ebe8e1] uppercase">EXPLORE THE COMPILATION</span>
            <h3 class="font-['Syne'] text-2xl sm:text-3xl font-extrabold uppercase">READY TO ELEVATE YOUR SKIN REGIMEN?</h3>
        </div>
        <a href="{{ route('shop') }}" class="px-8 py-4 bg-[#fcf9f2] text-[#171717] hover:bg-white text-xs font-bold uppercase tracking-[0.2em] rounded-xl transition-all shadow-xl">
            EXPLORE COMPILATION
        </a>
    </div>

</div>
@endsection
