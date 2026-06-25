@extends('admin.layout')

@section('title', 'Products')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="section-title font-bold">Products</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-primary py-2.5 px-5 text-xs">+ Add Product</a>
</div>

<div class="bg-white border border-gray-100 overflow-x-auto">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-gray-100 text-left text-xs text-gray-400 uppercase tracking-wide">
                <th class="p-3 font-semibold">ID</th>
                <th class="p-3 font-semibold">Image</th>
                <th class="p-3 font-semibold">Name</th>
                <th class="p-3 font-semibold">Category</th>
                <th class="p-3 font-semibold">Price</th>
                <th class="p-3 font-semibold">Stock</th>
                <th class="p-3 font-semibold">New</th>
                <th class="p-3 font-semibold">Bestseller</th>
                <th class="p-3 font-semibold text-right">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr class="border-b border-gray-50 hover:bg-gray-50/50 transition-colors">
                    <td class="p-3 text-gray-400">{{ $p->id }}</td>
                    <td class="p-3">
                        <img src="{{ $p->image }}" alt="" class="w-10 h-12 object-cover">
                    </td>
                    <td class="p-3 font-medium">{{ $p->name }}</td>
                    <td class="p-3 capitalize text-gray-500">{{ $p->category }}</td>
                    <td class="p-3 font-semibold">{{ number_format($p->price, 0, ',', '.') }} RWF</td>
                    <td class="p-3">
                        @if($p->in_stock)
                            <span class="text-green-600 text-xs font-semibold">Yes</span>
                        @else
                            <span class="text-red-500 text-xs font-semibold">No</span>
                        @endif
                    </td>
                    <td class="p-3">
                        @if($p->is_new)
                            <span class="text-xs bg-black text-white px-2 py-0.5 font-semibold">New</span>
                        @endif
                    </td>
                    <td class="p-3">
                        @if($p->is_bestseller)
                            <span class="text-xs bg-amber-100 text-amber-800 px-2 py-0.5 font-semibold">Bestseller</span>
                        @endif
                    </td>
                    <td class="p-3 text-right">
                        <a href="{{ route('admin.products.edit', $p->id) }}" class="text-xs text-gray-500 hover:text-black underline mr-3">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p->id) }}" method="POST" class="inline"
                              onsubmit="return confirm('Delete {{ addslashes($p->name) }}?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs text-red-400 hover:text-red-600 underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@if($products->hasPages())
    <div class="flex items-center justify-center gap-1.5 mt-6">
        {{ $products->links() }}
    </div>
@endif
@endsection
