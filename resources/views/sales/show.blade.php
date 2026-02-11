@extends('layouts.main')

@section('content')
    <style>
        @media print {

            body {
                margin: 0;
                padding: 0;
                font-family: monospace;
                font-size: 12px;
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

            th,
            td {
                padding: 2px 0;
                font-size: 11px;
                border: none;
            }

            hr {
                border-top: 1px dashed #000;
                margin: 6px 0;
            }
        }
    </style>

    <div class="receipt">

        {{-- BUSINESS HEADER --}}
        <div class="text-center">
            <h5 class="fw-bold mb-1">Sherpao Plywoods</h5>
            <small>Wholesale Dealer</small><br>
            <small>Swat, Pakistan</small>
        </div>

        <hr>

        {{-- INVOICE INFO --}}
        <small><strong>Invoice:</strong> {{ $sale->invoice_no }}</small><br>
        <small><strong>Date:</strong> {{ $sale->sale_date }}</small><br>
        <small><strong>Salesman:</strong> {{ $sale->user->name ?? 'N/A' }}</small><br>
        <small><strong>Customer:</strong> {{ $sale->customer?->name ?? 'Walk-in Customer' }}</small>

        <hr>

        {{-- ITEMS --}}
        <table>
            <thead>
                <tr>
                    <th>Item</th>
                    <th class="text-center">Qty</th>
                    <th class="text-end">Amt</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($sale->saleItems as $item)
                    <tr>
                        <td>{{ $item->product->name }}</td>
                        <td class="text-center">{{ $item->quantity }}</td>
                        <td class="text-end">{{ $item->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <hr>

        {{-- TOTALS --}}
        <div class="text-end">
            <small>Sub Total: {{ $sale->sub_total }}</small><br>
            <small>Discount: {{ $sale->discount }}</small><br>
            <strong>Total: {{ $sale->total_amount }}</strong><br>
            <small>Paid: {{ $sale->paid_amount }}</small><br>
            <strong>Due: {{ $sale->due_amount }}</strong>
        </div>

        <hr>

        {{-- FOOTER --}}
        <div class="text-center">
            <small>Thank you for your business</small><br>
            <small>Visit Again</small>
        </div>

        {{-- FEED SPACE FOR AUTO CUT --}}
        <div style="height:12mm;"></div>

        {{-- ACTION BUTTONS (SCREEN ONLY) --}}
        <div class="mt-3 text-center">
            <button onclick="window.print()" class="btn btn-primary btn-sm">
                <i class="bi bi-printer"></i> Print
            </button>

            <a href="{{ route('sales.index') }}" class="btn btn-secondary btn-sm">
                Back
            </a>
        </div>

    </div>
@endsection
