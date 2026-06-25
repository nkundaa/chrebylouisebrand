@extends('layouts.app')
@section('title', 'Gift Cards')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-start">

        {{-- Visual --}}
        <div class="space-y-6">
            <div>
                <p class="text-sm font-semibold text-[#E8401F] uppercase tracking-widest mb-3">Perfect For Everyone</p>
                <h1 class="text-5xl font-black mb-4">Gift Cards</h1>
                <p class="text-gray-500 text-lg">The perfect gift, always in style.</p>
            </div>

            {{-- Card visual --}}
            <div class="relative">
                <div class="rounded-3xl overflow-hidden aspect-video bg-gradient-to-br from-[#111111] to-gray-700 flex items-center justify-center shadow-2xl">
                    <div class="text-center">
                        <div class="loco-logo text-6xl font-black italic text-white mb-2">LOCO</div>
                        <p class="text-gray-400 text-sm tracking-widest uppercase">Gift Card</p>
                    </div>
                    <div class="absolute bottom-6 left-6 text-white/30 text-xs tracking-widest">LOCO-XXXX-XXXX-XXXX</div>
                </div>
                <div class="absolute -right-4 -bottom-4 bg-white rounded-2xl shadow-xl p-4 w-40">
                    <p class="text-xs text-gray-400 mb-1">Recipient gets</p>
                    <p class="text-2xl font-black" x-data x-text="'$' + (document.querySelector('[data-amount].ring-2')?.dataset?.amount ?? '50')">$50</p>
                    <p class="text-xs text-gray-400">Store Credit</p>
                </div>
            </div>

            {{-- Features --}}
            <div class="space-y-3">
                @foreach([['M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z','Digital Delivery','Instantly to your inbox'],['M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z','Redeem Online & In-Store','Use it your way'],['M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z','Custom Amounts','Choose any value']] as [$icon,$title,$desc])
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 bg-gray-100 rounded-xl flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $icon }}"/></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-sm">{{ $title }}</p>
                        <p class="text-xs text-gray-400">{{ $desc }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Form --}}
        <div x-data="{ amount: 50, customAmount: '', step: 1 }">
            <div class="border border-gray-100 rounded-3xl p-8">

                {{-- Step 1: Amount --}}
                <div x-show="step === 1">
                    <h2 class="font-black text-xl mb-6">Choose Amount</h2>

                    <div class="grid grid-cols-3 gap-3 mb-4">
                        @foreach([25, 50, 100, 150, 200, 500] as $val)
                        <button @click="amount = {{ $val }}; customAmount = ''"
                                data-amount="{{ $val }}"
                                class="py-3 rounded-xl border-2 font-bold text-sm transition-all"
                                :class="amount === {{ $val }} && customAmount === '' ? 'border-black bg-black text-white' : 'border-gray-200 hover:border-gray-400'">
                            ${{ $val }}
                        </button>
                        @endforeach
                    </div>

                    <div class="mb-6">
                        <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Or enter a custom amount</label>
                        <div class="relative">
                            <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 font-semibold">$</span>
                            <input type="number" x-model="customAmount" @input="if(customAmount) amount = parseFloat(customAmount)"
                                   placeholder="Other amount" min="10" max="1000"
                                   class="w-full border border-gray-200 rounded-xl pl-8 pr-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                        </div>
                    </div>

                    <h2 class="font-black text-xl mb-4">Recipient Details</h2>
                    <div class="space-y-3 mb-6">
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Recipient Email</label>
                                <input type="email" placeholder="friend@email.com" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                            </div>
                            <div>
                                <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Your Name</label>
                                <input type="text" placeholder="From..." class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                            </div>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Personal Message (optional)</label>
                            <textarea rows="3" placeholder="Write a message..." class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors resize-none"></textarea>
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Delivery Date</label>
                            <input type="date" class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                        </div>
                    </div>

                    <button @click="$dispatch('show-toast', { message: 'Gift card added to your cart!' })"
                            class="w-full bg-[#111111] text-white rounded-xl py-3.5 text-sm font-semibold hover:bg-gray-800 transition-colors">
                        Add to Cart — <span x-text="customAmount ? '$' + parseFloat(customAmount).toFixed(2) : '$' + amount.toFixed(2)"></span>
                    </button>
                </div>

            </div>
        </div>

    </div>
</div>

@endsection
