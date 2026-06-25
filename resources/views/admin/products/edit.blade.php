@extends('admin.layout')

@section('title', 'Edit Product')

@section('content')
<div class="max-w-2xl">
    <h1 class="section-title font-bold mb-6">Edit Product</h1>

    <form method="POST" action="{{ route('admin.products.update', $product->id) }}" class="bg-white p-6 border border-gray-100 space-y-4" enctype="multipart/form-data"
          x-data="productForm({{ json_encode([
              'category'    => $product->category,
              'colors'      => $product->colors,
              'color_names' => $product->color_names,
              'sizes'       => $product->sizes,
          ]) }})">
        @csrf @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Name *</label>
                <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="input-field">
                @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Price (RWF) *</label>
                <input type="number" name="price" value="{{ old('price', $product->price) }}" required class="input-field">
                @error('price') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Category *</label>
                <select name="category" required class="input-field" x-model="category" @change="onCategoryChange()">
                    <option value="t-shirts">T-Shirts</option>
                    <option value="pants">Pants</option>
                    <option value="hats">Hats</option>
                    <option value="necklaces">Necklaces</option>
                </select>
                @error('category') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Gradient</label>
                <input type="text" name="gradient" value="{{ old('gradient', $product->gradient) }}" class="input-field">
            </div>
        </div>

        {{-- Colors --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Colors (hex)</label>
                <div class="flex flex-wrap gap-2 mb-2">
                    <template x-for="(hex, name) in colorOptions" :key="name">
                        <label class="flex items-center gap-1.5 text-xs cursor-pointer" @click.prevent="toggleColor(name, hex)">
                            <span class="w-4 h-4 rounded-full border border-gray-300 shrink-0" :style="'background:'+hex"></span>
                            <span x-text="name" :class="selectedColors.includes(hex) ? 'font-semibold' : 'text-gray-500'"></span>
                        </label>
                    </template>
                </div>
                <input type="hidden" name="colors" x-model="colorsHex">
                <input type="text" x-model="colorsHex" readonly class="input-field text-xs bg-gray-50" placeholder="Select colors above">
                @error('colors') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Color Names</label>
                <input type="hidden" name="color_names" x-model="colorsNames">
                <input type="text" x-model="colorsNames" readonly class="input-field text-xs bg-gray-50" placeholder="Auto-filled">
                @error('color_names') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Sizes --}}
        <div>
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Sizes</label>
            <div class="flex flex-wrap gap-2">
                <template x-for="size in sizeOptions" :key="size">
                    <label class="flex items-center gap-1.5 text-xs cursor-pointer px-3 py-1.5 border rounded"
                           :class="selectedSizes.includes(size) ? 'border-black bg-black text-white' : 'border-gray-200 hover:border-gray-400'"
                           @click.prevent="toggleSize(size)">
                        <span x-text="size"></span>
                    </label>
                </template>
            </div>
            <p class="text-xs text-gray-400 mt-1" x-text="sizeHint"></p>
            <input type="hidden" name="sizes" x-model="sizesValue">
            @error('sizes') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Main Image --}}
        <div>
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Main Image</label>
            <div class="mb-2">
                <img src="{{ $product->image }}" alt="Current" class="w-20 h-24 object-cover border border-gray-200">
                <p class="text-xs text-gray-400 mt-1">Current image</p>
            </div>
            <input type="file" name="image" accept="image/*" class="input-field py-2">
            <p class="text-xs text-gray-400 mt-1">Upload new image, or enter a URL below (leave both empty to keep current):</p>
            <input type="url" name="image_url" value="{{ old('image_url') }}" class="input-field mt-2" placeholder="https://...">
            @error('image') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        {{-- Gallery Images --}}
        <div>
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Gallery Images</label>
            <div class="flex gap-2 mb-2 flex-wrap">
                @foreach($product->images as $img)
                    <img src="{{ $img }}" alt="" class="w-14 h-16 object-cover border border-gray-200">
                @endforeach
            </div>
            <input type="file" name="gallery[]" multiple accept="image/*" class="input-field py-2">
            <p class="text-xs text-gray-400 mt-1">Upload new images, or enter URLs below (one per line):</p>
            <textarea name="images" rows="3" class="input-field resize-none mt-2" placeholder="https://...">{{ old('images', implode("\n", $product->images)) }}</textarea>
            @error('images') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div>
            <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Description *</label>
            <textarea name="description" rows="4" required class="input-field resize-none">{{ old('description', $product->description) }}</textarea>
            @error('description') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Rating (0-5)</label>
                <input type="number" name="rating" step="0.1" value="{{ old('rating', $product->rating) }}" class="input-field">
            </div>
            <div>
                <label class="text-xs font-semibold text-gray-500 uppercase tracking-wide block mb-1.5">Reviews</label>
                <input type="number" name="reviews" value="{{ old('reviews', $product->reviews) }}" class="input-field">
            </div>
        </div>

        <div class="flex items-center gap-6">
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="in_stock" value="1" {{ old('in_stock', $product->in_stock) ? 'checked' : '' }}>
                In Stock
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_new" value="1" {{ old('is_new', $product->is_new) ? 'checked' : '' }}>
                New Arrival
            </label>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="is_bestseller" value="1" {{ old('is_bestseller', $product->is_bestseller) ? 'checked' : '' }}>
                Best Seller
            </label>
        </div>

        <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn-primary py-3 px-6 text-xs">Update Product</button>
            <a href="{{ route('admin.products') }}" class="text-sm text-gray-400 hover:text-black underline">Cancel</a>
        </div>
    </form>

    <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" class="mt-6 p-4 bg-red-50 border border-red-100"
          onsubmit="return confirm('Are you sure you want to delete {{ addslashes($product->name) }}? This cannot be undone.');">
        @csrf @method('DELETE')
        <p class="text-xs text-red-700 font-semibold mb-2">Danger Zone</p>
        <button type="submit" class="text-xs text-red-600 underline hover:text-red-800">Delete this product permanently</button>
    </form>
