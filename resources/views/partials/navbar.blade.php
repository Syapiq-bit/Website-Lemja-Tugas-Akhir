{{-- NAVBAR - VERSI UPGRADE 2025 --}}
<nav class="bg-white shadow-xl fixed w-full top-0 left-0 z-50 border-b border-amber-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex items-center justify-between h-20">

            {{-- Logo --}}
            <div class="flex items-center space-x-3">
                <img src="{{ asset('logo/Simple Green Leaf Trio.png') }}" alt="Lemja Logo" class="w-16 h-12">
                <h1 class="text-3xl font-bold text-amber-800 tracking-tight">Lemja</h1>
            </div>

            {{-- Menu Desktop --}}
            <div class="hidden md:flex items-center justify-center flex-1">
                <div class="flex space-x-10 text-lg font-medium text-gray-700">
                    <a href="/" class="hover:text-amber-600 transition">Home</a>
                    <a href="/about" class="hover:text-amber-600 transition">About Us</a>
                    <a href="/product" class="hover:text-amber-600 transition font-semibold">Product</a>
                    <a href="/contact" class="hover:text-amber-600 transition">Contact</a>
                </div>
            </div>

            {{-- RIGHT SIDE: Search + Cart --}}
            <div class="flex items-center space-x-6">

                {{-- SEARCH BAR - Lebih Elegan --}}
                <form action="/product" method="GET" class="relative group">
                    <input 
                        type="text" 
                        name="search" 
                        value="{{ request('search') }}"
                        placeholder="Cari teh lemon, mint, madu..."
                        class="w-64 px-5 py-3 pl-12 pr-16 border border-amber-200 rounded-full 
                               focus:outline-none focus:ring-2 focus:ring-amber-400 focus:border-transparent
                               transition-all duration-300 bg-amber-50/60 placeholder-gray-400
                               text-gray-800 font-medium">
                    
                    {{-- Icon Search --}}
                    <div class="absolute left-4 top-3.5 text-amber-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>

                    {{-- Tombol Submit (hanya muncul saat hover/focus) --}}
                    <button type="submit" 
                            class="absolute right-2 top-2.5 bg-amber-500 hover:bg-amber-600 text-white 
                                   px-5 py-2 rounded-full text-sm font-semibold transition opacity-0 
                                   group-focus-within:opacity-100 group-hover:opacity-100">
                        Cari
                    </button>
                </form>

                {{-- CART ICON - Ikon Keranjang + Badge Premium --}}
                <a href="{{ route('cart.index') }}" 
                   class="relative group p-3 rounded-full hover:bg-amber-50 transition-all duration-300">
                    
                    {{-- Ikon Keranjang --}}
                    <svg class="w-8 h-8 text-amber-700 group-hover:text-amber-800 transition" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0v6a1 1 0 001 1h10a1 1 0 001-1v-6m-9 0h6"/>
                    </svg>

                    {{-- Badge Jumlah Item --}}
                    @php
                        $totalItems = collect(session('cart', []))->sum('quantity');
                    @endphp
                    @if($totalItems > 0)
                        <span class="absolute -top-1 -right-1 bg-gradient-to-r from-red-500 to-rose-600 
                                     text-white text-xs font-bold px-2.5 py-1 rounded-full 
                                     shadow-lg animate-pulse ring-4 ring-white">
                            {{ $totalItems }}
                        </span>
                    @endif

                    {{-- Tooltip (opsional) --}}
                    <span class="absolute -bottom-10 left-1/2 -translate-x-1/2 bg-gray-800 text-white 
                                 text-xs px-3 py-2 rounded-lg opacity-0 group-hover:opacity-100 
                                 transition whitespace-nowrap pointer-events-none">
                        Keranjang ({{ $totalItems ?? 0 }} item)
                    </span>
                </a>
            </div>

            {{-- Mobile Menu Button --}}
            <button id="menuBtn" class="md:hidden text-3xl text-amber-700 focus:outline-none">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- Mobile Menu Dropdown --}}
    <div id="mobileMenu" class="hidden md:hidden bg-white border-t border-amber-100">
        <div class="px-6 py-5 space-y-4 text-lg font-medium">
            <a href="/" class="block hover:text-amber-600">Home</a>
            <a href="/about" class="block hover:text-amber-600">About Us</a>
            <a href="/product" class="block text-amber-600 font-bold">Product</a>
            <a href="/contact" class="block hover:text-amber-600">Contact</a>
            <a href="{{ route('cart.index') }}" class="flex items-center gap-3 text-amber-700 font-semibold">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0v6a1 1 0 001 1h10a1 1 0 001-1v-6m-9 0h6"/>
                </svg>
                Keranjang ({{ $totalItems ?? 0 }})
            </a>
        </div>
    </div>
</nav>

{{-- Script Mobile Menu --}}
<script>
    document.getElementById('menuBtn').addEventListener('click', function() {
        document.getElementById('mobileMenu').classList.toggle('hidden');
    });
</script>