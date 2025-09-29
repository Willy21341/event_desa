<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\StandController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\UserDashboardController;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'submitContact'])->name('contact.submit');

// Calendar Routes
Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar');
Route::get('/calendar/events', [CalendarController::class, 'getEvents'])->name('calendar.events');

// Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendPasswordResetLink'])->name('password.email');
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// User Profile Routes (untuk user biasa, bukan admin)
Route::middleware(['auth', \App\Http\Middleware\RestrictAdminProfileAccess::class])->group(function () {
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [App\Http\Controllers\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Settings routes
    Route::get('/settings', [App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');
    Route::get('/settings/notifications', [App\Http\Controllers\SettingsController::class, 'notifications'])->name('settings.notifications');
    Route::put('/settings/notifications', [App\Http\Controllers\SettingsController::class, 'updateNotifications'])->name('settings.notifications.update');
    Route::get('/settings/privacy', [App\Http\Controllers\SettingsController::class, 'privacy'])->name('settings.privacy');
    Route::get('/settings/security', [App\Http\Controllers\SettingsController::class, 'security'])->name('settings.security');
});

// User Dashboard Routes
Route::middleware(['auth', \App\Http\Middleware\RestrictAdminProfileAccess::class])->group(function () {
    Route::get('/dashboard', [UserDashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/transactions', [UserDashboardController::class, 'transactions'])->name('user.transactions');
    Route::get('/dashboard/registrations', [UserDashboardController::class, 'registrations'])->name('user.registrations');
    Route::get('/dashboard/forms', [UserDashboardController::class, 'forms'])->name('user.forms');
    Route::get('/dashboard/stands', [UserDashboardController::class, 'stands'])->name('user.stands');
});

// Public Form Routes
Route::get('/forms/{id}', [FormController::class, 'show'])->name('form.show');
Route::post('/forms/{id}/submit', [FormController::class, 'submit'])->name('form.submit');
Route::get('/forms/confirmation/{response}', [FormController::class, 'confirmation'])->name('form.confirmation');
Route::get('/form-fields/{formTemplateId}/json', [\App\Http\Controllers\FormFieldController::class, 'getFieldsJson'])->name('form-fields.json');

// Public Stand Routes
Route::get('/stands/{id}', [StandController::class, 'show'])->name('stands.show');
Route::get('/stands/{id}/book', [StandController::class, 'bookingForm'])->name('stands.booking-form');
Route::post('/stands/{id}/book', [StandController::class, 'book'])->name('stands.book');
Route::get('/stands/booking/{booking}/confirmation', [StandController::class, 'bookingConfirmation'])->name('stands.booking-confirmation');
Route::post('/stands/booking/{booking}/payment', [StandController::class, 'processPayment'])->name('stands.payment');
Route::get('/stands/booking/{booking}/payment', [StandController::class, 'paymentForm'])->name('stands.payment.form');

// Super Admin Routes - Only accessible by super admin
Route::prefix('admin')->name('admin.')->middleware(['auth', 'super_admin'])->group(function () {
    // User Management Routes
    Route::resource('users', \App\Http\Controllers\Admin\UserController::class);
    Route::post('users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
});

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Profile Routes
    Route::get('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [\App\Http\Controllers\Admin\ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Admin\ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [\App\Http\Controllers\Admin\ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // Reports Routes
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('index');
        Route::get('/tickets', [\App\Http\Controllers\Admin\ReportController::class, 'tickets'])->name('tickets');
        Route::get('/forms', [\App\Http\Controllers\Admin\ReportController::class, 'forms'])->name('forms');
        Route::get('/stands', [\App\Http\Controllers\Admin\ReportController::class, 'stands'])->name('stands');
        Route::get('/event/{eventId}', [\App\Http\Controllers\Admin\ReportController::class, 'eventSummary'])->name('event-summary');
    });

    // Event Management Routes
    Route::resource('events', \App\Http\Controllers\Admin\EventController::class);
    Route::get('events/{id}/analytics', [\App\Http\Controllers\Admin\EventAnalyticsController::class, 'show'])->name('events.analytics');

    // Video Contest Admin Routes (Simplified)
    Route::prefix('video-contest')->name('video-contest.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\VideoContestAdminController::class, 'index'])->name('index');
        Route::get('/events/{event:slug}', [\App\Http\Controllers\Admin\VideoContestAdminController::class, 'eventVideos'])->name('event-videos');
        Route::get('/videos/{video}/show', [\App\Http\Controllers\Admin\VideoContestAdminController::class, 'showVideo'])->name('show-video');
        Route::get('/videos/{video}/details', [\App\Http\Controllers\Admin\VideoContestAdminController::class, 'getVideoDetails'])->name('video-details');
        Route::post('/{video}/update-status', [\App\Http\Controllers\Admin\VideoContestAdminController::class, 'updateVideoStatus'])->name('update-status');
        Route::get('/events/{event:slug}/export', [\App\Http\Controllers\Admin\VideoContestAdminController::class, 'exportVideos'])->name('export');
    });

    // Calendar Management Routes
    Route::get('calendar', [\App\Http\Controllers\Admin\CalendarController::class, 'index'])->name('calendar');
    Route::get('calendar/events', [\App\Http\Controllers\Admin\CalendarController::class, 'getEvents'])->name('calendar.events');

    // Form Template Management Routes
    Route::resource('form-templates', \App\Http\Controllers\Admin\FormTemplateController::class);

    // Form Fields
    Route::get('form-templates/{formTemplateId}/fields', [\App\Http\Controllers\Admin\FormFieldController::class, 'index'])->name('form-templates.fields.index');
    Route::get('form-templates/{formTemplateId}/fields/create', [\App\Http\Controllers\Admin\FormFieldController::class, 'create'])->name('form-templates.fields.create');
    Route::get('form-templates/{formTemplateId}/fields/json', [\App\Http\Controllers\Admin\FormFieldController::class, 'getFieldsJson'])->name('form-templates.fields.json');
    Route::get('form-templates/{id}', [\App\Http\Controllers\Admin\FormTemplateController::class, 'getJson'])->name('form-templates.get-json');
    Route::resource('form-fields', \App\Http\Controllers\Admin\FormFieldController::class)->except(['index', 'create']);

    // Form Response Management Routes
    Route::resource('form-responses', \App\Http\Controllers\Admin\FormResponseController::class);
    Route::post('form-responses/{id}/check-in', [\App\Http\Controllers\Admin\FormResponseController::class, 'checkIn'])->name('form-responses.check-in');
    Route::get('form-responses-export', [\App\Http\Controllers\Admin\FormResponseController::class, 'export'])->name('form-responses.export');
    Route::get('form-responses-export-csv', [\App\Http\Controllers\Admin\FormResponseController::class, 'exportCsv'])->name('form-responses.export-csv');

    // Stand Management Routes
    Route::resource('stands', \App\Http\Controllers\Admin\StandController::class);

    // Stand Booking Management Routes
    Route::resource('stand-bookings', \App\Http\Controllers\Admin\StandBookingController::class);
    Route::get('stand-bookings-export', [\App\Http\Controllers\Admin\StandBookingController::class, 'export'])->name('stand-bookings.export');
    Route::get('stand-bookings-export-csv', [\App\Http\Controllers\Admin\StandBookingController::class, 'exportCsv'])->name('stand-bookings.export-csv');

    // QR Scanner Routes
    Route::prefix('qr-scanner')->name('qr-scanner.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\QrScannerController::class, 'showQrScanner'])->name('index');
        Route::get('/ticket', [\App\Http\Controllers\Admin\QrScannerController::class, 'showTicketQrScanner'])->name('ticket-scanner');
        Route::get('/form', [\App\Http\Controllers\Admin\QrScannerController::class, 'showFormQrScanner'])->name('form-scanner');
        Route::get('/stand', [\App\Http\Controllers\Admin\QrScannerController::class, 'showStandQrScanner'])->name('stand-scanner');
        Route::post('/process', [\App\Http\Controllers\Admin\QrScannerController::class, 'process'])->name('process');
        Route::post('/ticket', [\App\Http\Controllers\Admin\QrScannerController::class, 'processTicketQrCode'])->name('ticket');
        Route::post('/form-response', [\App\Http\Controllers\Admin\QrScannerController::class, 'processFormResponseQrCode'])->name('form-response');
        Route::post('/stand', [\App\Http\Controllers\Admin\QrScannerController::class, 'processStandBookingQrCode'])->name('stand');
    });

    // Legacy Ticket Management Routes (Kept for backward compatibility)
    Route::resource('tickets', \App\Http\Controllers\Admin\TicketController::class);

    // Legacy Registration Management Routes (Kept for backward compatibility)
    Route::resource('registrations', \App\Http\Controllers\Admin\RegistrationController::class);
    Route::get('event-tickets/{eventId}', [\App\Http\Controllers\Admin\RegistrationController::class, 'getEventTickets'])->name('event-tickets');
    Route::post('registrations/{registration}/check-in', [\App\Http\Controllers\Admin\RegistrationController::class, 'checkIn'])->name('registrations.check-in');
    Route::get('registrations-qr-scanner', [\App\Http\Controllers\Admin\RegistrationController::class, 'showQrScanner'])->name('registrations.qr-scanner');
    Route::post('registrations-qr-check-in', [\App\Http\Controllers\Admin\RegistrationController::class, 'processQrCheckIn'])->name('registrations.qr-check-in');
    Route::get('registrations-statistics', [\App\Http\Controllers\Admin\RegistrationController::class, 'statistics'])->name('registrations.statistics');
    Route::get('registrations-export', [\App\Http\Controllers\Admin\RegistrationController::class, 'export'])->name('registrations.export');

    // Ticket Booking Management Routes
    Route::resource('ticket-bookings', \App\Http\Controllers\Admin\RegistrationController::class);
    Route::post('ticket-bookings/{ticket_booking}/check-in', [\App\Http\Controllers\Admin\RegistrationController::class, 'checkIn'])->name('ticket-bookings.check-in');
    Route::get('ticket-bookings-export', [\App\Http\Controllers\Admin\RegistrationController::class, 'export'])->name('ticket-bookings.export');
    Route::get('ticket-bookings-export-csv', [\App\Http\Controllers\Admin\RegistrationController::class, 'exportCsv'])->name('ticket-bookings.export-csv');
    Route::get('ticket-bookings-statistics', [\App\Http\Controllers\Admin\RegistrationController::class, 'statistics'])->name('ticket-bookings.statistics');
    Route::get('ticket-bookings-qr-scanner', [\App\Http\Controllers\Admin\RegistrationController::class, 'showQrScanner'])->name('ticket-bookings.qr-scanner');
    Route::post('ticket-bookings-qr-check-in', [\App\Http\Controllers\Admin\RegistrationController::class, 'processQrCheckIn'])->name('ticket-bookings.qr-check-in');

    // WhatsApp Management Routes
    Route::prefix('whatsapp')->name('whatsapp.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\WhatsAppController::class, 'index'])->name('index');
        Route::post('/test-connection', [\App\Http\Controllers\Admin\WhatsAppController::class, 'testConnection'])->name('test-connection');
        Route::post('/send-test', [\App\Http\Controllers\Admin\WhatsAppController::class, 'sendTestMessage'])->name('send-test');
        Route::post('/send-event-reminders', [\App\Http\Controllers\Admin\WhatsAppController::class, 'sendEventReminders'])->name('send-event-reminders');
        Route::post('/send-payment-reminders', [\App\Http\Controllers\Admin\WhatsAppController::class, 'sendPaymentReminders'])->name('send-payment-reminders');
        Route::post('/send-bulk', [\App\Http\Controllers\Admin\WhatsAppController::class, 'sendBulkMessage'])->name('send-bulk');
        Route::get('/statistics', [\App\Http\Controllers\Admin\WhatsAppController::class, 'getStatistics'])->name('statistics');
        Route::post('/validate-phone', [\App\Http\Controllers\Admin\WhatsAppController::class, 'validatePhone'])->name('validate-phone');
    });
});

