@extends('layouts.admin')

@section('title', 'WhatsApp Management')

@section('content')
<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>WhatsApp Management</h3>
                <p class="text-subtitle text-muted">Kelola notifikasi WhatsApp untuk Event Desa</p>
            </div>
        </div>
    </div>
</div>

<div class="page-content">
    <!-- Quick Actions -->
    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-chat-dots"></i>
                        Test Message
                    </h4>
                </div>
                <div class="card-body">
                    <form id="test-message-form">
                        <div class="mb-3">
                            <label for="test-phone" class="form-label">Nomor WhatsApp</label>
                            <input type="text" class="form-control" id="test-phone" placeholder="08123456789 atau 628123456789" required>
                            <div class="form-text">Format: 08xxx atau 628xxx</div>
                        </div>
                        <div class="mb-3">
                            <label for="test-message" class="form-label">Pesan Test</label>
                            <textarea class="form-control" id="test-message" rows="4" placeholder="Masukkan pesan test..." required>🧪 *TEST PESAN*

Ini adalah test pesan dari Event Desa!

Waktu: {{ now()->format('d M Y, H:i:s') }}

✅ Jika Anda menerima pesan ini, WhatsApp API sudah berfungsi dengan baik!</textarea>
                        </div>
                        <button type="submit" class="btn btn-success" id="send-test-btn">
                            <i class="bi bi-send"></i>
                            Kirim Test
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-bell"></i>
                        Pengingat Otomatis
                    </h4>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <button type="button" class="btn btn-warning" id="send-payment-reminders">
                            <i class="bi bi-cash-coin"></i>
                            Kirim Pengingat Pembayaran
                        </button>
                        <button type="button" class="btn btn-info" id="send-event-reminders" data-bs-toggle="modal" data-bs-target="#eventReminderModal">
                            <i class="bi bi-calendar-event"></i>
                            Kirim Pengingat Event
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-graph-up"></i>
                        Statistik WhatsApp (7 hari terakhir)
                    </h4>
                </div>
                <div class="card-body">
                    <div class="row" id="statistics-row">
                        <div class="col-md-3">
                            <div class="card border-primary">
                                <div class="card-body text-center">
                                    <h4 class="text-primary" id="stat-tickets">-</h4>
                                    <small>Pendaftar Tiket</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-success">
                                <div class="card-body text-center">
                                    <h4 class="text-success" id="stat-forms">-</h4>
                                    <small>Pengisi Form</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-warning">
                                <div class="card-body text-center">
                                    <h4 class="text-warning" id="stat-stands">-</h4>
                                    <small>Booking Stand</small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card border-info">
                                <div class="card-body text-center">
                                    <h4 class="text-info" id="stat-total">-</h4>
                                    <small>Total</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Activity Log -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="bi bi-list-check"></i>
                        Log Aktivitas
                    </h4>
                </div>
                <div class="card-body">
                    <div id="activity-log" class="table-responsive">
                        <p class="text-muted">Log aktivitas WhatsApp akan muncul di sini...</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Event Reminder Modal -->
