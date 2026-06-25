@extends('layouts.app')
@section('title', 'Lookbook')

@section('content')

{{-- Header --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
    <h1 class="text-5xl md:text-6xl font-black mb-3">Lookbook</h1>
    <p class="text-gray-500 text-lg">Get inspired by our latest looks.</p>
</div>

{{-- Season tabs --}}
<div x-data="{ season: 'summer24' }" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-10">
    <div class="flex items-center gap-1 border-b border-gray-100 mb-8">
        @foreach(['spring24'=>"Spring '24",'summer24'=>"Summer '24",'fall24'=>"Fall '24",'winter24'=>"Winter '24"] as $key=>$label)
        <button @click="season = '{{ $key }}'"
                class="pb-3 px-4 text-sm font-semibold relative transition-colors"
                :class="season === '{{ $key }}' ? 'text-black' : 'text-gray-400 hover:text-gray-600'">
            {{ $label }}
            <span x-show="season === '{{ $key }}'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-black rounded-full"></span>
        </button>
        @endforeach
    </div>

    @php
    $looks = [
        'summer24' => [
            ['img'=>'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&h=800&fit=crop','label'=>'Urban Explorer'],
            ['img'=>'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=600&h=800&fit=crop','label'=>'Minimal Everyday'],
            ['img'=>'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=600&h=800&fit=crop','label'=>'Summer Vibes'],
            ['img'=>'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=600&h=800&fit=crop','label'=>'Athleisure Edit'],
            ['img'=>'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&h=800&fit=crop','label'=>'Street Culture'],
            ['img'=>'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=600&h=800&fit=crop','label'=>'Night Out'],
        ],
        'spring24' => [
            ['img'=>'https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=600&h=800&fit=crop','label'=>'Fresh Layers'],
            ['img'=>'https://images.unsplash.com/photo-1445205170230-053b83016050?w=600&h=800&fit=crop','label'=>'Garden Party'],
            ['img'=>'https://images.unsplash.com/photo-1512436991641-6745cdb1723f?w=600&h=800&fit=crop','label'=>'Pastel Mood'],
            ['img'=>'https://images.unsplash.com/photo-1490481651871-ab68de25d43d?w=600&h=800&fit=crop','label'=>'Breezy & Bold'],
        ],
        'fall24' => [
            ['img'=>'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=600&h=800&fit=crop','label'=>'Golden Hour'],
            ['img'=>'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=600&h=800&fit=crop','label'=>'Earthy Tones'],
            ['img'=>'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=600&h=800&fit=crop','label'=>'Layer Up'],
        ],
        'winter24' => [
            ['img'=>'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=600&h=800&fit=crop','label'=>'Cold Weather Chic'],
            ['img'=>'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=600&h=800&fit=crop','label'=>'Bundled & Bold'],
            ['img'=>'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=600&h=800&fit=crop','label'=>'Après Everything'],
        ],
    ];
    @endphp

    @foreach($looks as $seasonKey => $items)
    <div x-show="season === '{{ $seasonKey }}'" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">
        <div class="columns-2 md:columns-3 gap-4 space-y-4">
            @foreach($items as $i => $look)
            <div class="group relative break-inside-avoid rounded-2xl overflow-hidden cursor-pointer">
                <img src="{{ $look['img'] }}" alt="{{ $look['label'] }}"
                     class="w-full object-cover group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end p-4">
                    <span class="text-white font-black text-sm">{{ $look['label'] }}</span>
                </div>
            </div>
            @endforeach
        </div>

        <div class="text-center mt-10">
            <a href="{{ route('shop') }}" class="btn-primary-rect py-3.5 px-10">Shop This Season</a>
        </div>
    </div>
    @endforeach
</div>

{{-- Instagram strip --}}
<div class="bg-gray-50 border-t border-gray-100 py-12 mt-8">
    <div class="max-w-7xl mx-auto px-4 text-center mb-8">
        <p class="font-black text-xl">Follow Us <span class="text-[#E8401F]">@loco</span></p>
        <p class="text-gray-400 text-sm mt-1">Tag us to get featured</p>
    </div>
    <div class="flex overflow-x-auto gap-3 px-4 max-w-7xl mx-auto">
        @foreach([
            'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1487222477894-8943e31ef7b2?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=300&h=300&fit=crop',
            'https://images.unsplash.com/photo-1496747611176-843222e1e57c?w=300&h=300&fit=crop',
        ] as $src)
        <div class="w-40 h-40 rounded-2xl overflow-hidden shrink-0 bg-gray-200">
            <img src="{{ $src }}" alt="" class="w-full h-full object-cover hover:scale-110 transition-transform duration-300 cursor-pointer">
        </div>
        @endforeach
    </div>
</div>

@endsection
