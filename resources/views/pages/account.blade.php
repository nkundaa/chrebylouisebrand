@extends('layouts.app')
@section('title', 'My Account')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row gap-8">

        {{-- Sidebar --}}
        <aside class="w-full md:w-52 shrink-0">
            <nav class="space-y-1">
                @php
                    $links = [
                        ['label' => 'My Account', 'icon' => 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z', 'active' => true],
                        ['label' => 'Orders', 'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2', 'active' => false],
                        ['label' => 'Addresses', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z', 'active' => false],
                        ['label' => 'Payment Methods', 'icon' => 'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z', 'active' => false],
                        ['label' => 'Wishlist', 'icon' => 'M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z', 'active' => false],
                    ];
                @endphp
                @foreach($links as $link)
                    <a href="#" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-colors
                        {{ $link['active'] ? 'bg-black text-white' : 'text-gray-600 hover:bg-gray-50' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $link['icon'] }}"/></svg>
                        {{ $link['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('home') }}" class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-gray-600 hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                    Logout
                </a>
            </nav>
        </aside>

        {{-- Main --}}
        <div class="flex-1">
            <h1 class="text-2xl font-black mb-6">My Account</h1>

            {{-- Account Details --}}
            <div class="border border-gray-100 rounded-2xl p-6 mb-6">
                <h2 class="font-black mb-5">Account Details</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Full Name</label>
                        <input type="text" value="Jane Cooper" class="input-field">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Email</label>
                        <input type="email" value="jane.cooper@example.com" class="input-field">
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Phone</label>
                        <input type="tel" value="(123) 456-7890" class="input-field">
                    </div>
                </div>
                <button class="btn-primary-rect mt-5">Save Changes</button>
            </div>

            {{-- Recent Orders --}}
            <div class="border border-gray-100 rounded-2xl p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="font-black">Recent Orders</h2>
                    <a href="#" class="text-xs text-gray-400 hover:text-black transition-colors">See All →</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="text-xs text-gray-400 uppercase tracking-wide border-b border-gray-100">
                                <th class="pb-3 text-left font-medium">Order #</th>
                                <th class="pb-3 text-left font-medium">Date</th>
                                <th class="pb-3 text-left font-medium">Total</th>
                                <th class="pb-3 text-left font-medium">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach([
                                ['#1234', 'May 15, 2024', '$163.00', 'Delivered'],
                                ['#1233', 'May 10, 2024', '$67.00', 'Delivered'],
                                ['#1232', 'May 05, 2024', '$48.00', 'Processing'],
                            ] as $order)
                                <tr>
                                    <td class="py-3.5 font-semibold">{{ $order[0] }}</td>
                                    <td class="py-3.5 text-gray-500">{{ $order[1] }}</td>
                                    <td class="py-3.5 font-semibold">{{ $order[2] }}</td>
                                    <td class="py-3.5">
                                        <span class="text-xs font-semibold px-2.5 py-1 rounded-full
                                            {{ $order[3] === 'Delivered' ? 'bg-green-50 text-[#1A8D3D]' : 'bg-orange-50 text-orange-600' }}">
                                            {{ $order[3] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
