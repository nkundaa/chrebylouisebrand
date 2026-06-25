@extends('layouts.app')
@section('title', 'Wishlist')

@section('content')
<div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-4 md:py-8">
    <h1 class="section-title font-black mb-1">Wishlist</h1>
    <p class="text-xs md:text-sm text-gray-400 mb-6 md:mb-8 dark:text-gray-400">{{ count($products) }} {{ Str::plural('item', count($products)) }}</p>

    @if(count($products) === 0)
        <div class="text-center py-24">
            <svg class="w-16 h-16 text-gray-200 mx-auto mb-4 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                      d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
            </svg>
            <p class="text-xl font-bold mb-2">Your wishlist is empty</p>
            <p class="text-gray-400 text-sm mb-6 dark:text-gray-400">Save the items you love and come back to them later.</p>
            <a href="{{ route('shop') }}" class="btn-primary">Discover Items</a>
        </div>
    @else
        <div class="space-y-3 mb-8">
            @foreach($products as $product)
                <div class="flex items-center gap-4 border border-gray-100 rounded-2xl p-4 hover:border-gray-200 transition-colors dark:border-gray-800 dark:hover:border-gray-800">
                    {{-- Image --}}
                    <a href="{{ route('product', $product['id']) }}"
                       class="w-20 h-24 rounded-xl overflow-hidden bg-gradient-to-br {{ $product['gradient'] }} shrink-0">
                        <img src="{{ $product['image'] }}" alt="{{ $product['name'] }}"
                             class="w-full h-full object-cover hover:scale-105 transition-transform">
                    </a>

                    {{-- Info --}}
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('product', $product['id']) }}"
                           class="font-semibold text-sm hover:underline">{{ $product['name'] }}</a>
                        <p class="text-xs text-gray-400 mt-0.5 capitalize dark:text-gray-400">{{ $product['category'] }}</p>
                        <p class="font-bold text-sm mt-1">{{ number_format($product['price'], 0, ',', '.') }} RWF</p>
                    </div>

                    {{-- In Stock --}}
                    <div class="hidden sm:block">
                        @if($product['in_stock'])
                            <span class="text-xs font-semibold text-green-700 whitespace-nowrap dark:text-green-400">In Stock</span>
                        @else
                            <span class="text-xs font-semibold text-red-500 whitespace-nowrap">Out of Stock</span>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center gap-2">
                        {{-- Quick add to cart --}}
                        <form action="{{ route('cart.add') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                            <input type="hidden" name="size"       value="{{ $product['sizes'][1] ?? $product['sizes'][0] ?? 'M' }}">
                            <input type="hidden" name="color"      value="{{ $product['color_names'][0] ?? 'Black' }}">
                            <input type="hidden" name="qty"        value="1">
                            <button type="submit"
                                    class="text-xs border border-gray-200 rounded-lg px-3 py-1.5 font-semibold hover:border-black transition-colors whitespace-nowrap dark:border-gray-800 dark:hover:border-white">
                                Add to Bag
                            </button>
                        </form>

                        {{-- Remove from wishlist --}}
                        <form action="{{ route('wishlist.remove') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product['id'] }}">
                            <button type="submit" class="text-gray-300 hover:text-red-500 transition-colors p-1 dark:text-gray-600" title="Remove">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="flex justify-end">
            <form action="{{ route('wishlist.move-all') }}" method="POST">
                @csrf
                <button type="submit" class="btn-primary-rect py-3.5 px-8">Move All To Bag</button>
            </form>
        </div>
    @endif
</div>
@endsection
