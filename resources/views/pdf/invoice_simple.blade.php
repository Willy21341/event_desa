<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            color: #333;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
            border: 1px solid #eee;
        }

        .invoice-header {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        table th,
        table td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .total {
            font-weight: bold;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <div class="invoice-header">
            <h2>INVOICE</h2>
            <p>{{ $transaction->created_at->format('d/m/Y') }}</p>
        </div>

        <table>
            <tr>
                <th>Reference Number:</th>
                <td>
                    @if($type == 'stand')
                    {{ $transaction->booking_number }}
                    @else
                    {{ $transaction->registration_number }}
                    @endif
                </td>
            </tr>
            <tr>
                <th>Date:</th>
                <td>{{ $transaction->created_at->format('d/m/Y') }}</td>
            </tr>
            <tr>
                <th>Status:</th>
                <td>PAID</td>
            </tr>
        </table>

        <h3>Item Detail:</h3>
        <table>
            <tr>
                <th>Item</th>
                <th>Price</th>
            </tr>
            <tr>
                <td>
                    @if($type == 'ticket')
                    Ticket: {{ $transaction->ticket->name ?? 'Event Ticket' }} ({{ $transaction->event->title ?? 'Event' }})
                    @elseif($type == 'form')
                    Registration: {{ $transaction->formTemplate->name ?? 'Event Registration' }} ({{ $transaction->event->title ?? 'Event' }})
                    @elseif($type == 'stand')
                    Stand: {{ $transaction->stand->name ?? 'Event Stand' }} ({{ $transaction->event->title ?? 'Event' }})
                    @endif
                </td>
                <td>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</td>
            </tr>
            <tr class="total">
                <th>Total</th>
                <td>Rp {{ number_format($transaction->amount_paid, 0, ',', '.') }}</td>
            </tr>
        </table>

        <div>
            <p><strong>Note:</strong> This is an official receipt of your payment. Please keep this for your records.</p>
            <p>Thank you for your payment!</p>
        </div>
    </div>
</body>

</html>