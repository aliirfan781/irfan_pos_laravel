@extends('layouts.main')

@section('content')
    <div class="container-fluid">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="page-title">Products</h1>
            <a href="{{ route('products.create') }}" class="btn btn-primary">
                Add Product
            </a>
        </div>

        {{-- Category Filter --}}
        <div class="row mb-3">
            <div class="col-md-4">
                <select id="categoryFilter" class="form-control">
                    <option value="">All Categories</option>
                    @foreach ($categories as $category)
                        <option value="cat-{{ $category->id }}">
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- Category-wise Listing --}}
        @foreach ($categories as $category)
            <div class="card mb-4 category-block cat-{{ $category->id }}">
                <div class="card-header bg-secondary text-white">
                    <strong>{{ $category->name }}</strong>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped mb-0">
                        <thead class="table-secondary">
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>SKU</th>
                                <th>Price</th>
                                <th>Cost Price</th>
                                <th>Stock</th>
                                <th width="150">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($category->products as $product)
                                <tr>
                                    <td>{{ $product->id }}</td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->sku }}</td>
                                    <td>{{ $product->price }}</td>
                                    <td>{{ $product->cost_price ?? '-' }}</td>
                                    <td>{{ $product->current_stock }}</td>
                                    <td>
                                        <a href="{{ route('products.edit', $product->id) }}"
                                            class="btn btn-sm btn-warning">Edit</a>

                                        <form action="{{ route('products.destroy', $product->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Delete this product?')">
                                                Delete
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        No products in this category
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

    </div>

    {{-- Simple Filter JS --}}
    <script>
        document.getElementById('categoryFilter').addEventListener('change', function() {
            const value = this.value;
            document.querySelectorAll('.category-block').forEach(block => {
                block.style.display = (!value || block.classList.contains(value)) ?
                    'block' :
                    'none';
            });
        });
    </script>
@endsection
