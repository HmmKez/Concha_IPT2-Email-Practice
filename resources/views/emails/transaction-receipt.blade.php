<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Transaction Receipt</title>
</head>
<body>
    <h2>Transaction Receipt</h2>

    <p>Hello {{ $transaction->account->customer->name ?? 'Customer' }},</p>

    <p>Your transaction has been successfully processed.</p>

    <ul>
        <li><strong>Transaction Number:</strong> {{ $transaction->transaction_number }}</li>
        <li><strong>Type:</strong> {{ ucfirst($transaction->type) }}</li>
        <li><strong>Amount:</strong> ₱{{ number_format($transaction->amount, 2) }}</li>
        <li><strong>Date:</strong> {{ $transaction->transaction_date->format('F d, Y') }}</li>
        <li><strong>Balance After:</strong> ₱{{ number_format($transaction->balance_after, 2) }}</li>
    </ul>

    <p>Thank you for your business.</p>
</body>
</html>