@extends('layouts.app')
@section('title', 'Press')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">

    {{-- Header --}}
    <div class="mb-12">
        <h1 class="text-5xl font-black mb-3">Press</h1>
        <p class="text-gray-500 text-lg">News, features, and media resources.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">

        {{-- Sidebar tabs --}}
        <div x-data="{ tab: 'releases' }" class="lg:col-span-1">
            <nav class="space-y-1 mb-8">
                @foreach(['releases'=>'Press Releases','media'=>'Media Kit','inquiries'=>'Press Inquiries'] as $key=>$label)
                <button @click="tab = '{{ $key }}'"
                        class="w-full text-left px-4 py-3 rounded-xl text-sm font-semibold transition-colors"
                        :class="tab === '{{ $key }}' ? 'bg-[#111111] text-white' : 'text-gray-500 hover:bg-gray-50'">
                    {{ $label }}
                </button>
                @endforeach
            </nav>

            {{-- Media Kit Assets --}}
            <div class="bg-gray-50 rounded-2xl p-5">
                <p class="text-sm font-bold mb-3">Quick Downloads</p>
                @foreach(['Brand Logo Pack','Press Kit PDF','Brand Guidelines'] as $asset)
                <a href="#" class="flex items-center gap-2 text-sm text-gray-500 hover:text-black py-2 transition-colors group">
                    <svg class="w-4 h-4 group-hover:text-[#E8401F] transition-colors" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    {{ $asset }}
                </a>
                @endforeach
            </div>
        </div>

        {{-- Content --}}
        <div class="lg:col-span-2">
            @php
            $releases = [
                ['date'=>'May 20, 2024','title'=>'LOCO Launches Summer \'24 Collection','href'=>'#'],
                ['date'=>'April 15, 2024','title'=>'LOCO Partners with Green Threads Initiative','href'=>'#'],
                ['date'=>'March 10, 2024','title'=>'LOCO Opens New Store in SoHo','href'=>'#'],
                ['date'=>'February 28, 2024','title'=>'LOCO Named "Most Sustainable Brand 2024"','href'=>'#'],
                ['date'=>'January 15, 2024','title'=>'LOCO Hits 1 Million Customers Worldwide','href'=>'#'],
            ];
            @endphp

            <div class="space-y-0 border border-gray-100 rounded-2xl overflow-hidden divide-y divide-gray-100">
                @foreach($releases as $release)
                <a href="{{ $release['href'] }}" class="flex items-center justify-between px-6 py-5 hover:bg-gray-50 transition-colors group">
                    <div>
                        <p class="text-xs text-gray-400 mb-1">{{ $release['date'] }}</p>
                        <p class="font-semibold text-sm group-hover:underline">{{ $release['title'] }}</p>
                    </div>
                    <svg class="w-5 h-5 text-gray-300 group-hover:text-black transition-colors shrink-0 ml-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5l7 7-7 7"/></svg>
                </a>
                @endforeach
            </div>

            <div class="mt-8">
                <a href="#" class="inline-flex items-center gap-2 text-sm font-semibold hover:gap-3 transition-all">
                    View All Press Releases
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>

            {{-- Contact for press --}}
            <div class="mt-10 bg-[#111111] rounded-2xl p-8 text-white">
                <h3 class="font-black text-lg mb-2">Press Inquiries</h3>
                <p class="text-gray-400 text-sm mb-4">For interviews, product samples, or partnership inquiries, reach out to our press team.</p>
                <a href="{{ route('contact') }}" class="inline-block bg-white text-black px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-gray-100 transition-colors">Contact Press Team</a>
            </div>
        </div>
    </div>
</div>

@endsection
