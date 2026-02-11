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
        <h3>Receive Payment</h3>

        <form method="POST" action="{{ route('payments.store') }}">
            @csrf

            <div class="mb-3">
                <label>Customer (optional)</label>
                <select name="customer_id" class="form-control">
                    <option value="">Walk-in / Unknown</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}"
                            {{ optional($sale)->customer_id == $customer->id ? 'selected' : '' }}>
                            {{ $customer->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            @if ($sale)
                <input type="hidden" name="sale_id" value="{{ $sale->id }}">
                <div class="alert alert-info">
                    Invoice: <strong>{{ $sale->invoice_no }}</strong><br>
                    Due: <strong>{{ $sale->due_amount }}</strong>
                </div>
            @endif

            <div class="mb-3">
                <label>Amount</label>
                <input type="number" name="amount" class="form-control" required>
            </div>

            <div class="mb-3">
                <label>Payment Method</label>
                <select name="method" class="form-control">
                    <option value="cash">Cash</option>
                    <option value="card">Card</option>
                    <option value="bank">Bank</option>
                    <option value="cheque">Cheque</option>
                </select>
            </div>

            <div class="mb-3">
                <label>Reference</label>
                <input type="text" name="reference" class="form-control">
            </div>

            <button class="btn btn-success">Receive Payment</button>
        </form>
    </div>
@endsection
