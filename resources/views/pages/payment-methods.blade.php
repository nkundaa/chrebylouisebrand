@extends('layouts.app')
@section('title', 'Payment Methods')

@section('content')

<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">
    <h1 class="text-5xl font-black mb-3">Payment Methods</h1>
    <p class="text-gray-500 text-lg mb-12">We accept the following secure payment options.</p>

    <div class="space-y-4">
        @foreach([
            ['title'=>'Credit / Debit Cards','desc'=>'Visa, Mastercard, American Express','icon'=>'M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z','color'=>'bg-blue-50 text-blue-600'],
            ['title'=>'PayPal','desc'=>'Pay easily and securely via PayPal','icon'=>'M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z','color'=>'bg-indigo-50 text-indigo-600'],
            ['title'=>'Apple Pay','desc'=>'Fast and simple checkout','icon'=>'M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z','color'=>'bg-gray-100 text-gray-700'],
            ['title'=>'Google Pay','desc'=>'Pay with your Google account','icon'=>'M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9','color'=>'bg-green-50 text-green-600'],
            ['title'=>'Klarna','desc'=>'Buy now, pay later in installments','icon'=>'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2','color'=>'bg-pink-50 text-pink-600'],
        ] as $method)
        <div class="flex items-center gap-5 border border-gray-100 rounded-2xl p-5 hover:border-gray-200 transition-colors">
            <div class="w-12 h-12 {{ $method['color'] }} rounded-xl flex items-center justify-center shrink-0">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $method['icon'] }}"/></svg>
            </div>
            <div class="flex-1">
                <p class="font-bold text-sm">{{ $method['title'] }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $method['desc'] }}</p>
            </div>
            <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
        </div>
        @endforeach
    </div>

    <div class="mt-8 flex items-center gap-3 bg-gray-50 rounded-2xl p-5">
        <svg class="w-5 h-5 text-[#1A8D3D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
        <p class="text-sm text-gray-600">All transactions are encrypted and secure. We never store your full card details.</p>
    </div>

    <div class="mt-12 text-center">
        <p class="text-gray-400 text-sm mb-4">Questions about payments?</p>
        <a href="{{ route('contact') }}" class="btn-secondary px-8 py-3">Contact Support</a>
    </div>
</div>

@endsection
