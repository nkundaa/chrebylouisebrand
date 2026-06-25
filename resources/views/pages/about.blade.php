@extends('layouts.app')
@section('title', 'About Chrebylouise')

@section('content')

<div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-6 md:py-12">
    <div class="flex flex-col lg:flex-row gap-8 md:gap-12 items-center mb-12 md:mb-20">
        <div class="flex-1">
            <p class="section-label text-gray-400 dark:text-gray-300 uppercase mb-2 md:mb-3 font-medium">Our Story</p>
            <h1 class="section-title font-bold mb-4 md:mb-6">About Chrebylouise</h1>
            <p class="text-responsive text-gray-600 dark:text-gray-400 leading-relaxed mb-3 md:mb-4">
                Chrebylouise is a modern Rwandan fashion and streetwear brand, born in the vibrant streets of Kigali. We create premium T-shirts, pants, and accessories that blend contemporary urban style with authentic African influence.
            </p>
            <p class="text-responsive text-gray-600 dark:text-gray-400 leading-relaxed mb-3 md:mb-4">
                Our mission is simple — to empower young people in Rwanda and across East Africa to express themselves through bold, quality fashion. Every piece is designed with intention, crafted with care, and made for those who dare to stand out.
            </p>
            <p class="text-responsive text-gray-600 dark:text-gray-400 leading-relaxed">
                We believe fashion is more than clothing. It's confidence. It's identity. It's a statement. At Chrebylouise, we don't just make clothes — we create a lifestyle.
            </p>

            {{-- Values --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 md:gap-6 mt-6 md:mt-10">
                @foreach([
                    ['Quality First', 'Premium materials and meticulous craftsmanship in every piece we create.'],
                    ['Rooted in Rwanda', 'Proudly Rwandan. Inspired by our culture, designed for the world.'],
                    ['Community Driven', 'Built by young creatives, for the young and fearless.'],
                ] as [$title, $desc])
                    <div class="p-2 md:p-4 dark:bg-[#111]">
                        <h3 class="font-bold text-xs md:text-sm mb-1 md:mb-2 dark:text-[#f5f5f5]">{{ $title }}</h3>
                        <p class="text-[10px] md:text-xs text-gray-500 dark:text-gray-400 leading-relaxed">{{ $desc }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="flex-1 aspect-square overflow-hidden bg-gray-100 dark:bg-[#1a1a1a] w-full">
            <img src="https://images.unsplash.com/photo-1483985988355-763728e1935b?w=700&h=700&fit=crop"
                 alt="About Chrebylouise" class="w-full h-full object-cover" loading="lazy">
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-8 py-8 md:py-12 border-t border-b border-gray-100 dark:border-gray-800">
        @foreach([
            ['2024', 'Founded'],
            ['Kigali', 'Based In'],
            ['100%', 'Rwandan'],
            ['MoMo', 'Payments'],
        ] as $stat)
            <div class="text-center">
                <p class="text-xl md:text-3xl font-bold mb-1 dark:text-[#f5f5f5]">{{ $stat[0] }}</p>
                <p class="text-xs md:text-sm text-gray-500 dark:text-gray-400">{{ $stat[1] }}</p>
            </div>
        @endforeach
    </div>

    {{-- Mission --}}
    <div class="py-8 md:py-16 text-center max-w-3xl mx-auto">
        <p class="section-label text-gray-400 dark:text-gray-300 uppercase mb-2 md:mb-3 font-medium">Our Mission</p>
        <h2 class="section-title font-bold mb-4 md:mb-6">Wear Confidence. Define Your Style.</h2>
        <p class="text-responsive text-gray-500 dark:text-gray-400 leading-relaxed">
            We're on a mission to put Rwandan streetwear on the global map. Every Chrebylouise piece is a celebration of modern African fashion — bold, confident, and unapologetically authentic. Join us on this journey.
        </p>
    </div>
</div>

{{-- Values Strip --}}
<section class="border-t border-b border-gray-100 dark:border-gray-800 py-5 md:py-10 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-5 gap-4 md:gap-6 text-center">
            @foreach([
                ['Quality', 'Premium materials & craftsmanship'],
                ['Confidence', 'Wear your truth'],
                ['Authenticity', 'Rooted in Rwanda'],
                ['Creativity', 'Bold designs, bold you'],
                ['Community', 'Built for the culture'],
            ] as [$title, $desc])
            <div>
                <p class="font-bold text-xs md:text-sm mb-1 dark:text-[#f5f5f5]">{{ $title }}</p>
                <p class="text-[10px] md:text-xs text-gray-400">{{ $desc }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
