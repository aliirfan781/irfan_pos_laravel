@extends('layouts.main')

@section('content')
    <div class="container">

        <h2>{{ $customer->name }}</h2>

        <div class="mb-3">
            <strong>Phone:</strong> {{ $customer->phone }} <br>
            <strong>Email:</strong> {{ $customer->email }} <br>
            <strong>Address:</strong> {{ $customer->address }} <br>
        </div>

        <hr>

        <h4>Account Summary</h4>

        <div class="mt-3">
            <a href="{{ route('customers.statement', [$customer->id, 'type' => 'full']) }}"
                class="btn btn-outline-primary btn-sm">
                Print Full Statement
            </a>

            <a href="{{ route('customers.statement', [$customer->id, 'type' => 'due']) }}"
                class="btn btn-outline-danger btn-sm">
                Print Due Statement
            </a>
        </div>


        <p><strong>Total Sales:</strong> {{ $customer->total_sales_amount }}</p>
        <p><strong>Total Paid:</strong> {{ $customer->total_payments }}</p>

        <p><strong>Due Amount:</strong>
            @if ($customer->due_amount > 0)
                <span class="text-danger fw-bold">{{ $customer->due_amount }}</span>
            @else
                <span class="text-success fw-bold">Paid</span>
            @endif
        </p>

        @if ($customer->due_amount > 0)
            <div class="mt-2">
                <a href="{{ route('payments.create', ['customer_id' => $customer->id]) }}" class="btn btn-warning btn-sm">
                    Receive Payment (Full Form)
                </a>
            </div>
            <div class="card p-3 mb-3">
                <h5>Receive Payment</h5>

                <form action="{{ route('customers.receivePayment', $customer->id) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label>Amount</label>
                        <input type="number" name="amount" class="form-control" max="{{ $customer->due_amount }}"
                            required>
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
                        <input type="date" name="payment_date" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>

                    <button class="btn btn-success">Submit Payment</button>
                </form>
            </div>
        @endif

        <hr>

        <h4>Sales History</h4>

        @if ($sales->count() == 0)
            <p>No sales yet.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Sale ID</th>
                        <th>Date</th>
                        <th>Total Amount</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($sales as $sale)
                        <tr>
                            <td>{{ $sale->id }}</td>
                            <td>{{ $sale->created_at->format('Y-m-d') }}</td>
                            <td>{{ $sale->total_amount }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

        <hr>

        <h4>Payment History</h4>

        @if ($payments->count() == 0)
            <p>No payments yet.</p>
        @else
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Payment ID</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($payments as $payment)
                        <tr>
                            <td>{{ $payment->id }}</td>
                            <td>{{ $payment->created_at->format('Y-m-d') }}</td>
                            <td>{{ $payment->amount }}</td>
                            <td>{{ ucfirst($payment->method) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif

    </div>
@endsection
