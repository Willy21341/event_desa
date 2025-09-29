<?php

namespace App\Http\Controllers;

use App\Models\FormResponse;
use App\Models\FormTemplate;
use App\Models\Event;
use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Exception;
use Illuminate\Support\Facades\DB;

class FormController extends Controller
{
    /**
     * Show the form for an event
     */
    public function showForm(string $slug, string $formTemplateId)
    {
        $event = Event::where('slug', $slug)
            ->where('is_active', true)
            ->firstOrFail();

        $formTemplate = FormTemplate::with('fields')
            ->where('id', $formTemplateId)
            ->where('event_id', $event->getKey())
            ->where('is_active', true)
            ->firstOrFail();

        return view('pages.events.forms.form', compact('event', 'formTemplate'));
    }

    /**
     * Submit a form response
     */
    public function submitForm(Request $request, string $slug, string $formTemplateId)
    {
        try {
            Log::info('Form submission initiated', [
                'slug' => $slug,
                'formTemplateId' => $formTemplateId,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent()
            ]);

            // Wrap database operations in a transaction for safety
            DB::beginTransaction();

            $event = Event::where('slug', $slug)
                ->where('is_active', true)
                ->firstOrFail();

            $formTemplate = FormTemplate::with('fields')
                ->where('id', $formTemplateId)
                ->where('event_id', $event->getKey())
                ->where('is_active', true)
                ->firstOrFail();

            // Validate fields
            $rules = [];
            $customMessages = [];

            foreach ($formTemplate->fields as $field) {
                // Start with base validation
                $fieldRules = '';

                // Add required validation for required fields
                if ($field->is_required) {
                    $fieldRules .= 'required';
                    $customMessages["response_data.{$field->name}.required"] = "The {$field->label} field is required.";
                } else {
                    $fieldRules .= 'nullable';
                }

                // Add specific validation rules based on field type
                if ($field->type === 'email') {
                    $fieldRules .= '|email';
                    $customMessages["response_data.{$field->name}.email"] = "The {$field->label} must be a valid email address.";
                } elseif ($field->type === 'number') {
                    $fieldRules .= '|numeric';
                    $customMessages["response_data.{$field->name}.numeric"] = "The {$field->label} must be a number.";
                } elseif ($field->type === 'tel') {
                    $fieldRules .= '|regex:/^[0-9+\-\s()]*$/';
                    $customMessages["response_data.{$field->name}.regex"] = "The {$field->label} must be a valid phone number.";
                } elseif ($field->type === 'file') {
                    $fieldRules .= '|file|max:5120'; // Maximum 5MB
                    $customMessages["response_data.{$field->name}.file"] = "The {$field->label} must be a valid file.";
                    $customMessages["response_data.{$field->name}.max"] = "The {$field->label} must not be larger than 5MB.";
                } elseif ($field->type === 'date') {
                    $fieldRules .= '|date';
                    $customMessages["response_data.{$field->name}.date"] = "The {$field->label} must be a valid date.";
                }

                $rules["response_data.{$field->name}"] = $fieldRules;
            }

            // Validate the request
            $validatedData = $request->validate($rules, $customMessages);

            // Process file uploads
            $responseData = $request->response_data;
            foreach ($formTemplate->fields as $field) {
                if ($field->type === 'file' && isset($request->file('response_data')[$field->name])) {
                    $uploadedFile = $request->file('response_data')[$field->name];
                    $path = $uploadedFile->store('form-uploads', 'public');
                    $responseData[$field->name] = $path;
                }
            }

            // Check if the form response requires payment
            // Memastikan nilai boolean dievaluasi dengan benar
            $isPaid = filter_var($formTemplate->is_paid, FILTER_VALIDATE_BOOLEAN);
            $price = $isPaid ? (float)($formTemplate->payment_amount ?? 0) : 0;

            // Explicitly ensure that email is included in responseData if provided separately
            if ($request->has('email')) {
                $responseData['email'] = $request->input('email');
                \Illuminate\Support\Facades\Log::info('Email found in direct request input', [
                    'email' => $request->input('email')
                ]);
            }

            // Create form response
            $formResponse = FormResponse::create([
                'form_template_id' => $formTemplate->id,
                'event_id' => $event->id,
                'user_id' => Auth::id(),
                'registration_number' => FormResponse::generateRegistrationNumber(),
                'response_data' => $responseData,
                'amount_paid' => $price,
                'status' => 'pending',
                'payment_status' => $isPaid ? 'pending' : 'none'
            ]);

            // The dynamic table is automatically handled through the FormResponse model events

            // Buat instance notification service
            $notificationService = new \App\Services\NotificationService();

            // PERUBAHAN: Cek persyaratan pembayaran dengan lebih jelas dan konsisten
            // Serta pastikan refersh data terbaru setelah simpan
            $formResponse->refresh();
            $isPaid = (bool)$formTemplate->is_paid;
            $price = (float)$formResponse->amount_paid;

            \Illuminate\Support\Facades\Log::warning('VALIDASI KONDISI PEMBAYARAN', [
                'isPaid' => $isPaid,
                'price' => $price,
                'form_response_id' => $formResponse->id,
                'registration_number' => $formResponse->registration_number,
                'condition_result' => ($isPaid && $price > 0) ? 'PERLU PEMBAYARAN' : 'GRATIS',
                'template_is_paid' => $formTemplate->is_paid,
                'template_payment_amount' => $formTemplate->payment_amount,
                'response_amount_paid' => $formResponse->amount_paid
            ]);

            if ($isPaid && $price > 0) {
                try {
                    // Cek email valid
                    $participantEmail = $formResponse->getParticipantEmail();
                    \Illuminate\Support\Facades\Log::info('Form response participant email', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $formResponse->registration_number,
                        'email' => $participantEmail,
                        'is_valid_email' => filter_var($participantEmail, FILTER_VALIDATE_EMAIL) ? 'yes' : 'no',
                        'original_response_data' => $responseData
                    ]);

                    if (filter_var($participantEmail, FILTER_VALIDATE_EMAIL)) {
                        // Gunakan config mailer secara eksplisit untuk log
                        $config = [
                            'driver' => config('mail.default'),
                            'host' => config('mail.mailers.smtp.host'),
                            'port' => config('mail.mailers.smtp.port'),
                            'encryption' => config('mail.mailers.smtp.encryption'),
                            'username' => config('mail.mailers.smtp.username'),
                            'from' => [
                                'address' => config('mail.from.address'),
                                'name' => config('mail.from.name'),
                            ]
                        ];

                        // Hanya menggunakan notification service untuk mengirim email
                        $notificationService->sendFormPaymentConfirmation($formResponse);

                        // Kirim WhatsApp konfirmasi pembayaran
                        try {
                            \Illuminate\Support\Facades\Log::info('PAID FORM: Attempting to send WhatsApp confirmation', [
                                'form_response_id' => $formResponse->id,
                                'registration_number' => $formResponse->registration_number,
                                'participant_phone' => $formResponse->getParticipantPhone(),
                                'participant_name' => $formResponse->getParticipantName(),
                                'is_paid' => true,
                                'amount' => $formResponse->amount_paid
                            ]);

                            $whatsappResult = $notificationService->sendFormWhatsAppConfirmation($formResponse);

                            \Illuminate\Support\Facades\Log::info('PAID FORM: WhatsApp confirmation result', [
                                'form_response_id' => $formResponse->id,
                                'registration_number' => $formResponse->registration_number,
                                'whatsapp_result' => $whatsappResult,
                                'success' => $whatsappResult['success'] ?? false,
                                'error' => $whatsappResult['error'] ?? null
                            ]);

                            if (!($whatsappResult['success'] ?? false)) {
                                \Illuminate\Support\Facades\Log::warning('PAID FORM: WhatsApp confirmation failed', [
                                    'form_response_id' => $formResponse->id,
                                    'registration_number' => $formResponse->registration_number,
                                    'error' => $whatsappResult['error'] ?? 'Unknown error',
                                    'full_result' => $whatsappResult
                                ]);
                            }
                        } catch (\Exception $e) {
                            \Illuminate\Support\Facades\Log::error('PAID FORM: Failed to send WhatsApp form confirmation', [
                                'registration_number' => $formResponse->registration_number,
                                'error' => $e->getMessage(),
                                'trace' => $e->getTraceAsString()
                            ]);
                        }

                        // Catat keberhasilan
                        \Illuminate\Support\Facades\Log::info('Form payment confirmation email sent through notification service', [
                            'form_response_id' => $formResponse->id,
                            'registration_number' => $formResponse->registration_number,
                            'email' => $participantEmail
                        ]);
                    } else {
                        \Illuminate\Support\Facades\Log::warning('Cannot send paid form confirmation email - invalid email', [
                            'form_response_id' => $formResponse->id,
                            'registration_number' => $formResponse->registration_number,
                            'email' => $participantEmail
                        ]);
                    }
                } catch (\Exception $e) {
                    // Catat error
                    \Illuminate\Support\Facades\Log::error('Failed to send form payment confirmation email from controller', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $formResponse->registration_number,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                }

                // PERUBAHAN: Mendorong perilaku redirect yang lebih konsisten dengan header dan session
                try {
                    // Commit transaksi DB jika berhasil
                    DB::commit();

                    // Hapus semua input dari session kecuali flash message
                    $request->session()->forget('_old_input');
                    $request->session()->flush();
                    $request->session()->regenerate();

                    // Pastikan kita menggunakan absolute URL untuk redirect
                    $absoluteUrl = url("/form-responses/{$formResponse->registration_number}/payment");

                    \Illuminate\Support\Facades\Log::warning('REDIRECT KE PAYMENT PAGE', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $formResponse->registration_number,
                        'absolute_url' => $absoluteUrl
                    ]);

                    // Force menggunakan HEADER LOCATION untuk redirect agar tidak terganggu oleh caching
                    return response('Redirecting to payment page...', 302)
                        ->header('Location', $absoluteUrl)
                        ->header('Cache-Control', 'no-cache, no-store, must-revalidate')
                        ->header('Pragma', 'no-cache')
                        ->header('Expires', '0');
                } catch (\Exception $redirectEx) {
                    \Illuminate\Support\Facades\Log::error('GAGAL REDIRECT KE PAYMENT PAGE', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $formResponse->registration_number,
                        'error' => $redirectEx->getMessage(),
                        'trace' => $redirectEx->getTraceAsString()
                    ]);

                    // Fallback langsung ke URL
                    $paymentUrl = url("/form-responses/{$formResponse->registration_number}/payment");
                    return redirect()->away($paymentUrl)
                        ->with('info', 'Please complete your payment to confirm your registration.');
                }
            }

