@extends('layouts.app')
@section('title', 'Shop')

@section('content')
<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-5 md:py-8 dark:bg-black">

    <h1 class="section-title font-bold mb-1">Shop</h1>
    <p class="text-responsive-sm text-gray-400 mb-5 md:mb-8 dark:text-gray-400">
        <a href="{{ route('home') }}" class="hover:underline">Home</a>
        <span class="mx-1">/</span>
        <span>Shop</span>
        @if($activeCategory)
            <span class="mx-1">/</span>
            <span>{{ ucwords(str_replace('-', ' ', $activeCategory)) }}</span>
        @endif
    </p>

    <div class="flex flex-col md:flex-row gap-5 md:gap-8">

        {{-- ── Sidebar ─────────────────────────────────────────────────── --}}
        <aside class="w-full md:w-56 shrink-0">

            {{-- Categories --}}
            <div class="mb-6 md:mb-8">
                <h3 class="font-bold text-xs uppercase tracking-[0.15em] md:tracking-[0.2em] mb-3 md:mb-4">Categories</h3>
                <ul class="space-y-1">
                    @foreach($categories as $label => $slug)
                        <li>
                            @php
                                $isActive = ($activeCategory === $slug);
                                $href = route('shop', array_filter(array_merge(request()->query(), ['category' => $slug, 'page' => null])));
                            @endphp
                            <a href="{{ $href }}"
                               class="text-sm block py-1.5 transition-colors
                                      {{ $isActive ? 'font-bold text-black border-l-2 border-black pl-3 dark:text-[#f5f5f5] dark:border-white' : 'text-gray-500 hover:text-black pl-3 dark:text-gray-400 dark:hover:text-[#f5f5f5]' }}">
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="border-t border-gray-100 pt-5 md:pt-6 dark:border-gray-800">
                <div class="flex items-center justify-between mb-3 md:mb-4">
                    <h3 class="font-bold text-xs uppercase tracking-[0.15em] md:tracking-[0.2em]">Filters</h3>
                    @if($activeCategory || $activeColor || $activeSize)
                        <a href="{{ route('shop') }}" class="text-xs text-gray-400 hover:text-black underline dark:text-gray-400 dark:hover:text-[#f5f5f5]">Clear</a>
                    @endif
                </div>

                {{-- Color --}}
                <div class="mb-5 md:mb-6">
                    <p class="text-sm font-semibold mb-3">Color</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($colors as $name => $hex)
                            @php
                                $isActive  = strtolower($activeColor) === strtolower($name);
                                $colorHref = route('shop', array_filter(array_merge(request()->query(), [
                                    'color' => $isActive ? '' : $name,
                                    'page'  => null,
                                ])));
                            @endphp
                            <a href="{{ $colorHref }}"
                               title="{{ $name }}"
                               class="w-7 h-7 rounded-full transition-all {{ $isActive ? 'ring-2 ring-offset-1 ring-black dark:ring-white dark:ring-offset-[#111]' : 'ring-1 ring-gray-200 hover:ring-black dark:ring-gray-700 dark:hover:ring-white' }}"
                               style="background-color: {{ $hex }};"></a>
                        @endforeach
                    </div>
                    @if($activeColor)
                        <p class="text-xs text-gray-500 mt-2 dark:text-gray-400">{{ $activeColor }} selected</p>
                    @endif
                </div>

                {{-- Size --}}
                <div class="mb-5 md:mb-6">
                    <p class="text-sm font-semibold mb-3">Size</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach($sizes as $sz)
                            @php
                                $isActive = $activeSize === $sz;
                                $sizeHref = route('shop', array_filter(array_merge(request()->query(), [
                                    'size' => $isActive ? '' : $sz,
                                    'page' => null,
                                ])));
                            @endphp
                            <a href="{{ $sizeHref }}"
                               class="border px-3 py-1.5 text-xs font-semibold transition-all
                                      {{ $isActive ? 'bg-black text-white border-black dark:bg-white dark:text-black dark:border-white' : 'border-gray-300 text-gray-600 hover:border-black dark:border-gray-600 dark:text-gray-400 dark:hover:border-white' }}">
                                {{ $sz }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Payment Info --}}
            <div class="mt-6 md:mt-8 p-3 md:p-4 bg-gray-50 dark:bg-[#1a1a1a]">
                <p class="text-xs font-bold mb-2">We Accept</p>
                <p class="text-xs text-gray-500 dark:text-gray-400">MTN Mobile Money</p>
                <p class="text-xs text-gray-400 mt-1">Pay securely with MTN MoMo</p>
            </div>
        </aside>

        {{-- ── Main Grid ──────────────────────────────────────────────── --}}
        <div class="flex-1 min-w-0">

            {{-- Toolbar --}}
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between mb-5 md:mb-6 gap-3 md:gap-4">
                <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400">
                    Showing
                    {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}
                    of {{ $products->total() }} results
                </p>

                <form method="GET" action="{{ route('shop') }}" class="flex items-center gap-2 w-full sm:w-auto">
                    @foreach(request()->except('sort', 'page') as $k => $v)
                        @if($v)<input type="hidden" name="{{ $k }}" value="{{ $v }}">@endif
                    @endforeach
                    <select name="sort" onchange="this.form.submit()"
                            class="border border-gray-200 text-xs md:text-sm px-2 md:px-3 py-2 focus:outline-none focus:border-black w-full sm:w-auto dark:border-gray-700 dark:focus:border-white">
                        <option value="newest"     {{ $activeSort === 'newest'     ? 'selected' : '' }}>Sort: Newest</option>
                        <option value="popularity" {{ $activeSort === 'popularity' ? 'selected' : '' }}>Sort: Popularity</option>
                        <option value="price_asc"  {{ $activeSort === 'price_asc'  ? 'selected' : '' }}>Price: Low → High</option>
                        <option value="price_desc" {{ $activeSort === 'price_desc' ? 'selected' : '' }}>Price: High → Low</option>
                    </select>
                </form>
            </div>

            @if($products->isEmpty())
                <div class="text-center py-16 md:py-24">
                    <svg class="w-12 h-12 md:w-14 md:h-14 text-gray-200 mx-auto mb-4 dark:text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <p class="text-gray-500 text-sm md:text-base mb-4 dark:text-gray-400">No products found.</p>
                    <a href="{{ route('shop') }}" class="btn-primary text-xs md:text-sm py-2.5 px-5 md:px-6">Clear Filters</a>
                </div>
            @else
                <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 md:gap-6">
                    @foreach($products as $product)
                        @include('partials.product-card')
                    @endforeach
                </div>

                {{-- Pagination --}}
                @if($products->hasPages())
                    <div class="flex items-center justify-center gap-1.5 mt-8 md:mt-12">
                        @if($products->onFirstPage())
                            <span class="w-8 h-8 md:w-9 md:h-9 border border-gray-100 text-gray-300 flex items-center justify-center text-xs md:text-sm dark:border-gray-800 dark:text-gray-600">‹</span>
                        @else
                            <a href="{{ $products->previousPageUrl() }}" class="w-8 h-8 md:w-9 md:h-9 border border-gray-200 hover:border-black transition-colors flex items-center justify-center text-xs md:text-sm dark:border-gray-700 dark:hover:border-white">‹</a>
                        @endif

                        @foreach($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                            @if($page === $products->currentPage())
                                <span class="w-8 h-8 md:w-9 md:h-9 bg-black text-white text-xs md:text-sm font-semibold flex items-center justify-center dark:bg-white dark:text-black">{{ $page }}</span>
                            @elseif(abs($page - $products->currentPage()) <= 2 || $page === 1 || $page === $products->lastPage())
                                <a href="{{ $url }}" class="w-8 h-8 md:w-9 md:h-9 border border-gray-200 hover:border-black transition-colors flex items-center justify-center text-xs md:text-sm dark:text-[#f5f5f5] dark:border-gray-700 dark:hover:border-white">{{ $page }}</a>
                            @elseif(abs($page - $products->currentPage()) === 3)
                                <span class="text-gray-400 text-xs md:text-sm px-1">…</span>
                            @endif
                        @endforeach

                        @if($products->hasMorePages())
                            <a href="{{ $products->nextPageUrl() }}" class="w-8 h-8 md:w-9 md:h-9 border border-gray-200 hover:border-black transition-colors flex items-center justify-center text-xs md:text-sm dark:border-gray-700 dark:hover:border-white">›</a>
                        @else
                            <span class="w-8 h-8 md:w-9 md:h-9 border border-gray-100 text-gray-300 flex items-center justify-center text-xs md:text-sm dark:border-gray-800 dark:text-gray-600">›</span>
                        @endif
                    </div>
                @endif
            @endif
        </div>
    </div>
</div>
@endsection
