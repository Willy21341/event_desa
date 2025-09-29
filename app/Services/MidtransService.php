<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\StandBooking;
use Midtrans\Config;
use Midtrans\Snap;
use Midtrans\Transaction;
use Midtrans\Notification;

class MidtransService
{
    public function __construct()
    {
        // Set Midtrans configuration
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$clientKey = config('services.midtrans.client_key');
        Config::$isProduction = config('services.midtrans.is_production');
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }
    /**
     * Create Midtrans payment snap token for ticket registration
     */
    public function createTicketPayment(Registration $registration)
    {
        $amount = $registration->amount_paid ?: $registration->ticket->price;
        // Generate a unique timestamp suffix to prevent duplicate order_id
        $timestamp = time();

        // Set payment parameters
        $params = [
            'transaction_details' => [
                'order_id' => 'TICKET-' . $registration->registration_number . '-' . $timestamp,
                'gross_amount' => (float) $amount,
            ],
            'customer_details' => [
                'first_name' => $registration->full_name,
                'email' => $registration->email,
                'phone' => $registration->phone,
            ],
            'item_details' => [
                [
                    'id' => 'TICKET-' . $registration->ticket_id,
                    'price' => (float) $amount,
                    'quantity' => 1,
                    'name' => $registration->ticket->name . ' - ' . $registration->event->title,
                ],
            ],
        ];

        // Create token
        $snapToken = Snap::getSnapToken($params);

        return [
            'token' => $snapToken,
            'client_key' => Config::$clientKey
        ];
    }

    /**
     * Create Midtrans payment snap token for form response (event registration)
     */
    public function createFormPayment(FormResponse $formResponse)
    {
        // Get form name from the form template
        $formName = $formResponse->formTemplate ? $formResponse->formTemplate->name : 'Form Registration';
        $eventName = $formResponse->event ? $formResponse->event->title : 'Event';
        // Generate a unique timestamp suffix to prevent duplicate order_id
        $timestamp = time();

        // Set payment parameters
        $params = [
            'transaction_details' => [
                'order_id' => 'FORM-' . $formResponse->registration_number . '-' . $timestamp,
                'gross_amount' => (float) $formResponse->amount_paid,
            ],
            'customer_details' => [
                'first_name' => $formResponse->getParticipantName(),
                'email' => $formResponse->getParticipantEmail(),
                'phone' => $formResponse->getParticipantPhone(),
            ],
            'item_details' => [
                [
                    'id' => 'FORM-' . $formResponse->form_template_id,
                    'price' => (float) $formResponse->amount_paid,
                    'quantity' => 1,
                    'name' => $formName . ' - ' . $eventName,
                ],
            ],
        ];

        // Create token
        $snapToken = Snap::getSnapToken($params);

        return [
            'token' => $snapToken,
            'client_key' => Config::$clientKey
        ];
    }

    /**
     * Create Midtrans payment snap token for stand booking
     */    public function createStandPayment(StandBooking $standBooking)
    {
        $standName = $standBooking->stand ? $standBooking->stand->name : 'Stand';
        $eventName = $standBooking->event ? $standBooking->event->title : 'Event';
        $amount = $standBooking->amount_paid ?: $standBooking->stand->price;
        // Generate a unique timestamp suffix to prevent duplicate order_id
        $timestamp = time();

        // Set payment parameters
        $params = [
            'transaction_details' => [
                'order_id' => 'STAND-' . $standBooking->booking_number . '-' . $timestamp,
                'gross_amount' => (float) $amount,
            ],
            'customer_details' => [
                'first_name' => $standBooking->contact_name,
                'email' => $standBooking->email,
                'phone' => $standBooking->phone,
            ],
            'item_details' => [
                [
                    'id' => 'STAND-' . $standBooking->stand_id,
                    'price' => (float) $amount,
                    'quantity' => 1,
                    'name' => $standName . ' - ' . $eventName,
                ],
            ],
        ];

        // Create token
        $snapToken = Snap::getSnapToken($params);

        return [
            'token' => $snapToken,
            'client_key' => Config::$clientKey
        ];
    }

