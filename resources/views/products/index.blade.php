@extends('layouts.app')

@section('title', 'The Compilation — NexaGlam Clinical & Botanical Luxury Skincare')

@section('content')
<div class="flex flex-col w-full">

    <!-- Top Banner & Breadcrumb Header (Stitch Reference) -->
    <section class="w-full bg-[#f6f3ec] px-4 sm:px-6 lg:px-8 py-8 border-b border-[#ddd7cc]">
        <div class="max-w-7xl mx-auto flex flex-col gap-4">
            
            <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-[10px] sm:text-[11px] font-bold uppercase tracking-widest text-[#747878]">
                <a href="{{ route('home') }}" class="hover:text-[#171717] transition-colors">Home</a>
                <span>/</span>
                <a href="{{ route('shop') }}" class="hover:text-[#171717] transition-colors">Catalogue</a>
                <span>/</span>
                <span class="text-[#171717]">
                    {{ request('category') ? ucwords(str_replace('-', ' ', request('category'))) : "Luxury Skincare & Beauty" }}
                </span>
            </nav>

            <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 pt-1">
                <div class="space-y-2 max-w-2xl">
                    <div class="flex items-center gap-3">
                        <h1 class="font-['Syne'] text-3xl sm:text-5xl font-extrabold uppercase tracking-[-0.03em] text-[#171717] leading-none">
                            {{ request('category') ? ucwords(str_replace('-', ' ', request('category'))) : 'THE COMPILATION' }}
                        </h1>
                        <span class="px-2.5 py-1 bg-[#e5e2db] text-[#171717] text-[10px] font-bold tracking-widest uppercase rounded">
                            {{ $products->total() }} FORMULATIONS
                        </span>
                    </div>
                    <p class="text-sm sm:text-base text-[#444748] leading-relaxed">
                        Curated luxury skincare and clean beauty formulated for the subcontinent. Pure clinical bio-actives, cold-pressed Himalayan botanicals, and dermatological luxury.
                    </p>
                </div>

                <div class="hidden lg:flex items-center gap-6 text-right">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold uppercase text-[#747878] tracking-wider">LABORATORY</span>
                        <span class="font-['Syne'] text-sm font-bold text-[#171717]">NEW DELHI &amp; MUMBAI</span>
                    </div>
                    <div class="h-8 w-px bg-[#ddd7cc]"></div>
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold uppercase text-[#747878] tracking-wider">COMPILATION</span>
                        <span class="font-['Syne'] text-sm font-bold text-[#5d6144]">EDITION SS/26</span>
                    </div>
                </div>
            </div>

            <!-- Horizontal Category Chips (Stitch Reference) -->
            <div class="pt-4 flex items-center gap-2 overflow-x-auto pb-1 no-scrollbar">
                <a href="{{ route('shop') }}" 
                   class="px-5 py-2.5 text-[11px] font-bold uppercase tracking-wider rounded transition-all whitespace-nowrap {{ !request('category') ? 'bg-[#171717] text-white shadow-sm' : 'bg-[#ebe8e1] hover:bg-[#e5e2db] text-[#1c1c18]' }}">
                    ALL ({{ \App\Models\Product::count() }})
                </a>
                @foreach($categories as $category)
                    <a href="{{ route('category.show', $category->slug) }}" 
                       class="px-5 py-2.5 text-[11px] font-bold uppercase tracking-wider rounded transition-all whitespace-nowrap {{ request('category') == $category->slug ? 'bg-[#171717] text-white shadow-sm' : 'bg-[#ebe8e1] hover:bg-[#e5e2db] text-[#1c1c18]' }}">
                        {{ $category->name }} ({{ $category->products_count }})
                    </a>
                @endforeach
            </div>

        </div>
    </section>

    <!-- Main Content Grid with Filter Sidebar -->
    <div class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 py-10 lg:py-12">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            
            <!-- Sticky Filter Sidebar (3 cols) -->
            <aside class="lg:col-span-3 lg:sticky lg:top-28 space-y-6">
                <form id="sidebar-filter-form" action="{{ route('shop') }}" method="GET">
                    @if(request('q')) <input type="hidden" name="q" value="{{ request('q') }}"> @endif

                    <div class="bg-[#f6f3ec] p-5 rounded-xl space-y-5 border border-[#ddd7cc] shadow-xs">
                        <div class="flex items-center justify-between pb-2 border-b border-[#ddd7cc]">
                            <span class="text-xs uppercase tracking-wider text-[#171717] font-bold">FILTERS</span>
                            <a href="{{ route('shop') }}" class="text-[10px] uppercase tracking-wider text-[#747878] hover:text-[#171717] underline font-bold">RESET ALL</a>
                        </div>

                        <!-- Active Filter Pills -->
                        @if(request('category') || request('min_price') || request('max_price'))
                            <div class="flex flex-wrap gap-1.5 pt-1">
                                @if(request('category'))
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#e5e2db] rounded text-[#1c1c18] text-[10px] font-bold uppercase">
                                        CAT: {{ request('category') }}
                                        <a href="{{ route('shop', array_merge(request()->except('category'))) }}" class="text-[#747878] hover:text-red-700">&times;</a>
                                    </span>
                                @endif
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-[#e5e2db] rounded text-[#1c1c18] text-[10px] font-bold uppercase">
                                    IN STOCK
                                </span>
                            </div>
                        @endif

                        <!-- Categories Filter -->
                        <div class="space-y-2 pt-1">
                            <details class="group" open>
                                <summary class="flex justify-between items-center cursor-pointer list-none py-1 text-[#1c1c18] text-[11px] font-bold uppercase tracking-wider select-none">
                                    <span>CATEGORIES</span>
                                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                                </summary>
                                <div class="pt-2 space-y-2 text-xs text-[#444748]">
                                    @foreach($categories->take(6) as $cat)
                                        <label class="flex items-center gap-2 cursor-pointer hover:text-[#171717]">
                                            <input type="radio" name="category" value="{{ $cat->slug }}" 
                                                   {{ request('category') == $cat->slug ? 'checked' : '' }}
                                                   onchange="this.form.submit()"
                                                   class="rounded text-[#171717] focus:ring-[#171717]">
                                            <span>{{ $cat->name }} ({{ $cat->products_count }})</span>
                                        </label>
                                    @endforeach
                                </div>
                            </details>
                        </div>

                        <!-- Sizes Matrix -->
                        <div class="space-y-2 pt-2 border-t border-[#ddd7cc]">
                            <details class="group" open>
                                <summary class="flex justify-between items-center cursor-pointer list-none py-1 text-[#1c1c18] text-[11px] font-bold uppercase tracking-wider select-none">
                                    <span>VOLUME / SIZE</span>
                                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                                </summary>
                                <div class="grid grid-cols-3 gap-1.5 pt-2">
                                    @foreach(['15ml', '30ml', '50ml', '100ml', '200ml', 'Full Size'] as $sz)
                                        <button type="button" onclick="this.classList.toggle('bg-[#171717]'); this.classList.toggle('text-white');" 
                                                class="py-2 bg-[#f1eee7] hover:bg-[#e5e2db] text-[#1c1c18] text-[10px] font-bold uppercase rounded transition-colors">
                                            {{ $sz }}
                                        </button>
                                    @endforeach
                                </div>
                            </details>
                        </div>

                        <!-- Price Range Slider -->
                        <div class="space-y-2 pt-2 border-t border-[#ddd7cc]">
                            <details class="group" open>
                                <summary class="flex justify-between items-center cursor-pointer list-none py-1 text-[#1c1c18] text-[11px] font-bold uppercase tracking-wider select-none">
                                    <span>PRICE RANGE (₹)</span>
                                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                                </summary>
                                <div class="pt-2 space-y-3">
                                    <input type="range" name="max_price" id="price-slider" min="500" max="3500" step="100" 
                                           value="{{ request('max_price', 3500) }}" 
                                           oninput="document.getElementById('price-display').textContent = '₹ ' + Number(this.value).toLocaleString('en-IN')"
                                           onchange="this.form.submit()"
                                           class="w-full accent-[#171717] bg-[#e5e2db] h-1 rounded cursor-pointer">
                                    <div class="flex items-center justify-between gap-2 text-xs">
                                        <div class="flex-1 bg-[#e5e2db] px-2.5 py-1.5 rounded">
                                            <span class="block text-[8px] uppercase text-[#747878] font-bold">MIN</span>
                                            <span class="text-[11px] font-bold text-[#1c1c18]">₹ 500</span>
                                        </div>
                                        <span class="text-[#747878]">&mdash;</span>
                                        <div class="flex-1 bg-[#e5e2db] px-2.5 py-1.5 rounded text-right">
                                            <span class="block text-[8px] uppercase text-[#747878] font-bold">MAX</span>
                                            <span id="price-display" class="text-[11px] font-bold text-[#1c1c18]">₹ {{ number_format(request('max_price', 3500), 0) }}</span>
                                        </div>
                                    </div>
                                </div>
                            </details>
                        </div>

                        <!-- Formulation Finish Swatches -->
                        <div class="space-y-2 pt-2 border-t border-[#ddd7cc]">
                            <details class="group" open>
                                <summary class="flex justify-between items-center cursor-pointer list-none py-1 text-[#1c1c18] text-[11px] font-bold uppercase tracking-wider select-none">
                                    <span>FORMULATION PALETTE</span>
                                    <span class="material-symbols-outlined text-[18px] transition-transform duration-200 group-open:rotate-180">expand_more</span>
                                </summary>
                                <div class="flex flex-wrap gap-2.5 pt-2">
                                    <button type="button" class="w-6 h-6 rounded-full bg-[#8B5A2B] ring-2 ring-offset-2 ring-[#171717]" title="Amber UV Glass"></button>
                                    <button type="button" class="w-6 h-6 rounded-full bg-[#C29D59]" title="Golden Squalane"></button>
                                    <button type="button" class="w-6 h-6 rounded-full bg-[#E8D8C8] shadow-xs border border-[#ddd7cc]" title="Velvet Nude"></button>
                                    <button type="button" class="w-6 h-6 rounded-full bg-[#DDA7A5]" title="Rose Petal"></button>
                                    <button type="button" class="w-6 h-6 rounded-full bg-[#5D6144]" title="Botanical Active"></button>
                                </div>
                            </details>
                        </div>

                    </div>

                    <!-- Express Logistics Card (Stitch Reference) -->
                    <div class="bg-[#dfe3bf] p-4 rounded-xl space-y-1.5 text-[#616548] border border-[#ddd7cc] mt-4">
                        <div class="flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-widest text-[#1c1c18]">
                            <span class="material-symbols-outlined text-[16px]">local_shipping</span>
                            <span>EXPRESS LOGISTICS</span>
                        </div>
                        <p class="text-xs text-[#1c1c18] leading-relaxed">
                            Orders placed in Delhi NCR, Mumbai &amp; Bengaluru ship with guaranteed 24-hr priority dispatch.
                        </p>
                    </div>
                </form>
            </aside>

            <!-- Product Grid Section (9 cols) -->
            <section class="lg:col-span-9 space-y-6">
                
                <!-- Utility Bar -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-[#f6f3ec] px-5 py-3 rounded-xl border border-[#ddd7cc]">
                    <div>
                        <span class="text-xs text-[#747878]">
                            Showing <strong class="text-[#1c1c18] font-bold">{{ $products->firstItem() ?? 0 }}&ndash;{{ $products->lastItem() ?? 0 }}</strong> of {{ $products->total() }} curated styles
                        </span>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="relative">
                            <select onchange="window.location.href = this.value" 
                                    class="appearance-none bg-[#e5e2db] text-[#1c1c18] text-[10px] font-bold uppercase tracking-wider py-2 pl-3 pr-8 rounded cursor-pointer focus:outline-none border border-[#ddd7cc]">
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'featured']) }}" {{ request('sort') == 'featured' ? 'selected' : '' }}>SORT: CURATED / FEATURED</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'newest']) }}" {{ request('sort') == 'newest' ? 'selected' : '' }}>SORT: NEWEST DROPS</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>SORT: PRICE: LOW TO HIGH</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'price_desc']) }}" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>SORT: PRICE: HIGH TO LOW</option>
                                <option value="{{ request()->fullUrlWithQuery(['sort' => 'discount']) }}" {{ request('sort') == 'discount' ? 'selected' : '' }}>SORT: HIGHEST DISCOUNT</option>
                            </select>
                            <span class="material-symbols-outlined pointer-events-none absolute right-2 top-2 text-[16px] text-[#747878]">expand_more</span>
                        </div>
                    </div>
                </div>

                <!-- Products Grid (Stitch Reference) -->
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6" id="product-grid">
                        @foreach($products as $product)
                            <article class="group bg-white rounded-xl overflow-hidden flex flex-col justify-between transition-all duration-300 hover:shadow-xl border border-[#ddd7cc]">
                                
                                <div class="relative aspect-[3/4] w-full bg-[#ebe8e1] overflow-hidden">
                                    <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
                                        <img src="{{ $product->primary_image }}" alt="{{ $product->name }}" loading="lazy"
                                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                    </a>

                                    <div class="absolute top-2.5 left-2.5 flex flex-col gap-1">
                                        @if($product->is_featured)
                                            <span class="px-2 py-0.5 bg-[#171717] text-white text-[9px] font-bold uppercase tracking-widest rounded">
                                                BESTSELLER
                                            </span>
                                        @endif
                                        @if($product->discount_percentage > 0)
                                            <span class="px-2 py-0.5 bg-white text-[#171717] text-[9px] font-bold uppercase tracking-widest rounded shadow-xs">
                                                {{ $product->discount_percentage }}% OFF
                                            </span>
                                        @endif
                                    </div>

                                    <!-- Quick Add Trigger -->
                                    <button type="button" aria-label="Quick Add" 
                                            onclick="document.getElementById('cat-size-{{ $product->id }}').classList.toggle('hidden')"
                                            class="absolute bottom-2.5 right-2.5 w-9 h-9 rounded bg-white/90 backdrop-blur-md text-[#171717] flex items-center justify-center hover:bg-[#171717] hover:text-white transition-colors shadow-md">
                                        <span class="material-symbols-outlined text-[18px]">add</span>
                                    </button>

                                    <!-- Quick Size Select Overlay -->
                                    <div id="cat-size-{{ $product->id }}" class="hidden absolute inset-x-2 bottom-2 bg-[#fcf9f2]/95 backdrop-blur-md p-2 rounded shadow-lg flex items-center justify-around gap-1 z-20">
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

                                <div class="p-4 space-y-2 flex-1 flex flex-col justify-between">
                                    <div>
                                        <span class="text-[9px] text-[#747878] uppercase tracking-widest block font-bold">
                                            {{ $product->fabric_details ? Str::limit($product->fabric_details, 28) : '320 GSM HEAVY TERRY' }}
                                        </span>
                                        <h3 class="font-['Syne'] text-base font-bold text-[#171717] tracking-tight truncate mt-0.5">
                                            <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                        </h3>
                                        <p class="text-xs text-[#747878]">{{ $product->category->name }}</p>
                                    </div>

                                    <div class="pt-2 flex items-center justify-between border-t border-[#ddd7cc]/40">
                                        <div class="flex items-baseline gap-2">
                                            <span class="font-['Syne'] text-lg font-bold text-[#171717]">₹{{ number_format($product->selling_price, 0) }}</span>
                                            @if($product->marked_price > $product->selling_price)
                                                <span class="text-xs text-[#747878] line-through">₹{{ number_format($product->marked_price, 0) }}</span>
                                            @endif
                                        </div>
                                        <div class="flex items-center gap-1">
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#f1efe8] shadow-xs"></span>
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#2a2a2a]"></span>
                                            <span class="w-2.5 h-2.5 rounded-full bg-[#5d6144]"></span>
                                        </div>
                                    </div>
                                </div>

                            </article>
                        @endforeach
                    </div>

                    <!-- Pagination -->
                    <div class="pt-8 flex justify-center">
                        {{ $products->links() }}
                    </div>
                @else
                    <div class="bg-white rounded-2xl p-16 text-center border border-[#ddd7cc]">
                        <span class="material-symbols-outlined text-[48px] text-[#747878] mb-3">search_off</span>
                        <h2 class="font-['Syne'] text-2xl font-bold text-[#171717]">No Matching Formulations Found</h2>
                        <p class="text-xs text-[#747878] mt-1 mb-6">Try clearing your filters or exploring our curated skincare compilation.</p>
                        <a href="{{ route('shop') }}" class="px-6 py-3 bg-[#171717] text-white text-xs font-bold uppercase tracking-widest rounded">
                            Reset Filters
                        </a>
                    </div>
                @endif

            </section>

        </div>
    </div>

    <!-- Razorpay Checkout Assurance Bar (Stitch Reference) -->
    <section class="w-full bg-[#ebe8e1] py-4 border-t border-[#ddd7cc]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center justify-between gap-3 text-center md:text-left">
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[#5d6144] text-[22px]">verified_user</span>
                <span class="text-[11px] font-bold uppercase tracking-widest text-[#1c1c18]">
                    100% SECURE CHECKOUT VIA RAZORPAY &bull; SHA-256 HMAC VERIFICATION
                </span>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-2">
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">UPI</span>
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">GOOGLE PAY</span>
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">PHONEPE</span>
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">VISA / MASTERCARD</span>
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">RUPAY</span>
                <span class="px-2.5 py-1 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">NET BANKING</span>
            </div>
        </div>
    </section>

</div>
@endsection
