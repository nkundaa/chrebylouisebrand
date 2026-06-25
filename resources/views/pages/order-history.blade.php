@extends('layouts.app')
@section('title', 'Order History')

@section('content')
@php
    $customerOrders = session('customerOrders', []);
    $customerPhone  = session('customerPhone', '');
@endphp
<div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-6 md:py-12">
    <h1 class="section-title font-black mb-1 dark:text-[#f5f5f5]">Order History</h1>
    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6 md:mb-8">Enter your phone number to view your past orders.</p>

    @if(session('error'))
        <div class="mb-6 p-3 bg-red-50 dark:bg-red-900/30 text-red-700 dark:text-red-400 text-xs font-medium border border-red-100 dark:border-red-800">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('order.lookup') }}" method="POST" class="mb-8 max-w-md">
        @csrf
        <div class="flex gap-3">
            <div class="flex-1">
                <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                    Phone Number
                </label>
                <input type="tel" name="phone" value="{{ old('phone', $customerPhone) }}"
                       class="input-field" placeholder="+250 7XX XXX XXX" required>
            </div>
            <div class="self-end">
                <button type="submit" class="btn-primary py-3 px-5 text-xs">Look Up</button>
            </div>
        </div>
    </form>

    @if(session('lookedUp') && count($customerOrders) > 0)
        <div class="space-y-4">
            @foreach($customerOrders as $order)
                <div class="border border-gray-100 dark:border-gray-800 p-4 md:p-5">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                        <div>
                            <a href="{{ route('track-order') }}?number={{ $order['order_number'] }}&phone={{ urlencode($customerPhone) }}"
                               class="font-bold hover:underline dark:text-[#f5f5f5]">
                                Order #{{ $order['order_number'] }}
                            </a>
                            <p class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($order['created_at'])->format('M d, Y \a\t h:i A') }}</p>
                        </div>
                        <span class="text-xs font-semibold uppercase px-3 py-1 bg-gray-100 dark:bg-[#1a1a1a] dark:text-[#f5f5f5] w-fit">{{ $order['status'] }}</span>
                    </div>

                    <div class="space-y-1.5 mb-3">
                        @foreach(array_slice($order['items'], 0, 3) as $item)
                            <div class="flex justify-between text-sm">
                                <span class="text-gray-600 dark:text-gray-400 truncate pr-4">{{ $item['name'] }} × {{ $item['qty'] }}</span>
                                <span class="font-semibold shrink-0 dark:text-[#f5f5f5]">{{ number_format($item['line_total'], 0, ',', '.') }} RWF</span>
                            </div>
                        @endforeach
                        @if(count($order['items']) > 3)
                            <p class="text-xs text-gray-400">+{{ count($order['items']) - 3 }} more item(s)</p>
                        @endif
                    </div>

                    <div class="flex items-center justify-between border-t border-gray-100 dark:border-gray-800 pt-3">
                        <span class="font-bold dark:text-[#f5f5f5]">{{ number_format($order['total'], 0, ',', '.') }} RWF</span>
                        <a href="{{ route('track-order') }}?number={{ $order['order_number'] }}&phone={{ urlencode($customerPhone) }}"
                           class="text-xs font-medium underline text-gray-500 dark:text-gray-400 hover:text-black dark:hover:text-white transition-colors">
                            Track Order →
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
