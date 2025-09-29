<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Ticket Sales Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h1 {
            text-align: center;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .summary {
            margin-bottom: 20px;
        }

        .summary-item {
            margin-bottom: 5px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 5px;
            font-size: 10px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            margin-top: 20px;
            text-align: right;
            font-size: 10px;
        }

        .status-success,
        .status-paid {
            color: green;
            font-weight: bold;
        }

        .status-pending {
            color: orange;
            font-weight: bold;
        }

        .status-failed,
        .status-expired {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Ticket Sales Report</h1>

    <div class="summary">
        <div class="summary-item"><strong>Total Tickets:</strong> {{ $totalCount }}</div>
        <div class="summary-item"><strong>Total Revenue:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div class="summary-item"><strong>Generated On:</strong> {{ now()->format('d M Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Registration #</th>
                <th>Event</th>
                <th>Ticket Type</th>
                <th>Customer</th>
                <th>Purchase Date</th>
                <th>Price</th>
                <th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ticketSales as $sale)
            <tr>
                <td>{{ $sale->registration_number }}</td>
                <td>{{ $sale->event->title }}</td>
                <td>{{ $sale->ticket->name }}</td>
                <td>{{ $sale->name }}</td>
                <td>{{ $sale->created_at->format('Y-m-d H:i') }}</td>
                <td class="text-right">Rp {{ number_format($sale->amount_paid, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($sale->payment_status == 'success' || $sale->payment_status == 'paid')
                    <span class="status-success">{{ ucfirst($sale->payment_status) }}</span>
                    @elseif($sale->payment_status == 'pending')
                    <span class="status-pending">{{ ucfirst($sale->payment_status) }}</span>
                    @elseif($sale->payment_status == 'failed' || $sale->payment_status == 'expired')
                    <span class="status-failed">{{ ucfirst($sale->payment_status) }}</span>
                    @else
                    {{ ucfirst($sale->payment_status) }}
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Report generated from Event Management System
    </div>
</body>

</html>