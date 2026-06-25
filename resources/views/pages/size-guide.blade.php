@extends('layouts.app')
@section('title', 'Size Guide')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-black mb-2 text-white">Size Guide</h1>
    <p class="text-gray-400 mb-8">Find your perfect fit with our size chart.</p>

    <div x-data="{ unit: 'in', cat: 'tshirts' }" class="mb-8">

        {{-- Category + unit toggles --}}
        <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-6">
            <div class="flex items-center gap-2">
                @foreach(['tshirts'=>'T-Shirts','pants'=>'Pants','hats'=>'Hats','necklaces'=>'Necklaces'] as $key=>$label)
                <button @click="cat = '{{ $key }}'"
                        class="px-4 py-2 rounded-full text-sm font-semibold transition-colors"
                        :class="cat === '{{ $key }}' ? 'bg-white text-black' : 'border border-gray-700 hover:border-white text-white'">{{ $label }}</button>
                @endforeach
            </div>
            <div class="flex items-center gap-2 sm:ml-auto" x-show="cat !== 'hats' && cat !== 'necklaces'">
                <button @click="unit = 'in'"
                        class="px-4 py-2 rounded-full text-sm font-semibold transition-colors"
                        :class="unit === 'in' ? 'bg-white text-black' : 'border border-gray-700 hover:border-white text-white'">Inches</button>
                <button @click="unit = 'cm'"
                        class="px-4 py-2 rounded-full text-sm font-semibold transition-colors"
                        :class="unit === 'cm' ? 'bg-white text-black' : 'border border-gray-700 hover:border-white text-white'">CM</button>
            </div>
        </div>

        {{-- T-Shirts --}}
        <div x-show="cat === 'tshirts'">
            <div x-show="unit === 'in'">
                <h2 class="font-black text-base mb-3">T-Shirts — Inches</h2>
                <div class="overflow-x-auto rounded-xl border border-gray-800 mb-8">
                    <table class="w-full text-sm">
                        <thead class="bg-[#1a1a1a]">
                            <tr>@foreach(['Size','Chest','Waist','Hip'] as $h)<th class="px-5 py-3 text-left font-semibold text-xs uppercase tracking-wide text-gray-400">{{ $h }}</th>@endforeach</tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach([['XS','32-33','24-25','34-35'],['S','34-35','26-27','36-37'],['M','36-37','28-29','38-39'],['L','38-40','30-32','40-42'],['XL','41-43','33-35','43-45']] as $r)
                            <tr class="hover:bg-[#1a1a1a]"><td class="px-5 py-3.5 font-bold text-white">{{ $r[0] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[1] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[2] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[3] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div x-show="unit === 'cm'">
                <h2 class="font-black text-base mb-3 text-white">T-Shirts — CM</h2>
                <div class="overflow-x-auto rounded-xl border border-gray-800 mb-8">
                    <table class="w-full text-sm">
                        <thead class="bg-[#1a1a1a]">
                            <tr>@foreach(['Size','Chest','Waist','Hip'] as $h)<th class="px-5 py-3 text-left font-semibold text-xs uppercase tracking-wide text-gray-400">{{ $h }}</th>@endforeach</tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach([['XS','81-84','61-64','86-89'],['S','86-89','66-69','91-94'],['M','91-94','71-74','97-99'],['L','97-102','76-81','102-107'],['XL','104-109','84-89','109-114']] as $r)
                            <tr class="hover:bg-[#1a1a1a]"><td class="px-5 py-3.5 font-bold text-white">{{ $r[0] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[1] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[2] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[3] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Pants --}}
        <div x-show="cat === 'pants'">
            <div x-show="unit === 'in'">
                <h2 class="font-black text-base mb-3 text-white">Pants — Inches (Waist)</h2>
                <div class="overflow-x-auto rounded-xl border border-gray-800 mb-8">
                    <table class="w-full text-sm">
                        <thead class="bg-[#1a1a1a]">
                            <tr>@foreach(['Waist','Hip','Inseam'] as $h)<th class="px-5 py-3 text-left font-semibold text-xs uppercase tracking-wide text-gray-400">{{ $h }}</th>@endforeach</tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach([['28','34-35','29'],['30','36-37','30'],['32','38-39','30'],['34','40-42','31'],['36','43-45','31'],['38','46-49','31']] as $r)
                            <tr class="hover:bg-[#1a1a1a]"><td class="px-5 py-3.5 font-bold text-white">{{ $r[0] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[1] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[2] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            <div x-show="unit === 'cm'">
                <h2 class="font-black text-base mb-3 text-white">Pants — CM (Waist)</h2>
                <div class="overflow-x-auto rounded-xl border border-gray-800 mb-8">
                    <table class="w-full text-sm">
                        <thead class="bg-[#1a1a1a]">
                            <tr>@foreach(['Waist','Hip','Inseam'] as $h)<th class="px-5 py-3 text-left font-semibold text-xs uppercase tracking-wide text-gray-400">{{ $h }}</th>@endforeach</tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @foreach([['28','71-76','76'],['30','76-81','76'],['32','81-86','76'],['34','86-91','79'],['36','91-97','79'],['38','97-104','79']] as $r)
                            <tr class="hover:bg-[#1a1a1a]"><td class="px-5 py-3.5 font-bold text-white">{{ $r[0] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[1] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[2] }}</td></tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Hats --}}
        <div x-show="cat === 'hats'">
            <h2 class="font-black text-base mb-3 text-white">Hats — One Size</h2>
            <div class="overflow-x-auto rounded-xl border border-gray-800 mb-8">
                <table class="w-full text-sm">
                    <thead class="bg-[#1a1a1a]">
                        <tr>@foreach(['Size','Head Circumference','Fit'] as $h)<th class="px-5 py-3 text-left font-semibold text-xs uppercase tracking-wide text-gray-400">{{ $h }}</th>@endforeach</tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        <tr class="hover:bg-[#1a1a1a]"><td class="px-5 py-3.5 font-bold text-white">One Size</td><td class="px-5 py-3.5 text-gray-400">56–60 cm / 22–24"</td><td class="px-5 py-3.5 text-gray-400">Adjustable snapback / stretch fit</td></tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Necklaces --}}
        <div x-show="cat === 'necklaces'">
            <h2 class="font-black text-base mb-3 text-white">Necklace Lengths</h2>
            <div class="overflow-x-auto rounded-xl border border-gray-800 mb-8">
                <table class="w-full text-sm">
                    <thead class="bg-[#1a1a1a]">
                        <tr>@foreach(['Length','Position','Best For'] as $h)<th class="px-5 py-3 text-left font-semibold text-xs uppercase tracking-wide text-gray-400">{{ $h }}</th>@endforeach</tr>
                    </thead>
                    <tbody class="divide-y divide-gray-800">
                        @foreach([['18"','Choker / Collar','Fits snugly around the neck'],['20"','Classic','Sits at the collarbone'],['22"','Matinee','Hits the upper chest'],['24"','Long','Drops below the chest']] as $r)
                        <tr class="hover:bg-[#1a1a1a]"><td class="px-5 py-3.5 font-bold text-white">{{ $r[0] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[1] }}</td><td class="px-5 py-3.5 text-gray-400">{{ $r[2] }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- How to Measure --}}
    <div class="flex flex-col md:flex-row gap-8 bg-[#1a1a1a] rounded-2xl p-8">
        <div class="flex-1">
            <h2 class="font-black text-lg mb-4 text-white">How to Measure</h2>
            <div class="space-y-4">
                @foreach([
                    ['Chest / Bust', 'Measure around the fullest part of your chest, keeping the tape parallel to the floor.'],
                    ['Waist', 'Measure around your natural waistline, the narrowest part of your torso.'],
                    ['Hip', 'Measure around the fullest part of your hips, usually about 8 inches below your waist.'],
                ] as $tip)
                <div>
                    <p class="font-bold text-sm text-white">{{ $tip[0] }}</p>
                    <p class="text-sm text-gray-400 leading-relaxed">{{ $tip[1] }}</p>
                </div>
                @endforeach
            </div>
        </div>
        <div class="w-full md:w-56 rounded-2xl overflow-hidden bg-gradient-to-br from-orange-300 to-red-400">
            <img src="https://images.unsplash.com/photo-1518459031867-a89b944bffe4?w=400&h=500&fit=crop"
                 alt="How to measure" class="w-full h-full object-cover mix-blend-multiply opacity-80">
        </div>
    </div>
</div>
@endsection
