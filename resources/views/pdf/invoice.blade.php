<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice</title>
    <style>
        /* Optimize for single page */
        @page {
            margin: 10px;
            size: A4 portrait;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.3;
            color: #333;
            margin: 0;
            padding: 0;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 15px;
            border: 1px solid #eee;
        }

        .invoice-header {
            padding: 5px 0;
            margin-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .invoice-header h1 {
            margin: 0;
            color: #2c3e50;
            font-size: 18px;
        }

        .invoice-details {
            margin-bottom: 12px;
        }

        .row {
            display: flex;
            margin-bottom: 5px;
        }

        .col-6 {
            width: 50%;
            float: left;
        }

        .text-right {
            text-align: right;
        }

        .invoice-items {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .invoice-items th {
            padding: 5px;
            background: #f8f9fa;
            border-bottom: 1px solid #ddd;
            text-align: left;
            font-size: 11px;
        }

        .invoice-items td {
            padding: 5px;
            border-bottom: 1px solid #eee;
            font-size: 11px;
        }

        .total-row {
            font-weight: bold;
            background-color: #f8f9fa;
        }

        .stamp {
            position: absolute;
            top: 50px;
            right: 30px;
            transform: rotate(12deg);
            color: #4CAF50;
            border: 2px solid #4CAF50;
            border-radius: 6px;
            padding: 3px 8px;
            font-size: 14px;
            font-weight: bold;
            opacity: 0.5;
        }

        .footer {
            margin-top: 10px;
            padding-top: 5px;
            border-top: 1px solid #ddd;
            font-size: 10px;
            color: #777;
        }

        .clearfix::after {
            content: "";
            clear: both;
            display: table;
        }

        .qr-code {
            margin-top: 10px;
            text-align: center;
        }

        .qr-code img {
            max-width: 120px;
            max-height: 120px;
        }

        /* Kompak layout untuk satu halaman */
        p {
            margin: 3px 0;
        }

        .payment-details p {
            margin: 2px 0;
            font-size: 11px;
        }

        .compact-section {
            margin-bottom: 8px;
        }
    </style>
</head>

<body>
    <div class="invoice-box">
        <div class="invoice-header">
            <h1>Pendaftaran</h1>
            <div class="stamp">LUNAS</div>
        </div>
        <div class="invoice-details clearfix">
            <div class="col-6">
                <h1>Haloo WIlly Kurniawan</h1>
                <p><strong>{{ $transaction->event->title ?? 'Event' }}</strong></p>
                <p>
                    {{ $transaction->event->location ?? 'Lokasi Event' }}<br>
                    {{ $transaction->event->contact_email ?? 'event@eventdesa.com' }}
                </p>
            </div>
            <div class="col-6 text-right">
                <p><strong>Invoice #:
                        @if($type == 'ticket' || $type == 'form')
                        {{ $transaction->registration_number }}
                        @else
                        {{ $transaction->booking_number }}
                        @endif
                    </strong></p>
                <p>Tanggal: {{ $transaction->payment_date ? date('d/m/Y', strtotime($transaction->payment_date)) : date('d/m/Y', strtotime($transaction->updated_at)) }}</p>
                <p>Status: <strong style="color: green;">PAID</strong></p>
            </div>
        </div>
        <div class="customer-details clearfix compact-section">
            <div class="col-6">
                <p><strong>Kepada:</strong>
                    @if($type == 'form')
                    {{ $transaction->getParticipantName() }}
                    @else
                    {{ $transaction->full_name ?? $transaction->name ?? $transaction->nama ?? 'Peserta' }}
                    @endif
                </p>
                <p>
                    @if($type == 'form')
                    {{ $transaction->getParticipantEmail() }} | {{ $transaction->getParticipantPhone() ?? '-' }}
                    @else
                    {{ $transaction->email }} | {{ $transaction->phone ?? '-' }}
                    @endif
                </p>
            </div>
            <div class="col-6 text-right">
                <p><strong>Acara:</strong> {{ $transaction->event->title ?? 'Event' }}</p>
                <p>
                    @if($transaction->event->start_date && $transaction->event->end_date)
                    {{ date('d/m/Y', strtotime($transaction->event->start_date)) }} - {{ date('d/m/Y', strtotime($transaction->event->end_date)) }}
                    @endif
                </p>
            </div>
        </div>

        <table class="invoice-items">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th>Jumlah</th>
                    <th>Harga</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>
                        @if($type == 'ticket')
                        {{ $transaction->ticket->name ?? 'Tiket' }}
                        @elseif($type == 'form')
                        {{ $transaction->formTemplate->name ?? 'Pendaftaran' }}
                        @else
                        {{ $transaction->stand->name ?? 'Stand' }}
                        @endif
                    </td>
                    <td>1</td>
                    <td>Rp {{ number_format($transaction->amount_paid ?? $transaction->ticket->price ?? $transaction->formTemplate->payment_amount ?? $transaction->stand->price ?? 0, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($transaction->amount_paid ?? $transaction->ticket->price ?? $transaction->formTemplate->payment_amount ?? $transaction->stand->price ?? 0, 0, ',', '.') }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="3" class="text-right"><strong>Total</strong></td>
                    <td><strong>Rp {{ number_format($transaction->amount_paid ?? $transaction->ticket->price ?? $transaction->formTemplate->payment_amount ?? $transaction->stand->price ?? 0, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
        <div class="payment-details compact-section">
            <p><strong>Informasi Pembayaran:</strong> {{ $transaction->payment_date ? date('d/m/Y H:i', strtotime($transaction->payment_date)) : date('d/m/Y H:i', strtotime($transaction->updated_at)) }}</p>
            <p>Metode: Midtrans Payment Gateway | ID: {{ $transaction->payment_id ?? '-' }}</p>
        </div>
        <div class="qr-code">
            @php
            // Get the QR code content based on transaction type
            $qrContent = '';
            if ($type == 'ticket' || $type == 'form') {
            $qrContent = $transaction->registration_number;
            } else {
            $qrContent = $transaction->booking_number;
            }

            // Generate QR code on-the-fly if not already set
            if (!isset($transaction->base64_qr_code)) {
            $transaction->base64_qr_code = \App\Helpers\QrCodeHelper::generateBase64PngQr($qrContent);
            }
            @endphp

            <!-- QR Code Section (kompak) -->
            <div style="text-align: center; margin: 0 auto; padding: 10px;">
                <img src="{{ $transaction->base64_qr_code }}" style="width: 120px; height: 120px;">
                <p style="margin-top: 5px; font-size: 11px; text-align: center;">
                    <strong>{{ $qrContent }}</strong>
                </p>
            </div>
        </div>
        <div class="footer">
            <p>Email ini adalah bukti sah pembayaran. Tunjukkan pada saat check-in acara. &copy; {{ date('Y') }} Event Desa.</p>
        </div>
    </div>
</body>

</html>