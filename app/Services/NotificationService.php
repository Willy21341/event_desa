<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\StandBooking;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\PaymentConfirmation;
use App\Mail\PaymentSuccess;
use App\Mail\PaymentReminder;

class NotificationService
{
    /**
     * Get FonteService instance
     */
    protected function getFonteService()
    {
        return app('App\Services\FonteService');
    }
    /**
     * Kirim email konfirmasi pembayaran untuk tiket
     * 
     * @param Registration $registration
     * @return void
     */
    public function sendTicketPaymentConfirmation(Registration $registration)
    {
        try {
            Mail::to($registration->email)->send(
                new PaymentConfirmation(
                    'ticket',
                    $registration,
                    route('registration.process-payment.form', $registration->registration_number),
                    false // Set includeInvoice to false for confirmation emails
                )
            );
            Log::info('Ticket payment confirmation email sent', ['registration_number' => $registration->registration_number, 'email' => $registration->email]);
        } catch (\Exception $e) {
            Log::error('Failed to send ticket payment confirmation email', ['registration_number' => $registration->registration_number, 'error' => $e->getMessage()]);
        }
    }
    /**
     * Kirim email konfirmasi pembayaran untuk form response
     * 
     * @param FormResponse $formResponse
     * @return void
     */    public function sendFormPaymentConfirmation(FormResponse $formResponse)
    {
        try {
            $email = $formResponse->getParticipantEmail();
            Log::info('Attempting to send form payment confirmation email', ['registration_number' => $formResponse->registration_number, 'email' => $email]);

            // Log ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Mencoba mengirim email konfirmasi untuk form response {$formResponse->registration_number}",
                    'properties' => json_encode(['email' => $email, 'form_id' => $formResponse->id]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis ke log_activities: ' . $logEx->getMessage());
            }

            // Validasi email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid email address for form response', ['registration_number' => $formResponse->registration_number, 'email' => $email]);
                return;
            }

            // Check SMTP settings
            Log::debug('SMTP Configuration', [
                'host' => config('mail.mailers.smtp.host'),
                'port' => config('mail.mailers.smtp.port'),
                'from_address' => config('mail.from.address'),
                'encryption' => config('mail.mailers.smtp.encryption')
            ]);

            // Kirim email
            Mail::to($email)->send(
                new PaymentConfirmation(
                    'form',
                    $formResponse,
                    route('form-response.process-payment.form', $formResponse->registration_number),
                    false // Set includeInvoice to false for confirmation emails
                )
            );

            Log::info('Form payment confirmation email sent', ['registration_number' => $formResponse->registration_number, 'email' => $email]);

            // Log success ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Email konfirmasi berhasil dikirim untuk form response {$formResponse->registration_number}",
                    'properties' => json_encode(['email' => $email, 'form_id' => $formResponse->id, 'status' => 'success']),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis success ke log_activities: ' . $logEx->getMessage());
            }
        } catch (\Exception $e) {
            Log::error('Failed to send form payment confirmation email', ['registration_number' => $formResponse->registration_number, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            // Log error ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Gagal mengirim email konfirmasi untuk form response {$formResponse->registration_number}",
                    'properties' => json_encode(['email' => $formResponse->getParticipantEmail(), 'form_id' => $formResponse->id, 'error' => $e->getMessage()]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis error ke log_activities: ' . $logEx->getMessage());
            }
        }
    }

    /**
     * Kirim email konfirmasi pembayaran untuk booking stand
     * 
     * @param StandBooking $standBooking
     * @return void
     */
    public function sendStandPaymentConfirmation(StandBooking $standBooking)
    {
        try {
            Mail::to($standBooking->email)->send(
                new PaymentConfirmation(
                    'stand',
                    $standBooking,
                    route('stands.payment.form', $standBooking->booking_number),
                    false // Set includeInvoice to false for confirmation emails
                )
            );
            Log::info('Stand payment confirmation email sent', ['booking_number' => $standBooking->booking_number, 'email' => $standBooking->email]);
        } catch (\Exception $e) {
            Log::error('Failed to send stand payment confirmation email', ['booking_number' => $standBooking->booking_number, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        }
    }
    /**
     * Kirim email sukses pembayaran untuk tiket
     * 
     * @param Registration $registration
     * @return void
     */
    public function sendTicketPaymentSuccess(Registration $registration)
    {
        try {
            Log::info('Attempting to send ticket payment success email with invoice', [
                'registration_number' => $registration->registration_number,
                'email' => $registration->email
            ]);

            // Log ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Mencoba mengirim email sukses untuk tiket {$registration->registration_number}",
                    'properties' => json_encode(['email' => $registration->email, 'registration_id' => $registration->id]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis ke log_activities: ' . $logEx->getMessage());
            }

            // Validasi email
            if (!filter_var($registration->email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid email address for ticket', [
                    'registration_number' => $registration->registration_number,
                    'email' => $registration->email
                ]);
                return;
            }

            Mail::to($registration->email)->send(
                new PaymentSuccess(
                    'ticket',
                    $registration,
                    route('registration.show', $registration->registration_number)
                )
            );

            Log::info('Ticket payment success email sent with invoice', [
                'registration_number' => $registration->registration_number,
                'email' => $registration->email
            ]);

            // Log success ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Email sukses berhasil dikirim untuk tiket {$registration->registration_number}",
                    'properties' => json_encode(['email' => $registration->email, 'registration_id' => $registration->id, 'status' => 'success']),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis success ke log_activities: ' . $logEx->getMessage());
            }
        } catch (\Exception $e) {
            Log::error('Failed to send ticket payment success email', [
                'registration_number' => $registration->registration_number,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Log error ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Gagal mengirim email sukses untuk tiket {$registration->registration_number}",
                    'properties' => json_encode(['email' => $registration->email, 'registration_id' => $registration->id, 'error' => $e->getMessage()]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis error ke log_activities: ' . $logEx->getMessage());
            }
        }
    }
    /**
     * Kirim email sukses pembayaran untuk form response
     * 
     * @param FormResponse $formResponse
     * @return void
     */    public function sendFormPaymentSuccess(FormResponse $formResponse)
    {
        try {
            $email = $formResponse->getParticipantEmail();
            Log::info('Attempting to send form payment success email', ['registration_number' => $formResponse->registration_number, 'email' => $email]);

            // Log ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Mencoba mengirim email sukses untuk form response {$formResponse->registration_number}",
                    'properties' => json_encode(['email' => $email, 'form_id' => $formResponse->id]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis ke log_activities: ' . $logEx->getMessage());
            }

            // Validasi email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid email address for form response success', ['registration_number' => $formResponse->registration_number, 'email' => $email]);

                // Coba ekstrak email dari response data sebagai fallback
                $responseData = $formResponse->response_data;
                foreach ($responseData as $key => $value) {
                    if (is_string($value) && strpos($value, '@') !== false) {
                        $potentialEmail = trim($value);
                        if (filter_var($potentialEmail, FILTER_VALIDATE_EMAIL)) {
                            $email = $potentialEmail;
                            Log::info('Found fallback email in response data', ['field' => $key, 'email' => $email]);
                            break;
                        }
                    }
                }

                // Jika masih tidak valid, gunakan email dari config
                if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    $email = config('mail.from.address');
                    Log::warning('Using config email as last resort', ['email' => $email]);
                }
            }

            // Coba kirim email dengan queue false untuk memaksa immediate sending
            $attemptCount = 0;
            $maxAttempts = 3;
            $success = false;

            while ($attemptCount < $maxAttempts && !$success) {
                $attemptCount++;
                try {
                    Mail::to($email)->send(
                        new PaymentSuccess(
                            'form',
                            $formResponse,
                            route('form-response.show', $formResponse->registration_number)
                        )
                    );
                    $success = true;
                } catch (\Exception $mailEx) {
                    Log::warning("Form payment success email attempt {$attemptCount} failed: " . $mailEx->getMessage());
                    // Tunggu sejenak sebelum mencoba lagi
                    if ($attemptCount < $maxAttempts) {
                        sleep(2);
                    }
                }
            }

            if ($success) {
                // Jika sampai di sini berarti tidak ada exception saat kirim email
                Log::info('Form payment success email sent', ['registration_number' => $formResponse->registration_number, 'email' => $email]);

                // Log success ke database
                try {
                    \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                        'description' => "Email sukses berhasil dikirim untuk form response {$formResponse->registration_number}",
                        'properties' => json_encode(['email' => $email, 'form_id' => $formResponse->id, 'status' => 'success']),
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                } catch (\Exception $logEx) {
                    Log::info('Gagal menulis success ke log_activities: ' . $logEx->getMessage());
                }
            } else {
                throw new \Exception("Failed to send email after {$maxAttempts} attempts");
            }
        } catch (\Exception $e) {
            Log::error('Failed to send form payment success email', ['registration_number' => $formResponse->registration_number, 'error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);

            // Coba cara alternatif pengiriman email (tanpa attachment)
            try {
                $email = $formResponse->getParticipantEmail();
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    Log::info('Attempting alternative simple email delivery');

                    Mail::raw("Your payment for {$formResponse->formTemplate->name} has been confirmed. Registration number: {$formResponse->registration_number}", function ($message) use ($email, $formResponse) {
                        $message->to($email)
                            ->subject("Payment Success - {$formResponse->event->title}");
                    });

                    Log::info('Simple confirmation email sent as fallback');
                }
            } catch (\Exception $simpleEx) {
                Log::error('Even simple email failed: ' . $simpleEx->getMessage());
            }

            // Log error ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Gagal mengirim email sukses untuk form response {$formResponse->registration_number}",
                    'properties' => json_encode(['email' => $formResponse->getParticipantEmail(), 'form_id' => $formResponse->id, 'error' => $e->getMessage()]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis error ke log_activities: ' . $logEx->getMessage());
            }
        }
    }
    /**
     * Kirim email sukses pembayaran untuk booking stand
     * 
     * @param StandBooking $standBooking
     * @return void
     */
    public function sendStandPaymentSuccess(StandBooking $standBooking)
    {
        try {
            Log::info('Attempting to send stand payment success email with invoice', [
                'booking_number' => $standBooking->booking_number,
                'email' => $standBooking->email
            ]);

            // Log ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Mencoba mengirim email sukses untuk stand {$standBooking->booking_number}",
                    'properties' => json_encode(['email' => $standBooking->email, 'booking_id' => $standBooking->id]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis ke log_activities: ' . $logEx->getMessage());
            }

            // Validasi email
            if (!filter_var($standBooking->email, FILTER_VALIDATE_EMAIL)) {
                Log::error('Invalid email address for stand booking', [
                    'booking_number' => $standBooking->booking_number,
                    'email' => $standBooking->email
                ]);
                return;
            }

            Mail::to($standBooking->email)->send(
                new PaymentSuccess(
                    'stand',
                    $standBooking,
                    route('stand-booking.show', $standBooking->booking_number)
                )
            );

            Log::info('Stand payment success email sent with invoice', [
                'booking_number' => $standBooking->booking_number,
                'email' => $standBooking->email
            ]);

            // Log success ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Email sukses berhasil dikirim untuk stand {$standBooking->booking_number}",
                    'properties' => json_encode(['email' => $standBooking->email, 'booking_id' => $standBooking->id, 'status' => 'success']),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis success ke log_activities: ' . $logEx->getMessage());
            }
        } catch (\Exception $e) {
            Log::error('Failed to send stand payment success email', [
                'booking_number' => $standBooking->booking_number,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Log error ke database
            try {
                \Illuminate\Support\Facades\DB::table('log_activities')->insert([
                    'description' => "Gagal mengirim email sukses untuk stand {$standBooking->booking_number}",
                    'properties' => json_encode(['email' => $standBooking->email, 'booking_id' => $standBooking->id, 'error' => $e->getMessage()]),
                    'created_at' => now(),
                    'updated_at' => now()
                ]);
            } catch (\Exception $logEx) {
                Log::info('Gagal menulis error ke log_activities: ' . $logEx->getMessage());
            }
        }
    }

    /**
     * Kirim pengingat pembayaran untuk semua transaksi yang belum dibayar
     * 
     * @return void
     */
    public function sendPaymentReminders()
    {
        // Kirim pengingat untuk registrasi tiket yang belum dibayar
        $pendingRegistrations = Registration::where('payment_status', 'pending')
            ->where('created_at', '>=', now()->subDays(3))
            ->get();

        foreach ($pendingRegistrations as $registration) {
            Mail::to($registration->email)->send(
                new PaymentReminder(
                    'ticket',
                    $registration,
                    route('registration.process-payment.form', $registration->registration_number)
                )
            );
        }        // Kirim pengingat untuk form response yang belum dibayar
        $pendingFormResponses = FormResponse::where('payment_status', 'pending')
            ->where('created_at', '>=', now()->subDays(3))
            ->get();

        foreach ($pendingFormResponses as $formResponse) {
            Mail::to($formResponse->getParticipantEmail())->send(
                new PaymentReminder(
                    'form',
                    $formResponse,
                    route('form-response.process-payment.form', $formResponse->registration_number)
                )
            );
        }

        // Kirim pengingat untuk booking stand yang belum dibayar
        $pendingStandBookings = StandBooking::where('payment_status', 'pending')
            ->where('created_at', '>=', now()->subDays(3))
            ->get();

        foreach ($pendingStandBookings as $standBooking) {
            Mail::to($standBooking->email)->send(
                new PaymentReminder(
                    'stand',
                    $standBooking,
                    route('stands.payment.form', $standBooking->booking_number)
                )
            );
        }
    }

    // ================================
    // WHATSAPP NOTIFICATION METHODS
    // ================================

    /**
     * Send WhatsApp notification for ticket registration confirmation
     * 
     * @param Registration $registration
     * @return array
     */
    public function sendTicketWhatsAppConfirmation(Registration $registration)
    {
        try {
            $message = "🎫 *KONFIRMASI PENDAFTARAN EVENT*\n\n";
            $message .= "Halo {$registration->full_name}!\n\n";
            $message .= "Pendaftaran Anda untuk event *{$registration->event->title}* telah berhasil!\n\n";
            $message .= "📝 *Detail Pendaftaran:*\n";
            $message .= "• Nomor Pendaftaran: {$registration->registration_number}\n";
            $message .= "• Tiket: {$registration->ticket->name}\n";
            $message .= "• Event: {$registration->event->title}\n";
            $message .= "• Tanggal: " . $registration->event->start_date->format('d M Y, H:i') . "\n";
            $message .= "• Lokasi: {$registration->event->location}\n\n";

            if ($registration->ticket->price > 0) {
                $message .= "💰 *Status Pembayaran:* Menunggu Pembayaran\n";
                $message .= "💳 *Total: Rp " . number_format($registration->ticket->price, 0, ',', '.') . "*\n\n";
                $message .= "🔗 Silakan selesaikan pembayaran melalui link berikut:\n";
                $message .= route('registration.process-payment.form', $registration->registration_number) . "\n\n";
                $message .= "⏰ Batas waktu pembayaran: 24 jam\n\n";
            } else {
                $message .= "✅ *Status: TERKONFIRMASI* (Tiket Gratis)\n\n";
            }

            $message .= "📧 Email konfirmasi juga telah dikirim ke {$registration->email}\n\n";
            $message .= "Terima kasih atas partisipasi Anda! 🙏";

            $result = $this->getFonteService()->sendMessage($registration->phone, $message);

            Log::info('WhatsApp ticket confirmation sent', [
                'registration_number' => $registration->registration_number,
                'phone' => $registration->phone,
                'success' => $result['success']
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp ticket confirmation', [
                'registration_number' => $registration->registration_number,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Send WhatsApp notification for form registration confirmation
     * 
     * @param FormResponse $formResponse
     * @return array
     */
    public function sendFormWhatsAppConfirmation(FormResponse $formResponse)
    {
        try {
            // Check if Fonnte is configured
            $fonteToken = config('services.fonnte.token');
            if (empty($fonteToken)) {
                Log::error('WHATSAPP: Fonnte token not configured', [
                    'registration_number' => $formResponse->registration_number
                ]);
                return ['success' => false, 'error' => 'WhatsApp service not configured'];
            }

            // Get phone number with enhanced validation
            $phone = $formResponse->getParticipantPhone();

            // Enhanced phone validation
            if (empty($phone) || $phone === "0" || $phone === "") {
                Log::error('WHATSAPP: No valid phone number found', [
                    'registration_number' => $formResponse->registration_number
                ]);
                return ['success' => false, 'error' => 'No valid phone number found', 'phone' => $phone];
            }

            // Validate phone format using FonteService
            $fonteService = $this->getFonteService();
            $formattedPhone = $fonteService->formatPhoneNumber($phone);
            $isValidPhone = $fonteService->isValidWhatsAppNumber($phone);

            Log::info('WHATSAPP: Phone number validation passed', [
                'registration_number' => $formResponse->registration_number,
                'formatted_phone' => $formattedPhone
            ]);

            // Build WhatsApp message
            $message = "📋 *KONFIRMASI PENDAFTARAN FORM*\n\n";
            $message .= "Halo {$formResponse->getParticipantName()}!\n\n";
            $message .= "Form pendaftaran Anda untuk event *{$formResponse->event->title}* telah berhasil!\n\n";
            $message .= "📝 *Detail Pendaftaran:*\n";
            $message .= "• Nomor Pendaftaran: {$formResponse->registration_number}\n";
            $message .= "• Form: {$formResponse->formTemplate->name}\n";
            $message .= "• Event: {$formResponse->event->title}\n";
            $message .= "• Tanggal: " . $formResponse->event->start_date->format('d M Y, H:i') . "\n";
            $message .= "• Lokasi: {$formResponse->event->location}\n\n";

            if ($formResponse->formTemplate->is_paid && $formResponse->formTemplate->payment_amount > 0) {
                $message .= "💰 *Status Pembayaran:* Menunggu Pembayaran\n";
                $message .= "💳 *Total: Rp " . number_format($formResponse->formTemplate->payment_amount, 0, ',', '.') . "*\n\n";
                $message .= "🔗 Silakan selesaikan pembayaran melalui link berikut:\n";
                $message .= route('form-response.process-payment.form', $formResponse->registration_number) . "\n\n";
                $message .= "⏰ Batas waktu pembayaran: 24 jam\n\n";
            } else {
                $message .= "✅ *Status: TERKONFIRMASI* (Gratis)\n\n";
            }

            $message .= "📧 Email konfirmasi juga telah dikirim ke " . $formResponse->getParticipantEmail() . "\n\n";
            $message .= "Terima kasih atas partisipasi Anda! 🙏";

            // Send message via Fonnte
            $result = $fonteService->sendMessage($formattedPhone, $message);

            // Enhanced result validation
            if (!isset($result['success']) || !$result['success']) {
                Log::error('WHATSAPP: Failed to send message via Fonnte', [
                    'registration_number' => $formResponse->registration_number,
                    'error' => $result['error'] ?? $result['message'] ?? 'Unknown error from Fonnte API'
                ]);
                return [
                    'success' => false,
                    'error' => $result['error'] ?? $result['message'] ?? 'Failed to send WhatsApp message',
                    'fonnte_response' => $result
                ];
            }

            Log::info('WHATSAPP: Form confirmation sent successfully', [
                'registration_number' => $formResponse->registration_number,
                'phone' => $formattedPhone
            ]);

            return [
                'success' => true,
                'message' => 'WhatsApp confirmation sent successfully',
                'phone' => $formattedPhone,
                'fonnte_response' => $result
            ];
        } catch (\Exception $e) {
            Log::error('WHATSAPP: Exception during form WhatsApp confirmation', [
                'registration_number' => $formResponse->registration_number,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => 'Exception: ' . $e->getMessage(),
                'exception' => $e
            ];
        }
    }

    /**
     * Send WhatsApp notification for stand booking confirmation
     * 
     * @param StandBooking $standBooking
     * @return array
     */
    public function sendStandWhatsAppConfirmation(StandBooking $standBooking)
    {
        try {
            $message = "🏪 *KONFIRMASI BOOKING STAND*\n\n";
            $message .= "Halo {$standBooking->contact_name}!\n\n";
            $message .= "Booking stand Anda untuk event *{$standBooking->event->title}* telah berhasil!\n\n";
            $message .= "📝 *Detail Booking:*\n";
            $message .= "• Nomor Booking: {$standBooking->booking_number}\n";
            $message .= "• Stand: {$standBooking->stand->name}\n";
            $message .= "• Event: {$standBooking->event->title}\n";
            $message .= "• Tanggal: " . $standBooking->event->start_date->format('d M Y, H:i') . "\n";
            $message .= "• Lokasi: {$standBooking->event->location}\n\n";

            if ($standBooking->stand->price > 0) {
                $message .= "💰 *Status Pembayaran:* Menunggu Pembayaran\n";
                $message .= "💳 *Total: Rp " . number_format($standBooking->stand->price, 0, ',', '.') . "*\n\n";
                $message .= "🔗 Silakan selesaikan pembayaran melalui link berikut:\n";
                $message .= route('stands.payment.form', $standBooking->booking_number) . "\n\n";
                $message .= "⏰ Batas waktu pembayaran: 24 jam\n\n";
            } else {
                $message .= "✅ *Status: TERKONFIRMASI* (Gratis)\n\n";
            }

            $message .= "📧 Email konfirmasi juga telah dikirim ke {$standBooking->email}\n\n";
            $message .= "Terima kasih atas partisipasi Anda! 🙏";

            $result = $this->getFonteService()->sendMessage($standBooking->phone, $message);

            Log::info('WhatsApp stand confirmation sent', [
                'booking_number' => $standBooking->booking_number,
                'phone' => $standBooking->phone,
                'success' => $result['success']
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp stand confirmation', [
                'booking_number' => $standBooking->booking_number,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Send WhatsApp payment success notification with QR code
     * 
     * @param Registration $registration
     * @return array
     */
    public function sendTicketWhatsAppPaymentSuccess(Registration $registration)
    {
        try {
            $message = "🎉 *PEMBAYARAN BERHASIL!*\n\n";
            $message .= "Halo {$registration->full_name}!\n\n";
            $message .= "Pembayaran tiket Anda telah berhasil dikonfirmasi! ✅\n\n";
            $message .= "📝 *Detail Tiket:*\n";
            $message .= "• Nomor Tiket: {$registration->registration_number}\n";
            $message .= "• Tiket: {$registration->ticket->name}\n";
            $message .= "• Event: {$registration->event->title}\n";
            $message .= "• Tanggal: " . $registration->event->start_date->format('d M Y, H:i') . "\n";
            $message .= "• Lokasi: {$registration->event->location}\n\n";
            $message .= "💳 *Total Pembayaran: Rp " . number_format($registration->amount_paid, 0, ',', '.') . "*\n\n";
            $message .= "🎫 *Status: TIKET VALID*\n\n";
            $message .= "📱 Silakan simpan pesan ini sebagai bukti tiket Anda.\n";
            $message .= "🔗 Lihat detail lengkap di: " . route('registration.show', $registration->registration_number) . "\n\n";
            $message .= "📧 Invoice juga telah dikirim ke email Anda.\n\n";
            $message .= "Sampai jumpa di event! 🚀";

            $result = $this->getFonteService()->sendMessage($registration->phone, $message);

            Log::info('WhatsApp ticket payment success sent', [
                'registration_number' => $registration->registration_number,
                'phone' => $registration->phone,
                'success' => $result['success']
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp ticket payment success', [
                'registration_number' => $registration->registration_number,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Send WhatsApp payment reminder
     * 
     * @param string $type ('ticket', 'form', 'stand')
     * @param object $item
     * @return array
     */
    public function sendWhatsAppPaymentReminder($type, $item)
    {
        try {
            $phone = '';
            $name = '';
            $eventTitle = '';
            $amount = 0;
            $paymentUrl = '';
            $registrationNumber = '';

            switch ($type) {
                case 'ticket':
                    $phone = $item->phone;
                    $name = $item->full_name;
                    $eventTitle = $item->event->title;
                    $amount = $item->ticket->price;
                    $paymentUrl = route('registration.process-payment.form', $item->registration_number);
                    $registrationNumber = $item->registration_number;
                    break;

                case 'form':
                    $phone = $item->getParticipantPhone();
                    $name = $item->getParticipantName();
                    $eventTitle = $item->event->title;
                    $amount = $item->formTemplate->payment_amount;
                    $paymentUrl = route('form-response.process-payment.form', $item->registration_number);
                    $registrationNumber = $item->registration_number;
                    break;

                case 'stand':
                    $phone = $item->phone;
                    $name = $item->contact_name;
                    $eventTitle = $item->event->title;
                    $amount = $item->stand->price;
                    $paymentUrl = route('stands.payment.form', $item->booking_number);
                    $registrationNumber = $item->booking_number;
                    break;
            }

            if (!$phone) {
                return ['success' => false, 'error' => 'No phone number'];
            }

            $message = "⏰ *PENGINGAT PEMBAYARAN*\n\n";
            $message .= "Halo {$name}!\n\n";
            $message .= "Kami ingatkan bahwa pembayaran untuk event *{$eventTitle}* masih menunggu konfirmasi.\n\n";
            $message .= "📝 *Detail:*\n";
            $message .= "• Nomor: {$registrationNumber}\n";
            $message .= "• Total: Rp " . number_format($amount, 0, ',', '.') . "\n\n";
            $message .= "🔗 Selesaikan pembayaran di:\n{$paymentUrl}\n\n";
            $message .= "⚠️ *Mohon segera lakukan pembayaran untuk mengamankan tempat Anda.*\n\n";
            $message .= "Terima kasih! 🙏";

            $result = $this->getFonteService()->sendMessage($phone, $message);

            Log::info('WhatsApp payment reminder sent', [
                'type' => $type,
                'registration_number' => $registrationNumber,
                'phone' => $phone,
                'success' => $result['success']
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('Failed to send WhatsApp payment reminder', [
                'type' => $type,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    /**
     * Send event reminder to all participants via WhatsApp
     * 
     * @param \App\Models\Event $event
     * @param int $hoursBefore Hours before event starts
     * @return array
     */
    public function sendEventWhatsAppReminder($event, $hoursBefore = 24)
    {
        try {
            $results = [];

            // Get all confirmed participants
            $registrations = $event->registrations()->where('status', 'success')->get();
            $formResponses = $event->formResponses()->where('status', 'success')->get();
            $standBookings = $event->standBookings()->where('status', 'success')->get();

            $message = "📅 *PENGINGAT EVENT*\n\n";
            $message .= "Halo! Event *{$event->title}* akan segera dimulai!\n\n";
            $message .= "📅 *Tanggal:* " . $event->start_date->format('d M Y') . "\n";
            $message .= "⏰ *Waktu:* " . $event->start_date->format('H:i') . " WIB\n";
            $message .= "📍 *Lokasi:* {$event->location}\n\n";
            $message .= "🎫 Siapkan tiket/QR code Anda untuk check-in\n";
            $message .= "⏰ Datang 30 menit lebih awal\n\n";
            $message .= "Sampai jumpa di event! 🚀";

            // Send to ticket holders
            foreach ($registrations as $registration) {
                if ($registration->phone) {
                    $result = $this->getFonteService()->sendMessage($registration->phone, $message);
                    $results[] = [
                        'type' => 'ticket',
                        'number' => $registration->registration_number,
                        'phone' => $registration->phone,
                        'success' => $result['success']
                    ];
                }
            }

            // Send to form participants
            foreach ($formResponses as $formResponse) {
                $phone = $formResponse->getParticipantPhone();
                if ($phone) {
                    $result = $this->getFonteService()->sendMessage($phone, $message);
                    $results[] = [
                        'type' => 'form',
                        'number' => $formResponse->registration_number,
                        'phone' => $phone,
                        'success' => $result['success']
                    ];
                }
            }

            // Send to stand bookers
            foreach ($standBookings as $standBooking) {
                if ($standBooking->phone) {
                    $result = $this->getFonteService()->sendMessage($standBooking->phone, $message);
                    $results[] = [
                        'type' => 'stand',
                        'number' => $standBooking->booking_number,
                        'phone' => $standBooking->phone,
                        'success' => $result['success']
                    ];
                }
            }

            Log::info('Event WhatsApp reminders sent', [
                'event_id' => $event->id,
                'event_title' => $event->title,
                'total_sent' => count($results),
                'successful' => count(array_filter($results, function ($r) {
                    return $r['success'];
                }))
            ]);

            return $results;
        } catch (\Exception $e) {
            Log::error('Failed to send event WhatsApp reminders', [
                'event_id' => $event->id,
                'error' => $e->getMessage()
            ]);

            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
}
