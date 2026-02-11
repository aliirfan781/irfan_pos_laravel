<!DOCTYPE html>
<html>

<head>
    <title>Customer Statement</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            margin: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h2 {
            margin: 0;
        }

        .header p {
            margin: 2px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #000;
            padding: 6px;
            text-align: left;
        }

        th {
            background: #f0f0f0;
        }

        .text-right {
            text-align: right;
        }

        .summary {
            margin-top: 20px;
            width: 40%;
            float: right;
        }

        .footer {
            margin-top: 80px;
            display: flex;
            justify-content: space-between;
        }

        @media print {

            nav,
            #sidebar,
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Sherpao Plywoods</h2>
        <p><strong>Wholesale Dealer</strong></p>
        <p>Swat, Pakistan</p>
        <hr>
    </div>

    <p>
        <strong>Customer:</strong> {{ $customer->name }} <br>
        <strong>Phone:</strong> {{ $customer->phone }} <br>
        <strong>Date:</strong> {{ now()->format('d-m-Y') }} <br>
        <strong>Statement Type:</strong>
        {{ $type === 'due' ? 'Due Only' : 'Complete Statement' }}
    </p>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Date</th>
                <th>Invoice</th>
                <th>Total</th>
                <th>Paid</th>
                <th>Due</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalDue = 0;
            @endphp

            @foreach ($sales as $index => $sale)
                @php
                    $totalDue += $sale->due_amount;
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $sale->sale_date }}</td>
                    <td>{{ $sale->invoice_no }}</td>
                    <td class="text-right">{{ $sale->total_amount }}</td>
                    <td class="text-right">{{ $sale->paid_amount }}</td>
                    <td class="text-right">{{ $sale->due_amount }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary">
        <table>
            <tr>
                <th>Total Due</th>
                <td class="text-right"><strong>{{ $totalDue }}</strong></td>
            </tr>
        </table>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        <div>
            <p>Customer Signature</p>
            <br><br>
            _______________________
        </div>

        <div>
            <p>Authorized Signature</p>
            <br><br>
            _______________________
        </div>
    </div>

    <div class="no-print" style="margin-top: 30px;">
        <button onclick="window.print()">Print Statement</button>
    </div>

</body>

</html>
