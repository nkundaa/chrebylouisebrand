@extends('layouts.app')
@section('title', 'Store Locator')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-black mb-2">Store Locator</h1>
    <p class="text-gray-500 mb-8">Find a store near you.</p>

    <div class="flex flex-col lg:flex-row gap-8">

        {{-- Search + List --}}
        <div class="w-full lg:w-80 shrink-0">
            <div class="flex gap-2 mb-6">
                <input type="text" placeholder="Enter your location" class="input-field flex-1">
                <button class="btn-primary-rect py-3 px-4 text-sm">Search</button>
            </div>

            <div class="space-y-3">
                @foreach([
                    ['name' => 'Loco SoHo', 'address' => '123 Broadway, New York, NY 10012', 'dist' => '0.5 mi'],
                    ['name' => 'Loco Williamsburg', 'address' => '247 Bedford Ave, Brooklyn, NY 11211', 'dist' => '2.5 mi'],
                    ['name' => 'Loco Fifth Avenue', 'address' => '611 5th Ave, New York, NY 10022', 'dist' => '2.7 mi'],
                ] as $store)
                    <div class="border border-gray-100 rounded-2xl p-4 hover:border-gray-300 cursor-pointer transition-colors">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-bold text-sm">{{ $store['name'] }}</p>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $store['address'] }}</p>
                            </div>
                            <div class="flex items-center gap-1 shrink-0">
                                <svg class="w-3.5 h-3.5 text-[#E8401F]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"/></svg>
                                <span class="text-xs text-gray-400">{{ $store['dist'] }}</span>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Map Placeholder --}}
        <div class="flex-1 min-h-[400px] rounded-2xl overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200 relative">
            <div class="absolute inset-0 flex items-center justify-center">
                <div class="text-center text-gray-400">
                    <svg class="w-16 h-16 mx-auto mb-3 opacity-30" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 20l-5.447-2.724A1 1 0 013 16.382V5.618a1 1 0 011.447-.894L9 7m0 13l6-3m-6 3V7m6 10l4.553 2.276A1 1 0 0021 18.382V7.618a1 1 0 00-.553-.894L15 4m0 13V4m0 0L9 7"/></svg>
                    <p class="text-sm font-semibold">Map View</p>
                    <p class="text-xs mt-1">Integrate Google Maps here</p>
                </div>
            </div>
            {{-- Mock pin dots --}}
            <div class="absolute top-1/3 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                <div class="w-5 h-5 bg-[#E8401F] rounded-full border-2 border-white shadow-lg animate-ping absolute"></div>
                <div class="w-5 h-5 bg-[#E8401F] rounded-full border-2 border-white shadow-lg relative"></div>
            </div>
            <div class="absolute top-1/2 left-1/3">
                <div class="w-4 h-4 bg-[#111111] rounded-full border-2 border-white shadow-md"></div>
            </div>
            <div class="absolute top-2/3 left-2/3">
                <div class="w-4 h-4 bg-[#111111] rounded-full border-2 border-white shadow-md"></div>
            </div>
        </div>
    </div>
</div>
@endsection
