@extends('layouts.app')
@section('title', $product['name'])

@section('content')
@php
    $colorsJson     = json_encode($product['color_names']);
    $firstImage     = $product['images'][0] ?? $product['image'];
    $imagesJson     = json_encode($product['images'] ?? [$product['image']]);
    $inWishlist     = in_array($product['id'], session('wishlist', []));
@endphp

<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-4 md:py-8">
    <div class="flex flex-col lg:flex-row gap-6 md:gap-10">

        {{-- ── Left: Gallery ──────────────────────────────────────────── --}}
        <div class="flex flex-col sm:flex-row gap-3 md:gap-4 lg:w-[55%]"
             x-data="{ active: {{ json_encode($firstImage) }}, images: {{ $imagesJson }} }">

            {{-- Thumbnails --}}
            <div class="flex flex-row sm:flex-col gap-2 order-2 sm:order-1 overflow-x-auto sm:overflow-x-visible pb-1 sm:pb-0">
                @foreach($product['images'] as $img)
                    <button @click="active = {{ json_encode($img) }}"
                            class="w-12 h-14 md:w-16 md:h-20 shrink-0 overflow-hidden border-2 transition-colors"
                            :class="active === {{ json_encode($img) }} ? 'border-black dark:border-white' : 'border-transparent hover:border-gray-300 dark:hover:border-gray-600'">
                        <img src="{{ $img }}" alt="{{ $product['name'] }}" class="w-full h-full object-cover" loading="lazy">
                    </button>
                @endforeach
            </div>

            {{-- Main image --}}
            <div class="flex-1 order-1 sm:order-2 aspect-[4/5] overflow-hidden bg-gradient-to-br {{ $product['gradient'] }}">
                <img :src="active" alt="{{ $product['name'] }}" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- ── Right: Details ──────────────────────────────────────────── --}}
        <div class="flex-1"
             x-data="{
                 selectedColorIdx: 0,
                 selectedSize: {{ json_encode($product['sizes'][1] ?? $product['sizes'][0] ?? 'M') }},
                 qty: 1,
                 colorNames: {{ $colorsJson }},
                 get selectedColorName() { return this.colorNames[this.selectedColorIdx]; }
             }">

            {{-- Breadcrumb --}}
            <nav class="text-xs md:text-sm text-gray-400 mb-3 md:mb-4">
                <a href="{{ route('home') }}" class="hover:underline">Home</a>
                <span class="mx-1">/</span>
                <a href="{{ route('shop', ['category' => $product['category']]) }}" class="hover:underline capitalize">{{ str_replace('-', ' ', $product['category']) }}</a>
                <span class="mx-1">/</span>
                <span class="truncate inline-block max-w-[120px] md:max-w-none align-bottom">{{ $product['name'] }}</span>
            </nav>

            <h1 class="text-xl md:text-3xl lg:text-4xl font-bold mb-2">{{ $product['name'] }}</h1>

            <p class="text-xl md:text-3xl font-bold mt-2 mb-3">{{ number_format($product['price'], 0, ',', '.') }} RWF</p>

            @if($product['in_stock'])
                <span class="inline-block text-xs font-semibold text-green-700 dark:text-green-400 bg-green-50 dark:bg-green-900/30 px-3 py-1 mb-4 tracking-wide">In Stock</span>
            @else
                <span class="inline-block text-xs font-semibold text-red-600 bg-red-50 px-3 py-1 mb-4">Out of Stock</span>
            @endif

            <p class="text-xs md:text-sm text-gray-600 dark:text-gray-400 leading-relaxed mb-5 md:mb-6">{{ $product['description'] }}</p>

            {{-- Color picker --}}
            <div class="mb-4 md:mb-5">
                <p class="font-semibold text-xs md:text-sm mb-2">
                    Color: <span class="font-normal text-gray-500 dark:text-gray-400" x-text="selectedColorName"></span>
                </p>
                <div class="flex items-center gap-2">
                    @foreach($product['colors'] as $i => $hex)
                        <button @click="selectedColorIdx = {{ $i }}"
                                title="{{ $product['color_names'][$i] }}"
                                class="w-7 h-7 md:w-8 md:h-8 rounded-full border-4 transition-all"
                                :class="selectedColorIdx === {{ $i }} ? 'border-black dark:border-white scale-110' : 'border-white dark:border-gray-800 ring-1 ring-gray-200 dark:ring-gray-700'"
                                style="background-color: {{ $hex }};"></button>
                    @endforeach
                </div>
            </div>

            {{-- Size / Length picker --}}
            @php
                $sizeLabel = match($product['category']) {
                    'pants' => 'Waist',
                    'necklaces' => 'Length',
                    default => 'Size',
                };
            @endphp
            @if(count($product['sizes']) > 1 && $product['sizes'][0] !== 'One Size')
            <div class="mb-4 md:mb-5">
                <div class="flex items-center justify-between mb-2">
                    <p class="font-semibold text-xs md:text-sm">{{ $sizeLabel }}</p>
                </div>
                <div class="flex flex-wrap gap-2">
                    @foreach($product['sizes'] as $sz)
                        <button @click="selectedSize = {{ json_encode($sz) }}"
                                class="border px-3 md:px-4 py-1.5 md:py-2 text-xs md:text-sm font-medium transition-all"
                                :class="selectedSize === {{ json_encode($sz) }} ? 'bg-black text-white border-black dark:border-white' : 'border-gray-300 hover:border-black dark:border-gray-600 dark:hover:border-white'">
                            {{ $sz }}
                        </button>
                    @endforeach
                </div>
            </div>
            @else
                <input type="hidden" x-ref="oneSize" value="One Size">
            @endif

            {{-- Quantity --}}
            <div class="mb-5 md:mb-6">
                <p class="font-semibold text-xs md:text-sm mb-2">Quantity</p>
                <div class="flex items-center border border-gray-300 dark:border-gray-600 w-fit">
                    <button @click="qty = Math.max(1, qty - 1)" type="button"
                            class="px-3 md:px-4 py-2 md:py-2.5 text-base md:text-lg hover:bg-gray-50 dark:hover:bg-[#1a1a1a] transition-colors">−</button>
                    <span class="px-3 md:px-4 py-2 md:py-2.5 text-xs md:text-sm font-semibold min-w-[2.5rem] md:min-w-[3rem] text-center" x-text="qty"></span>
                    <button @click="qty++" type="button"
                            class="px-3 md:px-4 py-2 md:py-2.5 text-base md:text-lg hover:bg-gray-50 dark:hover:bg-[#1a1a1a] transition-colors">+</button>
                </div>
            </div>

            {{-- Add to Cart --}}
            <form action="{{ route('cart.add') }}" method="POST" class="mb-2 md:mb-3">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                <input type="hidden" name="size"       :value="selectedSize">
                <input type="hidden" name="qty"        :value="qty">
                <input type="hidden" name="color"      :value="selectedColorName">
                <button type="submit"
                        class="btn-primary w-full py-3 md:py-3.5 text-xs md:text-sm"
                        {{ ! $product['in_stock'] ? 'disabled' : '' }}>
                    {{ $product['in_stock'] ? 'Add to Cart' : 'Out of Stock' }}
                </button>
            </form>

            {{-- Add to Wishlist --}}
            <form action="{{ $inWishlist ? route('wishlist.remove') : route('wishlist.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                <button type="submit"
                        class="btn-secondary w-full py-3 md:py-3.5 flex items-center justify-center gap-2 text-xs md:text-sm">
                    <svg class="w-3.5 h-3.5 md:w-4 md:h-4" fill="{{ $inWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                    </svg>
                    {{ $inWishlist ? 'Remove from Wishlist' : 'Add to Wishlist' }}
                </button>
            </form>

            {{-- Payment Info --}}
            <div class="mt-5 md:mt-6 p-3 md:p-4 bg-gray-50 dark:bg-[#1a1a1a]">
                <div class="flex items-center gap-2 md:gap-3 mb-2">
                    <svg class="w-4 h-4 md:w-5 md:h-5 text-green-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                    <span class="text-xs md:text-sm font-semibold">Pay with MTN Mobile Money</span>
                </div>
                <p class="text-xs text-gray-500 dark:text-gray-400">Secure payment via MTN MoMo. Pay in RWF.</p>
            </div>

            {{-- Accordion --}}
            <div class="mt-6 md:mt-8 space-y-0 border-t border-gray-100 dark:border-gray-800" x-data="{ open: null }">
                @php
                    $sections = [
                        ['title' => 'Product Details',   'body' => 'Premium quality materials. Designed in Kigali, Rwanda. Each piece is crafted with attention to detail and a commitment to quality streetwear.'],
                        ['title' => 'Size & Fit',         'body' => 'Model is 5\'10" and wears size M. Fits true to size. We recommend sizing up for an oversized look. Refer to our size guide for exact measurements.'],
                        ['title' => 'Shipping & Returns', 'body' => 'Free delivery in Kigali. Nationwide shipping available across Rwanda. Delivered within 2-5 business days. Easy returns within 7 days of delivery.'],
                        ['title' => 'Payment',             'body' => 'We accept MTN Mobile Money (MTN MoMo) as our primary payment method. Pay securely in Rwandan Francs (RWF). No credit card needed.'],
                    ];
                @endphp
                @foreach($sections as $idx => $s)
                    <div class="border-b border-gray-100 dark:border-gray-800">
                        <button @click="open = open === {{ $idx }} ? null : {{ $idx }}"
                                class="flex items-center justify-between w-full py-3 md:py-4 text-xs md:text-sm font-semibold text-left hover:text-gray-600 dark:hover:text-gray-400 transition-colors">
                            {{ $s['title'] }}
                            <svg class="w-3.5 h-3.5 md:w-4 md:h-4 shrink-0 transition-transform"
                                 :class="open === {{ $idx }} ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="open === {{ $idx }}" x-transition class="pb-3 md:pb-4 text-xs md:text-sm text-gray-600 dark:text-gray-400 leading-relaxed">
                            {{ $s['body'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- ── Related Products ──────────────────────────────────────────────── --}}
    @if(count($related) > 0)
        <section class="mt-10 md:mt-16 pt-8 md:pt-12 border-t border-gray-100 dark:border-gray-800">
            <div class="flex items-center justify-between mb-5 md:mb-8">
                <h2 class="section-title font-bold">You May Also Like</h2>
                <a href="{{ route('shop', ['category' => $product['category']]) }}" class="text-xs md:text-sm text-gray-400 hover:text-black dark:hover:text-white transition-colors">See All →</a>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6">
                @foreach($related as $product)
                    @include('partials.product-card')
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
