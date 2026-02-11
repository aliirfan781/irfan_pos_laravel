@extends('layouts.main')

@section('content')
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="p-6">
        <h2 class="text-2xl font-bold mb-4">Add New Product</h2>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 text-red-700 p-3 rounded">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>• {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('products.store') }}" method="POST" class="space-y-4">
            @csrf

            {{-- Category --}}
            <div>
                <label class="block font-medium">Category</label>
                <select name="category_id" class="form-control" required>
                    <option value="">Select Category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium">Product Name</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>

            <div>
                <label class="block font-medium">SKU (optional)</label>
                <input type="text" name="sku" class="form-control" value="{{ old('sku') }}">
            </div>

            <div>
                <label class="block font-medium">Selling Price</label>
                <input type="number" name="price" class="form-control" value="{{ old('price') }}" required>
            </div>

            <div>
                <label class="block font-medium">Description</label>
                <textarea name="description" class="form-control">{{ old('description') }}</textarea>
            </div>

            <div class="flex justify-end space-x-3 mt-2">
                <a href="{{ route('products.index') }}" class="btn btn-secondary">
                    Cancel
                </a>
                <button type="submit" class="btn btn-primary">
                    Create Product
                </button>
            </div>
        </form>
    </div>
@endsection
