@extends('layouts.main')

@section('content')
    <div class="container-fluid">

        <h3 class="mb-3">Add Stock Entry</h3>

        <div class="card shadow-sm">
            <div class="card-body">

                <form action="{{ route('stock.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select id="categorySelect" class="form-select">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Product</label>
                        <select name="product_id" id="productSelect" class="form-select" required>
                            <option value="">Select Product</option>
                            @foreach ($categories as $category)
                                @foreach ($category->products as $product)
                                    <option value="{{ $product->id }}" data-category="{{ $category->id }}">
                                        {{ $product->name }} (Stock: {{ $product->current_stock }})
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>


                    <div class="mb-3">
                        <label class="form-label">Quantity Added</label>
                        <input type="number" name="quantity_added" class="form-control" required min="1">
                        @error('quantity_added')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Cost Price (per unit)</label>
                        <input type="number" name="cost_price" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Reference (optional)</label>
                        <input type="text" name="reference" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Entry Date</label>
                        <input type="date" name="entry_date" class="form-control">
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Note</label>
                        <textarea name="note" class="form-control" rows="3"></textarea>
                    </div>

                    <a href="{{ route('stock.index') }}" class="btn btn-secondary">Cancel</a>
                    <button class="btn btn-primary">Save Entry</button>
                </form>

            </div>
        </div>

    </div>
    <script>
        document.getElementById('categorySelect').addEventListener('change', function() {
            const categoryId = this.value;
            const productSelect = document.getElementById('productSelect');

            [...productSelect.options].forEach(option => {
                if (!option.dataset.category) return;

                option.hidden = categoryId && option.dataset.category !== categoryId;
            });

            productSelect.value = '';
        });
    </script>
@endsection