    /**
     * Handle payment notification from Midtrans
     */    public function handleNotification()
    {
        try {
            $notification = new Notification();

            $orderId = $notification->order_id;
            $statusCode = $notification->status_code;
            $transactionStatus = $notification->transaction_status;
            $fraudStatus = $notification->fraud_status;
            $grossAmount = $notification->gross_amount;

            // Log the notification details
            \Illuminate\Support\Facades\Log::info('Processing Midtrans notification', [
                'order_id' => $orderId,
                'status_code' => $statusCode,
                'transaction_status' => $transactionStatus,
                'fraud_status' => $fraudStatus,
                'gross_amount' => $grossAmount
            ]);

            $type = explode('-', $orderId)[0];
            $number = substr($orderId, strlen($type) + 1);

            $status = $this->getStatus($transactionStatus, $fraudStatus);

            \Illuminate\Support\Facades\Log::info('Mapped status', [
                'type' => $type,
                'number' => $number,
                'mapped_status' => $status
            ]);

            // Process based on payment type
            switch ($type) {
                case 'TICKET':
                    return $this->processTicketPayment($number, $status, $transactionStatus, $fraudStatus);
                case 'FORM':
                    return $this->processFormPayment($number, $status, $transactionStatus, $fraudStatus);
                case 'STAND':
                    return $this->processStandPayment($number, $status, $transactionStatus, $fraudStatus);
                default:
                    \Illuminate\Support\Facades\Log::error('Unknown payment type', ['type' => $type]);
                    return [
                        'status' => 'error',
                        'message' => 'Unknown payment type'
                    ];
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error processing notification: ' . $e->getMessage(), [
                'exception' => $e,
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Process ticket payment status
     */    private function processTicketPayment($registrationNumber, $status, $transactionStatus, $fraudStatus)
    {
        \Illuminate\Support\Facades\Log::info('Processing ticket payment', [
            'registration_number' => $registrationNumber,
            'status' => $status,
            'transaction_status' => $transactionStatus
        ]);

        $registration = Registration::where('registration_number', $registrationNumber)->first();

        if (!$registration) {
            \Illuminate\Support\Facades\Log::error('Registration not found', ['registration_number' => $registrationNumber]);
            return [
                'status' => 'error',
                'message' => 'Registration not found'
            ];
        }

        \Illuminate\Support\Facades\Log::info('Found registration', [
            'id' => $registration->id,
            'old_status' => $registration->status,
            'new_status' => $status
        ]);        // Update both status fields
        $registration->status = $status;
        $registration->payment_status = $this->getPaymentStatus($transactionStatus, $fraudStatus);
        // For successful payments, make sure both fields indicate success
        if ($transactionStatus == 'settlement' || ($transactionStatus == 'capture' && $fraudStatus == 'accept')) {
            $registration->status = 'confirmed';
            $registration->payment_status = 'paid';
            // Note: Video quota will be auto-assigned by the model's boot method when status changes to 'confirmed'
        }
        $registration->save();


        \Illuminate\Support\Facades\Log::info('Updated registration status', [
            'id' => $registration->id,
            'status' => $registration->status,
            'payment_status' => $registration->payment_status
        ]);

        return [
            'status' => 'success',
            'message' => 'Payment processed successfully'
        ];
    }

    /**
     * Process form response payment status
     */    private function processFormPayment($registrationNumber, $status, $transactionStatus, $fraudStatus)
    {
        \Illuminate\Support\Facades\Log::info('Processing form payment', [
            'registration_number' => $registrationNumber,
            'status' => $status,
            'transaction_status' => $transactionStatus
        ]);

        $formResponse = FormResponse::where('registration_number', $registrationNumber)->first();

        if (!$formResponse) {
            \Illuminate\Support\Facades\Log::error('Form response not found', ['registration_number' => $registrationNumber]);
            return [
                'status' => 'error',
                'message' => 'Form response not found'
            ];
        }

        \Illuminate\Support\Facades\Log::info('Found form response', [
            'id' => $formResponse->id,
            'old_status' => $formResponse->status,
            'new_status' => $status
        ]);
        $formResponse->status = $status;
        $formResponse->payment_status = $this->getPaymentStatus($transactionStatus, $fraudStatus);

        // For successful payments, make sure both fields indicate success
        if ($transactionStatus == 'settlement' || ($transactionStatus == 'capture' && $fraudStatus == 'accept')) {
            $formResponse->status = 'confirmed';
            $formResponse->payment_status = 'paid';
            // Note: Video quota will be auto-assigned by the model's boot method when status changes to 'confirmed'
        }
        $formResponse->save();

        \Illuminate\Support\Facades\Log::info('Updated form response status', [
            'id' => $formResponse->id,
            'status' => $formResponse->status,
            'payment_status' => $formResponse->payment_status
        ]);

        return [
            'status' => 'success',
            'message' => 'Payment processed successfully'
        ];
    }

    /**
     * Process stand booking payment status
     */    private function processStandPayment($bookingNumber, $status, $transactionStatus, $fraudStatus)
    {
        \Illuminate\Support\Facades\Log::info('Processing stand payment', [
            'booking_number' => $bookingNumber,
            'status' => $status,
            'transaction_status' => $transactionStatus
        ]);

        $standBooking = StandBooking::where('booking_number', $bookingNumber)->first();

        if (!$standBooking) {
            \Illuminate\Support\Facades\Log::error('Stand booking not found', ['booking_number' => $bookingNumber]);
            return [
                'status' => 'error',
                'message' => 'Stand booking not found'
            ];
        }

        \Illuminate\Support\Facades\Log::info('Found stand booking', [
            'id' => $standBooking->id,
            'old_status' => $standBooking->status,
            'new_status' => $status
        ]);
        $standBooking->status = $status;
        $standBooking->payment_status = $this->getPaymentStatus($transactionStatus, $fraudStatus);

        // For successful payments, make sure both fields indicate success
        if ($transactionStatus == 'settlement' || ($transactionStatus == 'capture' && $fraudStatus == 'accept')) {
            $standBooking->status = 'confirmed';
            $standBooking->payment_status = 'paid';
        }
        $standBooking->save();

        \Illuminate\Support\Facades\Log::info('Updated stand booking status', [
            'id' => $standBooking->id,
            'status' => $standBooking->status,
            'payment_status' => $standBooking->payment_status
        ]);

        return [
            'status' => 'success',
            'message' => 'Payment processed successfully'
        ];
    }
    /**
     * Map Midtrans status to application status
     */    private function getStatus($transactionStatus, $fraudStatus)
    {
        // Log the raw status from Midtrans for debugging
        \Illuminate\Support\Facades\Log::info('Raw Midtrans status', [
            'transaction_status' => $transactionStatus,
            'fraud_status' => $fraudStatus
        ]);

        if ($transactionStatus == 'capture') {
            if ($fraudStatus == 'challenge') {
                return 'pending';
            } else if ($fraudStatus == 'accept') {
                return 'confirmed'; // Changed to 'confirmed' for consistency
            }
        } else if ($transactionStatus == 'settlement') {
            return 'confirmed'; // Changed to 'confirmed' for consistency
        } else if ($transactionStatus == 'pending') {
            return 'pending';
        } else if ($transactionStatus == 'deny' || $transactionStatus == 'expire' || $transactionStatus == 'cancel') {
            return 'cancelled';
        }

        // Default case: log unknown status
        \Illuminate\Support\Facades\Log::warning('Unknown Midtrans status', [
            'transaction_status' => $transactionStatus,
            'fraud_status' => $fraudStatus
        ]);

        return 'pending';
    }
    /**
     * Get raw transaction status for payment_status field
     */
    private function getPaymentStatus($transactionStatus, $fraudStatus = null)
    {
        // For payment_status field, we want to store the actual Midtrans status
        // but map 'settlement' and successful 'capture' to 'paid' for consistency
        if ($transactionStatus == 'settlement') {
            return 'paid';
        } else if ($transactionStatus == 'capture' && $fraudStatus == 'accept') {
            return 'paid'; // Map successful capture to paid for consistency
        }

        // Return the original transaction status for other cases
        return $transactionStatus;
    }
}
