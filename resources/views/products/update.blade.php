@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 py-8">
    <div class="max-w-4xl mx-auto bg-white rounded-2xl shadow p-8">
        <h1 class="text-2xl font-bold mb-4">Update Product</h1>

        <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label class="block font-semibold mb-2">Product Name</label>
                <input type="text" name="product_name" value="{{ old('product_name', $product->product_name) }}"
                       class="w-full px-4 py-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Price (₹)</label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $product->price) }}"
                       class="w-full px-4 py-2 border rounded" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">SKU</label>
                <input type="text" name="sku" value="{{ old('sku', $product->sku) }}"
                       class="w-full px-4 py-2 border rounded font-mono" required>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Status</label>
                <select name="status" class="w-full px-4 py-2 border rounded">
                    <option value="active" {{ $product->status === 'active' ? 'selected' : '' }}>Active</option>
                    <option value="inactive" {{ $product->status === 'inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block font-semibold mb-2">Add New Images</label>
                <input type="file" name="image[]" multiple accept="image/*">
            </div>

            @if($product->images->count())
                <div class="mb-4">
                    <label class="block font-semibold mb-2">Current Images</label>
                    <div class="flex flex-wrap gap-4">
                        @foreach($product->images as $img)
                            <div class="relative">
                                <img src="{{ asset('storage/' . $img->image_path) }}" class="w-24 h-24 object-cover rounded">
                                <form action="{{ route('products.deleteImage', [$product->id, $img->id]) }}" method="POST"
                                      class="absolute top-0 right-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 text-white rounded-full px-2 py-1 text-xs">
                                        ×
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex space-x-4">
                <a href="{{ route('products.index') }}"
                   class="px-6 py-2 bg-gray-200 rounded hover:bg-gray-300">Cancel</a>
                <button type="submit"
                        class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Update Product</button>
            </div>
        </form>
    </div>
</div>
@endsection
