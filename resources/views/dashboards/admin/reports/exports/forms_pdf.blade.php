<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Form Registrations Report</title>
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

        .checked-in {
            color: green;
            font-weight: bold;
        }

        .not-checked-in {
            color: orange;
            font-weight: bold;
        }
    </style>
</head>

<body>
    <h1>Form Registrations Report</h1>

    <div class="summary">
        <div class="summary-item"><strong>Total Form Submissions:</strong> {{ $totalCount }}</div>
        <div class="summary-item"><strong>Total Revenue:</strong> Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
        <div class="summary-item"><strong>Generated On:</strong> {{ now()->format('d M Y H:i:s') }}</div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Registration #</th>
                <th>Event</th>
                <th>Form Type</th>
                <th>Participant</th>
                <th>Submission Date</th>
                <th>Amount</th>
                <th>Payment Status</th>
                <th>Check-in</th>
            </tr>
        </thead>
        <tbody>
            @foreach($formResponses as $response)
            <tr>
                <td>{{ $response->registration_number }}</td>
                <td>{{ $response->event->title }}</td>
                <td>{{ $response->formTemplate->name }}</td>
                <td>{{ $response->getParticipantName() }}</td>
                <td>{{ $response->created_at->format('Y-m-d H:i') }}</td>
                <td class="text-right">Rp {{ number_format($response->amount_paid, 0, ',', '.') }}</td>
                <td class="text-center">
                    @if($response->payment_status == 'success' || $response->payment_status == 'paid')
                    <span class="status-success">{{ ucfirst($response->payment_status) }}</span>
                    @elseif($response->payment_status == 'pending')
                    <span class="status-pending">{{ ucfirst($response->payment_status) }}</span>
                    @elseif($response->payment_status == 'failed' || $response->payment_status == 'expired')
                    <span class="status-failed">{{ ucfirst($response->payment_status) }}</span>
                    @else
                    {{ ucfirst($response->payment_status) }}
                    @endif
                </td>
                <td class="text-center">
                    @if($response->check_in_time)
                    <span class="checked-in">Checked In</span>
                    @else
                    <span class="not-checked-in">Not Checked In</span>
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