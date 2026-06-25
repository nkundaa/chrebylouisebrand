@extends('layouts.app')
@section('title', 'Student Discount')

@section('content')

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-20">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

        {{-- Left: Info --}}
        <div>
            <div class="inline-flex items-center gap-2 bg-[#E8401F]/10 text-[#E8401F] px-4 py-2 rounded-full text-sm font-semibold mb-6">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/></svg>
                Students Only
            </div>
            <h1 class="text-5xl md:text-6xl font-black leading-none mb-4">Student Discount</h1>
            <p class="text-2xl text-gray-400 font-light mb-6">Enjoy 10% off as a student.</p>
            <p class="text-gray-500 leading-relaxed mb-8">We believe great style shouldn't break the bank. Verify your student status in minutes and start saving on your favorite LOCO pieces.</p>

            <div class="space-y-4 mb-10">
                @foreach([
                    ['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','text'=>'Verify your student status in minutes'],
                    ['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','text'=>'10% off every order, every time'],
                    ['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','text'=>'Renews automatically each year'],
                    ['icon'=>'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z','text'=>'Save on your favorite styles'],
                ] as $item)
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-[#1A8D3D] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $item['icon'] }}"/></svg>
                    <span class="text-sm font-medium">{{ $item['text'] }}</span>
                </div>
                @endforeach
            </div>

            {{-- Image --}}
            <div class="rounded-2xl overflow-hidden aspect-[16/9]">
                <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=800&h=450&fit=crop"
                     alt="Students" class="w-full h-full object-cover">
            </div>
        </div>

        {{-- Right: Verification form --}}
        <div x-data="{ step: 1, verified: false }">
            <div class="border border-gray-100 rounded-3xl p-8">
                <h2 class="font-black text-2xl mb-2">Verify Now</h2>
                <p class="text-gray-500 text-sm mb-8">Takes less than 2 minutes.</p>

                <div x-show="step === 1">
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">University / College</label>
                            <input type="text" placeholder="e.g. NYU, Columbia, UCLA"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Student Email (.edu)</label>
                            <input type="email" placeholder="you@university.edu"
                                   class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                        </div>
                        <div>
                            <label class="text-xs font-semibold text-gray-400 uppercase tracking-wide block mb-1.5">Expected Graduation Year</label>
                            <select class="w-full border border-gray-200 rounded-xl px-4 py-3 text-sm focus:outline-none focus:border-black transition-colors">
                                <option value="">Select year</option>
                                @for($y = date('Y'); $y <= date('Y') + 6; $y++)
                                <option>{{ $y }}</option>
                                @endfor
                            </select>
                        </div>
                    </div>
                    <button @click="step = 2; setTimeout(() => { verified = true }, 1200)"
                            class="w-full bg-[#111111] text-white rounded-xl py-3.5 text-sm font-semibold hover:bg-gray-800 transition-colors">
                        Verify Now →
                    </button>
                </div>

                <div x-show="step === 2 && !verified" class="text-center py-8">
                    <svg class="w-8 h-8 animate-spin text-gray-400 mx-auto mb-3" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                    </svg>
                    <p class="text-sm text-gray-500">Verifying your status…</p>
                </div>

                <div x-show="verified" class="text-center py-6">
                    <div class="w-16 h-16 bg-[#EAF0E8] rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-[#1A8D3D]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <p class="font-black text-xl mb-2">Verified!</p>
                    <p class="text-gray-500 text-sm mb-6">Your 10% student discount is now active. Happy shopping!</p>
                    <a href="{{ route('shop') }}" class="btn-primary-rect py-3 px-8">Shop Now</a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