// Event Routes
Route::get('/events', [EventController::class, 'index'])->name('events.index');
Route::get('/events/{slug}', [EventController::class, 'show'])->name('events.show');

// Payment Notification Routes
Route::post('/payment/notification', [App\Http\Controllers\PaymentNotificationController::class, 'handleNotification'])->name('payment.notification');
Route::post('/payment/success', [App\Http\Controllers\PaymentStatusController::class, 'handlePaymentSuccess'])->name('payment.success');

// Tambahkan route debug untuk memeriksa status pembayaran
Route::get('/debug/check-payment/{type}/{id}', function ($type, $id) {
    if ($type === 'registration') {
        $item = App\Models\Registration::where('registration_number', $id)->first();
    } elseif ($type === 'form') {
        $item = App\Models\FormResponse::where('registration_number', $id)->first();
    } elseif ($type === 'stand') {
        $item = App\Models\StandBooking::where('booking_number', $id)->first();
    } else {
        return response()->json(['error' => 'Invalid type']);
    }

    if (!$item) {
        return response()->json(['error' => 'Item not found']);
    }

    return response()->json([
        'id' => $item->id,
        'type' => $type,
        'reference_number' => $id,
        'status' => $item->status,
        'payment_status' => $item->payment_status,
        'isPaymentConfirmed' => $item->isPaymentConfirmed(),
        'created_at' => $item->created_at,
        'updated_at' => $item->updated_at
    ]);
})->name('debug.check-payment');

