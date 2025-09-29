@extends('layouts.app')

@section('title', 'Pendaftaran Berhasil - ' . $event->title)

@section('styles')
<style>
    .confirmation-card {
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 25px rgba(0, 0, 0, 0.1);
    }

    .confirmation-header {
        background: linear-gradient(135deg, #4e73df 0%, #224abe 100%);
        color: white;
        padding: 30px;
    }

    .confirmation-body {
        padding: 30px;
    }

    .registration-details {
        background: #f8f9fc;
        border-radius: 10px;
        padding: 20px;
    }

    .qrcode-container {
        background: white;
        border-radius: 10px;
        padding: 15px;
        display: inline-block;
        margin: 0 auto;
    }

    .qrcode-container svg {
        max-width: 100%;
        height: auto;
    }
</style>
@endsection

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card confirmation-card">
                <div class="confirmation-header text-center">
                    <div class="mb-3">
                        <i class="fa fa-check-circle fa-5x"></i>
                    </div>
                    <h2>Pendaftaran Berhasil!</h2>
                    <p class="mb-0">Terima kasih telah mendaftar untuk event {{ $event->title }}</p>
                </div>

                <div class="confirmation-body">
                    <div class="alert alert-success mb-4">
                        <i class="fa fa-info-circle me-2"></i>
                        @if($formResponse->amount_paid > 0)
                        Pembayaran Anda telah berhasil dikonfirmasi. Pendaftaran Anda telah disetujui.
                        @else
                        Pendaftaran Anda telah berhasil diterima. Silakan simpan informasi pendaftaran ini sebagai referensi.
                        @endif
                    </div> <!-- Registration Details -->
                    <div class="registration-details mb-4">
                        <h5 class="mb-3">Informasi Pendaftaran</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong>Nomor Pendaftaran:</strong>
                                <p class="mb-0">{{ $formResponse->registration_number }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Tanggal Pendaftaran:</strong>
                                <p class="mb-0">{{ $formResponse->created_at->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Status:</strong>
                                <p class="mb-0">
                                    @if($formResponse->status == 'pending' && !$formResponse->isPaymentConfirmed())
                                    <span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>
                                    @elseif($formResponse->isPaymentConfirmed() || $formResponse->status == 'confirmed')
                                    <span class="badge bg-success">Terkonfirmasi</span>
                                    @elseif($formResponse->status == 'cancelled')
                                    <span class="badge bg-danger">Dibatalkan</span>
                                    @endif
                                </p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Jenis Formulir:</strong>
                                <p class="mb-0">{{ $formTemplate->name }}</p>
                            </div>

                            @if($formResponse->amount_paid > 0)
                            <div class="col-md-6 mb-3">
                                <strong>Biaya Pendaftaran:</strong>
                                <p class="mb-0">Rp {{ number_format($formResponse->amount_paid, 0, ',', '.') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Status Pembayaran:</strong>
                                <p class="mb-0">
                                    @if($formResponse->isPaymentConfirmed())
                                    <span class="badge bg-success">Lunas</span>
                                    @else
                                    <span class="badge bg-warning text-dark">Belum Lunas</span>
                                    @endif
                                </p>
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Event Details -->
                    <div class="mb-4">
                        <h5 class="mb-3">Informasi Event</h5>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <strong>Nama Event:</strong>
                                <p class="mb-0">{{ $event->title }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Tanggal:</strong>
                                <p class="mb-0">{{ $event->start_date->format('d M Y, H:i') }}</p>
                            </div>
                            <div class="col-md-6 mb-3">
                                <strong>Lokasi:</strong>
                                <p class="mb-0">{{ $event->location }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Response Details -->
                    <div class="mb-4">
                        <h5 class="mb-3">Detail Pendaftaran</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tbody>
                                    @foreach($formResponse->response_data as $key => $value)
                                    <tr>
                                        <th width="30%">{{ $key }}</th>
                                        <td>
                                            @if(is_array($value))
                                            {{ implode(', ', $value) }}
                                            @else
                                            {{ $value }}
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div> <!-- QR Code -->
                    <div class="text-center mb-4">
                        <h5 class="mb-3">QR Code Check-in</h5>
                        <div class="qrcode-container">
                            {!! $formResponse->qr_code !!}
                        </div>
                        <p class="mt-3 text-muted">Tunjukkan QR Code ini saat check-in pada hari acara</p>
                    </div>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('events.index') }}?submission_success=true" class="btn btn-outline-primary">
                            <i class="fa fa-arrow-left me-2"></i> Kembali ke Events
                        </a>
                        <a href="javascript:window.print()" class="btn btn-primary">
                            <i class="fa fa-print me-2"></i> Cetak
                        </a>
                    </div>

                    <script>
                        // Set the flag for successful submission in localStorage
                        document.addEventListener('DOMContentLoaded', function() {
                            localStorage.setItem('form_submitted', 'true');
                        });
                    </script>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection