@extends('layouts.app')
@section('title', 'Your Cart')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 md:py-8">
    <div class="flex items-center justify-between mb-4 md:mb-8">
        <h1 class="section-title font-bold">Your Cart</h1>
        <a href="{{ route('shop') }}" class="text-xs md:text-sm text-gray-500 hover:text-black transition-colors flex items-center gap-1 dark:text-gray-400 dark:hover:text-white">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Continue Shopping
        </a>
    </div>

    @if(count($cartItems) === 0)
        <div class="text-center py-24">
            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <p class="text-xl font-bold mb-2">Your cart is empty</p>
            <p class="text-gray-400 text-sm mb-6 dark:text-gray-400">Looks like you haven't added anything yet.</p>
            <a href="{{ route('shop') }}" class="btn-primary">Shop Now</a>
        </div>
    @else
        <div class="flex flex-col lg:flex-row gap-6 md:gap-8">

            {{-- ── Cart Items ────────────────────────────────────────── --}}
            <div class="flex-1">
                <div class="hidden md:grid grid-cols-[2fr_1fr_1fr_1fr_auto] gap-4 text-xs text-gray-400 uppercase tracking-wide pb-2 md:pb-3 border-b border-gray-100 dark:text-gray-400 dark:border-gray-800">
                    <div>Product</div>
                    <div class="text-center">Price</div>
                    <div class="text-center">Quantity</div>
                    <div class="text-right">Total</div>
                    <div></div>
                </div>

                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach($cartItems as $item)
                        <div class="py-4 md:py-5 grid grid-cols-1 md:grid-cols-[2fr_1fr_1fr_1fr_auto] gap-3 md:gap-4 items-center">

                            {{-- Product info --}}
                            <div class="flex gap-4 items-center">
                                <a href="{{ route('product', $item['id']) }}"
                                   class="w-20 h-24 rounded overflow-hidden bg-gradient-to-br {{ $item['gradient'] }} shrink-0">
                                    <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover hover:scale-105 transition-transform">
                                </a>
                                <div>
                                    <a href="{{ route('product', $item['id']) }}" class="font-semibold text-sm hover:underline">{{ $item['name'] }}</a>
                                    <p class="text-xs text-gray-400 mt-0.5 dark:text-gray-400">Size: {{ $item['selected_size'] }}</p>
                                    <p class="text-xs text-gray-400 dark:text-gray-400">Color: {{ $item['selected_color'] }}</p>
                                </div>
                            </div>

                            {{-- Price --}}
                            <p class="text-sm font-medium md:text-center">{{ number_format($item['price'], 0, ',', '.') }} RWF</p>

                            {{-- Qty stepper --}}
                            <div class="flex items-center md:justify-center">
                                <div class="flex items-center border border-gray-200 rounded text-sm dark:border-gray-800">
                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['cart_key'] }}">
                                        <input type="hidden" name="qty" value="{{ $item['qty'] - 1 }}">
                                        <button type="submit" class="px-3 py-2 hover:bg-gray-50 transition-colors rounded-l dark:hover:bg-[#1a1a1a]">−</button>
                                    </form>
                                    <span class="px-3 py-2 font-semibold min-w-[2.5rem] text-center">{{ $item['qty'] }}</span>
                                    <form action="{{ route('cart.update') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="key" value="{{ $item['cart_key'] }}">
                                        <input type="hidden" name="qty" value="{{ $item['qty'] + 1 }}">
                                        <button type="submit" class="px-3 py-2 hover:bg-gray-50 transition-colors rounded-r dark:hover:bg-[#1a1a1a]">+</button>
                                    </form>
                                </div>
                            </div>

                            {{-- Line total --}}
                            <p class="text-sm font-bold md:text-right">{{ number_format($item['line_total'], 0, ',', '.') }} RWF</p>

                            {{-- Remove --}}
                            <form action="{{ route('cart.remove') }}" method="POST">
                                @csrf
                                <input type="hidden" name="key" value="{{ $item['cart_key'] }}">
                                <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors p-1 dark:text-gray-600">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- ── Order Summary ──────────────────────────────────────── --}}
            <div class="w-full lg:w-96 shrink-0">
                <div class="border border-gray-100 p-4 md:p-6 sticky top-24 dark:border-gray-800">

                    <h2 class="font-bold text-base mb-5">Order Summary</h2>

                    <div class="space-y-3 mb-5">
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Subtotal ({{ array_sum(array_column($cartItems, 'qty')) }} items)</span>
                            <span class="font-semibold">{{ number_format($subtotal, 0, ',', '.') }} RWF</span>
                        </div>
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Shipping</span>
                            <span class="font-semibold text-green-600 dark:text-green-400">Free (Kigali)</span>
                        </div>
                        <div class="border-t border-gray-100 pt-3 flex justify-between dark:border-gray-800">
                            <span class="font-bold text-base">Total</span>
                            <span class="font-bold text-base">{{ number_format($subtotal, 0, ',', '.') }} RWF</span>
                        </div>
                    </div>

                    {{-- Checkout Form with MTN Mobile Money --}}
                    <form action="{{ route('cart.checkout') }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5 dark:text-gray-400">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="customer_name" required
                                   class="input-field" placeholder="Your full name">
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5 dark:text-gray-400">
                                Phone Number <span class="text-red-500">*</span>
                            </label>
                            <input type="tel" name="customer_phone" required
                                   class="input-field" placeholder="+250 7XX XXX XXX">
                        </div>

                        <div>
                            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5 dark:text-gray-400">
                                Delivery Address <span class="text-red-500">*</span>
                            </label>
                            <textarea name="customer_address" rows="2" required
                                      class="input-field resize-none" placeholder="Kigali, Rwanda"></textarea>
                        </div>

                        {{-- Payment Method --}}
                        <div class="p-4 bg-green-50 rounded dark:bg-green-900/30">
                            <div class="flex items-center gap-3 mb-2">
                                <svg class="w-6 h-6 text-green-600 fill-current dark:text-green-400" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                                <div>
                                    <p class="text-sm font-bold">MTN Mobile Money</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Pay securely with MTN MoMo</p>
                                </div>
                            </div>
                        </div>

                        <button type="submit"
                                class="btn-primary w-full py-3.5 text-sm flex items-center justify-center gap-2"
                                x-on:click="document.getElementById('momo-modal').classList.remove('hidden')">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                            Pay with MTN Mobile Money
                        </button>
                    </form>

                    <p class="text-xs text-gray-400 text-center mt-4 dark:text-gray-400">Secure payment processed in RWF</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
