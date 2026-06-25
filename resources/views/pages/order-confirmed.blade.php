@extends('layouts.app')
@section('title', 'Order Confirmed')

@section('content')
<div class="min-h-[80vh] bg-[#0a0a0a] flex items-center justify-center px-3 py-12 md:py-16">
    <div class="max-w-lg w-full text-center">

        {{-- Checkmark --}}
        <div class="w-14 h-14 md:w-20 md:h-20 bg-white rounded-full flex items-center justify-center mx-auto mb-4 md:mb-6">
            <svg class="w-7 h-7 md:w-10 md:h-10 text-[#0a0a0a]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        </div>

        <h1 class="section-title font-bold mb-1">Order Confirmed!</h1>
        <p class="text-responsive text-gray-600 mb-2 dark:text-gray-400">Thank you for shopping with Chrebylouise.</p>

        @if($order)
            <p class="text-xl font-bold mb-1">Order #{{ $order['number'] }}</p>
            <p class="text-sm text-gray-500 mb-8 dark:text-gray-400">
                A confirmation has been sent to your phone via MTN MoMo.
            </p>

            {{-- Summary Card --}}
            <div class="bg-white p-6 text-left mb-6 dark:bg-[#111]">
                <h2 class="font-bold mb-4">Order Summary</h2>
                <div class="space-y-2 mb-4 max-h-48 overflow-y-auto">
                    @foreach($order['items'] as $item)
                        <div class="flex justify-between text-sm">
                            <span class="text-gray-600 truncate pr-4 dark:text-gray-400">{{ $item['name'] }} × {{ $item['qty'] }}</span>
                            <span class="font-semibold shrink-0">{{ number_format($item['line_total'], 0, ',', '.') }} RWF</span>
                        </div>
                    @endforeach
                </div>
                <div class="space-y-2 border-t border-gray-100 pt-3 dark:border-gray-800">
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Items ({{ $order['count'] }})</span>
                        <span class="font-semibold">{{ number_format($order['subtotal'], 0, ',', '.') }} RWF</span>
                    </div>
                    <div class="flex justify-between text-sm">
                        <span class="text-gray-500 dark:text-gray-400">Shipping</span>
                        <span class="font-semibold text-green-600 dark:text-green-400">Free</span>
                    </div>
                    <div class="flex justify-between border-t border-gray-100 pt-2 dark:border-gray-800">
                        <span class="font-bold">Total</span>
                        <span class="font-bold">{{ number_format($order['total'], 0, ',', '.') }} RWF</span>
                    </div>
                </div>

                {{-- Payment info --}}
                <div class="mt-4 p-3 bg-green-50 rounded flex items-center gap-3 dark:bg-green-900/30">
                    <svg class="w-5 h-5 text-green-600 fill-current dark:text-green-400" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                    <p class="text-xs text-green-800 dark:text-green-400">Paid via MTN Mobile Money</p>
                </div>

                @if(isset($order['customer_phone']))
                    <p class="text-xs text-gray-400 mt-2 dark:text-gray-400">Payment confirmation sent to {{ $order['customer_phone'] }}</p>
                @endif
            </div>
        @else
            <p class="text-sm text-gray-500 mb-8 dark:text-gray-400">
                Your order details will arrive shortly.
            </p>
        @endif

        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ route('shop') }}" class="btn-secondary text-sm py-3.5 px-8">Continue Shopping</a>
            <a href="https://wa.me/250788000000" target="_blank" class="inline-flex items-center gap-2 text-sm font-semibold underline self-center hover:opacity-70 transition-opacity">
                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                Contact Support
            </a>
        </div>
    </div>
</div>
@endsection