// Manual update payment status route
Route::get('/debug/fix-payment/{type}/{id}', function ($type, $id) {
    if ($type === 'registration') {
        $item = App\Models\Registration::where('registration_number', $id)->first();
    } elseif ($type === 'form') {
        $item = App\Models\FormResponse::where('registration_number', $id)->first();
    } elseif ($type === 'stand') {
        $item = App\Models\StandBooking::where('booking_number', $id)->first();
    } else {
        return response()->json(['error' => 'Invalid type']);
    }

    if (!$item) {
        return response()->json(['error' => 'Item not found']);
    }

    // Update status secara manual
    $oldStatus = $item->status;
    $oldPaymentStatus = $item->payment_status;

    $item->status = 'success';
    $item->payment_status = 'success';
    $item->save();

    return response()->json([
        'message' => 'Payment status updated manually',
        'id' => $item->id,
        'type' => $type,
        'reference_number' => $id,
        'old_status' => $oldStatus,
        'old_payment_status' => $oldPaymentStatus,
        'new_status' => $item->status,
        'new_payment_status' => $item->payment_status,
        'isPaymentConfirmed' => $item->isPaymentConfirmed()
    ]);
})->name('debug.fix-payment');


// Registration Routes
Route::get('/events/{slug}/register', [App\Http\Controllers\RegistrationController::class, 'showRegistrationForm'])->name('events.register');
Route::post('/events/{slug}/register', [App\Http\Controllers\RegistrationController::class, 'register'])->name('events.register.submit');
Route::get('/form-payment/{registrationNumber}', [App\Http\Controllers\RegistrationController::class, 'formPayment'])->name('form.payment');
Route::get('/registrations/{registrationNumber}', [App\Http\Controllers\RegistrationController::class, 'showRegistration'])->name('registration.show');
Route::post('/registrations/{registrationNumber}/payment', [App\Http\Controllers\RegistrationController::class, 'processPayment'])->name('registration.process-payment');
Route::get('/registrations/{registrationNumber}/payment', [App\Http\Controllers\RegistrationController::class, 'paymentForm'])->name('registration.process-payment.form');
Route::get('/debug/registration/{registrationNumber}/check-payment', [App\Http\Controllers\RegistrationController::class, 'debugCheckPayment'])->name('registration.debug-check-payment');

