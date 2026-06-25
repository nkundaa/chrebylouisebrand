@extends('layouts.app')
@section('title', 'Track Your Order')

@section('content')
@php
    $trackOrder = session('trackOrder');
@endphp
<div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-6 md:py-12">
    <h1 class="section-title font-black mb-1 dark:text-[#f5f5f5]">Track Your Order</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 md:mb-8">Enter your order number and phone to track your order.</p>

    @if(session('error'))
        <div class="mb-6 p-3 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-xs font-medium border border-red-100 dark:border-red-800">
            {{ session('error') }}
        </div>
    @endif

    <div class="flex flex-col lg:flex-row gap-8 md:gap-10">

        {{-- ── Left: Form + Timeline ──────────────────────────────────── --}}
        <div class="flex-1">
            <form action="{{ route('track') }}" method="POST" class="mb-8">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                            Order Number <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="order_number"
                               value="{{ old('order_number', $trackOrder['number'] ?? '') }}"
                               class="input-field @error('order_number') border-red-400 @enderror"
                               placeholder="e.g. A1B2C3D4">
                        @error('order_number')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                            Phone Number <span class="text-red-500">*</span>
                        </label>
                        <input type="tel" name="phone"
                               value="{{ old('phone', $trackOrder['phone'] ?? '') }}"
                               class="input-field @error('phone') border-red-400 @enderror"
                               placeholder="+250 7XX XXX XXX">
                        @error('phone')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
                <button type="submit" class="btn-primary py-3 px-8 text-xs">Track Order</button>
            </form>

            {{-- Timeline (shown after submit) --}}
            @if(session('tracked') && $trackOrder)
                <div class="border border-gray-100 dark:border-gray-800 p-5 md:p-6">
                    <div class="flex items-center justify-between mb-6">
                        <div>
                            <h2 class="font-black dark:text-[#f5f5f5]">Order #{{ $trackOrder['number'] }}</h2>
                            <p class="text-xs text-gray-400 mt-0.5">Placed on {{ $trackOrder['created_at'] }}</p>
                        </div>
                        <span class="text-xs font-semibold uppercase px-3 py-1 bg-gray-100 dark:bg-[#1a1a1a] dark:text-[#f5f5f5]">{{ $trackOrder['status'] }}</span>
                    </div>

                    <div>
                        @foreach($trackOrder['timeline'] as $i => $step)
                            <div class="flex gap-4">
                                <div class="flex flex-col items-center">
                                    <div class="w-8 h-8 rounded-full flex items-center justify-center shrink-0
                                        {{ $step['done'] ? 'bg-white text-black' : 'border-2 border-gray-700' }}">
                                        @if($step['done'])
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                            </svg>
                                        @else
                                            <div class="w-2 h-2 rounded-full bg-gray-200 dark:bg-gray-600"></div>
                                        @endif
                                    </div>
                                    @if($i < count($trackOrder['timeline']) - 1)
                                        <div class="w-0.5 h-10 md:h-12 {{ $step['done'] ? 'bg-white' : 'bg-gray-800' }}"></div>
                                    @endif
                                </div>
                                <div class="{{ $i < count($trackOrder['timeline']) - 1 ? 'pb-6 md:pb-10' : '' }}">
                                    <p class="font-semibold text-sm {{ ! $step['done'] ? 'text-gray-400' : 'dark:text-[#f5f5f5]' }}">
                                        {{ $step['label'] }}
                                    </p>
                                    <p class="text-xs text-gray-400 mt-0.5">{{ $step['date'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    {{-- Order Summary --}}
                    <div class="mt-8 pt-6 border-t border-gray-100 dark:border-gray-800">
                        <h3 class="font-bold text-sm mb-3 dark:text-[#f5f5f5]">Order Summary</h3>
                        <div class="space-y-2 mb-4">
                            @foreach($trackOrder['items'] as $item)
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 dark:text-gray-400 truncate pr-4">{{ $item['name'] }} × {{ $item['qty'] }}</span>
                                    <span class="font-semibold shrink-0 dark:text-[#f5f5f5]">{{ number_format($item['line_total'], 0, ',', '.') }} RWF</span>
                                </div>
                            @endforeach
                        </div>
                        <div class="space-y-1 border-t border-gray-100 dark:border-gray-800 pt-3">
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 dark:text-gray-400">Items ({{ $trackOrder['count'] }})</span>
                                <span class="font-semibold dark:text-[#f5f5f5]">{{ number_format($trackOrder['subtotal'], 0, ',', '.') }} RWF</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-500 dark:text-gray-400">Shipping</span>
                                <span class="font-semibold text-green-600 dark:text-green-400">Free</span>
                            </div>
                            <div class="flex justify-between border-t border-gray-100 dark:border-gray-800 pt-2">
                                <span class="font-bold dark:text-[#f5f5f5]">Total</span>
                                <span class="font-bold dark:text-[#f5f5f5]">{{ number_format($trackOrder['total'], 0, ',', '.') }} RWF</span>
                            </div>
                        </div>
                        <div class="mt-4 p-3 bg-green-50 dark:bg-green-900/30 flex items-center gap-3">
                            <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                            <p class="text-xs text-green-800 dark:text-green-400">Paid via {{ $trackOrder['payment_method'] }}</p>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        {{-- ── Right: Help ─────────────────────────────────────────────── --}}
        <div class="w-full lg:w-72 shrink-0">
            <div class="border border-gray-100 dark:border-gray-800 p-5 md:p-6">
                <h2 class="font-black mb-4 dark:text-[#f5f5f5]">Need Help?</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-4 leading-relaxed">
                    If you have questions about your order, reach out to our support team.
                </p>
                <div class="space-y-3">
                    <a href="https://wa.me/250788000000" target="_blank" class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors">
                        <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                        WhatsApp Support
                    </a>
                    <a href="{{ route('contact') }}" class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        Contact Form
                    </a>
                    <a href="{{ route('order.history') }}" class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                        Order History
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
