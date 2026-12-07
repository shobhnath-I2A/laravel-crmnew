<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice INV-{{ $invoice->id }}</title>
    <style>
        body {
            color: #222;
            font: 15px Arial, sans-serif;
            margin: 40px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
        }

        td,
        th {
            border: 1px solid #bbb;
            padding: 10px;
            text-align: left;
        }

        h1 {
            font-size: 24px;
        }

        @media print {
            button {
                display: none;
            }

            body {
                margin: 0;
            }
        }
    </style>
</head>

<body>
    <button onclick="window.print()">Print / Save PDF</button>
    <h1>Invoice INV-{{ $invoice->id }}</h1>
    <p>Query #{{ $query->id }} | Customer: {{ $query->name }}</p>
    <p>{{ $invoice->description }}</p>
    <p>Total: {{ $invoice->currency }} {{ number_format($invoice->amount_minor / 100, 2) }}</p>
    <table>
        <thead>
            <tr>
                <th>Receipt</th>
                <th>Date</th>
                <th>Reference</th>
                <th>Amount</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($invoice->payments as $payment)
                <tr>
                    <td>PAY-{{ $payment->id }}</td>
                    <td>{{ $payment->paid_on->format('d-m-Y') }}</td>
                    <td>{{ $payment->reference }}</td>
                    <td>{{ $invoice->currency }} {{ number_format($payment->amount_minor / 100, 2) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No payments recorded.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <p>Outstanding: {{ $invoice->currency }} {{ number_format(($invoice->amount_minor - $invoice->payments->sum('amount_minor')) / 100, 2) }}</p>
    <p>Manual billing record. Tax breakdown and statutory invoice details are not configured.</p>
</body>

</html>
