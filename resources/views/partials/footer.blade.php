<footer class="bg-[#0a0a0a] text-white pt-10 pb-6 md:pt-16 md:pb-8 w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-6 md:gap-8 mb-8 md:mb-12">

            {{-- Brand --}}
            <div class="sm:col-span-2 md:col-span-3 lg:col-span-2">
                <div class="mb-3 md:mb-4 text-white" style="height: clamp(28px, 6vw, 46px);">
                    @include('partials.logo', ['height' => '100%', 'fontSize' => '70'])
                </div>
                <p class="text-gray-400 text-xs md:text-sm leading-relaxed mb-1">Wear Confidence. Define Your Style.</p>
                <p class="text-gray-500 text-xs md:text-sm leading-relaxed mb-4 md:mb-6">Premium streetwear &amp; accessories.<br>Based in Kigali, Rwanda.</p>
                {{-- Newsletter --}}
                <div class="flex mb-4 max-w-sm">
                    <input type="email" placeholder="Email" class="flex-1 bg-white/10 border border-white/20 px-3 md:px-4 py-2 md:py-2.5 text-xs md:text-sm text-white placeholder-gray-400 outline-none focus:border-white/50">
                    <button class="bg-white text-[#0a0a0a] px-3 md:px-5 py-2 md:py-2.5 text-xs md:text-sm font-semibold hover:bg-gray-200 transition-colors shrink-0">Subscribe</button>
                </div>
                {{-- Social --}}
                <div class="flex items-center gap-2 md:gap-3">
                    <a href="https://instagram.com/chrebylouise" target="_blank" class="w-8 h-8 md:w-9 md:h-9 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition-colors" title="Instagram">
                        <svg class="w-3.5 h-3.5 md:w-4 md:h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                    </a>
                    <a href="https://wa.me/250788000000" target="_blank" class="w-8 h-8 md:w-9 md:h-9 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition-colors" title="WhatsApp">
                        <svg class="w-3.5 h-3.5 md:w-4 md:h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12 0C5.373 0 0 5.373 0 12c0 2.084.533 4.042 1.467 5.747L0 24l6.253-1.467A11.96 11.96 0 0012 24c6.627 0 12-5.373 12-12S18.627 0 12 0z"/></svg>
                    </a>
                    <a href="https://tiktok.com/@chrebylouise" target="_blank" class="w-8 h-8 md:w-9 md:h-9 bg-white/10 hover:bg-white/20 rounded-full flex items-center justify-center transition-colors" title="TikTok">
                        <svg class="w-3.5 h-3.5 md:w-4 md:h-4 text-gray-400" fill="currentColor" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-2.88 2.49 2.89 2.89 0 01-2.89-2.89 2.89 2.89 0 012.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 00-.79-.05 6.34 6.34 0 00-6.34 6.34 6.34 6.34 0 006.34 6.34 6.34 6.34 0 006.33-6.34v-7.2a8.16 8.16 0 004.77 1.52V6.77a4.85 4.85 0 01-1-.08z"/></svg>
                    </a>
                </div>
            </div>

            {{-- Shop --}}
            <div>
                <h4 class="font-semibold text-xs md:text-sm mb-3 md:mb-4 tracking-wide uppercase text-gray-400">Shop</h4>
                <ul class="space-y-1.5 md:space-y-2.5">
                    <li><a href="{{ route('shop') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">All Products</a></li>
                    <li><a href="{{ route('shop', ['category' => 't-shirts']) }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">T-Shirts</a></li>
                    <li><a href="{{ route('shop', ['category' => 'pants']) }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Pants</a></li>
                    <li><a href="{{ route('shop', ['category' => 'hats']) }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Hats</a></li>
                    <li><a href="{{ route('shop', ['category' => 'necklaces']) }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Necklaces</a></li>
                </ul>
            </div>

            {{-- Help --}}
            <div>
                <h4 class="font-semibold text-xs md:text-sm mb-3 md:mb-4 tracking-wide uppercase text-gray-400">Help</h4>
                <ul class="space-y-1.5 md:space-y-2.5">
                    <li><a href="{{ route('contact') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Contact Us</a></li>
                    <li><a href="{{ route('track-order') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Track Order</a></li>
                    <li><a href="{{ route('order.history') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Order History</a></li>
                    <li><a href="{{ route('faq') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">FAQ</a></li>
                </ul>
            </div>

            {{-- Company --}}
            <div>
                <h4 class="font-semibold text-xs md:text-sm mb-3 md:mb-4 tracking-wide uppercase text-gray-400">Company</h4>
                <ul class="space-y-1.5 md:space-y-2.5">
                    <li><a href="{{ route('about') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">About Us</a></li>
                    <li><a href="{{ route('contact') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Sustainability</a></li>
                    <li><a href="{{ route('faq') }}" class="text-gray-400 text-xs md:text-sm hover:text-white transition-colors">Care Guide</a></li>
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="border-t border-white/10 pt-4 md:pt-6 flex flex-col md:flex-row items-center justify-between gap-3 md:gap-4">
            <p class="text-gray-500 text-[10px] md:text-sm">&copy; {{ date('Y') }} Chrebylouise. All rights reserved. Kigali, Rwanda.</p>
            <div class="flex items-center gap-3 md:gap-4 flex-wrap justify-center">
                <a href="#" class="text-gray-500 text-[10px] md:text-sm hover:text-white transition-colors">Privacy Policy</a>
                <span class="text-gray-600">·</span>
                <a href="#" class="text-gray-500 text-[10px] md:text-sm hover:text-white transition-colors">Terms &amp; Conditions</a>
                <span class="text-gray-600">·</span>
                <span class="text-gray-500 text-[10px] md:text-sm">MTN Mobile Money</span>
            </div>
        </div>
    </div>
</footer>
