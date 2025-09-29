<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengingat Pembayaran</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }

        .header {
            background-color: #FF9800;
            padding: 20px;
            text-align: center;
            border-radius: 5px 5px 0 0;
        }

        .header h1 {
            color: white;
            margin: 0;
            font-size: 24px;
        }

        .content {
            background-color: #f9f9f9;
            padding: 20px;
            border-left: 1px solid #ddd;
            border-right: 1px solid #ddd;
        }

        .details {
            background-color: #fff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
        }

        .details table {
            width: 100%;
            border-collapse: collapse;
        }

        .details table td {
            padding: 8px;
            border-bottom: 1px solid #eee;
        }

        .details table td:first-child {
            font-weight: bold;
            width: 40%;
        }

        .payment-button {
            text-align: center;
            margin: 30px 0;
        }

        .payment-button a {
            background-color: #4CAF50;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
        }

        .payment-button a:hover {
            background-color: #45a049;
        }

        .deadline {
            background-color: #ffecb3;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #FF9800;
        }

        .footer {
            background-color: #f1f1f1;
            padding: 15px;
            text-align: center;
            font-size: 12px;
            color: #666;
            border-radius: 0 0 5px 5px;
            border: 1px solid #ddd;
            border-top: none;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>Pengingat Pembayaran</h1>
        </div>

        <div class="content">
            <p>Halo {{ $transaction->full_name ?? $transaction->name ?? 'Peserta' }},</p>

            <p>Kami ingin mengingatkan bahwa pendaftaran Anda untuk acara <strong>{{ $transaction->event->title ?? 'Event' }}</strong>
                belum diselesaikan karena belum ada pembayaran.</p>

            <div class="deadline">
                <p><strong>Penting:</strong> Mohon segera lakukan pembayaran agar pendaftaran Anda tidak dibatalkan secara otomatis.</p>
            </div>

            <div class="details">
                <table>
                    @if($type == 'ticket')
                    <tr>
                        <td>No. Pendaftaran</td>
                        <td>{{ $transaction->registration_number }}</td>
                    </tr>
                    <tr>
                        <td>Jenis Tiket</td>
                        <td>{{ $transaction->ticket->name ?? 'Tiket' }}</td>
                    </tr>
                    @elseif($type == 'form')
                    <tr>
                        <td>No. Pendaftaran</td>
                        <td>{{ $transaction->registration_number }}</td>
                    </tr>
                    <tr>
                        <td>Jenis Formulir</td>
                        <td>{{ $transaction->formTemplate->name ?? 'Formulir' }}</td>
                    </tr>
                    @elseif($type == 'stand')
                    <tr>
                        <td>No. Booking</td>
                        <td>{{ $transaction->booking_number }}</td>
                    </tr>
                    <tr>
                        <td>Nama Stand</td>
                        <td>{{ $transaction->stand->name ?? 'Stand' }}</td>
                    </tr>
                    @endif
                    <tr>
                        <td>Tanggal Pendaftaran</td>
                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td><span style="color: orange;">Menunggu Pembayaran</span></td>
                    </tr>
                    <tr>
                        <td>Jumlah Pembayaran</td>
                        <td>Rp {{ number_format($transaction->amount_paid ?? $transaction->ticket->price ?? $transaction->formTemplate->payment_amount ?? $transaction->stand->price ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <p>Untuk menyelesaikan proses pembayaran, silakan klik tombol di bawah ini:</p>

            <div class="payment-button">
                <a href="{{ $paymentUrl }}" target="_blank">BAYAR SEKARANG</a>
            </div>

            <p>Jika Anda mengalami kendala dalam proses pembayaran, silakan hubungi tim kami melalui:</p>
            <ul>
                <li>Email: {{ $transaction->event->contact_email ?? 'admin@eventdesa.com' }}</li>
                <li>Telepon: {{ $transaction->event->contact_phone ?? '08xxxxxxxxxx' }}</li>
            </ul>
        </div>

        <div class="footer">
            <p>&copy; {{ date('Y') }} Event Desa. All rights reserved.</p>
            <p>Email ini dikirim secara otomatis. Mohon tidak membalas email ini.</p>
            <p>Jika Anda telah melakukan pembayaran, mohon abaikan email ini.</p>
        </div>
    </div>
</body>

</html>