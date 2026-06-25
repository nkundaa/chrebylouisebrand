@extends('layouts.app')
@section('title', 'My Orders')

@section('content')

<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">
    <div class="flex items-center justify-between mb-10">
        <div>
            <h1 class="text-4xl font-black mb-1">My Orders</h1>
            <p class="text-gray-400 text-sm">Track and manage your orders.</p>
        </div>
        <a href="{{ route('shop') }}" class="btn-secondary py-2.5 px-5 text-sm">Continue Shopping</a>
    </div>

    {{-- Filter tabs --}}
    <div x-data="{ status: 'all' }" >
        <div class="flex items-center gap-1 border-b border-gray-100 mb-8 overflow-x-auto">
            @foreach(['all'=>'All Orders','processing'=>'Processing','shipped'=>'Shipped','delivered'=>'Delivered','cancelled'=>'Cancelled'] as $key=>$label)
            <button @click="status = '{{ $key }}'"
                    class="pb-3 px-4 text-sm font-semibold whitespace-nowrap relative transition-colors"
                    :class="status === '{{ $key }}' ? 'text-black' : 'text-gray-400 hover:text-gray-600'">
                {{ $label }}
                <span x-show="status === '{{ $key }}'" class="absolute bottom-0 left-0 right-0 h-0.5 bg-black rounded-full"></span>
            </button>
            @endforeach
        </div>

        @php
        $mockOrders = [
            ['number'=>'#12345','date'=>'May 15, 2024','items'=>3,'total'=>154,'status'=>'delivered','statusColor'=>'text-green-600 bg-green-50'],
            ['number'=>'#12344','date'=>'May 10, 2024','items'=>1,'total'=>79,'status'=>'shipped','statusColor'=>'text-blue-600 bg-blue-50'],
            ['number'=>'#12343','date'=>'Apr 28, 2024','items'=>2,'total'=>120,'status'=>'processing','statusColor'=>'text-orange-600 bg-orange-50'],
            ['number'=>'#12342','date'=>'Apr 10, 2024','items'=>1,'total'=>45,'status'=>'delivered','statusColor'=>'text-green-600 bg-green-50'],
            ['number'=>'#12341','date'=>'Mar 25, 2024','items'=>4,'total'=>210,'status'=>'delivered','statusColor'=>'text-green-600 bg-green-50'],
            ['number'=>'#12340','date'=>'Mar 5, 2024','items'=>1,'total'=>39,'status'=>'cancelled','statusColor'=>'text-red-600 bg-red-50'],
        ];
        @endphp

        <div class="space-y-4">
            @foreach($mockOrders as $order)
            <div class="border border-gray-100 rounded-2xl overflow-hidden"
                 x-show="status === 'all' || status === '{{ $order['status'] }}'">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between px-6 py-4 bg-gray-50 border-b border-gray-100 gap-3">
                    <div class="flex items-center gap-4 flex-wrap">
                        <span class="font-black text-sm">Order {{ $order['number'] }}</span>
                        <span class="text-xs text-gray-400">{{ $order['date'] }}</span>
                        <span class="text-xs font-semibold {{ $order['statusColor'] }} px-2.5 py-1 rounded-full capitalize">{{ $order['status'] }}</span>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-bold">${{ $order['total'] }}.00</span>
                        <a href="{{ route('track-order') }}" class="text-xs font-semibold text-[#E8401F] hover:underline">View Order →</a>
                    </div>
                </div>
                <div class="px-6 py-4 flex items-center gap-4">
                    <div class="flex -space-x-2">
                        @for($i = 0; $i < min($order['items'], 3); $i++)
                        <div class="w-10 h-12 rounded-lg bg-gradient-to-br from-orange-200 to-red-200 border-2 border-white overflow-hidden">
                            <img src="https://images.unsplash.com/photo-1551698618-1dfe5d97d256?w=80&h=96&fit=crop" alt="" class="w-full h-full object-cover">
                        </div>
                        @endfor
                        @if($order['items'] > 3)
                        <div class="w-10 h-12 rounded-lg bg-gray-100 border-2 border-white flex items-center justify-center text-xs font-bold text-gray-500">+{{ $order['items'] - 3 }}</div>
                        @endif
                    </div>
                    <div>
                        <p class="text-sm text-gray-500">{{ $order['items'] }} {{ Str::plural('item', $order['items']) }}</p>
                        @if($order['status'] === 'shipped')
                        <p class="text-xs text-blue-500 font-semibold mt-0.5">Estimated delivery: May 16, 2024</p>
                        @elseif($order['status'] === 'processing')
                        <p class="text-xs text-orange-500 font-semibold mt-0.5">Being prepared for shipment</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        {{-- Empty state --}}
        <div x-show="status !== 'all' && !['processing','shipped','delivered','cancelled'].includes(status)" class="text-center py-20">
            <p class="text-gray-400">No orders found.</p>
        </div>
    </div>
</div>

@endsection
