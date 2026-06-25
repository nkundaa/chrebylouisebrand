@extends('admin.layout')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Total Products</p>
        <p class="text-3xl font-bold font-display">{{ $totalProducts }}</p>
    </div>
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">In Stock</p>
        <p class="text-3xl font-bold font-display text-green-600">{{ $totalStock }}</p>
    </div>
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">New Arrivals</p>
        <p class="text-3xl font-bold font-display">{{ $newArrivals }}</p>
    </div>
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Best Sellers</p>
        <p class="text-3xl font-bold font-display">{{ $bestSellers }}</p>
    </div>
</div>

{{-- Visitor / Order Stats --}}
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Orders This Week</p>
        <p class="text-2xl font-bold font-display">{{ $ordersWeekCount }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ number_format($ordersWeekRevenue, 0, ',', '.') }} RWF revenue</p>
    </div>
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Orders This Month</p>
        <p class="text-2xl font-bold font-display">{{ $ordersMonthCount }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ number_format($ordersMonthRevenue, 0, ',', '.') }} RWF revenue</p>
    </div>
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Total Orders</p>
        <p class="text-2xl font-bold font-display">{{ $totalOrders }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ number_format($totalRevenue, 0, ',', '.') }} RWF total</p>
    </div>
    <div class="bg-white p-4 border border-gray-100">
        <p class="text-xs text-gray-400 uppercase tracking-wide font-semibold mb-1">Customers This Month</p>
        <p class="text-2xl font-bold font-display">{{ $customersMonth }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ $customersWeek }} this week · {{ $totalCustomers }} total</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    {{-- Categories breakdown --}}
    <div class="bg-white p-6 border border-gray-100">
        <h2 class="font-bold font-display mb-4">Products by Category</h2>
        <div class="space-y-3">
            @foreach($categories as $cat => $count)
                <div class="flex items-center justify-between text-sm">
                    <span class="capitalize">{{ $cat }}</span>
                    <span class="font-semibold">{{ $count }}</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Recent Orders --}}
    <div class="bg-white p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold font-display">Recent Orders</h2>
            <span class="text-xs text-gray-400">Last 5</span>
        </div>
        @if($recentOrders->count() > 0)
            <div class="space-y-3">
                @foreach($recentOrders as $o)
                    <div class="flex items-center justify-between text-sm">
                        <div class="min-w-0 flex-1">
                            <span class="font-medium truncate block">#{{ $o->order_number }}</span>
                            <span class="text-xs text-gray-400">{{ $o->customer_name }} · {{ $o->customer_phone }}</span>
                        </div>
                        <div class="text-right shrink-0 ml-2">
                            <span class="font-semibold block">{{ number_format($o->total, 0, ',', '.') }} RWF</span>
                            <span class="text-xs uppercase {{ $o->status === 'delivered' ? 'text-green-600' : 'text-gray-400' }}">{{ $o->status }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-gray-400">No orders yet.</p>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    {{-- Recent products --}}
    <div class="bg-white p-6 border border-gray-100">
        <div class="flex items-center justify-between mb-4">
            <h2 class="font-bold font-display">Recent Products</h2>
            <a href="{{ route('admin.products') }}" class="text-xs text-gray-400 hover:text-black underline">View All</a>
        </div>
        <div class="space-y-3">
            @foreach($recentProducts as $p)
                <div class="flex items-center justify-between text-sm">
                    <div class="flex items-center gap-3 min-w-0">
                        <img src="{{ $p->image }}" alt="" class="w-10 h-12 object-cover shrink-0">
                        <span class="truncate">{{ $p->name }}</span>
                    </div>
                    <span class="font-semibold shrink-0 ml-2">{{ number_format($p->price, 0, ',', '.') }} RWF</span>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Weekly snapshot --}}
    <div class="bg-white p-6 border border-gray-100">
        <h2 class="font-bold font-display mb-4">This Week Snapshot</h2>
        <div class="space-y-3">
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">Orders placed</span>
                <span class="font-semibold">{{ $ordersWeekCount }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">Revenue</span>
                <span class="font-semibold">{{ number_format($ordersWeekRevenue, 0, ',', '.') }} RWF</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">Unique customers</span>
                <span class="font-semibold">{{ $customersWeek }}</span>
            </div>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-500">Avg order value</span>
                <span class="font-semibold">{{ $ordersWeekCount > 0 ? number_format($ordersWeekRevenue / $ordersWeekCount, 0, ',', '.') : 0 }} RWF</span>
            </div>
        </div>
    </div>
</div>

<div class="mt-6 text-center">
    <a href="{{ route('admin.products') }}" class="btn-primary py-3 px-6 text-xs">Manage Products</a>
</div>
@endsection
