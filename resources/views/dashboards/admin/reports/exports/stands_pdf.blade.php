<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Stand Bookings Report</title>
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
    <h1>Stand Bookings Report</h1>

    <div class="summary">
        <div class="summary-item"><strong>Total Stands Booked:</strong> {{ $totalCount }}</div>
        <div class="summary-item"><strong>Total Revenue:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div class="summary-item"><strong>Generated On:</strong> {{ now()->format('d M Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Booking #</th>
                <th>Event</th>
                <th>Stand Name</th>
                <th>Business Name</th>
                <th>Booking Date</th>
                <th>Amount</th>
                <th>Payment Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($standBookings as $booking)
            <tr>
                <td>{{ $booking->booking_number }}</td>
                <td>{{ $booking->event->title }}</td>
                <td>{{ $booking->stand->name }}</td>
                <td>{{ $booking->business_name }}</td>
                <td>{{ $booking->created_at->format('Y-m-d H:i') }}</td>
                <td class="text-right">Rp {{ number_format($booking->amount_paid, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($booking->payment_status == 'success' || $booking->payment_status == 'paid')
                    <span class="status-success">{{ ucfirst($booking->payment_status) }}</span>
                    @elseif($booking->payment_status == 'pending')
                    <span class="status-pending">{{ ucfirst($booking->payment_status) }}</span>
                    @elseif($booking->payment_status == 'failed' || $booking->payment_status == 'expired')
                    <span class="status-failed">{{ ucfirst($booking->payment_status) }}</span>
                    @else
                    {{ ucfirst($booking->payment_status) }}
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