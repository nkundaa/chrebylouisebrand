<a href="{{ route('product', $product['id']) }}" class="product-card block group">
    <div class="aspect-[4/5] bg-gradient-to-br {{ $product['gradient'] }} overflow-hidden relative">
        <img src="{{ $product['image'] }}"
             alt="{{ $product['name'] }}"
             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500"
             loading="lazy">
        @if($product['is_new'])
            <span class="absolute top-2 left-2 md:top-3 md:left-3 bg-white text-black text-[8px] md:text-[10px] font-semibold px-2 md:px-3 py-0.5 md:py-1 tracking-wider uppercase">New</span>
        @endif
        @if($product['is_bestseller'])
            <span class="absolute top-2 right-2 md:top-3 md:right-3 bg-white dark:bg-black text-[#0a0a0a] dark:text-white text-[8px] md:text-[10px] font-semibold px-2 md:px-3 py-0.5 md:py-1 tracking-wider uppercase">Best Seller</span>
        @endif
    </div>
    <div class="p-2 md:p-4">
        <h3 class="font-semibold text-xs md:text-sm truncate mb-0.5 md:mb-1 dark:text-[#f5f5f5]">{{ $product['name'] }}</h3>
        <p class="font-bold text-xs md:text-sm dark:text-[#f5f5f5]">{{ number_format($product['price'], 0, ',', '.') }} RWF</p>
    </div>
</a>
