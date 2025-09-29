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
    Route::get('/dashboard/video-submissions', [UserDashboardController::class, 'videoSubmissions'])->name('user.video-submissions');

    // API route for video submissions (AJAX)
    Route::get('/api/user/video-submissions', [UserDashboardController::class, 'getVideoSubmissions'])->name('api.user.video-submissions');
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
    Route::get('events/{eventId}/form-templates', [\App\Http\Controllers\Admin\EventController::class, 'getFormTemplates'])->name('events.form-templates');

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
    Route::get('form-templates/{id}/json', [\App\Http\Controllers\Admin\FormTemplateController::class, 'getJson'])->name('form-templates.get-json');

    // Form Fields
    Route::get('form-templates/{formTemplateId}/fields', [\App\Http\Controllers\Admin\FormFieldController::class, 'index'])->name('form-templates.fields.index');
    Route::get('form-templates/{formTemplateId}/fields/create', [\App\Http\Controllers\Admin\FormFieldController::class, 'create'])->name('form-templates.fields.create');
    Route::get('form-templates/{formTemplateId}/fields/json', [\App\Http\Controllers\Admin\FormFieldController::class, 'getFieldsJson'])->name('form-templates.fields.json');
    Route::resource('form-fields', \App\Http\Controllers\Admin\FormFieldController::class)->except(['index', 'create']);

    // Form Response Management Routes
    Route::resource('form-responses', \App\Http\Controllers\Admin\FormResponseController::class);
    Route::get('form-responses/json', [\App\Http\Controllers\Admin\FormResponseController::class, 'getJson'])->name('form-responses.json');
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
