<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Payment details</title>
</head>
<body style="margin:0;padding:24px;background:#f4f6f8;font-family:Arial,sans-serif;color:#222;">
    <div style="max-width:680px;margin:0 auto;padding:24px;background:#fff;border:1px solid #e5e7eb;border-radius:6px;">
        <h2 style="margin:0 0 16px;">Payment details</h2>
        <p>Dear {{ $query->name ?: 'Customer' }},</p>
        <p>Please find the payment details for your scheduled installment.</p>

        <table cellpadding="8" cellspacing="0" style="border-collapse:collapse;border:1px solid #ddd;">
            <tbody>
                <tr>
                    <th style="border:1px solid #ddd;text-align:left;">Invoice</th>
                    <td style="border:1px solid #ddd;">INV-{{ $invoice->id }}</td>
                </tr>
                <tr>
                    <th style="border:1px solid #ddd;text-align:left;">Due date</th>
                    <td style="border:1px solid #ddd;">{{ $schedule->due_on->format('d M Y') }}</td>
                </tr>
                <tr>
                    <th style="border:1px solid #ddd;text-align:left;">Installment amount</th>
                    <td style="border:1px solid #ddd;">{{ $invoice->currency }} {{ number_format($schedule->amount_minor / 100, 2) }}</td>
                </tr>
                <tr>
                    <th style="border:1px solid #ddd;text-align:left;">Convenience fee</th>
                    <td style="border:1px solid #ddd;">{{ $invoice->currency }} {{ number_format($schedule->convenience_fee_minor / 100, 2) }}</td>
                </tr>
            </tbody>
        </table>

        <h3 style="margin:24px 0 8px;">Bank information</h3>
        <div style="white-space:pre-line;">{{ $bankInformation ?: 'Please contact us for bank transfer details.' }}</div>
    </div>
</body>
</html>
