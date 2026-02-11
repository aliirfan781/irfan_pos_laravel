@extends('layouts.main')

@section('content')
    <div class="container">
        <h3>Payments</h3>

        <a href="{{ route('payments.create') }}" class="btn btn-primary mb-3">
            Receive Payment
        </a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Customer</th>
                    <th>Sale</th>
                    <th>Amount</th>
                    <th>Method</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @foreach ($payments as $payment)
                    <tr>
                        <td>{{ $payment->created_at->format('d-m-Y') }}</td>
                        <td>{{ $payment->customer->name ?? 'Walk-in' }}</td>
                        <td>{{ $payment->sale->invoice_no ?? '-' }}</td>
                        <td>{{ $payment->amount }}</td>
                        <td>{{ ucfirst($payment->method) }}</td>
                        <td>
                            <a href="{{ route('payments.show', $payment) }}" class="btn btn-sm btn-info">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