// Form Response Public Routes
Route::get('/form-responses/{registrationNumber}', [App\Http\Controllers\FormController::class, 'showResponse'])->name('form-response.show');

Route::get('/form-responses/{registrationNumber}/payment', [App\Http\Controllers\FormController::class, 'paymentForm'])->name('form-response.process-payment.form');
Route::post('/form-responses/{registrationNumber}/payment', [App\Http\Controllers\FormController::class, 'processPayment'])->name('form-response.process-payment.post');
Route::get('/form-responses/{registrationNumber}/process-payment', [App\Http\Controllers\FormController::class, 'processPayment'])->name('form-response.process-payment.get');

Route::get('/events/{slug}/form/{formTemplateId}', [App\Http\Controllers\FormController::class, 'showForm'])->name('events.form');
Route::post('/events/{slug}/form/{formTemplateId}', [App\Http\Controllers\FormController::class, 'submitForm'])->name('events.form.submit');

// Stand Routes
Route::get('/events/{slug}/stands', [App\Http\Controllers\StandController::class, 'index'])->name('events.stands');
Route::get('/events/{slug}/stands/{standId}', [App\Http\Controllers\StandController::class, 'show'])->name('events.stands.show');
Route::get('/events/{slug}/stands/{standId}/book', [App\Http\Controllers\StandController::class, 'showBookingForm'])->name('events.stands.book');
Route::post('/events/{slug}/stands/{standId}/book', [App\Http\Controllers\StandController::class, 'book'])->name('events.stands.book.submit');
Route::get('/stand-bookings/{bookingNumber}', [App\Http\Controllers\StandController::class, 'showBooking'])->name('stand-booking.show');

// Debug route for checking stand bookings
Route::get('/debug/stand-bookings', function () {
    $bookings = \App\Models\StandBooking::with(['stand', 'event', 'user'])->get();
    return response()->json([
        'bookings' => $bookings->toArray()
    ]);
});


