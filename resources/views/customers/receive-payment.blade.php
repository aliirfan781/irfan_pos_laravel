@extends('layouts.main')

@section('content')
<div class="container">
    <h2>Receive Payment - {{ $customer->name }}</h2>

    <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-secondary mb-3">Back</a>

    <form action="{{ route('customers.receivePayment', $customer->id) }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Amount</label>
            <input type="number" name="amount" class="form-control"
                   max="{{ $customer->due_amount }}" required>
        </div>

        <div class="mb-3">
            <label>Payment Method</label>
            <select name="method" class="form-select">
                <option value="cash">Cash</option>
                <option value="card">Card</option>
                <option value="bank">Bank Transfer</option>
                <option value="cheque">Cheque</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Reference</label>
            <input type="text" name="reference" class="form-control">
        </div>

        <div class="mb-3">
            <label>Payment Date</label>
            <input type="date" name="payment_date" class="form-control" 
                   value="{{ date('Y-m-d') }}">
        </div>

        <button class="btn btn-success">Submit Payment</button>
    </form>
</div>
@endsection
