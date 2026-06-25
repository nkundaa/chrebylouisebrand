@extends('layouts.app')
@section('title', 'Corporate Gifting')

@section('content')

{{-- Hero --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
            <p class="text-sm font-semibold text-[#E8401F] uppercase tracking-widest mb-4">For Businesses</p>
            <h1 class="text-5xl md:text-6xl font-black leading-none mb-6">Corporate Gifting</h1>
            <p class="text-xl text-gray-500 mb-8">Thoughtful gifts for your team, clients, and partners. Elevate your brand with LOCO.</p>
            <a href="{{ route('contact') }}" class="btn-primary-rect py-3.5 px-8">Get Started</a>
        </div>
        <div class="rounded-3xl overflow-hidden aspect-[4/3]">
            <img src="https://images.unsplash.com/photo-1607082348824-0a96f2a4b9da?w=800&h=600&fit=crop"
                 alt="Corporate gifting" class="w-full h-full object-cover">
        </div>
    </div>
</div>

{{-- Features --}}
<div class="bg-gray-50 border-y border-gray-100 py-16 mb-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach([
                ['icon'=>'M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z','title'=>'Custom Options','desc'=>'Personalize gifts with your brand logo, custom packaging, and curated selections tailored to your recipients.'],
                ['icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z','title'=>'Bulk Discounts','desc'=>'Save more on larger orders. Tiered pricing ensures you get the best value whether ordering 10 or 10,000 gifts.'],
                ['icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4','title'=>'Easy Ordering','desc'=>'Dedicated account manager, streamlined ordering portal, and flexible delivery options to make the process effortless.'],
            ] as $feature)
            <div class="text-center">
                <div class="w-16 h-16 bg-white border border-gray-100 rounded-2xl flex items-center justify-center mx-auto mb-5 shadow-sm">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $feature['icon'] }}"/></svg>
                </div>
                <h3 class="font-black text-lg mb-3">{{ $feature['title'] }}</h3>
                <p class="text-gray-500 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Tiers --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    <h2 class="text-3xl font-black text-center mb-10">Gifting Tiers</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach([
            ['name'=>'Starter','units'=>'10–49 units','discount'=>'5% off','color'=>'border-gray-200','btn'=>'btn-secondary'],
            ['name'=>'Business','units'=>'50–499 units','discount'=>'12% off','color'=>'border-black ring-1 ring-black','btn'=>'btn-primary-rect'],
            ['name'=>'Enterprise','units'=>'500+ units','discount'=>'Custom pricing','color'=>'border-gray-200','btn'=>'btn-secondary'],
        ] as $tier)
        <div class="border-2 {{ $tier['color'] }} rounded-3xl p-8 text-center">
            <p class="font-black text-xl mb-2">{{ $tier['name'] }}</p>
            <p class="text-gray-500 text-sm mb-4">{{ $tier['units'] }}</p>
            <p class="text-3xl font-black text-[#E8401F] mb-6">{{ $tier['discount'] }}</p>
            <a href="{{ route('contact') }}" class="{{ $tier['btn'] }} py-3 px-8 w-full block text-center">Get in Touch</a>
        </div>
        @endforeach
    </div>
</div>

{{-- CTA --}}
<div class="bg-[#111111] py-16 text-center px-4">
    <p class="text-white font-black text-3xl mb-4">Ready to get started?</p>
    <p class="text-gray-400 mb-8">Our team is here to help you create the perfect gift experience.</p>
    <a href="{{ route('contact') }}" class="inline-block bg-white text-black px-10 py-3.5 rounded-xl font-semibold hover:bg-gray-200 transition-colors">Contact Sales</a>
</div>

@endsection
