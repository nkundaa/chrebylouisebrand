@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
<div class="max-w-5xl mx-auto px-3 sm:px-6 lg:px-8 py-6 md:py-12">
    <p class="section-label text-gray-400 dark:text-gray-300 uppercase mb-2 md:mb-3 font-medium">Get in Touch</p>
    <h1 class="section-title font-bold mb-1">Contact Us</h1>
    <p class="text-responsive text-gray-500 dark:text-gray-400 mb-6 md:mb-10">We'd love to hear from you. Reach out to us anytime.</p>

    <div class="flex flex-col lg:flex-row gap-8 md:gap-12">

        {{-- Contact Info --}}
        <div class="w-full lg:w-72 shrink-0 space-y-4 md:space-y-6">
            {{-- WhatsApp --}}
            <a href="https://wa.me/250788000000" target="_blank" class="flex gap-4 group">
                <div class="w-10 h-10 rounded bg-green-50 dark:bg-green-900/30 flex items-center justify-center shrink-0 group-hover:bg-green-100 transition-colors">
                    <svg class="w-5 h-5 text-green-600 dark:text-green-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-gray-300 uppercase tracking-wide mb-0.5">WhatsApp</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 font-medium">+250 788 000 000</p>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Chat with us directly</p>
                </div>
            </a>

            {{-- Instagram --}}
            <a href="https://instagram.com/chrebylouise" target="_blank" class="flex gap-4 group">
                <div class="w-10 h-10 rounded bg-pink-50 dark:bg-pink-900/30 flex items-center justify-center shrink-0 group-hover:bg-pink-100 transition-colors">
                    <svg class="w-5 h-5 text-pink-600 dark:text-pink-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-gray-300 uppercase tracking-wide mb-0.5">Instagram</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 font-medium">@chrebylouise</p>
                    <p class="text-xs text-gray-400 dark:text-gray-400">Follow for latest drops</p>
                </div>
            </a>

            {{-- Email --}}
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded bg-gray-50 dark:bg-[#1a1a1a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-gray-300 uppercase tracking-wide mb-0.5">Email</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 font-medium">hello@chrebylouise.rw</p>
                    <p class="text-xs text-gray-400 dark:text-gray-400">We reply within 24 hours</p>
                </div>
            </div>

            {{-- Location --}}
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded bg-gray-50 dark:bg-[#1a1a1a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-gray-300 uppercase tracking-wide mb-0.5">Location</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 font-medium">Kigali, Rwanda</p>
                    <p class="text-xs text-gray-400 dark:text-gray-400">KG 123 Ave, Kigali</p>
                </div>
            </div>

            {{-- Support --}}
            <div class="flex gap-4">
                <div class="w-10 h-10 rounded bg-gray-50 dark:bg-[#1a1a1a] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold text-gray-400 dark:text-gray-300 uppercase tracking-wide mb-0.5">Customer Support</p>
                    <p class="text-sm text-gray-700 dark:text-gray-300 font-medium">Mon–Sat, 8AM–6PM</p>
                    <p class="text-xs text-gray-400 dark:text-gray-400">We're here to help</p>
                </div>
            </div>
        </div>

        {{-- Form --}}
        <div class="flex-1">
            <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                            First Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="first_name" value="{{ old('first_name') }}"
                               class="input-field @error('first_name') border-red-400 @enderror"
                               placeholder="First Name">
                        @error('first_name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                            Last Name <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}"
                               class="input-field @error('last_name') border-red-400 @enderror"
                               placeholder="Last Name">
                        @error('last_name')
                            <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input type="email" name="email" value="{{ old('email') }}"
                           class="input-field @error('email') border-red-400 @enderror"
                           placeholder="your@email.com">
                    @error('email')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                        Phone (Optional)
                    </label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           class="input-field" placeholder="+250 7XX XXX XXX">
                </div>

                <div>
                    <label class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wide block mb-1.5">
                        Message <span class="text-red-500">*</span>
                    </label>
                    <textarea name="message" rows="5"
                              class="input-field resize-none @error('message') border-red-400 @enderror"
                              placeholder="How can we help you?">{{ old('message') }}</textarea>
                    @error('message')
                        <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="btn-primary w-full py-3 md:py-3.5 text-xs md:text-sm">Send Message</button>
            </form>
        </div>
    </div>
</div>
{{-- Instagram Gallery --}}
<section class="bg-[#0a0a0a] py-8 md:py-16 transition-colors duration-300">
    <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="text-center mb-6 md:mb-10">
            <p class="section-label text-gray-400 uppercase mb-1 md:mb-2 font-medium">Follow Us</p>
            <h2 class="section-title font-bold mb-2 md:mb-3 text-white">@chrebylouise</h2>
            <p class="text-responsive-sm text-gray-400">Tag us in your fits for a chance to be featured.</p>
        </div>
        <div class="grid grid-cols-3 md:grid-cols-6 gap-1 md:gap-3">
            @foreach([
                'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1469334031218-e382a71b716b?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1509631179647-0177331693ae?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1483985988355-763728e1935b?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=400&h=400&fit=crop',
                'https://images.unsplash.com/photo-1445205170230-053b83016050?w=400&h=400&fit=crop',
            ] as $img)
            <a href="https://instagram.com/chrebylouise" target="_blank" class="aspect-square overflow-hidden group">
                <img src="{{ $img }}" alt="Chrebylouise Instagram" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500" loading="lazy">
            </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
