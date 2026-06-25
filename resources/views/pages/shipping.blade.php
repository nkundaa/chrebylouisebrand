@extends('layouts.app')
@section('title', 'Shipping & Returns')

@section('content')

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">
    <h1 class="text-5xl font-black mb-3">Shipping & Returns</h1>
    <p class="text-gray-500 mb-10">Fast, reliable, and convenient.</p>

    <div x-data="{ tab: 'shipping' }">
        {{-- Tabs --}}
        <div class="flex border-b border-gray-100 mb-10">
            @foreach(['shipping'=>'Shipping','returns'=>'Returns','exchanges'=>'Exchanges'] as $key=>$label)
            <button @click="tab = '{{ $key }}'"
                    class="flex-1 pb-3 text-sm font-semibold relative transition-colors"
                    :class="tab === '{{ $key }}' ? 'text-black' : 'text-gray-400 hover:text-gray-600'">
                {{ $label }}
                <span x-show="tab === '{{ $key }}'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-black rounded-full"></span>
            </button>
            @endforeach
        </div>

        {{-- Shipping --}}
        <div x-show="tab === 'shipping'">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-10">
                @foreach([
                    ['icon'=>'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4','title'=>'Free Shipping','desc'=>'On orders over $75'],
                    ['icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Standard Shipping','desc'=>'3–5 business days'],
                    ['icon'=>'M13 10V3L4 14h7v7l9-11h-7z','title'=>'Express Shipping','desc'=>'1–2 business days'],
                    ['icon'=>'M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945','title'=>'International','desc'=>'Duties and taxes may apply'],
                ] as $opt)
                <div class="bg-gray-50 rounded-2xl p-5 text-center border border-gray-100">
                    <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center mx-auto mb-3 shadow-sm">
                        <svg class="w-5 h-5 text-[#E8401F]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $opt['icon'] }}"/></svg>
                    </div>
                    <p class="font-black text-sm mb-1">{{ $opt['title'] }}</p>
                    <p class="text-xs text-gray-400">{{ $opt['desc'] }}</p>
                </div>
                @endforeach
            </div>

            <div class="border border-gray-100 rounded-2xl overflow-hidden mb-8">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="text-left px-6 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Method</th>
                            <th class="text-left px-6 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Time</th>
                            <th class="text-left px-6 py-3 font-semibold text-gray-500 text-xs uppercase tracking-wide">Cost</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach([
                            ['Standard Shipping','3–5 business days','$5.00 (Free over $75)'],
                            ['Express Shipping','1–2 business days','$15.00'],
                            ['Next Day Delivery','Next business day','$25.00'],
                            ['International Standard','7–14 business days','From $20.00'],
                        ] as [$method,$time,$cost])
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 font-medium">{{ $method }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $time }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $cost }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="bg-[#EAF0E8] rounded-2xl p-6">
                <p class="font-black mb-2">Order Tracking</p>
                <p class="text-sm text-gray-600 mb-3">Track your order every step of the way. You'll receive a tracking link via email once your order ships.</p>
                <a href="{{ route('track-order') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-[#1A8D3D] hover:underline">
                    Track an order →
                </a>
            </div>
        </div>

        {{-- Returns --}}
        <div x-show="tab === 'returns'">
            <div class="flex items-start gap-4 bg-[#EAF0E8] rounded-2xl p-6 mb-8">
                <div class="w-10 h-10 bg-[#1A8D3D] rounded-xl flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="font-black text-base">30-Day Returns</p>
                    <p class="text-sm text-gray-600 mt-1">Return eligible items within 30 days of delivery for a full refund to your original payment method.</p>
                </div>
            </div>

            <div class="space-y-4 mb-8">
                @foreach([
                    ['01','Start your return','Visit your order history and select the item(s) you want to return. Choose your return reason.'],
                    ['02','Print your label','We\'ll email you a pre-paid return shipping label. Print it and attach it to your package.'],
                    ['03','Drop off your package','Drop it off at any authorized carrier location. Keep your tracking number.'],
                    ['04','Get your refund','Once we receive and inspect your return, your refund will be processed within 3–5 business days.'],
                ] as [$num,$title,$desc])
                <div class="flex gap-4 items-start">
                    <div class="w-8 h-8 bg-[#111111] rounded-full flex items-center justify-center shrink-0 text-white text-xs font-black">{{ $num }}</div>
                    <div>
                        <p class="font-bold text-sm mb-1">{{ $title }}</p>
                        <p class="text-sm text-gray-500">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="border border-red-100 bg-red-50 rounded-2xl p-5 text-sm">
                <p class="font-semibold text-red-700 mb-2">Non-returnable items</p>
                <p class="text-red-600">Final sale items, underwear/swimwear, and items that have been worn, washed, or damaged after delivery are not eligible for returns.</p>
            </div>
        </div>

        {{-- Exchanges --}}
        <div x-show="tab === 'exchanges'">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                @foreach([
                    ['icon'=>'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15','title'=>'Easy Process','desc'=>'Start your exchange online in a few clicks.'],
                    ['icon'=>'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Quick Turnaround','desc'=>'New item ships within 1–2 business days of receiving your return.'],
                    ['icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Refunds','desc'=>'Return your original payment method within 3–5 business days.'],
                ] as $ex)
                <div class="bg-gray-50 rounded-2xl p-6 text-center border border-gray-100">
                    <div class="w-12 h-12 bg-white rounded-xl flex items-center justify-center mx-auto mb-4 shadow-sm">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $ex['icon'] }}"/></svg>
                    </div>
                    <p class="font-black text-sm mb-2">{{ $ex['title'] }}</p>
                    <p class="text-xs text-gray-400 leading-relaxed">{{ $ex['desc'] }}</p>
                </div>
                @endforeach
            </div>

            <div class="bg-gray-50 rounded-2xl p-6">
                <p class="font-black mb-3">How to Exchange</p>
                <p class="text-sm text-gray-500 mb-4">To exchange an item for a different size or color, simply initiate a return for the original item and place a new order for the item you want. If your new order qualifies for free shipping, no extra charge applies.</p>
                <a href="{{ route('contact') }}" class="inline-flex items-center gap-1 text-sm font-semibold hover:underline">
                    Need help? Contact us →
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
