@extends('layouts.app')
@section('title', '404 — Page Not Found')

@section('content')

<div class="min-h-[80vh] flex items-center px-4">
    <div class="max-w-7xl mx-auto w-full">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">

            <div>
                <p class="text-sm font-semibold text-[#E8401F] uppercase tracking-widest mb-4">Error 404</p>
                <h1 class="text-8xl md:text-[180px] font-black leading-none text-gray-100 mb-0 select-none">404</h1>
                <h2 class="text-3xl font-black -mt-4 mb-4">Page Not Found</h2>
                <p class="text-gray-500 text-lg mb-8">Oops! The page you're looking for doesn't exist. It might have been moved, deleted, or you may have mistyped the URL.</p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('home') }}" class="btn-primary-rect py-3.5 px-8">Back to Home</a>
                    <a href="{{ route('shop') }}" class="btn-secondary py-3.5 px-8">Browse Shop</a>
                </div>
            </div>

            <div class="hidden lg:block rounded-3xl overflow-hidden aspect-[3/4]">
                <img src="https://images.unsplash.com/photo-1529139574466-a303027c1d8b?w=600&h=800&fit=crop"
                     alt="Not found" class="w-full h-full object-cover">
            </div>
        </div>
    </div>
</div>

@endsection
