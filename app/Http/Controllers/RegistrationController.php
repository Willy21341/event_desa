<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Models\Ticket;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
    /**
     * Display a form that redirects to payment (for handling GET requests from email links)
     */
    public function paymentForm($registrationNumber)
    {
        $registration = Registration::with(['event', 'ticket'])
            ->where('registration_number', $registrationNumber)
            ->firstOrFail();

        $event = $registration->event;
        $ticket = $registration->ticket;

        // If the payment is already confirmed, just show the registration
        if ($registration->isPaymentConfirmed()) {
            return redirect()->route('registration.show', $registration->registration_number)
                ->with('success', 'Pembayaran Anda telah berhasil dikonfirmasi.');
        }

        return view('pages.events.tickets.payment_redirect', [
            'registration' => $registration,
            'event' => $event,
            'ticket' => $ticket
        ]);
    }

    /**
     * Show registration form for an event
     */
    public function showRegistrationForm($slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Check if event has ended
        if (now() > $event->end_date) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event sudah berakhir, pendaftaran tidak tersedia.');
        }

        // Check if event has reached max participants
        if ($event->max_participants > 0 && $event->current_participants >= $event->max_participants) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'This event has reached its maximum number of participants.');
        }

        // Check for form templates first
        $formTemplates = \App\Models\FormTemplate::where('event_id', $event->id)
            ->where('is_active', true)
            ->where('type', 'registration')
            ->get();

        if (!$formTemplates->isEmpty()) {
            // If form templates exist, use those
            return view('pages.events.forms.form_registration', compact('event', 'formTemplates'));
        }

        // Otherwise, show tickets for direct purchase
        $tickets = Ticket::where('event_id', $event->id)
            ->where('is_active', true)
            ->get()
            ->filter(function ($ticket) {
                return $ticket->isAvailable();
            });

        if ($tickets->isEmpty()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'No tickets or registration forms are currently available for this event.');
        }

        return view('pages.events.tickets.registration_form', compact('event', 'tickets'));
    }

    /**
     * Process registration for an event
     */
    public function register(Request $request, $slug)
    {
        $event = Event::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        // Check if event has ended
        if (now() > $event->end_date) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event sudah berakhir, pendaftaran tidak tersedia.');
        }

        // Check if event has reached max participants
        if ($event->max_participants > 0 && $event->current_participants >= $event->max_participants) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'This event has reached its maximum number of participants.');
        }

        // Check if this was submitted from a form or direct ticket purchase
        if ($request->has('form_template_id')) {
            // Process form-based registration
            return $this->processFormRegistration($request, $event);
        } else {
            // Process direct ticket purchase
            return $this->processTicketRegistration($request, $event);
        }
    }

    /**
     * Process registration based on form submission
     */
    private function processFormRegistration(Request $request, Event $event)
    {
        $validator = Validator::make($request->all(), [
            'form_template_id' => 'required|exists:form_templates,id',
            'response_data' => 'required|array',
            'terms_agreement' => 'required|accepted',
        ], [
            'form_template_id.required' => 'Form template is required.',
            'response_data.required' => 'Form responses are required.',
            'terms_agreement.required' => 'You must agree to the terms and conditions.',
            'terms_agreement.accepted' => 'You must agree to the terms and conditions.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Verify the form belongs to this event
        $formTemplate = \App\Models\FormTemplate::findOrFail($request->form_template_id);
        if ($formTemplate->event_id != $event->id) {
            return redirect()->back()
                ->with('error', 'Invalid form selected.')
                ->withInput();
        }

        // Create form response
        // Explicitly ensure that email is included in responseData if provided separately
        $responseData = $request->response_data;
        if ($request->has('email')) {
            $responseData['email'] = $request->input('email');
            \Illuminate\Support\Facades\Log::info('Email found in direct request input during form registration', [
                'email' => $request->input('email')
            ]);
        }

        $formResponse = new \App\Models\FormResponse();
        $formResponse->form_template_id = $formTemplate->id;
        $formResponse->event_id = $event->id;
        $formResponse->user_id = Auth::check() ? Auth::id() : null;
        $formResponse->registration_number = \App\Models\FormResponse::generateRegistrationNumber();
        $formResponse->response_data = $responseData;

        // Check if the form requires payment
        if ($formTemplate->is_paid && $formTemplate->payment_amount > 0) {
            $formResponse->amount_paid = $formTemplate->payment_amount;
            $formResponse->status = 'pending';
            $formResponse->payment_status = 'pending';
        } else {
            // Free forms are auto-confirmed
            $formResponse->status = 'confirmed';
            $formResponse->payment_status = 'free';
        }

        $formResponse->save();

        // Increment event participants count
        $event->increment('current_participants');

        // Create notification service for email sending
        $notificationService = new \App\Services\NotificationService();

        // Refresh form response to ensure we have the latest data
        $formResponse->refresh();

        // Get the participant's email
        $participantEmail = $formResponse->getParticipantEmail();

        // Log the email being used
        \Illuminate\Support\Facades\Log::info('Form registration email detection', [
            'form_response_id' => $formResponse->id,
            'registration_number' => $formResponse->registration_number,
            'detected_email' => $participantEmail,
            'is_valid_email' => filter_var($participantEmail, FILTER_VALIDATE_EMAIL) ? 'yes' : 'no',
            'response_data' => $formResponse->response_data
        ]);

        // Send appropriate email based on payment requirement
        if ($formTemplate->is_paid && $formTemplate->payment_amount > 0) {
            // For paid forms, send payment confirmation email
            try {
                if (filter_var($participantEmail, FILTER_VALIDATE_EMAIL)) {
                    // Send email notification
                    $notificationService->sendFormPaymentConfirmation($formResponse);

                    \Illuminate\Support\Facades\Log::info('Payment confirmation email sent during registration', [
                        'form_response_id' => $formResponse->id,
                        'email' => $participantEmail
                    ]);
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send payment confirmation during registration', [
                    'form_response_id' => $formResponse->id,
                    'error' => $e->getMessage()
                ]);
            }

            // Send WhatsApp notification for paid forms
            try {
                $whatsappResult = $notificationService->sendFormWhatsAppConfirmation($formResponse);
                \Illuminate\Support\Facades\Log::info('WhatsApp confirmation attempt for paid form', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'whatsapp_result' => $whatsappResult
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to send WhatsApp confirmation for paid form', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'error' => $e->getMessage()
                ]);
            }
            return redirect()->route('form.payment', $formResponse->registration_number)
                ->with('submission_success', true);
        } else {
            // For free forms, send success email
            try {
                if (filter_var($participantEmail, FILTER_VALIDATE_EMAIL)) {
                    // Send email notification
                    $notificationService->sendFormPaymentSuccess($formResponse);

                    \Illuminate\Support\Facades\Log::info('Free form success email sent during registration', [
                        'form_response_id' => $formResponse->id,
                        'email' => $participantEmail
                    ]);
                }
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Failed to send free form success email during registration', [
                    'form_response_id' => $formResponse->id,
                    'error' => $e->getMessage()
                ]);
            }

            // Send WhatsApp notification for free forms
            try {
                $whatsappResult = $notificationService->sendFormWhatsAppConfirmation($formResponse);
                \Illuminate\Support\Facades\Log::info('WhatsApp confirmation attempt for free form', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'whatsapp_result' => $whatsappResult
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to send WhatsApp confirmation for free form', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'error' => $e->getMessage()
                ]);
            }

            // Show confirmation directly for free forms with success parameter
            return view('pages.events.forms.form_confirmation', compact('formResponse', 'event', 'formTemplate'))
                ->with('submission_success', true);
        }
    }

    /**
     * Process registration based on direct ticket purchase
     */
    private function processTicketRegistration(Request $request, Event $event)
    {
        $validator = Validator::make($request->all(), [
            'ticket_id' => 'required|exists:tickets,id',
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|regex:/^([0-9\s\-\+\(\)]*)$/|min:10|max:20',
            'additional_info' => 'nullable|string|max:1000',
            'terms_agreement' => 'required|accepted',
        ], [
            'ticket_id.required' => 'Please select a ticket type.',
            'full_name.required' => 'Please enter your full name.',
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'phone.required' => 'Please enter your phone number.',
            'phone.regex' => 'Please enter a valid phone number.',
            'phone.min' => 'Phone number must be at least 10 digits.',
            'terms_agreement.required' => 'You must agree to the terms and conditions.',
            'terms_agreement.accepted' => 'You must agree to the terms and conditions.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $ticket = Ticket::findOrFail($request->ticket_id);

        // Verify the ticket belongs to the event
        if ($ticket->event_id != $event->id) {
            return redirect()->back()
                ->withErrors(['ticket_id' => 'Invalid ticket selected.'])
                ->withInput();
        }

        // Check if the ticket is still available
        if (!$ticket->isAvailable()) {
            return redirect()->back()
                ->withErrors(['ticket_id' => 'This ticket is no longer available.'])
                ->withInput();
        }

        // Check if adding this registration would exceed max_participants
        if ($event->max_participants > 0 && $event->current_participants >= $event->max_participants) {
            return redirect()->back()
                ->withErrors(['ticket_id' => 'Sorry, this event has reached its maximum number of participants.'])
                ->withInput();
        }

        // Create registration
        $registration = new Registration();
        $registration->event_id = $event->id;
        $registration->ticket_id = $ticket->id;
        $registration->user_id = Auth::check() ? Auth::id() : null;
        $registration->registration_number = Registration::generateRegistrationNumber();
        $registration->full_name = $request->full_name;
        $registration->email = $request->email;
        $registration->phone = $request->phone;
        $registration->amount_paid = $ticket->price;
        $registration->status = $ticket->price > 0 ? 'pending' : 'confirmed'; // Free tickets are auto-confirmed
        $registration->additional_info = $request->additional_info;
        $registration->save();

        // Update ticket sold count
        $ticket->increment('sold');

        // Update event current participants count
        $event->increment('current_participants');

        // Kirim email notifikasi
        $notificationService = new \App\Services\NotificationService();

        // Debug logging untuk memantau proses notifikasi
        Log::info('TICKET_REGISTRATION: Starting notification process', [
            'registration_number' => $registration->registration_number,
            'email' => $registration->email,
            'phone' => $registration->phone,
            'ticket_price' => $ticket->price
        ]);

        if ($ticket->price > 0) {
            // Debug log untuk tiket berbayar
            Log::info('TICKET_REGISTRATION: Processing paid ticket notifications', [
                'registration_number' => $registration->registration_number
            ]);

            // Kirim email konfirmasi pembayaran untuk tiket berbayar
            try {
                $notificationService->sendTicketPaymentConfirmation($registration);
                Log::info('TICKET_REGISTRATION: Email confirmation sent successfully', [
                    'registration_number' => $registration->registration_number
                ]);
            } catch (\Exception $e) {
                Log::error('TICKET_REGISTRATION: Email confirmation failed', [
                    'registration_number' => $registration->registration_number,
                    'error' => $e->getMessage()
                ]);
            }

            // Kirim WhatsApp konfirmasi pembayaran
            try {
                $whatsappResult = $notificationService->sendTicketWhatsAppConfirmation($registration);
                Log::info('TICKET_REGISTRATION: WhatsApp confirmation attempt', [
                    'registration_number' => $registration->registration_number,
                    'whatsapp_result' => $whatsappResult
                ]);
            } catch (\Exception $e) {
                Log::error('TICKET_REGISTRATION: WhatsApp confirmation failed', [
                    'registration_number' => $registration->registration_number,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            // Debug log untuk tiket gratis
            Log::info('TICKET_REGISTRATION: Processing free ticket notifications', [
                'registration_number' => $registration->registration_number
            ]);

            // Kirim email sukses untuk tiket gratis
            try {
                $notificationService->sendTicketPaymentSuccess($registration);
                Log::info('TICKET_REGISTRATION: Free ticket success email sent', [
                    'registration_number' => $registration->registration_number
                ]);
            } catch (\Exception $e) {
                Log::error('TICKET_REGISTRATION: Free ticket email failed', [
                    'registration_number' => $registration->registration_number,
                    'error' => $e->getMessage()
                ]);
            }

            // Kirim WhatsApp sukses untuk tiket gratis
            try {
                $whatsappResult = $notificationService->sendTicketWhatsAppPaymentSuccess($registration);
                Log::info('TICKET_REGISTRATION: Free ticket WhatsApp success sent', [
                    'registration_number' => $registration->registration_number,
                    'whatsapp_result' => $whatsappResult
                ]);
            } catch (\Exception $e) {
                Log::error('TICKET_REGISTRATION: Free ticket WhatsApp failed', [
                    'registration_number' => $registration->registration_number,
                    'error' => $e->getMessage()
                ]);
            }
        }

        if ($ticket->price > 0) {
            // If paid ticket, first show the purchase summary page
            return view('pages.events.tickets.registration_summary', [
                'registration' => $registration,
                'event' => $event,
                'ticket' => $ticket
            ]);
        } else {
            // If free ticket, show confirmation
            return view('pages.events.tickets.registration_confirmation', compact('registration', 'event', 'ticket'));
        }
    }

    /**
     * Process payment for a registration
     */
    public function processPayment(Request $request, $registrationNumber)
    {
        \Illuminate\Support\Facades\Log::info('Processing payment for registration', [
            'registration_number' => $registrationNumber,
            'method' => $request->method(),
            'has_token' => $request->hasHeader('X-CSRF-TOKEN'),
            'user_agent' => $request->userAgent(),
            'redirect_to_payment' => $request->has('redirect_to_payment')
        ]);

        try {
            $registration = Registration::where('registration_number', $registrationNumber)
                ->firstOrFail();

            $event = Event::findOrFail($registration->event_id);
            $ticket = Ticket::findOrFail($registration->ticket_id);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error loading registration data', [
                'registration_number' => $registrationNumber,
                'error' => $e->getMessage()
            ]);

            return redirect()->back()->with('error', 'Error loading registration data: ' . $e->getMessage());
        }

        // Double check if max participants is not exceeded (in case other people registered while this person was on the payment page)
        if ($event->max_participants > 0) {
            $currentCount = Registration::where('event_id', $event->id)
                ->where('status', 'confirmed')
                ->count();

            if ($currentCount >= $event->max_participants) {
                return redirect()->route('events.show', $event->slug)
                    ->with('error', 'Sorry, this event has reached its maximum number of participants while you were processing payment.');
            }
        }

        // If ticket is free, no need to process payment
        if ($ticket->price <= 0) {
            // Mark registration as confirmed for free tickets
            $registration->status = 'confirmed';
            $registration->save();

            return view('pages.events.tickets.registration_confirmation', compact('registration', 'event', 'ticket'));
        }

        // For paid tickets, use Midtrans
        try {
            // Set the amount to be paid
            $registration->amount_paid = $ticket->price;
            $registration->status = 'pending';
            $registration->save();

            \Illuminate\Support\Facades\Log::info('Creating Midtrans payment for registration', [
                'registration_number' => $registrationNumber,
                'amount' => $registration->amount_paid,
                'ticket_name' => $ticket->name
            ]);

            $midtransService = new MidtransService();
            $paymentInfo = $midtransService->createTicketPayment($registration);

            \Illuminate\Support\Facades\Log::info('Midtrans payment token generated', [
                'registration_number' => $registrationNumber,
                'token_exists' => !empty($paymentInfo['token']),
                'token_length' => strlen($paymentInfo['token'] ?? ''),
                'client_key_exists' => !empty($paymentInfo['client_key'])
            ]);

            // Pass snap token to payment view
            return view('pages.events.tickets.payment', [
                'registration' => $registration,
                'event' => $event,
                'ticket' => $ticket,
                'snapToken' => $paymentInfo['token'],
                'clientKey' => $paymentInfo['client_key']
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Payment gateway error', [
                'registration_number' => $registrationNumber,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Check if the request is from AJAX
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['error' => 'Payment gateway error: ' . $e->getMessage()]);
            }

            if ($request->hasHeader('X-CSRF-TOKEN')) {
                // Try to redirect back with error message
                return redirect()->back()->with('error', 'Payment gateway error: ' . $e->getMessage());
            }

            // Default redirect
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Payment gateway error: ' . $e->getMessage());
        }
    }

    /**
     * Process payment for a form submission
     */
    public function formPayment($registrationNumber)
    {
        $formResponse = \App\Models\FormResponse::where('registration_number', $registrationNumber)
            ->firstOrFail();

        $event = Event::findOrFail($formResponse->event_id);
        $formTemplate = \App\Models\FormTemplate::findOrFail($formResponse->form_template_id);

        // If form is free, no need to process payment
        if (!$formTemplate->is_paid || $formTemplate->payment_amount <= 0) {
            // Mark form response as confirmed for free forms
            $formResponse->status = 'confirmed';
            $formResponse->payment_status = 'free';
            $formResponse->save();

            return view('pages.events.forms.form_confirmation', compact('formResponse', 'event', 'formTemplate'));
        }

        // For paid forms, use Midtrans
        try {
            // Set the amount to be paid
            $formResponse->amount_paid = $formTemplate->payment_amount;
            $formResponse->status = 'pending';
            $formResponse->payment_status = 'pending';
            $formResponse->save();

            $midtransService = new MidtransService();
            $paymentInfo = $midtransService->createFormPayment($formResponse);

            // Pass snap token to payment view
            return view('pages.events.forms.form_payment', [
                'formResponse' => $formResponse,
                'event' => $event,
                'formTemplate' => $formTemplate,
                'snapToken' => $paymentInfo['token'],
                'clientKey' => $paymentInfo['client_key']
            ]);
        } catch (\Exception $e) {
            // Log the error
            \Illuminate\Support\Facades\Log::error('Payment processing error: ' . $e->getMessage());

            // Redirect back with error
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Payment processing error: ' . $e->getMessage());
        }
    }

    /**
     * Show registration details
     */
    public function showRegistration(Request $request, $registrationNumber)
    {
        $registration = Registration::where('registration_number', $registrationNumber)
            ->firstOrFail();

        $event = Event::findOrFail($registration->event_id);
        $ticket = Ticket::findOrFail($registration->ticket_id);

        // Check for manual update request parameter (backup method if AJAX fails)
        if ($request->query('payment') === 'success' && $request->query('manual_update') === 'needed') {
            // Update status if it's not already successful
            if (!$registration->isPaymentConfirmed()) {
                $registration->status = 'confirmed';
                $registration->payment_status = 'paid';
                $registration->save();

                \Illuminate\Support\Facades\Log::info('Manual registration update via URL param', [
                    'registration_id' => $registration->id,
                    'registration_number' => $registration->registration_number
                ]);

                // Send payment success email with invoice
                try {
                    $notificationService = new \App\Services\NotificationService();
                    $notificationService->sendTicketPaymentSuccess($registration);
                    \Illuminate\Support\Facades\Log::info('Sending ticket payment success email from manual update', [
                        'registration_id' => $registration->id,
                        'registration_number' => $registration->registration_number
                    ]);
                } catch (\Exception $emailEx) {
                    \Illuminate\Support\Facades\Log::error('Failed to send ticket payment success email from manual update', [
                        'error' => $emailEx->getMessage(),
                        'trace' => $emailEx->getTraceAsString()
                    ]);
                }

                // Refresh the model to get updated data
                $registration = Registration::find($registration->id);
            }
        }

        // Check for update=success parameter from JavaScript redirect
        if ($request->query('update') === 'success') {
            // Kirim email invoice jika pembayaran telah dikonfirmasi
            if ($registration->isPaymentConfirmed()) {
                $notificationService = new \App\Services\NotificationService();
                $notificationService->sendTicketPaymentSuccess($registration);

                \Illuminate\Support\Facades\Log::info('Sending invoice email for confirmed registration', [
                    'registration_id' => $registration->id,
                    'registration_number' => $registration->registration_number,
                    'email' => $registration->email
                ]);

                // Tambahkan flash message untuk memberi tahu user
                session()->flash('message', 'Invoice telah dikirim ke email Anda: ' . $registration->email);
            }
        }

        return view('pages.events.tickets.registration_details', compact('registration', 'event', 'ticket'));
    }
}
