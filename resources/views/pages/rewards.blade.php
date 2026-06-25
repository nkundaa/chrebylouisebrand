@extends('layouts.app')
@section('title', 'LOCO Rewards')

@section('content')

{{-- Hero --}}
<div class="bg-[#111111] text-white py-20 px-4">
    <div class="max-w-4xl mx-auto text-center">
        <p class="text-[#E8401F] text-sm font-semibold uppercase tracking-widest mb-3">Members Only</p>
        <h1 class="text-5xl md:text-7xl font-black mb-4">LOCO Rewards</h1>
        <p class="text-gray-400 text-lg mb-8">Earn points, get rewarded. Every purchase brings you closer to your next look.</p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <button @click="$dispatch('open-login')" class="bg-white text-black px-8 py-3.5 rounded-xl font-semibold text-sm hover:bg-gray-200 transition-colors">Join Now</button>
            <button @click="$dispatch('open-login')" class="border border-white/30 text-white px-8 py-3.5 rounded-xl font-semibold text-sm hover:border-white/60 transition-colors">Already a member? Sign in</button>
        </div>
    </div>
</div>

{{-- Points display --}}
<div class="bg-gradient-to-r from-[#E8401F] to-orange-400 py-16 px-4">
    <div class="max-w-4xl mx-auto">
        <div class="bg-white/20 backdrop-blur rounded-3xl p-8 text-white text-center max-w-sm mx-auto mb-10">
            <p class="text-sm font-semibold opacity-70 mb-1">Your Points</p>
            <p class="text-7xl font-black mb-1">2,450</p>
            <p class="text-sm opacity-70">Available balance</p>
            <button class="mt-4 bg-white text-[#E8401F] px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-gray-100 transition-colors">View Rewards</button>
        </div>
    </div>
</div>

{{-- How it works --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-3xl font-black text-center mb-12">How It Works</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        @foreach([
            ['icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Earn Points','desc'=>'1 point per $1 spent. Double points on new arrivals. Bonus points for reviews and referrals.','stat'=>'1 pt / $1'],
            ['icon'=>'M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7','title'=>'Unlock Rewards','desc'=>'Redeem points for exclusive discounts, free shipping, early access, and special member-only items.','stat'=>'100 pts = $5 off'],
            ['icon'=>'M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z','title'=>'Get Access','desc'=>'Members get early access to new arrivals, exclusive sales, birthday gifts, and invites to special events.','stat'=>'VIP Access'],
        ] as $step)
        <div class="text-center bg-gray-50 rounded-3xl p-8">
            <div class="w-16 h-16 bg-[#111111] rounded-2xl flex items-center justify-center mx-auto mb-5">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $step['icon'] }}"/></svg>
            </div>
            <div class="text-2xl font-black text-[#E8401F] mb-2">{{ $step['stat'] }}</div>
            <h3 class="font-black text-lg mb-2">{{ $step['title'] }}</h3>
            <p class="text-gray-500 text-sm leading-relaxed">{{ $step['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>

{{-- Ways to earn --}}
<div class="bg-gray-50 border-y border-gray-100 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h2 class="text-3xl font-black mb-10">Ways to Earn</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @foreach([
                ['Make a purchase','1 point per $1 spent','100 pts'],
                ['Follow us on Instagram','One-time bonus','100 pts'],
                ['Write a product review','Per approved review','50 pts'],
                ['Refer a friend','When they make first purchase','200 pts'],
                ['Celebrate your birthday','Annual birthday reward','500 pts'],
                ['Complete your profile','One-time bonus','25 pts'],
            ] as [$action,$detail,$points])
            <div class="bg-white rounded-2xl p-5 flex items-center justify-between border border-gray-100">
                <div>
                    <p class="font-semibold text-sm">{{ $action }}</p>
                    <p class="text-xs text-gray-400">{{ $detail }}</p>
                </div>
                <span class="bg-[#111111] text-white text-xs font-bold px-3 py-1.5 rounded-full shrink-0">{{ $points }}</span>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Member benefits --}}
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <h2 class="text-3xl font-black mb-10">Member Benefits</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        @foreach([
            ['icon'=>'M12 8v13m0-13V6a2 2 0 112 2h-2zm0 0V5.5A2.5 2.5 0 109.5 8H12zm-7 4h14M5 12a2 2 0 110-4h14a2 2 0 110 4M5 12v7a2 2 0 002 2h10a2 2 0 002-2v-7','title'=>'Birthday Reward','desc'=>'Special treat on your birthday'],
            ['icon'=>'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z','title'=>'Exclusive Rewards','desc'=>'Access special rewards only for members'],
            ['icon'=>'M13 10V3L4 14h7v7l9-11h-7z','title'=>'Early Access','desc'=>'Be the first to shop new arrivals'],
            ['icon'=>'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z','title'=>'VIP Support','desc'=>'Priority help when you need it'],
        ] as $benefit)
        <div class="border border-gray-100 rounded-2xl p-6 text-center">
            <div class="w-12 h-12 bg-gray-50 rounded-xl flex items-center justify-center mx-auto mb-4">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $benefit['icon'] }}"/></svg>
            </div>
            <p class="font-black text-sm mb-1">{{ $benefit['title'] }}</p>
            <p class="text-xs text-gray-400">{{ $benefit['desc'] }}</p>
        </div>
        @endforeach
    </div>
</div>

@endsection
