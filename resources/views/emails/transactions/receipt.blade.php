@component('mail::message')
# Transaction Receipt

Hello {{ $customer->name }},

This is a receipt for your recent transaction.

**Transaction Number:** {{ $transaction->transaction_number }}  
**Transaction Type:** {{ ucfirst($transaction->type) }}  
**Amount:** ₱{{ number_format($transaction->amount, 2) }}  
**Balance After Transaction:** ₱{{ number_format($transaction->balance_after, 2) }}  
**Transaction Date:** {{ $transaction->transaction_date->format('M d, Y') }}

@if($transaction->type === 'payment')
**Payment Method:** {{ ucfirst($transaction->payment_method ?? 'N/A') }}  
**Reference Number:** {{ $transaction->reference_number ?? 'N/A' }}
@endif

Thank you for your transaction.

Regards,  
{{ config('app.name') }}
@endcomponent
