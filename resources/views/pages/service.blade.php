@extends('layouts.app')
@section('title', 'How It Works')

@section('content')

{{-- Header --}}
<div class="max-w-3xl mx-auto px-4 text-center pt-16 pb-10">
    <h1 class="text-5xl md:text-6xl font-black mb-4">How It Works</h1>
    <p class="text-gray-500 text-lg leading-relaxed">From discovering the latest styles to receiving your order,<br class="hidden md:block"> LOCO makes every step simple and seamless.</p>
</div>

{{-- 4-step grid --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-0 border border-gray-100 rounded-3xl overflow-hidden">

        {{-- Step 01 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 border-b border-r-0 lg:border-r border-gray-100">
            <div class="p-10 flex flex-col justify-between">
                <div>
                    <span class="text-6xl font-black text-gray-100 leading-none block mb-2">01</span>
                    <h2 class="text-2xl font-black mb-3">Discover</h2>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">Explore new arrivals, collections, and inspiration curated just for you.</p>
                </div>
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 text-sm font-semibold hover:gap-3 transition-all">
                    Start Exploring
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="bg-gray-50 overflow-hidden hidden md:block">
                <img src="https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&h=500&fit=crop"
                     alt="Discover" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Step 02 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 border-b border-gray-100">
            <div class="p-10 flex flex-col justify-between">
                <div>
                    <span class="text-6xl font-black text-gray-100 leading-none block mb-2">02</span>
                    <h2 class="text-2xl font-black mb-3">Choose</h2>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">Select your favorite styles, pick the right size and color, and add to bag.</p>
                </div>
                <a href="{{ route('shop') }}" class="inline-flex items-center gap-2 text-sm font-semibold hover:gap-3 transition-all">
                    Shop Your Favorites
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="bg-orange-50 p-6 hidden md:flex flex-col gap-3 justify-center">
                @foreach(array_slice($products, 0, 3) as $p)
                <div class="bg-white rounded-xl p-3 flex items-center gap-3 shadow-sm">
                    <div class="w-10 h-12 rounded-lg overflow-hidden shrink-0 bg-gradient-to-br {{ $p['gradient'] }}">
                        <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" class="w-full h-full object-cover">
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-semibold truncate">{{ $p['name'] }}</p>
                        <p class="text-xs text-gray-400">${{ number_format($p['price'], 2) }}</p>
                    </div>
                    <svg class="w-4 h-4 text-gray-300 ml-auto shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Step 03 --}}
        <div class="grid grid-cols-1 md:grid-cols-2 border-r-0 lg:border-r border-gray-100">
            <div class="bg-gray-50 p-6 hidden md:flex flex-col gap-4 justify-center">
                <div class="bg-white rounded-2xl p-4 shadow-sm space-y-3">
                    <p class="text-xs font-bold text-gray-400 uppercase tracking-wide">Order Summary</p>
                    @foreach(array_slice($products, 0, 2) as $p)
                    <div class="flex items-center gap-2">
                        <div class="w-8 h-9 rounded-lg overflow-hidden shrink-0 bg-gradient-to-br {{ $p['gradient'] }}">
                            <img src="{{ $p['image'] }}" alt="" class="w-full h-full object-cover">
                        </div>
                        <span class="text-xs flex-1 truncate">{{ $p['name'] }}</span>
                        <span class="text-xs font-semibold">${{ number_format($p['price'], 2) }}</span>
                    </div>
                    @endforeach
                    <div class="border-t pt-2 flex justify-between">
                        <span class="text-xs font-black">Total</span>
                        <span class="text-xs font-black">${{ number_format(array_sum(array_column(array_slice($products, 0, 2), 'price')), 2) }}</span>
                    </div>
                    <button class="w-full bg-[#111111] text-white rounded-xl py-2.5 text-xs font-semibold">Place Order</button>
                </div>
            </div>
            <div class="p-10 flex flex-col justify-between">
                <div>
                    <span class="text-6xl font-black text-gray-100 leading-none block mb-2">03</span>
                    <h2 class="text-2xl font-black mb-3">Checkout</h2>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">Review your order, enter your details, and choose a payment method that works for you. Safe. Secure. Seamless.</p>
                </div>
                <a href="{{ route('cart') }}" class="inline-flex items-center gap-2 text-sm font-semibold hover:gap-3 transition-all">
                    Secure Checkout
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        {{-- Step 04 --}}
        <div class="grid grid-cols-1 md:grid-cols-2">
            <div class="p-10 flex flex-col justify-between">
                <div>
                    <span class="text-6xl font-black text-gray-100 leading-none block mb-2">04</span>
                    <h2 class="text-2xl font-black mb-3">Receive & Enjoy</h2>
                    <p class="text-gray-500 text-sm leading-relaxed mb-6">We pack with care and deliver straight to your door. Enjoy your LOCO looks!</p>
                </div>
                <a href="{{ route('track-order') }}" class="inline-flex items-center gap-2 text-sm font-semibold hover:gap-3 transition-all">
                    Track Your Order
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="bg-amber-50 overflow-hidden hidden md:block">
                <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=600&h=500&fit=crop"
                     alt="Delivery box" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</div>

{{-- Why Shop with LOCO --}}
<div class="bg-gray-50 border-y border-gray-100 py-12 mb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-center text-lg font-black mb-10">Why Shop with LOCO?</h2>
        <div class="grid grid-cols-2 md:grid-cols-5 gap-6">
            @foreach([
                ['icon'=>'M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z','title'=>'Fast & Reliable Delivery','desc'=>'Quick shipping to get your order on time.'],
                ['icon'=>'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15','title'=>'Easy Returns','desc'=>'Hassle-free returns within 30 days.'],
                ['icon'=>'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z','title'=>'Secure Payments','desc'=>'Your information is safe with us.'],
                ['icon'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z','title'=>'Member Benefits','desc'=>'Earn points, get early access & exclusive offers.'],
                ['icon'=>'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z','title'=>'Customer Support','desc'=>"We're here to help, whenever you need."],
            ] as $why)
            <div class="text-center">
                <div class="w-12 h-12 bg-white border border-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                    <svg class="w-6 h-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $why['icon'] }}"/></svg>
                </div>
                <p class="text-sm font-bold mb-1">{{ $why['title'] }}</p>
                <p class="text-xs text-gray-500 leading-relaxed">{{ $why['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Featured products --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-black">Featured Items</h2>
        <a href="{{ route('shop') }}" class="btn-primary-rect text-sm py-2 px-4">See All</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        @foreach($products as $product)
            @include('partials.product-card')
        @endforeach
    </div>
</div>

@endsection
