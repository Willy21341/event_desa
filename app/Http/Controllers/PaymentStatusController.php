<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\StandBooking;
use Illuminate\Support\Facades\Log;

class PaymentStatusController extends Controller
{
    /**
     * Handle payment status update from frontend redirect
     */
    public function handlePaymentSuccess(Request $request)
    {
        try {
            $type = $request->input('type');
            $id = $request->input('id');

            if (!$type || !$id) {
                return response()->json([
                    'success' => false,
                    'message' => 'Missing payment type or ID'
                ], 400);
            }

            Log::info('Handling frontend payment success', [
                'type' => $type,
                'id' => $id
            ]);

            switch ($type) {
                case 'registration':
                    $registration = Registration::where('registration_number', $id)->first();
                    if ($registration) {
                        Log::info('Found registration to update', [
                            'id' => $registration->id,
                            'registration_number' => $registration->registration_number,
                            'old_status' => $registration->status,
                            'old_payment_status' => $registration->payment_status
                        ]);
                        // Update both status fields to ensure consistency
                        $registration->status = 'confirmed';
                        $registration->payment_status = 'paid';
                        $registration->save();

                        // Log additional details from the request if available
                        $transactionId = $request->input('transaction_id');
                        $paymentType = $request->input('payment_type');
                        $statusCode = $request->input('status_code');

                        Log::info('Payment details from frontend', [
                            'transaction_id' => $transactionId,
                            'payment_type' => $paymentType,
                            'status_code' => $statusCode
                        ]);
                        // Force refresh from database to confirm change
                        $updatedRegistration = Registration::find($registration->id);
                        Log::info('Registration updated', [
                            'id' => $updatedRegistration->id,
                            'new_status' => $updatedRegistration->status,
                            'new_payment_status' => $updatedRegistration->payment_status
                        ]);

                        // Send payment success email with invoice
                        try {
                            $notificationService = new \App\Services\NotificationService();
                            $notificationService->sendTicketPaymentSuccess($updatedRegistration);

                            // Send WhatsApp payment success notification
                            try {
                                $notificationService->sendTicketWhatsAppPaymentSuccess($updatedRegistration);
                            } catch (\Exception $waEx) {
                                Log::warning('Failed to send WhatsApp payment success notification', [
                                    'registration_number' => $updatedRegistration->registration_number,
                                    'error' => $waEx->getMessage()
                                ]);
                            }

                            Log::info('Sending ticket payment success email triggered from frontend payment handler', [
                                'registration_id' => $updatedRegistration->id,
                                'registration_number' => $updatedRegistration->registration_number
                            ]);
                        } catch (\Exception $emailEx) {
                            Log::error('Failed to send ticket payment success email', [
                                'error' => $emailEx->getMessage(),
                                'trace' => $emailEx->getTraceAsString()
                            ]);
                        }

                        return response()->json([
                            'success' => true,
                            'message' => 'Registration payment status updated to success',
                            'redirect' => route('registration.show', $registration->registration_number)
                        ]);
                    } else {
                        Log::error('Registration not found for payment update', ['registration_number' => $id]);
                    }
                    break;
                case 'form':
                    $formResponse = FormResponse::where('registration_number', $id)->first();
                    if ($formResponse) {
                        Log::info('Found form response to update', [
                            'id' => $formResponse->id,
                            'registration_number' => $formResponse->registration_number,
                            'old_status' => $formResponse->status,
                            'old_payment_status' => $formResponse->payment_status
                        ]);

                        // Update both status fields to ensure consistency
                        $formResponse->status = 'confirmed';
                        $formResponse->payment_status = 'paid';
                        $formResponse->save();

                        // Log additional details from the request if available
                        $transactionId = $request->input('transaction_id');
                        $paymentType = $request->input('payment_type');
                        $statusCode = $request->input('status_code');

                        Log::info('Payment details from frontend', [
                            'transaction_id' => $transactionId,
                            'payment_type' => $paymentType,
                            'status_code' => $statusCode
                        ]);
                        // Force refresh from database to confirm change
                        $updatedFormResponse = FormResponse::find($formResponse->id);
                        Log::info('Form response updated', [
                            'id' => $updatedFormResponse->id,
                            'new_status' => $updatedFormResponse->status,
                            'new_payment_status' => $updatedFormResponse->payment_status
                        ]);

                        // Send payment success email with invoice
                        try {
                            $notificationService = new \App\Services\NotificationService();
                            $notificationService->sendFormPaymentSuccess($updatedFormResponse);

                            // Send WhatsApp form payment success notification  
                            try {
                                $phone = $updatedFormResponse->getParticipantPhone();
                                if ($phone && $phone !== "0") {
                                    $message = "🎉 *PEMBAYARAN BERHASIL!*\n\n";
                                    $message .= "Halo {$updatedFormResponse->getParticipantName()}!\n\n";
                                    $message .= "Pembayaran form Anda telah berhasil dikonfirmasi! ✅\n\n";
                                    $message .= "📝 *Detail Form:*\n";
                                    $message .= "• Nomor: {$updatedFormResponse->registration_number}\n";
                                    $message .= "• Form: {$updatedFormResponse->formTemplate->title}\n";
                                    $message .= "• Event: {$updatedFormResponse->event->title}\n";
                                    $message .= "• Tanggal: " . $updatedFormResponse->event->start_date->format('d M Y, H:i') . "\n\n";
                                    $message .= "💳 *Total Pembayaran: Rp " . number_format($updatedFormResponse->amount_paid, 0, ',', '.') . "*\n\n";
                                    $message .= "✅ *Status: TERKONFIRMASI*\n\n";
                                    $message .= "🔗 Lihat detail: " . route('form-response.show', $updatedFormResponse->registration_number) . "\n\n";
                                    $message .= "📧 Invoice juga telah dikirim ke email Anda.\n\n";
                                    $message .= "Sampai jumpa di event! 🚀";

                                    $fonteService = new \App\Services\FonteService();
                                    $fonteService->sendMessage($phone, $message);
                                }
                            } catch (\Exception $waEx) {
                                Log::warning('Failed to send WhatsApp form payment success notification', [
                                    'registration_number' => $updatedFormResponse->registration_number,
                                    'error' => $waEx->getMessage()
                                ]);
                            }

                            Log::info('Sending payment success email triggered from frontend payment handler', [
                                'form_id' => $updatedFormResponse->id,
                                'registration_number' => $updatedFormResponse->registration_number
                            ]);
                        } catch (\Exception $emailEx) {
                            Log::error('Failed to send payment success email', [
                                'error' => $emailEx->getMessage(),
                                'trace' => $emailEx->getTraceAsString()
                            ]);
                        }

                        return response()->json([
                            'success' => true,
                            'message' => 'Form response payment status updated to paid',
                            'redirect' => route('form-response.show', $formResponse->registration_number)
                        ]);
                    }
                    break;
                case 'stand':
                    $standBooking = StandBooking::where('booking_number', $id)->first();
                    if ($standBooking) {
                        Log::info('Found stand booking to update', [
                            'id' => $standBooking->id,
                            'booking_number' => $standBooking->booking_number,
                            'old_status' => $standBooking->status,
                            'old_payment_status' => $standBooking->payment_status
                        ]);
                        // Update both status fields to ensure consistency
                        $standBooking->status = 'confirmed';
                        $standBooking->payment_status = 'paid';
                        $standBooking->save();

                        // Log additional details from the request if available
                        $transactionId = $request->input('transaction_id');
                        $paymentType = $request->input('payment_type');
                        $statusCode = $request->input('status_code');

                        Log::info('Payment details from frontend', [
                            'transaction_id' => $transactionId,
                            'payment_type' => $paymentType,
                            'status_code' => $statusCode
                        ]);
                        // Force refresh from database to confirm change
                        $updatedBooking = StandBooking::find($standBooking->id);
                        Log::info('Stand booking updated', [
                            'id' => $updatedBooking->id,
                            'new_status' => $updatedBooking->status,
                            'new_payment_status' => $updatedBooking->payment_status
                        ]);

                        // Send payment success email with invoice
                        try {
                            $notificationService = new \App\Services\NotificationService();
                            $notificationService->sendStandPaymentSuccess($updatedBooking);

                            // Send WhatsApp stand payment success notification
                            try {
                                if ($updatedBooking->phone) {
                                    $message = "🎉 *PEMBAYARAN STAND BERHASIL!*\n\n";
                                    $message .= "Halo {$updatedBooking->contact_name}!\n\n";
                                    $message .= "Pembayaran booking stand Anda telah berhasil dikonfirmasi! ✅\n\n";
                                    $message .= "🏪 *Detail Stand:*\n";
                                    $message .= "• Nomor Booking: {$updatedBooking->booking_number}\n";
                                    $message .= "• Stand: {$updatedBooking->stand->name}\n";
                                    $message .= "• Event: {$updatedBooking->event->title}\n";
                                    $message .= "• Tanggal: " . $updatedBooking->event->start_date->format('d M Y, H:i') . "\n\n";
                                    $message .= "💳 *Total Pembayaran: Rp " . number_format($updatedBooking->amount_paid, 0, ',', '.') . "*\n\n";
                                    $message .= "✅ *Status: STAND TERKONFIRMASI*\n\n";
                                    $message .= "🔗 Lihat detail: " . route('stand-booking.show', $updatedBooking->booking_number) . "\n\n";
                                    $message .= "📧 Invoice juga telah dikirim ke email Anda.\n\n";
                                    $message .= "Sampai jumpa di event! 🚀";

                                    $fonteService = new \App\Services\FonteService();
                                    $fonteService->sendMessage($updatedBooking->phone, $message);
                                }
                            } catch (\Exception $waEx) {
                                Log::warning('Failed to send WhatsApp stand payment success notification', [
                                    'booking_number' => $updatedBooking->booking_number,
                                    'error' => $waEx->getMessage()
                                ]);
                            }

                            Log::info('Sending stand payment success email triggered from frontend payment handler', [
                                'booking_id' => $updatedBooking->id,
                                'booking_number' => $updatedBooking->booking_number
                            ]);
                        } catch (\Exception $emailEx) {
                            Log::error('Failed to send stand payment success email', [
                                'error' => $emailEx->getMessage(),
                                'trace' => $emailEx->getTraceAsString()
                            ]);
                        }

                        return response()->json([
                            'success' => true,
                            'message' => 'Stand booking payment status updated to success',
                            'redirect' => route('stand-booking.show', $standBooking->booking_number)
                        ]);
                    }
                    break;

                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid payment type'
                    ], 400);
            }

            return response()->json([
                'success' => false,
                'message' => 'Record not found'
            ], 404);
        } catch (\Exception $e) {
            Log::error('Error handling payment success: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error updating payment status: ' . $e->getMessage()
            ], 500);
        }
    }
}
