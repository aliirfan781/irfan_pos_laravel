@extends('layouts.main')

@section('content')
    <style>
        @media print {
            body {
                font-size: 12px;
                margin: 0;
                padding: 0;
            }

            nav,
            #sidebar,
            .btn {
                display: none !important;
            }

            .receipt {
                width: 80mm;
                margin: 0 auto;
            }

            table {
                width: 100%;
                border-collapse: collapse;
            }

            td {
                padding: 4px 2px;
                font-size: 11px;
            }

            hr {
                border-top: 1px dashed #000;
            }
        }
    </style>

    <div class="receipt">

        <div class="text-center mb-2">
            <h5 class="fw-bold mb-0">Sherpao Plywoods</h5>
            <small>Wholesale Dealer</small><br>
            <small>Swat, Pakistan</small>
            <hr>
        </div>

        <p>
            <strong>Receipt #:</strong> {{ $payment->id }}<br>
            <strong>Date:</strong> {{ $payment->created_at->format('Y-m-d') }}<br>
            <strong>Customer:</strong>
            {{ $payment->customer?->name ?? 'Walk-in Customer' }}
        </p>

        <hr>

        <table>
            <tr>
                <td>Payment Amount</td>
                <td class="text-end">{{ $payment->amount }}</td>
            </tr>
            <tr>
                <td>Method</td>
                <td class="text-end">{{ ucfirst($payment->method) }}</td>
            </tr>
            @if ($payment->reference)
                <tr>
                    <td>Reference</td>
                    <td class="text-end">{{ $payment->reference }}</td>
                </tr>
            @endif
        </table>

        <hr>

        @if ($payment->sale)
            <p><strong>Against Invoice:</strong> #{{ $payment->sale->invoice_no }}</p>
        @endif

        <p class="text-center mt-2">
            Thank you for your business
        </p>

        <div class="text-center mt-3 no-print">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                Print Receipt
            </button>
            <a href="{{ route('customers.show', $payment->customer_id) }}" class="btn btn-secondary btn-sm">
                Back
            </a>
        </div>

    </div>
@endsection
