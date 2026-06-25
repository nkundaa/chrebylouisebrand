@extends('layouts.app')
@section('title', 'Wear Confidence. Define Your Style.')

@section('content')

{{-- Hero Section --}}
<section class="relative min-h-[85vh] md:min-h-[90vh] bg-[#0a0a0a] flex items-center overflow-hidden w-full">
    <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle at 25% 25%, white 1px, transparent 1px); background-size: 40px 40px;"></div>
    <div class="relative z-10 w-full px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto">
        <div class="max-w-4xl">
            <p class="section-label text-white/40 uppercase mb-3 md:mb-6 font-medium animate-fade-in-up">Modern Rwandan Streetwear</p>
            <h1 class="hero-headline text-white font-bold mb-6 md:mb-8 animate-fade-in-up animate-fade-in-up-delay-1">Chrebylouise</h1>
            <p class="text-lg sm:text-xl md:text-2xl text-white/80 font-light mb-2 md:mb-3 animate-fade-in-up animate-fade-in-up-delay-2 tracking-normal md:tracking-wide">Wear Confidence. Define Your Style.</p>
            <p class="text-sm sm:text-base text-white/40 mb-6 md:mb-10 animate-fade-in-up animate-fade-in-up-delay-2 max-w-xl leading-relaxed">Premium Streetwear &amp; Accessories for the Modern Generation.</p>
            <div class="flex flex-col sm:flex-row gap-3 md:gap-4 animate-fade-in-up animate-fade-in-up-delay-3 w-full sm:w-auto">
                <a href="{{ route('shop') }}" class="btn-primary bg-white text-[#0a0a0a] hover:bg-gray-200 w-full sm:w-auto text-center justify-center">Shop Now</a>
                <a href="{{ route('shop') }}" class="btn-outline-light w-full sm:w-auto text-center justify-center">Explore Collection</a>
            </div>
        </div>
    </div>
    <div class="absolute bottom-6 md:bottom-8 left-1/2 -translate-x-1/2 animate-bounce">
        <svg class="w-4 h-4 md:w-5 md:h-5 text-white/30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
    </div>
</section>


{{-- Featured Products --}}
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 md:py-20">
    <div class="flex items-end justify-between mb-6 md:mb-12">
        <div>
            <p class="section-label text-gray-400 dark:text-gray-500 uppercase mb-1 md:mb-2 font-medium">Collection</p>
            <h2 class="section-title font-bold dark:text-[#f5f5f5]">Featured Products</h2>
        </div>
        <a href="{{ route('shop') }}" class="text-xs md:text-sm font-medium border-b-2 border-black dark:border-white pb-0.5 hover:opacity-60 transition-opacity hidden sm:inline-block dark:text-[#f5f5f5]">View All</a>
    </div>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-3 md:gap-6">
        @foreach($featured as $product)
            @include('partials.product-card')
        @endforeach
    </div>
    <div class="text-center mt-5 sm:hidden">
        <a href="{{ route('shop') }}" class="text-xs font-medium border-b-2 border-black dark:border-white pb-0.5 dark:text-[#f5f5f5]">View All</a>
    </div>
</section>

