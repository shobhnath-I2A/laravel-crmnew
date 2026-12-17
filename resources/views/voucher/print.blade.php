<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Voucher VCH-{{ $voucher->id }}</title>
    <style>
       body { font: 15px Arial, sans-serif; margin: 40px; color: #222 } table { border-collapse: collapse; width: 100% } td, th { padding: 10px; border: 1px solid #bbb; text-align: left } h1 { font-size: 24px } @media print { button { display: none } body { margin: 0 } }
    </style>
</head>

<body><button onclick="window.print()">Print / Save PDF</button>
    <h1>Travel service voucher VCH-{{ $voucher->id }}</h1>
    <p>Query #{{ $query->id }} · Issued {{ $voucher->created_at->format('d-m-Y') }}</p>
    <table>
        @foreach ($voucher->snapshot as $key => $value)
            <tr>
                <th>{{ ucfirst(str_replace('_', ' ', $key)) }}</th>
                <td>{{ $value }}</td>
            </tr>
        @endforeach
    </table>
</body>

</html>
