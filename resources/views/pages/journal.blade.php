@extends('layouts.app')
@section('title', 'The Journal')

@section('content')

{{-- Header --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-end">
        <div>
            <p class="text-sm font-semibold text-[#E8401F] uppercase tracking-widest mb-3">LOCO Journal</p>
            <h1 class="text-5xl md:text-6xl font-black leading-none mb-4">The Journal</h1>
            <p class="text-gray-500 text-lg">Stories, style tips, and inspiration from the Loco world.</p>
        </div>
        <div class="lg:text-right">
            <a href="{{ route('shop') }}" class="btn-primary-rect py-3 px-6">Explore Articles</a>
        </div>
    </div>
</div>

{{-- Category Tabs --}}
<div x-data="{ tab: 'all' }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
    <div class="flex items-center gap-1 border-b border-gray-100 overflow-x-auto pb-0">
        @foreach(['all'=>'All Posts','style'=>'Style Tips','sustainability'=>'Sustainability','community'=>'Community','news'=>'News'] as $key=>$label)
        <button @click="tab = '{{ $key }}'"
                class="pb-3 px-4 text-sm font-semibold whitespace-nowrap relative transition-colors"
                :class="tab === '{{ $key }}' ? 'text-black' : 'text-gray-400 hover:text-gray-600'">
            {{ $label }}
            <span x-show="tab === '{{ $key }}'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-black rounded-full"></span>
        </button>
        @endforeach
    </div>

    {{-- Posts Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
        @php
        $posts = [
            ['cat'=>'style','tag'=>'STYLE TIPS','date'=>'May 10, 2024','title'=>'5 Ways to Style Your Puffer Jacket','img'=>'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&h=400&fit=crop','read'=>'4 min'],
            ['cat'=>'sustainability','tag'=>'SUSTAINABILITY','date'=>'May 8, 2024','title'=>'Sustainable Fabrics: What to Look For','img'=>'https://images.unsplash.com/photo-1445205170230-053b83016050?w=600&h=400&fit=crop','read'=>'6 min'],
            ['cat'=>'style','tag'=>'STYLE TIPS','date'=>'May 5, 2024','title'=>"Summer '24 Collection Behind the Scenes",'img'=>'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&h=400&fit=crop','read'=>'3 min'],
            ['cat'=>'community','tag'=>'COMMUNITY','date'=>'Apr 28, 2024','title'=>'Meet the Artist: @jordan.taylor','img'=>'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=600&h=400&fit=crop','read'=>'5 min'],
            ['cat'=>'style','tag'=>'STYLE TIPS','date'=>'Apr 24, 2024','title'=>'Summer Essentials You Need','img'=>'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=600&h=400&fit=crop','read'=>'4 min'],
            ['cat'=>'news','tag'=>'NEWS','date'=>'Apr 20, 2024','title'=>'Behind the Design: Our New Collection','img'=>'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=600&h=400&fit=crop','read'=>'3 min'],
            ['cat'=>'sustainability','tag'=>'SUSTAINABILITY','date'=>'Apr 15, 2024','title'=>'Our Commitment to Less Waste','img'=>'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?w=600&h=400&fit=crop','read'=>'7 min'],
            ['cat'=>'style','tag'=>'STYLE TIPS','date'=>'Apr 10, 2024','title'=>'The Ultimate Guide to Layering','img'=>'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&h=400&fit=crop','read'=>'5 min'],
            ['cat'=>'community','tag'=>'COMMUNITY','date'=>'Apr 5, 2024','title'=>'LOCO Community Spotlight: Real Fits','img'=>'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=600&h=400&fit=crop','read'=>'4 min'],
        ];
        @endphp

        @foreach($posts as $post)
        <article class="group cursor-pointer"
                 x-show="tab === 'all' || tab === '{{ $post['cat'] }}'">
            <div class="rounded-2xl overflow-hidden mb-4 aspect-[4/3]">
                <img src="{{ $post['img'] }}" alt="{{ $post['title'] }}"
                     class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
            </div>
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="text-[10px] font-bold text-[#E8401F] tracking-widest">{{ $post['tag'] }}</span>
                    <span class="text-xs text-gray-400">{{ $post['date'] }}</span>
                </div>
                <h3 class="font-black text-base mb-2 group-hover:underline leading-snug">{{ $post['title'] }}</h3>
                <a href="#" class="inline-flex items-center gap-1 text-sm font-semibold hover:gap-2 transition-all">
                    Read More
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
        </article>
        @endforeach
    </div>

    <div class="text-center mt-12">
        <button class="btn-secondary px-10 py-3.5">Load More</button>
    </div>
</div>

{{-- Newsletter strip --}}
<div class="bg-[#111111] py-14 mt-12">
    <div class="max-w-xl mx-auto px-4 text-center">
        <p class="text-white font-black text-2xl mb-2">Stay in the Loop</p>
        <p class="text-gray-400 text-sm mb-6">Get the latest articles, style tips, and LOCO news in your inbox.</p>
        <div class="flex gap-2 max-w-sm mx-auto">
            <input type="email" placeholder="your@email.com"
                   class="flex-1 bg-white/10 border border-white/20 rounded-xl px-4 py-3 text-sm text-white placeholder-gray-500 outline-none focus:border-white/50">
            <button class="bg-white text-black px-5 py-3 rounded-xl text-sm font-semibold hover:bg-gray-200 transition-colors">Subscribe</button>
        </div>
    </div>
</div>

@endsection
