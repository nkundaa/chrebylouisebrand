@extends('layouts.app')
@section('title', 'Sustainability')

@section('content')

{{-- Hero --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-16">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <div>
            <p class="text-sm font-semibold text-[#E8401F] uppercase tracking-widest mb-4">Our Commitment</p>
            <h1 class="text-5xl md:text-6xl font-black leading-none mb-6">Sustainability</h1>
            <p class="text-2xl text-gray-400 font-light mb-4">Better choices today,<br>a better tomorrow.</p>
            <p class="text-gray-500 leading-relaxed mb-8">At LOCO, sustainability is not just a value — it's embedded in every decision we make, from the materials we source to the way we ship our products.</p>
            <a href="#journey" class="inline-flex items-center gap-2 text-sm font-semibold hover:gap-3 transition-all">
                Learn more about our journey
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>
        <div class="rounded-3xl overflow-hidden aspect-[4/5]">
            <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=800&h=1000&fit=crop"
                 alt="Sustainability" class="w-full h-full object-cover">
        </div>
    </div>
</div>

{{-- Pillars --}}
<div class="bg-gray-50 border-y border-gray-100 py-16 mb-16" id="journey">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-black text-center mb-12">Our Pillars</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach([
                ['icon'=>'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Sustainable Materials','desc'=>'We use eco-friendly fabrics whenever possible — organic cotton, recycled polyester, and natural dyes.'],
                ['icon'=>'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z','title'=>'Ethical Production','desc'=>'We partner with factories that value people and the planet. Fair wages, safe working conditions, always.'],
                ['icon'=>'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16','title'=>'Less Waste','desc'=>"We're committed to reducing our environmental impact through smarter packaging and reduced overproduction."],
                ['icon'=>'M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10','title'=>'Carbon Offset','desc'=>'We offset 100% of shipping emissions and are working toward full carbon neutrality by 2026.'],
            ] as $pillar)
            <div class="bg-white rounded-2xl p-6 border border-gray-100">
                <div class="w-12 h-12 bg-[#EAF0E8] rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-[#1A8D3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $pillar['icon'] }}"/></svg>
                </div>
                <h3 class="font-black text-base mb-2">{{ $pillar['title'] }}</h3>
                <p class="text-sm text-gray-500 leading-relaxed">{{ $pillar['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Stats --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-16">
    <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
        @foreach([['60%','Recycled Materials'],['100%','Carbon-Neutral Shipping'],['30+','Ethical Factory Partners'],['2026','Full Carbon Neutrality Goal']] as [$num,$label])
        <div class="text-center">
            <p class="text-4xl md:text-5xl font-black text-[#1A8D3D] mb-2">{{ $num }}</p>
            <p class="text-sm text-gray-500">{{ $label }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- CTA --}}
<div class="bg-[#EAF0E8] py-16 mb-0">
    <div class="max-w-xl mx-auto px-4 text-center">
        <h2 class="text-3xl font-black mb-4">Join the Movement</h2>
        <p class="text-gray-600 mb-8">Every purchase you make supports our mission for a greener fashion future.</p>
        <a href="{{ route('shop') }}" class="btn-primary-rect py-3.5 px-10">Shop Consciously</a>
    </div>
</div>

@endsection
