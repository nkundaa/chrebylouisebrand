@extends('layouts.app')
@section('title', 'Care Guide')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">
    <div class="mb-10">
        <h1 class="text-5xl font-black mb-3">Care Guide</h1>
        <p class="text-gray-500 text-lg">Make your favorite pieces last longer with the right care.</p>
    </div>

    <div x-data="{ cat: 'all' }" class="grid grid-cols-1 lg:grid-cols-4 gap-10">

        {{-- Sidebar --}}
        <div>
            <nav class="space-y-1 sticky top-24">
                @foreach(['all'=>'All Items','tops'=>'Tops','pants'=>'Pants','jackets'=>'Jackets','socks'=>'Socks','necklaces'=>'Necklaces'] as $key=>$label)
                <button @click="cat = '{{ $key }}'"
                        class="w-full text-left px-4 py-2.5 rounded-xl text-sm font-semibold transition-colors"
                        :class="cat === '{{ $key }}' ? 'bg-[#111111] text-white' : 'text-gray-500 hover:bg-gray-50'">
                    {{ $label }}
                </button>
                @endforeach
                <div class="pt-4 border-t border-gray-100 mt-4">
                    <p class="text-xs text-gray-400 px-4">Still have questions?</p>
                    <a href="{{ route('contact') }}" class="block px-4 py-2 text-sm font-semibold text-[#E8401F] hover:underline">Contact Us →</a>
                </div>
            </nav>
        </div>

        {{-- Guide content --}}
        <div class="lg:col-span-3 space-y-6">
            @php
            $guides = [
                ['cat'=>'tops','title'=>'Washing Tops','icon'=>'M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z','desc'=>'Use cold water and mild detergent. Turn garments inside out before washing to preserve color and print quality.','tip'=>'Always check the label first'],
                ['cat'=>'tops','title'=>'Drying Tops','icon'=>'M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4','desc'=>'Air dry when possible. Avoid high heat as it can shrink fabrics and damage elastic. Lay flat for knits.','tip'=>'Never wring out knit fabrics'],
                ['cat'=>'tops','title'=>'Storing Tops','icon'=>'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4','desc'=>'Store in a cool, dry place. Fold knitwear — hanging can distort the shape. Use cedar blocks to deter moths naturally.','tip'=>'Avoid storing in plastic bags long-term'],
                ['cat'=>'jackets','title'=>'Jacket Care','icon'=>'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01','desc'=>'Spot clean when possible. For full wash, use a front-loading machine on gentle cycle. Re-proof waterproof jackets after washing.','tip'=>'Use down-specific detergent for puffer jackets'],
                ['cat'=>'socks','title'=>'Sock Care','icon'=>'M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z','desc'=>'Machine wash cold, inside out. Tumble dry low or air dry flat. Do not bleach. Avoid high heat to prevent shrinking.','tip'=>'Wash socks with similar colors'],
                ['cat'=>'necklaces','title'=>'Necklace Care','icon'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z','desc'=>'Wipe with a soft polishing cloth after each wear. Store flat or hanging in a dry place away from humidity. Remove before swimming or showering.','tip'=>'Keep away from perfume and lotions'],
                ['cat'=>'pants','title'=>'Pants Care','icon'=>'M4 8h16M4 16h16','desc'=>'Wash inside out in cold water to preserve color and shape. Hang dry whenever possible. Avoid over-washing — spot clean stains when you can.','tip'=>'Washing less keeps fabric looking better longer'],
            ];
            @endphp

            @foreach($guides as $guide)
            <div class="border border-gray-100 rounded-2xl p-6 flex gap-5"
                 x-show="cat === 'all' || cat === '{{ $guide['cat'] }}'">
                <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $guide['icon'] }}"/></svg>
                </div>
                <div>
                    <h3 class="font-black text-base mb-2">{{ $guide['title'] }}</h3>
                    <p class="text-sm text-gray-500 leading-relaxed mb-2">{{ $guide['desc'] }}</p>
                    <p class="text-xs font-semibold text-[#E8401F] flex items-center gap-1">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/></svg>
                        Pro tip: {{ $guide['tip'] }}
                    </p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