// Email Direct Debug Route (tanpa queue untuk testing)
Route::get('/debug/email-direct-test', function () {
    try {
        $email = request()->query('email') ?? 'test@example.com';

        \Illuminate\Support\Facades\Mail::raw(
            'Ini adalah test email langsung tanpa queue dari Event Desa pada waktu: ' . now(),
            function ($message) use ($email) {
                $message->to($email)
                    ->subject('Event Desa - Test Email Langsung');
            }
        );

        return response()->json([
            'success' => true,
            'message' => "Test email direct (tanpa queue) telah dikirim ke $email. Silahkan cek inbox atau folder spam Anda.",
            'time' => now()->toDateTimeString()
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => "Error saat mengirim email: " . $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->name('debug.email-direct-test');

// SMTP Config Debug Route
Route::get('/debug/smtp-config', function () {
    return response()->json([
        'mail_driver' => config('mail.default'),
        'mail_host' => config('mail.mailers.smtp.host'),
        'mail_port' => config('mail.mailers.smtp.port'),
        'mail_encryption' => config('mail.mailers.smtp.encryption'),
        'mail_username' => config('mail.mailers.smtp.username'),
        'mail_password_exists' => !empty(config('mail.mailers.smtp.password')),
        'mail_from_address' => config('mail.from.address'),
        'mail_from_name' => config('mail.from.name'),
        'queue_connection' => config('queue.default'),
        'queue_database_table' => config('queue.connections.database.table'),
    ]);
})->name('debug.smtp-config');

// Manual send invoice debug route
Route::get('/debug/send-invoice/{type}/{id}', function ($type, $id) {
    $notificationService = new App\Services\NotificationService();

    if ($type === 'registration') {
        $item = App\Models\Registration::where('registration_number', $id)->first();
        if (!$item) {
            return response()->json(['error' => 'Registration not found']);
        }
        $notificationService->sendTicketPaymentSuccess($item);
    } elseif ($type === 'form') {
        $item = App\Models\FormResponse::where('registration_number', $id)->first();
        if (!$item) {
            return response()->json(['error' => 'Form response not found']);
        }
        $notificationService->sendFormPaymentSuccess($item);
    } elseif ($type === 'stand') {
        $item = App\Models\StandBooking::where('booking_number', $id)->first();
        if (!$item) {
            return response()->json(['error' => 'Stand booking not found']);
        }
        $notificationService->sendStandPaymentSuccess($item);
    } else {
        return response()->json(['error' => 'Invalid type']);
    }

    return response()->json([
        'success' => true,
        'message' => 'Invoice email telah dikirim ke ' . ($item->email ?? 'unknown'),
        'item' => [
            'id' => $item->id,
            'reference_number' => $id,
            'status' => $item->status,
            'payment_status' => $item->payment_status,
            'email' => $item->email ?? $item->getParticipantEmail() ?? 'unknown'
        ]
    ]);
})->name('debug.send-invoice');

// Generate QR Code and Invoice Test Route
Route::get('/debug/generate-qr-and-invoice/{type}/{id}', function ($type, $id) {
    try {
        if ($type === 'registration') {
            $item = App\Models\Registration::where('registration_number', $id)->first();
            if (!$item) {
                return response()->json(['error' => 'Registration not found']);
            }

            // Generate base64 PNG QR code for better PDF compatibility
            $item->base64_qr_code = \App\Helpers\QrCodeHelper::generateBase64PngQr($item->registration_number);

            // Generate invoice PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', [
                'transaction' => $item,
                'type' => 'ticket'
            ]);

            $pdfPath = 'test-invoice-' . time() . '.pdf';
            $pdf->save(public_path($pdfPath));

            return response()->json([
                'success' => true,
                'message' => 'QR Code and Invoice generated successfully',
                'pdf_url' => url($pdfPath)
            ]);
        } elseif ($type === 'form') {
            // Similar code for form responses
            $item = App\Models\FormResponse::where('registration_number', $id)->first();
            if (!$item) {
                return response()->json(['error' => 'Form response not found']);
            }

            // Generate base64 PNG QR code for better PDF compatibility
            $item->base64_qr_code = \App\Helpers\QrCodeHelper::generateBase64PngQr($item->registration_number);

            // Generate invoice PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', [
                'transaction' => $item,
                'type' => 'form'
            ]);

            $pdfPath = 'test-invoice-' . time() . '.pdf';
            $pdf->save(public_path($pdfPath));

            return response()->json([
                'success' => true,
                'message' => 'QR Code and Invoice generated successfully',
                'pdf_url' => url($pdfPath)
            ]);
        } elseif ($type === 'stand') {
            $item = App\Models\StandBooking::where('booking_number', $id)->first();
            if (!$item) {
                return response()->json(['error' => 'Stand booking not found']);
            }

            // Generate base64 PNG QR code for better PDF compatibility
            $item->base64_qr_code = \App\Helpers\QrCodeHelper::generateBase64PngQr($item->booking_number);

            // Generate invoice PDF
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', [
                'transaction' => $item,
                'type' => 'stand'
            ]);

            $pdfPath = 'test-invoice-' . time() . '.pdf';
            $pdf->save(public_path($pdfPath));

            return response()->json([
                'success' => true,
                'message' => 'QR Code and Invoice generated successfully',
                'pdf_url' => url($pdfPath)
            ]);
        }

        return response()->json(['error' => 'Invalid type']);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage(),
            'file' => $e->getFile(),
            'line' => $e->getLine(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
})->name('debug.generate-qr-and-invoice');

// Test sending invoice PDF via email
Route::get('/debug/email-invoice/{type}/{id}', function ($type, $id) {
    try {
        $email = request()->query('email');

        if (!$email) {
            return response()->json(['error' => 'Email parameter required'], 400);
        }

        // Implementation would go here
        return response()->json(['success' => 'Email sent to ' . $email]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => 'Failed to send email',
            'message' => $e->getMessage()
        ], 500);
    }
});