{{-- Category Strip --}}
<section class="bg-[#0a0a0a] py-8 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <p class="section-label text-gray-400 uppercase mb-1 md:mb-2 text-center font-medium">Shop By</p>
        <h2 class="section-title font-bold mb-6 md:mb-10 text-center text-white">Categories</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach([
                ['T-Shirts', 't-shirts', 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=600&h=700&fit=crop', 'from-[#0a0a0a] to-[#000000]'],
                ['Pants', 'pants', 'https://images.unsplash.com/photo-1594938298603-c8148c4b4057?w=600&h=700&fit=crop', 'from-[#000000] to-[#1a1a1a]'],
                ['Hats', 'hats', 'https://images.unsplash.com/photo-1534215754734-18a55d13e346?w=600&h=700&fit=crop', 'from-[#1a1a1a] to-[#0a0a0a]'],
                ['Necklaces', 'necklaces', 'https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?w=600&h=700&fit=crop', 'from-[#000000] to-[#0a0a0a]'],
            ] as [$name, $slug, $img, $gradient])
            <a href="{{ route('shop', ['category' => $slug]) }}" class="group relative aspect-[4/5] overflow-hidden bg-gradient-to-br {{ $gradient }}">
                <img src="{{ $img }}" alt="{{ $name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 ease-out" loading="lazy">
                <div class="absolute inset-0 flex flex-col items-center justify-center bg-black/30">
                    <span class="section-title text-white font-bold tracking-normal md:tracking-wide">{{ $name }}</span>
                    <span class="text-xs md:text-sm text-white/80 mt-1 md:mt-2 border-b border-white/50 pb-0.5 group-hover:border-white transition-colors">Shop Now</span>
                </div>
            </a>
            @endforeach
        </div>
    </div>
</section>


{{-- Brand Story --}}
<section class="bg-[#0a0a0a] text-white py-10 md:py-24">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 md:gap-16 items-center">
            <div>
                <p class="section-label text-white/40 uppercase mb-2 md:mb-3 font-medium">Our Story</p>
                <h2 class="section-title font-bold mb-4 md:mb-6 leading-tight">Born in Kigali.<br>Built for the World.</h2>
                <p class="text-responsive text-white/60 leading-relaxed mb-3 md:mb-6">
                    Chrebylouise is a modern Rwandan fashion brand born from the streets of Kigali. We create premium streetwear that blends contemporary design with African authenticity.
                </p>
                <p class="text-responsive-sm text-white/40 leading-relaxed mb-6 md:mb-8">
                    Every piece is designed for the young, confident, and stylish — those who dare to express themselves. From oversized tees to statement chains, we craft clothing that speaks.
                </p>
                <a href="{{ route('about') }}" class="btn-outline-light w-full sm:w-auto text-center justify-center inline-flex">Learn More</a>
            </div>
            <div class="grid grid-cols-2 gap-3 md:gap-4">
                <div class="aspect-square bg-gray-800 overflow-hidden">
                    <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=400&h=400&fit=crop" alt="Chrebylouise Style" class="w-full h-full object-cover opacity-80" loading="lazy">
                </div>
                <div class="aspect-square bg-gray-800 overflow-hidden mt-4 md:mt-8">
                    <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400&h=400&fit=crop" alt="Chrebylouise Fashion" class="w-full h-full object-cover opacity-80" loading="lazy">
                </div>
            </div>
        </div>
    </div>
</section>


{{-- CTA Banner --}}
<section class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 md:py-20">
    <div class="bg-[#0a0a0a] px-5 md:px-16 py-10 md:py-16 text-center relative overflow-hidden">
        <div class="absolute inset-0 opacity-[0.03]" style="background-image: radial-gradient(circle at 50% 50%, white 1px, transparent 1px); background-size: 30px 30px;"></div>
        <div class="relative z-10">
            <p class="section-label text-white/40 uppercase mb-2 md:mb-3 font-medium">Get in Touch</p>
            <h2 class="section-title font-bold text-white mb-2 md:mb-4">Join the Movement</h2>
            <p class="text-responsive-sm text-white/60 mb-6 md:mb-8 max-w-lg mx-auto">Follow us on Instagram and be part of the Chrebylouise community. Tag your fits with #Chrebylouise.</p>
            <div class="flex flex-col sm:flex-row gap-3 md:gap-4 justify-center w-full sm:w-auto">
                <a href="https://instagram.com/chrebylouise" target="_blank" class="btn-primary bg-white text-[#0a0a0a] hover:bg-gray-200 w-full sm:w-auto justify-center inline-flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    Follow on Instagram
                </a>
                <a href="https://wa.me/250788000000" target="_blank" class="btn-outline-light w-full sm:w-auto justify-center inline-flex items-center gap-2">
                    <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                    WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>


@endsection
