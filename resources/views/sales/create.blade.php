@extends('layouts.main')

@section('content')

    <div class="container">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <h3 class="mb-4">Create Sale</h3>

        <form method="POST" action="{{ route('sales.store') }}">
            @csrf

            {{-- Customer --}}
            <div class="mb-3">
                <label class="form-label">Customer</label>
                <select name="customer_id" class="form-control">
                    <option value="">Walk-in Customer</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Products by Category --}}
            <h5 class="mt-4">Products</h5>

            @foreach ($categories as $category)
                <div class="card mb-3">
                    <div class="card-header">
                        <strong>{{ $category->name }}</strong>
                    </div>

                    <div class="card-body">
                        @foreach ($category->products as $product)
                            <div class="row align-items-center mb-2 product-row" data-product-id="{{ $product->id }}"
                                data-price="{{ $product->price }}">

                                <div class="col-md-4">
                                    {{ $product->name }}
                                    <small class="text-muted">(Stock: {{ $product->current_stock }})</small>
                                </div>

                                <div class="col-md-3">
                                    Rs {{ number_format($product->price) }}
                                </div>

                                <div class="col-md-3">
                                    <input type="number" min="0" class="form-control quantity-input"
                                        placeholder="Qty">
                                </div>

                                <div class="col-md-2 text-end">
                                    <strong class="item-total">0</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach

            {{-- Totals --}}
            <div class="card mt-4">
                <div class="card-body">
                    <div class="mb-2">
                        <label>Total Amount</label>
                        <input type="number" name="total_amount" id="totalAmount" class="form-control" readonly>
                    </div>

                    <div class="mb-2">
                        <label>Paid Amount</label>
                        <input type="number" name="paid_amount" id="paidAmount" class="form-control" value="0">
                    </div>

                    <div class="mb-2">
                        <label>Payment Method</label>
                        <select name="payment_method" class="form-control">
                            <option value="cash">Cash</option>
                            <option value="card">Card</option>
                            <option value="bank">Bank</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- Hidden items container --}}
            <div id="itemsContainer"></div>

            <button type="submit" class="btn btn-primary mt-3">
                Complete Sale
            </button>
        </form>
    </div>
@endsection

@vite('resources/js/sales.js')