// Video Contest General Routes
Route::prefix('video-contest')->name('video-contest.all.')->group(function () {
    Route::get('/', [\App\Http\Controllers\VideoContestController::class, 'indexAll'])->name('index');
});

// Video Contest Public Routes
Route::prefix('events/{event:slug}/video-contest')->name('video-contest.')->group(function () {
    Route::get('/', [\App\Http\Controllers\VideoContestController::class, 'index'])->name('index');
    Route::get('/gallery', [\App\Http\Controllers\VideoContestController::class, 'gallery'])->name('gallery');
    Route::get('/video/{video}', [\App\Http\Controllers\VideoContestController::class, 'detail'])->name('detail');
    Route::get('/submit', [\App\Http\Controllers\VideoContestController::class, 'create'])->name('submit');
    Route::get('/create', [\App\Http\Controllers\VideoContestController::class, 'create'])->name('create'); // Alias untuk create
    Route::post('/check-quota', [\App\Http\Controllers\VideoContestController::class, 'checkQuota'])->name('check-quota');
    Route::post('/submit', [\App\Http\Controllers\VideoContestController::class, 'store'])->name('store');
    Route::post('/validate', [\App\Http\Controllers\VideoContestController::class, 'validateYouTubeVideo'])->name('validate');
    Route::post('/like', [\App\Http\Controllers\VideoContestController::class, 'likeVideo'])->name('like');

    // Real-time YouTube data API routes
    Route::get('/video/{video}/real-time-data', [\App\Http\Controllers\VideoContestController::class, 'getRealTimeData'])->name('real-time-data');
    Route::post('/video/{video}/sync-data', [\App\Http\Controllers\VideoContestController::class, 'syncVideoData'])->name('sync-data');
    Route::get('/success/{video}', [\App\Http\Controllers\VideoContestController::class, 'submissionSuccess'])->name('submission-success');
    Route::get('/videos/{video}', [\App\Http\Controllers\VideoContestController::class, 'show'])->name('show');
    Route::get('/detail/{video}', [\App\Http\Controllers\VideoContestController::class, 'show'])->name('detail');
    Route::get('/leaderboard', [\App\Http\Controllers\VideoContestController::class, 'leaderboard'])->name('leaderboard');
    Route::get('/leaderboard-data', [\App\Http\Controllers\VideoContestController::class, 'leaderboardData'])->name('leaderboard-data');
    Route::get('/filter', [\App\Http\Controllers\VideoContestController::class, 'filterByCategory'])->name('filter');
    Route::post('/like', [\App\Http\Controllers\VideoLikeController::class, 'toggleLike'])->name('like');
});

// YouTube API Integration Routes (Google OAuth only)
Route::prefix('api/youtube')->name('youtube.')->group(function () {
    Route::post('/like', [\App\Http\Controllers\VideoLikeController::class, 'youtubeApiLike'])->name('like');
    Route::post('/auth', [\App\Http\Controllers\VideoLikeController::class, 'authorizeYouTube'])->name('auth');
    Route::get('/status', [\App\Http\Controllers\VideoLikeController::class, 'getYouTubeAuthStatus'])->name('status');
});

