<nav class="fixed top-0 left-0 right-0 z-50 bg-white/5 backdrop-blur-xl border-b border-white/10 w-full transition-colors duration-300" x-data="{ open: false, search: false }">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 w-full">
        <div class="flex items-center justify-between h-14 md:h-20">

            {{-- Logo --}}
            <a href="{{ route('home') }}" class="block" style="height: clamp(24px, 5.5vw, 40px);">
                @include('partials.logo', ['height' => '100%', 'fontSize' => '60'])
            </a>

            {{-- Desktop Nav --}}
            <ul class="hidden md:flex items-center gap-8 lg:gap-10">
                <li><a href="{{ route('home') }}" class="text-sm font-medium tracking-wide text-white hover:opacity-60 transition-opacity {{ request()->routeIs('home') ? 'border-b-2 border-white pb-1' : '' }}">Home</a></li>
                <li><a href="{{ route('shop') }}" class="text-sm font-medium tracking-wide text-white hover:opacity-60 transition-opacity {{ request()->routeIs('shop') ? 'border-b-2 border-white pb-1' : '' }}">Shop</a></li>
                <li><a href="{{ route('about') }}" class="text-sm font-medium tracking-wide text-white hover:opacity-60 transition-opacity {{ request()->routeIs('about') ? 'border-b-2 border-white pb-1' : '' }}">About</a></li>
                <li><a href="{{ route('contact') }}" class="text-sm font-medium tracking-wide text-white hover:opacity-60 transition-opacity {{ request()->routeIs('contact') ? 'border-b-2 border-white pb-1' : '' }}">Contact</a></li>
            </ul>

            {{-- Right Icons + Hamburger --}}
            <div class="flex items-center gap-1 sm:gap-2">
                <button @click="search = !search" class="hidden md:flex p-1.5 hover:opacity-60 transition-opacity text-white" title="Search">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                </button>
                <a href="{{ route('wishlist') }}" class="relative p-1.5 hover:opacity-60 transition-opacity text-white">
                    <svg class="w-5 h-5 md:w-5 md:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    @if($wishlistCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 bg-white text-black text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $wishlistCount }}</span>
                    @endif
                </a>
                <a href="{{ route('cart') }}" class="relative p-1.5 hover:opacity-60 transition-opacity text-white">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    @if($cartCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 bg-white text-black text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>

                {{-- Hamburger --}}
                <button @click="open = !open" class="md:hidden p-1.5 -mr-1.5 text-white" aria-label="Menu">
                    <svg x-show="!open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Search Overlay --}}
    <div x-show="search" x-transition class="border-t border-gray-800 bg-black px-4 py-4">
        <div class="max-w-7xl mx-auto flex items-center gap-3">
            <svg class="w-5 h-5 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" placeholder="Search products..." class="flex-1 text-sm border-none outline-none bg-transparent placeholder-gray-400 text-white">
            <button @click="search = false" class="text-sm text-gray-400 hover:text-white font-medium">Close</button>
        </div>
    </div>

    {{-- Mobile Menu --}}
    <div x-show="open" x-transition class="md:hidden border-t border-gray-800 bg-black">
        <div class="px-4 py-4 space-y-1">
            <a href="{{ route('home') }}" class="block text-sm font-medium tracking-wide py-3 border-b border-gray-800 text-white">Home</a>
            <a href="{{ route('shop') }}" class="block text-sm font-medium tracking-wide py-3 border-b border-gray-800 text-white">Shop</a>
            <a href="{{ route('about') }}" class="block text-sm font-medium tracking-wide py-3 border-b border-gray-800 text-white">About</a>
            <a href="{{ route('contact') }}" class="block text-sm font-medium tracking-wide py-3 border-b border-gray-800 text-white">Contact</a>
            <div class="flex items-center gap-6 pt-3 pb-1">
                <a href="{{ route('wishlist') }}" class="relative flex items-center gap-2 text-sm text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                    Wishlist
                    @if($wishlistCount > 0)
                        <span class="bg-white text-black text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $wishlistCount }}</span>
                    @endif
                </a>
                <a href="{{ route('cart') }}" class="relative flex items-center gap-2 text-sm text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
                    Cart
                    @if($cartCount > 0)
                        <span class="bg-white text-black text-[10px] w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                    @endif
                </a>
            </div>
        </div>
    </div>
</nav>
