<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'NexaGlam — Clinical Potency & Botanical Radiance | Luxury Skincare')</title>
    <meta name="description" content="@yield('meta_description', 'NexaGlam: Cellular skincare formulated for the subcontinent. Pure clinical actives, wild-harvested Himalayan botanicals, and dermatological luxury.')"/>
    <meta name="csrf-token" content="{{ csrf_token() }}"/>

    <!-- Google Fonts: Syne (Display) & Plus Jakarta Sans (Interface) & Material Symbols -->
    <link rel="preconnect" href="https://fonts.googleapis.com"/>
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin=""/>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Syne:wght@600;700;800&display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet"/>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#fcf9f2] text-[#1c1c18] font-['Plus_Jakarta_Sans'] antialiased flex flex-col min-h-screen selection:bg-[#171717] selection:text-white">

    <!-- Top Announcement Bar (Stitch Reference) -->
    <div class="bg-[#ebe8e1] py-2 px-4 sm:px-8 text-center border-b border-[#ddd7cc]/40">
        <div class="max-w-7xl mx-auto flex items-center justify-center gap-2">
            <span class="w-1.5 h-1.5 rounded-full bg-[#5d6144] inline-block animate-pulse"></span>
            <p class="text-[10px] sm:text-[11px] font-bold uppercase text-[#1c1c18] tracking-[0.2em]">
                SS/26 CELLULAR COMPILATION NOW LIVE &bull; COMPLIMENTARY EXPRESS SHIPPING ACROSS INDIA ON ORDERS OVER ₹999
            </p>
        </div>
    </div>

    <!-- Navigation Header (Stitch Reference) -->
    <header class="sticky top-0 z-40 glass-nav transition-all duration-300">
        <div class="h-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            
            <!-- Left: Mobile Trigger & Brand Wordmark -->
            <div class="flex items-center gap-4 lg:gap-6 shrink-0 mr-2 xl:mr-6">
                <button type="button" id="mobile-menu-toggle" class="lg:hidden p-1 text-[#1c1c18] hover:text-[#5d6144] focus:outline-none" aria-label="Open Navigation">
                    <span class="material-symbols-outlined text-[24px]">menu</span>
                </button>

                <a href="{{ route('home') }}" class="group flex flex-col">
                    <span class="font-['Syne'] text-2xl sm:text-3xl font-extrabold tracking-[-0.04em] text-[#171717] leading-none uppercase">
                        NEXAGLAM
                    </span>
                    <span class="text-[9px] font-bold text-[#747878] tracking-[0.3em] uppercase mt-0.5">
                        Atelier &bull; Cellular Skincare
                    </span>
                </a>
            </div>

            <!-- Center: Desktop Nav Links -->
            <nav class="hidden lg:flex items-center gap-0.5 xl:gap-1.5 text-[11px] xl:text-[12px] font-bold uppercase tracking-[0.06em] xl:tracking-[0.1em]">
                <a href="{{ route('shop') }}" class="nav-hyperlink {{ request()->routeIs('shop') && !request('category') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    SHOP ALL
                </a>
                <a href="{{ route('category.show', 'serums') }}" class="nav-hyperlink {{ request()->is('categories/serums') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    SERUMS
                </a>
                <a href="{{ route('category.show', 'face') }}" class="nav-hyperlink {{ request()->is('categories/face') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    FACE
                </a>
                <a href="{{ route('category.show', 'hair') }}" class="nav-hyperlink {{ request()->is('categories/hair') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    HAIR
                </a>
                <a href="{{ route('category.show', 'body') }}" class="nav-hyperlink {{ request()->is('categories/body') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    BODY
                </a>
                <a href="{{ route('category.show', 'nails') }}" class="nav-hyperlink {{ request()->is('categories/nails') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    NAILS
                </a>
                <a href="{{ route('category.show', 'makeup') }}" class="nav-hyperlink {{ request()->is('categories/makeup') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    MAKEUP
                </a>
                <a href="{{ route('about') }}" class="nav-hyperlink {{ request()->routeIs('about') ? 'text-[#171717] bg-black/5 font-extrabold border-b-2 border-[#171717]' : 'text-[#444748] hover:text-[#171717] hover:bg-black/5' }}">
                    EDITORIAL
                </a>
            </nav>

            <!-- Right: Search, Account, Bag -->
            <div class="flex items-center gap-2.5 sm:gap-3 lg:gap-4 shrink-0 ml-2 xl:ml-6">
                <!-- Search Box -->
                <form action="{{ route('shop') }}" method="GET" class="hidden md:flex items-center relative">
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="SEARCH..." 
                           class="w-24 lg:w-28 xl:w-36 focus:w-44 transition-all duration-300 pl-7 pr-2.5 py-1 text-[11px] font-bold uppercase tracking-wider bg-[#f6f3ec] border border-[#ddd7cc] rounded focus:bg-white focus:outline-none focus:border-[#171717]">
                    <span class="material-symbols-outlined text-[15px] text-[#747878] absolute left-2 pointer-events-none">search</span>
                </form>

                <!-- Account Dropdown -->
                @auth
                    <div class="relative group">
                        <button class="p-1 text-[#444748] hover:text-[#171717] transition-colors flex items-center gap-1.5 focus:outline-none" aria-label="Customer Account">
                            <div class="w-8 h-8 rounded-full bg-[#171717] text-white flex items-center justify-center font-bold text-xs uppercase">
                                {{ substr(auth()->user()->name, 0, 1) }}
                            </div>
                        </button>
                        <!-- Dropdown Menu -->
                        <div class="absolute right-0 top-full mt-2 w-56 bg-[#fcf9f2] rounded-xl shadow-2xl border border-[#ddd7cc] py-2 hidden group-hover:block transition-all z-50">
                            <div class="px-4 py-2 border-b border-[#ddd7cc] text-xs">
                                <p class="font-bold text-[#1c1c18]">{{ auth()->user()->name }}</p>
                                <p class="text-[#747878] truncate text-[11px]">{{ auth()->user()->email }}</p>
                            </div>
                            @if(auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-bold text-[#5d6144] hover:bg-[#f6f3ec] transition-colors">
                                    <span class="material-symbols-outlined text-[16px]">admin_panel_settings</span>
                                    Admin Dashboard
                                </a>
                            @endif
                            <a href="{{ route('orders.index') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-[#1c1c18] hover:bg-[#f6f3ec] transition-colors">
                                <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                                My Orders
                            </a>
                            <a href="{{ route('account.profile') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-[#1c1c18] hover:bg-[#f6f3ec] transition-colors">
                                <span class="material-symbols-outlined text-[16px]">manage_accounts</span>
                                Profile & Password
                            </a>
                            <a href="{{ route('account.addresses') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-semibold text-[#1c1c18] hover:bg-[#f6f3ec] transition-colors">
                                <span class="material-symbols-outlined text-[16px]">home_pin</span>
                                Delivery Addresses
                            </a>
                            <div class="border-t border-[#ddd7cc] mt-1 pt-1">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-red-700 hover:bg-red-50 transition-colors flex items-center gap-2">
                                        <span class="material-symbols-outlined text-[16px]">logout</span>
                                        Log Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="p-1 text-[#444748] hover:text-[#171717] transition-colors flex items-center gap-1 text-[11px] font-bold uppercase tracking-wider" aria-label="Sign In">
                        <span class="material-symbols-outlined text-[20px]">person</span>
                        <span class="hidden sm:inline">SIGN IN</span>
                    </a>
                @endauth

                <!-- Shopping Bag Trigger -->
                <a href="{{ route('cart.index') }}" class="relative p-1 text-[#444748] hover:text-[#171717] transition-colors flex items-center" aria-label="Shopping Bag">
                    <span class="material-symbols-outlined text-[22px]">shopping_bag</span>
                    <span id="nav-cart-badge" class="absolute -top-1 -right-1 w-4 h-4 bg-[#171717] text-white text-[9px] font-bold flex items-center justify-center rounded-full">
                        0
                    </span>
                </a>
            </div>

        </div>
    </header>

    <!-- Slide-in Navigation Drawer -->
    <div id="nav-drawer" class="fixed inset-0 z-50 invisible transition-all duration-300" aria-hidden="true">
        <div id="nav-drawer-backdrop" class="fixed inset-0 bg-black/60 backdrop-blur-sm opacity-0 transition-opacity duration-300"></div>

        <div id="nav-drawer-content" class="fixed inset-y-0 left-0 max-w-sm w-full bg-[#fcf9f2] shadow-2xl flex flex-col justify-between -translate-x-full transition-transform duration-300 ease-out z-10 border-r border-[#ddd7cc] overflow-y-auto">
            <div>
                <!-- Drawer Header -->
                <div class="p-6 flex items-center justify-between border-b border-[#ddd7cc]">
                    <div>
                        <span class="font-['Syne'] text-2xl font-bold tracking-tight text-[#171717]">NEXAGLAM</span>
                        <p class="text-[9px] font-bold tracking-[0.25em] text-[#747878] uppercase mt-0.5">ATELIER &bull; CELLULAR SKINCARE</p>
                    </div>
                    <button type="button" id="nav-drawer-close" class="p-2 text-[#747878] hover:text-[#171717] transition-colors" aria-label="Close">
                        <span class="material-symbols-outlined text-[22px]">close</span>
                    </button>
                </div>

                <!-- Drawer Links -->
                <div class="p-6 space-y-6">
                    <div>
                        <p class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#747878] mb-3">FORMULATION ARCHIVE</p>
                        <ul class="space-y-3 text-sm font-semibold uppercase tracking-wider">
                            <li><a href="{{ route('home') }}" class="block text-[#171717] hover:text-[#5d6144]">Home</a></li>
                            <li><a href="{{ route('shop') }}" class="block text-[#171717] hover:text-[#5d6144]">Shop All (24 Formulations)</a></li>
                            <li><a href="{{ route('category.show', 'serums') }}" class="block text-[#171717] hover:text-[#5d6144]">High-Potency Serums</a></li>
                            <li><a href="{{ route('category.show', 'face') }}" class="block text-[#171717] hover:text-[#5d6144]">Cellular Face Care</a></li>
                            <li><a href="{{ route('category.show', 'hair') }}" class="block text-[#171717] hover:text-[#5d6144]">Scalp &amp; Hair Rituals</a></li>
                            <li><a href="{{ route('category.show', 'body') }}" class="block text-[#171717] hover:text-[#5d6144]">Botanical Body Care</a></li>
                            <li><a href="{{ route('category.show', 'nails') }}" class="block text-[#171717] hover:text-[#5d6144]">Restorative Nail Care</a></li>
                            <li><a href="{{ route('category.show', 'makeup') }}" class="block text-[#171717] hover:text-[#5d6144]">Clean Peptide Makeup</a></li>
                            <li><a href="{{ route('category.show', 'eye-care') }}" class="block text-[#171717] hover:text-[#5d6144]">Eye Contour Elixirs</a></li>
                            <li><a href="{{ route('category.show', 'sun-care') }}" class="block text-[#171717] hover:text-[#5d6144]">Broad-Spectrum Sun Care</a></li>
                        </ul>
                    </div>

                    <div class="border-t border-[#ddd7cc] pt-4">
                        <p class="text-[10px] uppercase tracking-[0.2em] font-bold text-[#747878] mb-3">CLIENT CONCIERGE</p>
                        <ul class="space-y-2.5 text-xs font-semibold uppercase tracking-wider text-[#444748]">
                            <li><a href="{{ route('cart.index') }}" class="flex items-center justify-between text-[#1c1c18] hover:text-[#5d6144]"><span>Shopping Bag</span><span class="drawer-cart-count text-[10px] bg-[#ebe8e1] px-2 py-0.5 rounded">0 items</span></a></li>
                            @auth
                                <li><a href="{{ route('orders.index') }}" class="block text-[#1c1c18] hover:text-[#5d6144]">Order History</a></li>
                                <li><a href="{{ route('account.profile') }}" class="block text-[#1c1c18] hover:text-[#5d6144]">Personal Profile</a></li>
                                <li><a href="{{ route('account.addresses') }}" class="block text-[#1c1c18] hover:text-[#5d6144]">Delivery Addresses</a></li>
                                @if(auth()->user()->isAdmin())
                                    <li class="pt-2"><a href="{{ route('admin.dashboard') }}" class="block font-bold text-[#5d6144]">Admin Panel &rarr;</a></li>
                                @endif
                            @else
                                <li><a href="{{ route('login') }}" class="block text-[#1c1c18] hover:text-[#5d6144]">Customer Sign In</a></li>
                                <li><a href="{{ route('register') }}" class="block text-[#1c1c18] hover:text-[#5d6144]">Create Account</a></li>
                            @endauth
                            <li><a href="{{ route('about') }}" class="block text-[#747878] hover:text-[#1c1c18]">The Brand Story</a></li>
                            <li><a href="{{ route('contact') }}" class="block text-[#747878] hover:text-[#1c1c18]">Support Desk</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Drawer Footer -->
            <div class="p-6 border-t border-[#ddd7cc] bg-[#f6f3ec]">
                @auth
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-3 bg-[#171717] text-white text-[11px] font-bold uppercase tracking-widest rounded hover:bg-black transition-colors">
                            Sign Out ({{ auth()->user()->name }})
                        </button>
                    </form>
                @else
                    <div class="grid grid-cols-2 gap-3">
                        <a href="{{ route('login') }}" class="text-center py-2.5 bg-[#171717] text-white text-[11px] font-bold uppercase tracking-wider rounded">Sign In</a>
                        <a href="{{ route('register') }}" class="text-center py-2.5 bg-white border border-[#ddd7cc] text-[#171717] text-[11px] font-bold uppercase tracking-wider rounded">Register</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>

    <!-- Flash Messages -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4">
        @if(session('success'))
            <div class="mb-4 p-4 rounded bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-emerald-600">check_circle</span>
                    <span>{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-emerald-700 font-bold">&times;</button>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 rounded bg-red-50 border border-red-200 text-red-900 text-xs font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-red-600">error</span>
                    <span>{{ session('error') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-red-700 font-bold">&times;</button>
            </div>
        @endif

        @if(session('info'))
            <div class="mb-4 p-4 rounded bg-[#ebe8e1] border border-[#ddd7cc] text-[#1c1c18] text-xs font-semibold flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-[18px] text-[#5d6144]">info</span>
                    <span>{{ session('info') }}</span>
                </div>
                <button onclick="this.parentElement.remove()" class="text-black font-bold">&times;</button>
            </div>
        @endif
    </div>

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Luxury Footer (Stitch Reference) -->
    <footer class="w-full bg-[#f6f3ec] mt-24 border-t border-[#ddd7cc]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-12 border-b border-[#ddd7cc]">
                
                <!-- Col 1: Brand & Atelier Pill -->
                <div class="lg:col-span-4 pr-0 lg:pr-8 flex flex-col justify-between space-y-6">
                    <div class="space-y-3">
                        <span class="font-['Syne'] text-2xl font-bold text-[#171717] tracking-tight uppercase block">NEXAGLAM</span>
                        <p class="text-xs text-[#444748] leading-relaxed max-w-sm">
                            Cellular skincare formulated for the subcontinent. Pure clinical bio-actives, cold-pressed Himalayan botanicals, and dermatological luxury crafted between New Delhi and Mumbai.
                        </p>
                    </div>
                    <div>
                        <div class="inline-flex items-center gap-2 py-1.5 px-3 bg-[#ebe8e1] rounded-full">
                            <span class="w-2 h-2 rounded-full bg-[#5d6144] animate-pulse"></span>
                            <span class="text-[10px] font-bold uppercase text-[#1c1c18] tracking-[0.2em]">DERMATOLOGICALLY FORMULATED IN BHARAT</span>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Collections -->
                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-[11px] uppercase font-bold tracking-[0.16em] text-[#171717]">COLLECTIONS</h3>
                    <ul class="space-y-2 text-xs text-[#444748]">
                        <li><a href="{{ route('category.show', 'serums') }}" class="hover:text-[#171717] transition-colors">High-Potency Serums &amp; Drops</a></li>
                        <li><a href="{{ route('category.show', 'face') }}" class="hover:text-[#171717] transition-colors">Cellular Barrier Face Creams</a></li>
                        <li><a href="{{ route('category.show', 'hair') }}" class="hover:text-[#171717] transition-colors">Scalp Revival &amp; Hair Elixirs</a></li>
                        <li><a href="{{ route('category.show', 'body') }}" class="hover:text-[#171717] transition-colors">Squalane &amp; Ceramide Body Care</a></li>
                        <li><a href="{{ route('category.show', 'nails') }}" class="hover:text-[#171717] transition-colors">Restorative Nail Treatments</a></li>
                        <li><a href="{{ route('category.show', 'makeup') }}" class="hover:text-[#171717] transition-colors">Clean Peptide Makeup Tints</a></li>
                    </ul>
                </div>

                <!-- Col 3: Client Service -->
                <div class="lg:col-span-2 space-y-3">
                    <h3 class="text-[11px] uppercase font-bold tracking-[0.16em] text-[#171717]">CLIENT CONCIERGE</h3>
                    <ul class="space-y-2 text-xs text-[#444748]">
                        <li><a href="{{ route('orders.index') }}" class="hover:text-[#171717] transition-colors">Order Tracking</a></li>
                        <li><a href="{{ route('account.addresses') }}" class="hover:text-[#171717] transition-colors">Shipping Hub</a></li>
                        <li><a href="{{ route('contact') }}" class="hover:text-[#171717] transition-colors">Skincare Concierge</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-[#171717] transition-colors">Clinical Standards</a></li>
                        <li><span class="text-[11px] text-[#747878]">7-Day Easy Guarantee</span></li>
                    </ul>
                </div>

                <!-- Col 4: Razorpay Trust Bar -->
                <div class="lg:col-span-3 space-y-3">
                    <h3 class="text-[11px] uppercase font-bold tracking-[0.16em] text-[#171717]">PAYMENT INTEGRITY</h3>
                    <p class="text-xs text-[#444748] leading-relaxed">
                        Processed via official Razorpay test gateway with SHA-256 HMAC verification. UPI, GPay, Credit/Debit Cards, Netbanking supported.
                    </p>
                    <div class="pt-2 flex flex-wrap gap-1.5">
                        <span class="px-2 py-0.5 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">UPI</span>
                        <span class="px-2 py-0.5 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">GPAY</span>
                        <span class="px-2 py-0.5 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">VISA</span>
                        <span class="px-2 py-0.5 bg-white text-[10px] font-bold text-[#1c1c18] rounded border border-[#ddd7cc]">RUPAY</span>
                    </div>
                </div>

            </div>

            <!-- Footer Bottom -->
            <div class="pt-8 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#747878]">
                <p>&copy; {{ date('Y') }} NexaGlam Skincare Atelier India. All Rights Reserved. Currency: Indian Rupees (INR, ₹).</p>
                <div class="flex items-center gap-6">
                    <span class="hover:text-[#171717] cursor-pointer">Privacy Protocol</span>
                    <span class="hover:text-[#171717] cursor-pointer">Terms of Service</span>
                    <span class="hover:text-[#171717] cursor-pointer">GST &amp; Logistics</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- Global Scripts -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const drawer = document.getElementById('nav-drawer');
            const drawerBackdrop = document.getElementById('nav-drawer-backdrop');
            const drawerContent = document.getElementById('nav-drawer-content');
            const openBtn = document.getElementById('mobile-menu-toggle');
            const closeBtn = document.getElementById('nav-drawer-close');

            function openDrawer() {
                drawer.classList.remove('invisible');
                drawerBackdrop.classList.remove('opacity-0');
                drawerBackdrop.classList.add('opacity-100');
                drawerContent.classList.remove('-translate-x-full');
                document.body.style.overflow = 'hidden';
            }

            function closeDrawer() {
                drawerBackdrop.classList.remove('opacity-100');
                drawerBackdrop.classList.add('opacity-0');
                drawerContent.classList.add('-translate-x-full');
                setTimeout(() => {
                    drawer.classList.add('invisible');
                    document.body.style.overflow = '';
                }, 300);
            }

            if (openBtn) openBtn.addEventListener('click', openDrawer);
            if (closeBtn) closeBtn.addEventListener('click', closeDrawer);
            if (drawerBackdrop) drawerBackdrop.addEventListener('click', closeDrawer);

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !drawer.classList.contains('invisible')) {
                    closeDrawer();
                }
            });

            // Live cart badge sync
            function syncCartBadge() {
                fetch('{{ route("cart.badge") }}')
                    .then(r => r.json())
                    .then(data => {
                        const badge = document.getElementById('nav-cart-badge');
                        if (badge) badge.innerText = data.count;
                        document.querySelectorAll('.drawer-cart-count').forEach(el => {
                            el.innerText = data.count + ' items';
                        });
                    })
                    .catch(e => console.error('Cart sync error', e));
            }

            syncCartBadge();
            window.syncCartBadge = syncCartBadge;
        });
    </script>

    @stack('scripts')
</body>
</html>