// Google OAuth Routes - matching desa system exactly
Route::get('/login/google', [\App\Http\Controllers\VideoContestController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/login/google/callback', [\App\Http\Controllers\VideoContestController::class, 'handleGoogleCallback'])->name('auth.google.callback');

// Keep existing YouTube specific routes as backup
Route::post('/video/{video}/like', [\App\Http\Controllers\VideoContestController::class, 'youtubeApiLike'])->name('video.like');
Route::get('/auth/google/youtube', [\App\Http\Controllers\VideoContestController::class, 'redirectToGoogle'])->name('auth.google.youtube');
Route::get('/auth/google/youtube/callback', [\App\Http\Controllers\VideoContestController::class, 'handleGoogleCallback'])->name('auth.google.youtube.callback');

// Test route for OAuth debugging
Route::get('/test-oauth-config', function () {
    return [
        'message' => 'Updated to match desa system configuration',
        'client_id' => config('services.google.client_id'),
        'redirect_uri_from_config' => config('services.google.redirect_uri'),
        'redirect_uri_from_url_helper' => url('/login/google/callback'),
        'callback_route_url' => route('auth.google.callback'),
        'current_url' => url()->current(),
        'app_url' => config('app.url'),
        'copy_to_google_console' => [
            'authorized_javascript_origins' => [
                url('/')
            ],
            'authorized_redirect_uris' => [
                url('/login/google/callback')
            ]
        ]
    ];
});

// Debug Google Client setup
Route::get('/debug-google-client', function () {
    $client = new \Google\Client();
    $client->setClientId(config('services.google.client_id'));
    $client->setClientSecret(config('services.google.client_secret'));
    $redirectUri = url('/auth/google/youtube/callback');
    $client->setRedirectUri($redirectUri);
    $client->addScope('https://www.googleapis.com/auth/youtube.force-ssl');

    $authUrl = $client->createAuthUrl();

    // Parse the auth URL to see what redirect_uri is actually being sent
    $parsedUrl = parse_url($authUrl);
    parse_str($parsedUrl['query'], $queryParams);

    return [
        'step_1_check_these_values' => [
            'client_id' => config('services.google.client_id'),
            'redirect_uri_calculated' => $redirectUri,
            'server_details' => [
                'HTTP_HOST' => $_SERVER['HTTP_HOST'] ?? 'not_set',
                'SERVER_NAME' => $_SERVER['SERVER_NAME'] ?? 'not_set',
                'SERVER_PORT' => $_SERVER['SERVER_PORT'] ?? 'not_set',
                'REQUEST_SCHEME' => $_SERVER['REQUEST_SCHEME'] ?? 'not_set'
            ]
        ],
        'step_2_copy_exact_uris_to_google_console' => [
            'authorized_javascript_origins' => [
                url('/')
            ],
            'authorized_redirect_uris' => [
                $redirectUri
            ]
        ],
        'step_3_verify_google_receives' => [
            'auth_url_generated' => $authUrl,
            'redirect_uri_in_auth_url' => $queryParams['redirect_uri'] ?? 'not_found'
        ]
    ];
});

// Test actual OAuth flow
Route::get('/test-oauth-flow', [\App\Http\Controllers\VideoContestController::class, 'redirectToGoogle']);

// Clear session for testing
Route::get('/clear-session', function () {
    session()->flush();
    return redirect('/video-contest')->with('success', 'Session cleared');
});

// Video Like Routes
Route::prefix('video-like')->name('video-like.')->group(function () {
    Route::get('/google-auth', [\App\Http\Controllers\VideoLikeController::class, 'initiateGoogleAuth'])->name('google-auth');
    Route::get('/google-callback', [\App\Http\Controllers\VideoLikeController::class, 'handleGoogleCallback'])->name('google-callback');
    Route::post('/videos/{video}/toggle', [\App\Http\Controllers\VideoLikeController::class, 'toggleLike'])->name('toggle');
    Route::get('/videos/{video}/status', [\App\Http\Controllers\VideoLikeController::class, 'getLikeStatus'])->name('status');
    Route::get('/videos/{video}/stats', [\App\Http\Controllers\VideoLikeController::class, 'getVideoLikeStats'])->name('stats');
    Route::get('/my-likes', [\App\Http\Controllers\VideoLikeController::class, 'getUserLikedVideos'])->name('my-likes');
    Route::post('/logout-google', [\App\Http\Controllers\VideoLikeController::class, 'logoutGoogle'])->name('logout-google');
});

// Debug YouTube API
Route::get('/debug/youtube-api-test', function () {
    try {
        $service = new \App\Services\YouTubeDataService();
        $test = $service->testApiConnection();

        return response()->json([
            'api_test' => $test,
            'api_key_configured' => !empty(config('services.youtube.api_key')),
            'api_key_length' => strlen(config('services.youtube.api_key')),
            'quota_limit' => config('services.youtube.quota_limit')
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString()
        ], 500);
    }
});

// Test OAuth with different URLs for debugging
Route::get('/debug/oauth-urls', function () {
    $possibleUrls = [
        'current_config' => config('services.google.redirect_uri'),
        'url_helper_127' => url('/login/google/callback'),
        'url_helper_localhost' => str_replace('127.0.0.1', 'localhost', url('/login/google/callback')),
        'manual_127' => 'http://127.0.0.1:8000/login/google/callback',
        'manual_localhost' => 'http://localhost:8000/login/google/callback',
    ];

    return response()->json([
        'message' => 'Copy one of these URLs to Google Console Authorized redirect URIs',
        'possible_redirect_urls' => $possibleUrls,
        'server_info' => [
            'HTTP_HOST' => request()->getHost(),
            'SERVER_PORT' => request()->getPort(),
            'SCHEME' => request()->getScheme(),
            'FULL_URL' => request()->url(),
        ],
        'google_console_setup' => [
            'step_1' => 'Go to https://console.cloud.google.com/',
            'step_2' => 'Select your project or create new one',
            'step_3' => 'Go to APIs & Services > Credentials',
            'step_4' => 'Edit your OAuth 2.0 Client ID',
            'step_5' => 'Add ALL of the above URLs to Authorized redirect URIs',
            'step_6' => 'Save and wait a few minutes',
        ]
    ]);
});

// Test OAuth with multiple possible redirect URIs
Route::get('/debug/test-oauth-multi', function () {
    $client = new \Google\Client();
    $client->setClientId(config('services.google.client_id'));
    $client->setClientSecret(config('services.google.client_secret'));

    // Test with current config
    $redirectUri = config('services.google.redirect_uri');
    $client->setRedirectUri($redirectUri);
    $client->addScope('https://www.googleapis.com/auth/youtube.readonly');

    return response()->json([
        'current_redirect_uri' => $redirectUri,
        'auth_url' => $client->createAuthUrl(),
        'test_these_urls_in_google_console' => [
            'http://127.0.0.1:8000/login/google/callback',
            'http://localhost:8000/login/google/callback',
            url('/login/google/callback'),
        ]
    ]);
});

// Debug routes for Google OAuth (remove in production)
Route::get('/debug/session', function () {
    return response()->json([
        'all_session_data' => session()->all(),
        'google_user' => session('google_user'),
        'google_access_token_exists' => session('google_access_token') ? 'YES' : 'NO',
        'youtube_access_token_exists' => session('youtube_access_token') ? 'YES' : 'NO'
    ]);
});

Route::get('/debug/clear-session', function () {
    session()->flush();
    return redirect()->back()->with('success', 'Session cleared for testing');
});

Route::get('/debug/logout-google', function () {
    session()->forget(['google_user', 'google_access_token', 'youtube_access_token']);
    return redirect()->back()->with('success', 'Google session cleared');
});

// Fonnte WhatsApp Debug Routes
Route::prefix('debug/fonnte')->name('debug.fonnte.')->group(function () {
    Route::get('/test-connection', function () {
        try {
            $fonteService = new \App\Services\FonteService();
            $result = $fonteService->testConnection();

            return response()->json([
                'fonnte_config' => [
                    'token_exists' => !empty(config('services.fonnte.token')),
                    'token_length' => strlen(config('services.fonnte.token')),
                    'base_url' => config('services.fonnte.base_url'),
                    'device' => config('services.fonnte.device') ?: 'auto'
                ],
                'connection_test' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('test-connection');

    Route::get('/test-send', function () {
        try {
            $phone = request()->query('phone', '628123456789'); // Default test number
            $message = request()->query('message', '🧪 *TEST PESAN*\n\nIni adalah test pesan dari Event Desa!\n\nWaktu: ' . now()->format('d M Y, H:i:s') . '\n\n✅ Jika Anda menerima pesan ini, WhatsApp API sudah berfungsi dengan baik!');

            $fonteService = new \App\Services\FonteService();
            $result = $fonteService->sendMessage($phone, $message);

            return response()->json([
                'request' => [
                    'phone' => $phone,
                    'formatted_phone' => $fonteService->formatPhoneNumber($phone),
                    'message_length' => strlen($message),
                    'is_valid_whatsapp' => $fonteService->isValidWhatsAppNumber($phone)
                ],
                'result' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('test-send');

    Route::get('/device-status', function () {
        try {
            $fonteService = new \App\Services\FonteService();
            $result = $fonteService->getDeviceStatus();

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('device-status');

    Route::get('/validate-phone', function () {
        try {
            $phone = request()->query('phone', '081234567890');

            $fonteService = new \App\Services\FonteService();
            $formatted = $fonteService->formatPhoneNumber($phone);
            $isValid = $fonteService->isValidWhatsAppNumber($phone);

            return response()->json([
                'original' => $phone,
                'formatted' => $formatted,
                'is_valid' => $isValid,
                'validation_rules' => [
                    'format' => '62 + 8xx-xxxx-xxxx',
                    'length' => 'minimum 12 digits (including 62)',
                    'example' => '628123456789'
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('validate-phone');

    Route::get('/test-notification/{type}/{id}', function ($type, $id) {
        try {
            $notificationService = new \App\Services\NotificationService();

            switch ($type) {
                case 'ticket':
                    $item = \App\Models\Registration::where('registration_number', $id)->first();
                    if (!$item) {
                        return response()->json(['error' => 'Registration not found']);
                    }
                    $result = $notificationService->sendTicketWhatsAppConfirmation($item);
                    break;

                case 'form':
                    $item = \App\Models\FormResponse::where('registration_number', $id)->first();
                    if (!$item) {
                        return response()->json(['error' => 'Form response not found']);
                    }
                    $result = $notificationService->sendFormWhatsAppConfirmation($item);
                    break;

                case 'stand':
                    $item = \App\Models\StandBooking::where('booking_number', $id)->first();
                    if (!$item) {
                        return response()->json(['error' => 'Stand booking not found']);
                    }
                    $result = $notificationService->sendStandWhatsAppConfirmation($item);
                    break;

                default:
                    return response()->json(['error' => 'Invalid type. Use: ticket, form, or stand']);
            }

            return response()->json([
                'type' => $type,
                'id' => $id,
                'result' => $result,
                'phone' => $item->phone ?? $item->getParticipantPhone() ?? 'N/A'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ], 500);
        }
    })->name('test-notification');
});
