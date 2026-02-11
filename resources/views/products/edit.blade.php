@extends('layouts.main')

@section('content')
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">Edit Product</h2>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Category --}}
            <div class="mb-3">
                <label class="block font-medium">Category</label>
                <select name="category_id" class="form-control" required>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected($product->category_id == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="block font-medium">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ $product->name }}" required>
            </div>

            <div class="mb-3">
                <label class="block font-medium">SKU</label>
                <input type="text" name="sku" class="form-control" value="{{ $product->sku }}">
            </div>

            <div class="mb-3">
                <label class="block font-medium">Selling Price</label>
                <input type="number" name="price" class="form-control" value="{{ $product->price }}" required>
            </div>

            <div class="mb-3">
                <label class="block font-medium">Cost Price</label>
                <input type="number" name="cost_price" class="form-control" value="{{ $product->cost_price }}">
            </div>

            <div class="mb-3">
                <label class="block font-medium">Description</label>
                <textarea name="description" class="form-control">{{ $product->description }}</textarea>
            </div>

            <div class="flex justify-end space-x-3">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Update Product
                </button>
            </div>
        </form>
    </div>
@endsection