            // For free forms, mark as confirmed and show success
            $formResponse->update([
                'status' => 'confirmed',
                'payment_status' => 'none'
            ]);

            try {
                // Cek email valid dan pastikan refresh data terbaru setelah update
                $formResponse->refresh();
                $participantEmail = $formResponse->getParticipantEmail();

                \Illuminate\Support\Facades\Log::info('Free form response participant email', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'email' => $participantEmail,
                    'is_valid_email' => filter_var($participantEmail, FILTER_VALIDATE_EMAIL) ? 'yes' : 'no',
                    'original_response_data' => $responseData
                ]);

                // Kirim email sukses untuk form gratis
                if (filter_var($participantEmail, FILTER_VALIDATE_EMAIL)) {
                    // Gunakan config mailer secara eksplisit
                    $config = [
                        'driver' => config('mail.default'),
                        'host' => config('mail.mailers.smtp.host'),
                        'port' => config('mail.mailers.smtp.port'),
                        'encryption' => config('mail.mailers.smtp.encryption'),
                        'username' => config('mail.mailers.smtp.username'),
                        'password' => config('mail.mailers.smtp.password'),
                        'from' => [
                            'address' => config('mail.from.address'),
                            'name' => config('mail.from.name'),
                        ]
                    ];

                    // Hanya menggunakan notification service untuk mengirim email
                    $notificationService->sendFormPaymentSuccess($formResponse);                        // Kirim WhatsApp konfirmasi untuk form gratis
                    try {
                        \Illuminate\Support\Facades\Log::info('FREE FORM: Attempting to send WhatsApp confirmation', [
                            'form_response_id' => $formResponse->id,
                            'registration_number' => $formResponse->registration_number,
                            'participant_phone' => $formResponse->getParticipantPhone(),
                            'participant_name' => $formResponse->getParticipantName(),
                            'response_data_keys' => array_keys($formResponse->response_data ?? []),
                            'fonnte_token_exists' => !empty(config('services.fonnte.token')),
                            'fonnte_base_url' => config('services.fonnte.base_url')
                        ]);

                        $whatsappResult = $notificationService->sendFormWhatsAppConfirmation($formResponse);

                        \Illuminate\Support\Facades\Log::info('FREE FORM: WhatsApp confirmation result', [
                            'form_response_id' => $formResponse->id,
                            'registration_number' => $formResponse->registration_number,
                            'whatsapp_result' => $whatsappResult,
                            'success' => $whatsappResult['success'] ?? false,
                            'error' => $whatsappResult['error'] ?? null
                        ]);

                        if (!($whatsappResult['success'] ?? false)) {
                            \Illuminate\Support\Facades\Log::warning('FREE FORM: WhatsApp confirmation failed', [
                                'form_response_id' => $formResponse->id,
                                'registration_number' => $formResponse->registration_number,
                                'error' => $whatsappResult['error'] ?? 'Unknown error',
                                'full_result' => $whatsappResult
                            ]);
                        }
                    } catch (\Exception $e) {
                        \Illuminate\Support\Facades\Log::error('FREE FORM: Failed to send WhatsApp form confirmation', [
                            'registration_number' => $formResponse->registration_number,
                            'error' => $e->getMessage(),
                            'trace' => $e->getTraceAsString()
                        ]);
                    }

                    // Catat keberhasilan
                    \Illuminate\Support\Facades\Log::info('Free form success email sent through notification service', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $formResponse->registration_number,
                        'email' => $participantEmail
                    ]);
                } else {
                    // Catat email tidak valid
                    \Illuminate\Support\Facades\Log::warning('Cannot send free form success email - invalid email', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $formResponse->registration_number,
                        'email' => $participantEmail
                    ]);
                }
            } catch (\Exception $e) {
                // Catat error
                \Illuminate\Support\Facades\Log::error('Failed to send free form success email from controller', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
            }

            // Commit transaction jika sampai ke titik ini
            DB::commit();

            Log::info('Form submission completed successfully', [
                'form_response_id' => $formResponse->id,
                'registration_number' => $formResponse->registration_number,
                'amount_paid' => $formResponse->amount_paid
            ]);

            return redirect()->route('form-response.show', $formResponse->registration_number)
                ->with('success', 'Your form has been submitted successfully.');
        } catch (Exception $e) {
            // Rollback transaction jika terjadi error
            DB::rollBack();

            Log::error('Error during form submission', [
                'slug' => $slug,
                'formTemplateId' => $formTemplateId,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            // Redirect dengan pesan error
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memproses pendaftaran. Silakan coba lagi atau hubungi administrator.');
        }
    }

    /**
     * Show form response details
     */
    public function showResponse(string $registrationNumber)
    {
        $formResponse = FormResponse::with(['formTemplate', 'formTemplate.fields', 'event'])
            ->where('registration_number', $registrationNumber)
            ->firstOrFail();

        $event = $formResponse->event;
        $formTemplate = $formResponse->formTemplate;

        // Get merged data from both response_data and dynamic table
        $responseData = $formResponse->mergedData;

        return view('pages.events.forms.form_confirmation', compact('formResponse', 'event', 'formTemplate', 'responseData'));
    }

    /**
     * Process payment for form response
     */
    public function processPayment(Request $request, string $registrationNumber)
    {
        Log::info('Form payment process started', [
            'registration_number' => $registrationNumber,
            'method' => $request->method(),
            'has_token' => $request->hasHeader('X-CSRF-TOKEN')
        ]);

        try {
            $formResponse = FormResponse::with(['formTemplate', 'event'])
                ->where('registration_number', $registrationNumber)
                ->firstOrFail();

            $event = $formResponse->event;
            $formTemplate = $formResponse->formTemplate;
            $responseData = $formResponse->response_data;

            // Check if the form response requires payment
            $amount = $formResponse->amount_paid ?? 0;

            // If already paid, just show the confirmation (success page)
            if ($formResponse->isPaymentConfirmed()) {
                return redirect()->route('form-response.show', $formResponse->registration_number)
                    ->with('success', 'Your payment has been confirmed. Registration completed successfully.');
            }

            // If free form (amount = 0), mark as confirmed and show success
            if ($amount <= 0) {
                $formResponse->update([
                    'status' => 'confirmed',
                    'payment_status' => 'none'
                ]);

                return redirect()->route('form-response.show', $formResponse->registration_number)
                    ->with('success', 'Your registration has been confirmed.');
            }

            // Jika ini adalah request GET, kita selalu tampilkan halaman pembayaran
            // untuk form berbayar, tidak peduli status pembayaran
            if ($request->isMethod('get')) {
                try {
                    \Illuminate\Support\Facades\Log::info('Processing GET payment request', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $registrationNumber
                    ]);

                    $midtransService = new MidtransService();
                    $paymentInfo = $midtransService->createFormPayment($formResponse);

                    \Illuminate\Support\Facades\Log::info('Successfully generated payment token', [
                        'form_response_id' => $formResponse->id,
                        'registration_number' => $registrationNumber,
                        'token_exists' => !empty($paymentInfo['token']),
                        'client_key_exists' => !empty($paymentInfo['client_key'])
                    ]);

                    return view('pages.events.forms.form_payment', [
                        'formResponse' => $formResponse,
                        'event' => $event,
                        'formTemplate' => $formTemplate,
                        'responseData' => $responseData,
                        'snapToken' => $paymentInfo['token'],
                        'clientKey' => $paymentInfo['client_key']
                    ]);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Payment gateway error on GET request', [
                        'registration_number' => $registrationNumber,
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);

                    // Try to get more info about the midtrans configuration
                    $midtransConfig = [
                        'server_key_exists' => !empty(config('services.midtrans.server_key')),
                        'client_key_exists' => !empty(config('services.midtrans.client_key')),
                        'is_production' => config('services.midtrans.is_production', false),
                        'merchant_id_exists' => !empty(config('services.midtrans.merchant_id'))
                    ];

                    \Illuminate\Support\Facades\Log::info('Midtrans configuration check', $midtransConfig);

                    return redirect()->route('form-response.show', $formResponse->registration_number)
                        ->with('error', 'Payment gateway error: ' . $e->getMessage());
                }
            }

            // For paid forms, use Midtrans
            try {
                // Double check if the form template is actually marked as paid
                if (!$formTemplate->is_paid) {
                    // Log this discrepancy
                    \Illuminate\Support\Facades\Log::warning('FormResponse marked as paid but template is not', [
                        'form_response_id' => $formResponse->id,
                        'form_template_id' => $formTemplate->id
                    ]);

                    // Update response to be free and confirmed
                    $formResponse->update([
                        'status' => 'confirmed',
                        'amount_paid' => 0,
                        'payment_status' => 'none'
                    ]);

                    return redirect()->route('form-response.show', $formResponse->registration_number)
                        ->with('success', 'Your registration has been confirmed.');
                }

                $midtransService = new MidtransService();
                $paymentInfo = $midtransService->createFormPayment($formResponse);

                // Ensure form response status is pending until payment is confirmed
                $formResponse->update([
                    'status' => 'pending',
                    'payment_status' => 'pending'
                ]);

                // Pass snap token to payment view
                return view('pages.events.forms.form_payment', [
                    'formResponse' => $formResponse,
                    'event' => $event,
                    'formTemplate' => $formTemplate,
                    'responseData' => $responseData,
                    'snapToken' => $paymentInfo['token'],
                    'clientKey' => $paymentInfo['client_key']
                ]);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Payment gateway error', [
                    'registration_number' => $registrationNumber,
                    'error' => $e->getMessage()
                ]);

                return redirect()->route('form-response.show', $formResponse->registration_number)
                    ->with('error', 'Payment gateway error: ' . $e->getMessage());
            }
        } catch (Exception $ex) {
            Log::error('Unexpected error in processPayment', [
                'registration_number' => $registrationNumber,
                'error' => $ex->getMessage(),
                'trace' => $ex->getTraceAsString()
            ]);

            return redirect()->route('events.index')
                ->with('error', 'Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi atau hubungi administrator.');
        }
    }

    /**
     * Display a form that redirects to payment (for handling GET requests from email links)
     */
    public function paymentForm($registrationNumber)
    {
        $formResponse = FormResponse::with(['formTemplate', 'event'])
            ->where('registration_number', $registrationNumber)
            ->firstOrFail();

        $event = $formResponse->event;
        $formTemplate = $formResponse->formTemplate;

        // If the payment is already confirmed, just show the registration
        if ($formResponse->isPaymentConfirmed()) {
            return redirect()->route('form-response.show', $formResponse->registration_number)
                ->with('success', 'Pembayaran Anda telah berhasil dikonfirmasi.');
        }

        return view('pages.events.forms.payment_redirect', [
            'formResponse' => $formResponse,
            'event' => $event,
            'formTemplate' => $formTemplate
        ]);
    }

    /**
     * Show the form
     */
    public function show($id)
    {
        $form = FormTemplate::with('fields')->findOrFail($id);
        return view('forms.show', compact('form'));
    }

    /**
     * Store a new form response
     */
    public function store(Request $request, $id)
    {
        $form = FormTemplate::with('fields')->findOrFail($id);

        // Validate and process the request...
    }
}