</div>
@endsection

@push('scripts')
<script>
function productForm(initial) {
    const allColors = {
        'Black': '#0a0a0a',
        'White': '#FFFFFF',
        'Grey': '#808080',
        'Red': '#CC0000',
        'Gold': '#FFD700',
        'Olive': '#556B2F',
        'Beige': '#C4A882',
        'Navy': '#000080',
        'Khaki': '#C3B091',
    };

    const sizeMap = {
        't-shirts': ['XS', 'S', 'M', 'L', 'XL', 'XXL'],
        'pants': ['28', '30', '32', '34', '36', '38'],
        'hats': ['One Size'],
        'necklaces': ['18"', '20"', '22"', '24"'],
    };

    const colorMap = {
        't-shirts': ['Black', 'White', 'Grey', 'Red', 'Gold'],
        'pants': ['Black', 'Grey', 'Olive', 'Khaki', 'Navy'],
        'hats': ['Black', 'White', 'Grey', 'Olive'],
        'necklaces': ['Gold', 'Silver', 'Black'],
    };

    return {
        category: initial.category,
        colorOptions: {},
        selectedColors: [],
        selectedSizes: [],
        colorsHex: '',
        colorsNames: '',
        sizesValue: '',
        sizeOptions: [],
        sizeHint: 'Select a category first',

        init() {
            this.rebuildColorOptions();
            this.selectedColors = (initial.colors || []).slice();
            this.selectedSizes = (initial.sizes || []).slice();
            this.colorsHex = this.selectedColors.join(',');
            this.colorsNames = (initial.color_names || []).join(',');
            this.sizesValue = this.selectedSizes.join(',');
            if (this.category) {
                this.sizeOptions = sizeMap[this.category] || [];
                this.sizeHint = this.sizeOptions.length ? 'Click sizes above to select' : '';
            }
        },

        rebuildColorOptions() {
            const relevant = colorMap[this.category] || ['Black', 'White'];
            this.colorOptions = {};
            relevant.forEach(k => { if (allColors[k]) this.colorOptions[k] = allColors[k]; });
        },

        onCategoryChange() {
            this.sizeOptions = sizeMap[this.category] || [];
            this.selectedSizes = [];
            this.sizesValue = '';
            this.sizeHint = this.sizeOptions.length ? 'Click sizes above to select' : '';
            this.rebuildColorOptions();
            this.selectedColors = [];
            this.colorsHex = '';
            this.colorsNames = '';
        },

        toggleColor(name, hex) {
            const idx = this.selectedColors.indexOf(hex);
            if (idx > -1) {
                this.selectedColors.splice(idx, 1);
            } else {
                this.selectedColors.push(hex);
            }
            this.colorsHex = this.selectedColors.join(',');
            this.colorsNames = Object.keys(this.colorOptions)
                .filter(k => this.selectedColors.includes(this.colorOptions[k]))
                .join(',');
        },

        toggleSize(size) {
            const idx = this.selectedSizes.indexOf(size);
            if (idx > -1) {
                this.selectedSizes.splice(idx, 1);
            } else {
                this.selectedSizes.push(size);
            }
            this.sizesValue = this.selectedSizes.join(',');
        }
    }
}
</script>
@endpush
