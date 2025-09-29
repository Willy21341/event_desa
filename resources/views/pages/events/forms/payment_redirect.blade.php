@extends('layouts.app')

@section('title', 'Proses Pembayaran Pendaftaran')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Proses Pembayaran Pendaftaran</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5>{{ $event->title }}</h5>
                        <p class="text-muted">{{ $formTemplate->name }}</p>
                        <h6>Registration #{{ $formResponse->registration_number }}</h6>
                    </div>

                    <div class="alert alert-info">
                        <p><i class="bi bi-info-circle"></i> Anda akan diarahkan ke halaman pembayaran untuk menyelesaikan proses pendaftaran ini.</p>
                    </div>

                    <div class="detail-container mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nama:</strong> {{ $formResponse->getParticipantName() }}</p>
                                <p><strong>Email:</strong> {{ $formResponse->getParticipantEmail() }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Telepon:</strong> {{ $formResponse->getParticipantPhone() ?? '-' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="booking-summary mb-4">
                        <h6>Ringkasan Pembayaran:</h6>
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><strong>Jenis Pendaftaran:</strong></td>
                                    <td>{{ $formTemplate->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Biaya:</strong></td>
                                    <td>Rp {{ number_format($formResponse->amount_paid ?? $formTemplate->payment_amount, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge {{ $formResponse->payment_status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                            {{ $formResponse->payment_status == 'pending' ? 'Menunggu Pembayaran' : 'Lunas' }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <form action="{{ route('form-response.process-payment.post', $formResponse->registration_number) }}" method="POST">
                        @csrf
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-lg">
                                <i class="bi bi-credit-card me-2"></i> Bayar Sekarang
                            </button>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-muted text-center">
                    <small>Jika mengalami masalah, silakan hubungi kami di {{ $event->contact_email ?? 'admin@eventdesa.com' }}</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection