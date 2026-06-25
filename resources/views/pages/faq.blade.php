@extends('layouts.app')
@section('title', 'FAQ')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-4xl font-black mb-2">FAQ</h1>
    <p class="text-gray-500 mb-10">Everything you need to know about Loco.</p>

    @php
        $faqs = [
            ['q' => 'How do I place an order?', 'a' => 'Browse our shop, add items to your cart by selecting your size and color, then proceed to checkout. You can pay with any major credit card, PayPal, or Apple Pay.'],
            ['q' => 'What payment methods do you accept?', 'a' => 'We accept Visa, Mastercard, American Express, PayPal, and Apple Pay. All transactions are secured with SSL encryption.'],
            ['q' => 'How long does shipping take?', 'a' => 'Standard shipping takes 5–7 business days. Express (2-day) shipping is available at checkout. Orders placed before 2pm EST ship same day.'],
            ['q' => 'Can I return or exchange an item?', 'a' => 'Yes! We offer free returns within 30 days of delivery. Items must be unworn, unwashed, and have original tags attached. Exchanges ship within 1–2 business days.'],
            ['q' => 'How do I track my order?', 'a' => 'Once your order ships, you\'ll receive a tracking email. You can also visit our Track Order page and enter your order number and email address.'],
            ['q' => 'Do you ship internationally?', 'a' => 'Yes, we ship to 50+ countries worldwide. International shipping typically takes 10–14 business days. Duties and taxes are the responsibility of the customer.'],
            ['q' => 'How do I find my size?', 'a' => 'Check out our Size Guide for detailed measurements. Each product page also includes fit notes. When in doubt, size up for a relaxed fit.'],
        ];
    @endphp

    <div x-data="{ open: null }" class="space-y-0">
        @foreach($faqs as $i => $faq)
            <div class="border-b border-gray-100">
                <button @click="open = open === {{ $i }} ? null : {{ $i }}"
                        class="flex items-center justify-between w-full py-5 text-left text-sm font-semibold hover:text-gray-600 transition-colors">
                    <span>{{ $faq['q'] }}</span>
                    <svg class="w-4 h-4 shrink-0 ml-4 transition-transform" :class="open === {{ $i }} ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                </button>
                <div x-show="open === {{ $i }}" x-transition class="pb-5 text-sm text-gray-600 leading-relaxed -mt-1">
                    {{ $faq['a'] }}
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-12 bg-[#1a1a1a] rounded-2xl p-8 text-center">
        <h3 class="font-black text-lg mb-2 text-white">Still have questions?</h3>
        <p class="text-gray-400 text-sm mb-4">Our team is happy to help.</p>
        <a href="{{ route('contact') }}" class="btn-primary-rect">Contact Us</a>
    </div>
</div>
@endsection
