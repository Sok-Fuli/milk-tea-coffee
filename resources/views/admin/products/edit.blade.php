@extends('admin.layouts.app')

@section('title', 'Edit Product')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">

    <h1 class="text-2xl font-bold mb-6">Edit Product</h1>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 p-4 rounded mb-5">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('admin.products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        <div class="mb-4">
            <label class="block mb-2 font-medium">Product Name</label>
            <input type="text" name="name"
                value="{{ old('name', $product->name) }}"
                class="w-full border rounded-lg p-3" required>
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Category</label>
            <select name="category_id"
                class="w-full border rounded-lg p-3" required>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Description</label>
            <textarea name="description"
                class="w-full border rounded-lg p-3"
                rows="3">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Price ($)</label>
            <input type="number" name="price"
                value="{{ old('price', $product->price) }}"
                step="0.01" min="0.01"
                class="w-full border rounded-lg p-3" required>
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Stock</label>
            <input type="number" name="stock"
                value="{{ old('stock', $product->stock) }}"
                min="0"
                class="w-full border rounded-lg p-3" required>
        </div>

        <div class="mb-4">
            <label class="block mb-2 font-medium">Current Image</label>

            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                    class="w-32 h-32 object-cover rounded-lg mb-3">
            @else
                <p class="text-gray-500 mb-3">No image uploaded.</p>
            @endif

            <label class="block mb-2 font-medium">Choose New Image</label>
            <input type="file" name="image"
                accept="image/png,image/jpeg,image/webp"
                class="w-full border rounded-lg p-3">
        </div>

        <div class="mb-6">
            <label class="flex items-center gap-2">
                <input type="checkbox" name="is_available" value="1"
                    {{ old('is_available', $product->is_available) ? 'checked' : '' }}>
                Available for sale
            </label>
        </div>

        <div class="flex gap-3">
            <button type="submit"
                class="bg-orange-500 text-white px-6 py-3 rounded-lg">
                Update Product
            </button>

            <a href="{{ route('admin.products.index') }}"
                class="bg-gray-200 px-6 py-3 rounded-lg">
                Cancel
            </a>
        </div>

    </form>
</div>

@endsection
