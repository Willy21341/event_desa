@extends('layouts.app')

@section('title', 'Proses Pembayaran Tiket')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Proses Pembayaran Tiket</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h5>{{ $event->title }}</h5>
                        <p class="text-muted">{{ $ticket->name }}</p>
                        <h6>Registration #{{ $registration->registration_number }}</h6>
                    </div>

                    <div class="alert alert-info">
                        <p><i class="bi bi-info-circle"></i> Anda akan diarahkan ke halaman pembayaran untuk menyelesaikan proses pembelian tiket ini.</p>
                    </div>

                    <div class="detail-container mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Nama:</strong> {{ $registration->full_name }}</p>
                                <p><strong>Email:</strong> {{ $registration->email }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Telepon:</strong> {{ $registration->phone }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="booking-summary mb-4">
                        <h6>Ringkasan Pembayaran:</h6>
                        <table class="table">
                            <tbody>
                                <tr>
                                    <td><strong>Tiket:</strong></td>
                                    <td>{{ $ticket->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Harga:</strong></td>
                                    <td>Rp {{ number_format($registration->amount_paid, 0, ',', '.') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        <span class="badge {{ $registration->payment_status == 'pending' ? 'bg-warning' : 'bg-success' }}">
                                            {{ $registration->payment_status == 'pending' ? 'Menunggu Pembayaran' : 'Lunas' }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <form action="{{ route('registration.process-payment', $registration->registration_number) }}" method="POST">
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