<div class="modal fade" id="eventReminderModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Kirim Pengingat Event</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="event-reminder-form">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="event-select" class="form-label">Pilih Event</label>
                        <select class="form-select" id="event-select" required>
                            <option value="">Pilih event...</option>
                            @foreach(App\Models\Event::where('is_active', true)->where('start_date', '>', now())->get() as $event)
                            <option value="{{ $event->id }}">{{ $event->title }} - {{ $event->start_date->format('d M Y') }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="hours-before" class="form-label">Pengingat berapa jam sebelum event?</label>
                        <select class="form-select" id="hours-before">
                            <option value="1">1 jam sebelum</option>
                            <option value="3">3 jam sebelum</option>
                            <option value="6">6 jam sebelum</option>
                            <option value="12">12 jam sebelum</option>
                            <option value="24" selected>24 jam sebelum</option>
                            <option value="48">48 jam sebelum</option>
                            <option value="72">72 jam sebelum</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-info">Kirim Pengingat</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        // Test connection on page load
        testConnection();

        // Load statistics
        loadStatistics();

        // Test connection button
        $('#test-connection').click(function() {
            testConnection();
        });

        // Test message form
        $('#test-message-form').on('submit', function(e) {
            e.preventDefault();
            sendTestMessage();
        });

        // Payment reminders button
        $('#send-payment-reminders').click(function() {
            sendPaymentReminders();
        });

        // Event reminder form
        $('#event-reminder-form').on('submit', function(e) {
            e.preventDefault();
            sendEventReminders();
        });

        function testConnection() {
            $('#status-loading').show();
            $('#status-text').text('Checking connection...');

            $.post('{{ route("admin.whatsapp.test-connection") }}')
                .done(function(response) {
                    $('#status-loading').hide();
                    if (response.success) {
                        $('#status-text').html('<i class="bi bi-check-circle text-success"></i> Connected');
                    } else {
                        $('#status-text').html('<i class="bi bi-x-circle text-danger"></i> Connection failed: ' + response.message);
                    }
                })
                .fail(function() {
                    $('#status-loading').hide();
                    $('#status-text').html('<i class="bi bi-x-circle text-danger"></i> Connection error');
                });
        }

        function sendTestMessage() {
            const btn = $('#send-test-btn');
            const originalText = btn.html();

            // Validasi input
            const phone = $('#test-phone').val().trim();
            const message = $('#test-message').val().trim();

            if (!phone) {
                Swal.fire('Error!', 'Nomor WhatsApp harus diisi', 'error');
                return;
            }

            if (!message) {
                Swal.fire('Error!', 'Pesan test harus diisi', 'error');
                return;
            }

            btn.html('<i class="bi bi-hourglass-split"></i> Sending...').prop('disabled', true);

            // Set timeout untuk request (30 detik)
            const xhr = $.ajax({
                    url: '{{ route("admin.whatsapp.send-test") }}',
                    method: 'POST',
                    data: {
                        phone: phone,
                        message: message,
                        _token: '{{ csrf_token() }}'
                    },
                    timeout: 30000 // 30 detik timeout
                })
                .done(function(response) {
                    if (response.success) {
                        Swal.fire('Berhasil!', response.message, 'success');
                    } else {
                        Swal.fire('Gagal!', response.message || 'Terjadi kesalahan saat mengirim pesan', 'error');
                    }
                })
                .fail(function(xhr, status, error) {
                    let errorMessage = 'Terjadi kesalahan saat mengirim pesan';

                    if (status === 'timeout') {
                        errorMessage = 'Request timeout - Periksa koneksi internet dan coba lagi';
                    } else if (xhr.status === 0) {
                        errorMessage = 'Tidak dapat terhubung ke server - Periksa koneksi internet';
                    } else if (xhr.status === 419) {
                        errorMessage = 'CSRF token expired - Refresh halaman dan coba lagi';
                    } else if (xhr.responseJSON?.message) {
                        errorMessage = xhr.responseJSON.message;
                    } else if (xhr.status === 500) {
                        errorMessage = 'Server error - Periksa konfigurasi WhatsApp API';
                    } else if (xhr.status === 422) {
                        const errors = xhr.responseJSON?.errors;
                        if (errors) {
                            errorMessage = 'Validation error: ' + Object.values(errors).flat().join(', ');
                        } else {
                            errorMessage = 'Data tidak valid - Periksa format nomor WhatsApp';
                        }
                    }

                    Swal.fire('Error!', errorMessage, 'error');
                })
                .always(function() {
                    btn.html(originalText).prop('disabled', false);
                });
        }

        function sendPaymentReminders() {
            const btn = $('#send-payment-reminders');
            const originalText = btn.html();

            btn.html('<i class="bi bi-hourglass-split"></i> Sending...').prop('disabled', true);

            $.post('{{ route("admin.whatsapp.send-payment-reminders") }}', {
                    _token: '{{ csrf_token() }}'
                })
                .done(function(response) {
                    if (response.success) {
                        Swal.fire('Berhasil!', response.message, 'success');
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                })
                .fail(function(xhr) {
                    const error = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire('Error!', error, 'error');
                })
                .always(function() {
                    btn.html(originalText).prop('disabled', false);
                });
        }

        function sendEventReminders() {
            const eventId = $('#event-select').val();
            const hoursBefore = $('#hours-before').val();

            if (!eventId) {
                Swal.fire('Error!', 'Pilih event terlebih dahulu', 'error');
                return;
            }

            $.post('{{ route("admin.whatsapp.send-event-reminders") }}', {
                    event_id: eventId,
                    hours_before: hoursBefore,
                    _token: '{{ csrf_token() }}'
                })
                .done(function(response) {
                    if (response.success) {
                        Swal.fire('Berhasil!', response.message, 'success');
                        $('#eventReminderModal').modal('hide');
                    } else {
                        Swal.fire('Gagal!', response.message, 'error');
                    }
                })
                .fail(function(xhr) {
                    const error = xhr.responseJSON?.message || 'Terjadi kesalahan';
                    Swal.fire('Error!', error, 'error');
                });
        }

        function loadStatistics() {
            $.get('{{ route("admin.whatsapp.statistics") }}')
                .done(function(response) {
                    $('#stat-tickets').text(response.recent_registrations_with_phone || 0);
                    $('#stat-forms').text(response.recent_form_responses_with_phone || 0);
                    $('#stat-stands').text(response.recent_stand_bookings_with_phone || 0);
                    $('#stat-total').text(response.total_with_phone || 0);
                })
                .fail(function() {
                    console.error('Failed to load statistics');
                });
        }
    });
</script>
@endpush