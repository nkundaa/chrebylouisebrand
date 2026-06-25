{{-- Session flash toast (server-side) --}}
@if(session('success') || session('error'))
<div
    x-data="{ show: true }"
    x-init="setTimeout(() => show = false, 4000)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[300] max-w-sm w-full mx-4"
>
    <div class="flex items-start gap-3 px-5 py-4 rounded-2xl shadow-xl
        {{ session('success') ? 'bg-[#111111] text-white' : 'bg-red-600 text-white' }}">
        @if(session('success'))
            <svg class="w-5 h-5 mt-0.5 shrink-0 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
        @else
            <svg class="w-5 h-5 mt-0.5 shrink-0 text-red-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
            </svg>
        @endif
        <p class="text-sm font-medium flex-1">{{ session('success') ?? session('error') }}</p>
        <button @click="show = false" class="shrink-0 opacity-60 hover:opacity-100 transition-opacity ml-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>
@endif

{{-- Client-side Alpine toast (dispatched by login modal, etc.) --}}
<div
    x-data="{
        show: false,
        message: '',
        timer: null,
        display(msg) {
            this.message = msg;
            this.show = true;
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.show = false, 4000);
        }
    }"
    @show-toast.window="display($event.detail.message)"
    x-show="show"
    x-transition:enter="transition ease-out duration-300"
    x-transition:enter-start="opacity-0 translate-y-2"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 translate-y-2"
    class="fixed bottom-6 left-1/2 -translate-x-1/2 z-[300] max-w-sm w-full px-4"
    x-cloak
>
    <div class="flex items-start gap-3 px-5 py-4 rounded-2xl shadow-xl bg-[#111111] text-white">
        <svg class="w-5 h-5 mt-0.5 shrink-0 text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
        </svg>
        <p class="text-sm font-medium flex-1" x-text="message"></p>
        <button @click="show = false" class="shrink-0 opacity-60 hover:opacity-100 transition-opacity ml-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>
</div>
