<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Monthly Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f0f0f0; }
        .text-right { text-align: right; }
    </style>
</head>
<body>

<h2>Monthly Transaction Report</h2>
<p>
    Month: {{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}
</p>

<table>
    <thead>
        <tr>
            <th>Client Name</th>
            <th>Account No.</th>
            <th>Disbursements</th>
            <th>Payments</th>
        </tr>
    </thead>
    <tbody>
        @foreach($report as $row)
        <tr>
            <td>{{ $row['client_name'] }}</td>
            <td>{{ $row['account_number'] }}</td>
            <td class="text-right">
                ₱{{ number_format($row['disbursement'], 2) }}
            </td>
            <td class="text-right">
                ₱{{ number_format($row['payment'], 2) }}
            </td>
        </tr>
        @endforeach
    </tbody>
    <tfoot>
        <tr>
            <td colspan="2" class="text-right"><strong>TOTAL</strong></td>
            <td class="text-right">
                <strong>₱{{ number_format($totalDisbursement, 2) }}</strong>
            </td>
            <td class="text-right">
                <strong>₱{{ number_format($totalPayment, 2) }}</strong>
            </td>
        </tr>
    </tfoot>
</table>

</body>
</html>