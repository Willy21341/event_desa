<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konfirmasi Pembayaran</title>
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
            background-color: #4A6FFF;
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
            <h1>Konfirmasi Pendaftaran</h1>
        </div>

        <div class="content">
            <p>Halo {{ $transaction->full_name ?? $transaction->name ?? 'Peserta' }},</p>

            <p>Terima kasih telah mendaftar di acara <strong>{{ $transaction->event->title ?? 'Event' }}</strong>.
                Berikut adalah detail pendaftaran Anda:</p>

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
                        <td>Tanggal</td>
                        <td>{{ $transaction->created_at->format('d M Y H:i') }}</td>
                    </tr>
                    <tr>
                        <td>Status</td>
                        <td>
                            @if($transaction->payment_status == 'success')
                            <span style="color: green;">Sudah Dibayar</span>
                            @elseif($transaction->payment_status == 'pending')
                            <span style="color: orange;">Menunggu Pembayaran</span>
                            @else
                            <span style="color: red;">{{ ucfirst($transaction->payment_status) }}</span>
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <td>Jumlah Pembayaran</td>
                        <td>Rp {{ number_format($transaction->amount_paid ?? $transaction->ticket->price ?? $transaction->formTemplate->payment_amount ?? $transaction->stand->price ?? 0, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <p>Untuk menyelesaikan proses pendaftaran, silakan lakukan pembayaran dengan klik tombol di bawah ini:</p>

            <div class="payment-button">
                @php
                // Use the payment URL passed from the controller/service, or fallback to a generated URL
                if (isset($paymentUrl) && !empty($paymentUrl)) {
                $redirectUrl = $paymentUrl;
                }
                else {
                // Fallback to generate URL correctly using route names, not direct URLs
                if ($type == 'stand') {
                $redirectUrl = route('stands.payment.form', $transaction->booking_number);
                }
                elseif ($type == 'ticket') {
                $redirectUrl = route('registration.process-payment.form', $transaction->registration_number);
                }
                elseif ($type == 'form') {
                $redirectUrl = route('form-response.process-payment.form', $transaction->registration_number);
                }
                else {
                // Ultimate fallback
                $redirectUrl = url('/');
                }
                }
                @endphp
                <a href="{{ $redirectUrl }}" style="background-color: #4CAF50; color: white; padding: 12px 30px; text-decoration: none; border-radius: 4px; font-weight: bold; display: inline-block;" target="_blank">BAYAR SEKARANG</a>

                <!-- Small debug section that only you will notice -->
                <div style="font-size: 9px; color: #999; margin-top: 5px;">
                    Type: {{ $type }} | ID: {{ $type == 'stand' ? ($transaction->booking_number ?? '-') : ($transaction->registration_number ?? '-') }}
                </div>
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
        </div>
    </div>
</body>

</html>