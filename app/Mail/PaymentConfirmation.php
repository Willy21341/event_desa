<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Barryvdh\DomPDF\Facade\Pdf;

// Temporarily removed ShouldQueue for direct delivery
class PaymentConfirmation extends Mailable /*implements ShouldQueue*/
{
    use Queueable, SerializesModels;

    /**
     * @var string
     */
    public $type;

    /**
     * @var mixed
     */
    public $transaction;

    /**
     * @var string
     */
    public $paymentUrl;

    /**
     * @var bool
     */
    protected $includeInvoice;
    /**
     * Create a new message instance.
     * 
     * @param string $type
     * @param mixed $transaction
     * @param string $paymentUrl
     * @param bool $includeInvoice
     */
    public function __construct($type, $transaction, $paymentUrl, $includeInvoice = false)
    {
        $this->type = $type;
        $this->transaction = $transaction;
        $this->paymentUrl = $paymentUrl;
        $this->includeInvoice = $includeInvoice;

        Log::info('Creating payment confirmation email', [
            'type' => $type,
            'transaction_id' => $transaction->id ?? 'unknown',
            'paymentUrl' => $paymentUrl,
            'includeInvoice' => $includeInvoice
        ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        try {
            $eventName = $this->transaction->event->title ?? 'Event';
            $subject = '';

            switch ($this->type) {
                case 'ticket':
                    $subject = "Konfirmasi Pendaftaran Tiket - {$eventName}";
                    break;
                case 'form':
                    $subject = "Konfirmasi Pendaftaran Form - {$eventName}";
                    break;
                case 'stand':
                    $subject = "Konfirmasi Pemesanan Stand - {$eventName}";
                    break;
            }

            Log::debug('Email envelope created', [
                'subject' => $subject,
                'event' => $eventName
            ]);
        } catch (\Exception $e) {
            Log::error('Error creating email envelope', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $subject = "Konfirmasi Pendaftaran";
        }

        return new Envelope(
            subject: $subject,
        );
    }
    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        try {
            // Ensure we've built the data for the email
            $this->build();

            return new Content(
                view: 'emails.payment_confirmation',
            );
        } catch (\Exception $e) {
            Log::error('Error creating email content', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return new Content(
                view: 'emails.simple_message',
                with: [
                    'message' => 'Terima kasih atas pendaftaran Anda. Silakan kunjungi tautan berikut untuk menyelesaikan pembayaran: ' . $this->paymentUrl,
                    'buttonText' => 'Bayar Sekarang',
                    'buttonUrl' => $this->paymentUrl
                ]
            );
        }
    }
    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        if (!$this->includeInvoice) {
            Log::info('Skipping invoice attachment as includeInvoice is set to false', [
                'type' => $this->type,
                'transaction_id' => $this->transaction->id ?? 'unknown'
            ]);
            return [];
        }

        try {
            // Get reference number for file name
            $refNumber = $this->type == 'stand' ? $this->transaction->booking_number : $this->transaction->registration_number;

            Log::info('Generating invoice attachment for payment confirmation email', [
                'type' => $this->type,
                'ref_number' => $refNumber,
                'includeInvoice' => $this->includeInvoice
            ]);

            // Use a direct path in storage/app/public which should be writable
            $directoryPath = storage_path('app/public/invoices');
            $tempFileName = 'invoice-' . $refNumber . '-' . time() . '.pdf';
            $tempFilePath = $directoryPath . '/' . $tempFileName;

            // Make sure the directory exists with proper permissions
            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0777, true);
                chmod($directoryPath, 0777); // Set full permissions to ensure writability
            }

            // Generate the PDF
            $invoice = $this->generateInvoice();
            if (!$invoice) {
                Log::warning('Failed to generate invoice, continuing email without attachment');
                return [];
            }

            // Save the PDF to disk
            file_put_contents($tempFilePath, $invoice);

            // Verify the file was created
            if (!file_exists($tempFilePath)) {
                throw new \Exception("PDF file was not created at: " . $tempFilePath);
            }

            // Log success with file size info
            Log::info('Invoice PDF created successfully', [
                'type' => $this->type,
                'id' => $refNumber,
                'path' => $tempFilePath,
                'size' => filesize($tempFilePath),
                'exists' => file_exists($tempFilePath)
            ]);

            // Return attachment using the disk path
            return [
                Attachment::fromPath($tempFilePath)
                    ->as('invoice-' . $refNumber . '.pdf')
                    ->withMime('application/pdf'),
            ];
        } catch (\Exception $e) {
            Log::error('Error attaching invoice to email', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return [];
        }
    }
    /**
     * Generate invoice PDF
     */
    protected function generateInvoice()
    {
        try {
            // Generate QR Code for PDF
            $this->generateQrCode();

            $invoiceData = [
                'transaction' => $this->transaction,
                'type' => $this->type
            ];

            // Configure PDF with options for better compatibility
            $options = [
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'dpi' => 120,
                'defaultFont' => 'sans-serif',
                'pdf_backend' => 'CPDF',      // Force CPDF backend, no ImageMagick needed
                'enable_remote' => true,
                'font_cache' => storage_path('fonts/'),
                'font_dir' => storage_path('fonts/'),
                'defaultPaperSize' => 'a4',
                'defaultMediaType' => 'screen',
                'defaultPaperOrientation' => 'portrait'
            ];

            try {
                // Try using direct Dompdf for more control
                $dompdf = new \Dompdf\Dompdf([
                    'logOutputFile' => storage_path('logs/dompdf.log'),
                    'isPhpEnabled' => false,
                    'isRemoteEnabled' => true,
                    'defaultMediaType' => 'screen',
                    'defaultPaperSize' => 'a4',
                    'defaultFont' => 'sans-serif',
                    'pdfBackend' => 'CPDF',
                    'fontCache' => storage_path('fonts/'),
                    'fontDir' => storage_path('fonts/'),
                    'dpi' => 120,
                    'defaultPaperOrientation' => 'portrait',
                    'fontHeightRatio' => 0.9,
                ]);

                // Render view and load HTML
                $html = view('pdf.invoice', $invoiceData)->render();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('a4', 'portrait');
                $dompdf->render();

                // Get PDF output
                $pdfOutput = $dompdf->output();
                Log::info('Successfully generated invoice PDF with direct Dompdf');
            } catch (\Exception $innerEx) {
                // Fallback to Laravel's PDF facade
                Log::warning('Direct Dompdf failed, falling back to facade: ' . $innerEx->getMessage());
                $pdf = PDF::loadView('pdf.invoice', $invoiceData)->setOptions($options);
                $pdfOutput = $pdf->output();
            }

            return $pdfOutput;
        } catch (\Exception $e) {
            Log::error('Error generating invoice PDF', [
                'type' => $this->type,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Get invoice filename
     */
    protected function getInvoiceFilename(): string
    {
        $timestamp = date('YmdHis');

        switch ($this->type) {
            case 'ticket':
                return 'Invoice-Tiket-' . $this->transaction->registration_number . '-' . $timestamp . '.pdf';
            case 'form':
                return 'Invoice-Form-' . $this->transaction->registration_number . '-' . $timestamp . '.pdf';
            case 'stand':
                return 'Invoice-Stand-' . $this->transaction->booking_number . '-' . $timestamp . '.pdf';
            default:
                return 'Invoice-' . $timestamp . '.pdf';
        }
    }

    /**
     * Generate QR code and save it to storage
     * 
     * @return void
     */
    protected function generateQrCode(): void
    {
        try {
            $code = '';

            switch ($this->type) {
                case 'ticket':
                    $code = $this->transaction->registration_number;
                    \App\Helpers\QrCodeHelper::generateRegistrationQr($code);
                    break;
                case 'form':
                    $code = $this->transaction->registration_number;
                    \App\Helpers\QrCodeHelper::generateFormResponseQr($code);
                    break;
                case 'stand':
                    $code = $this->transaction->booking_number;
                    \App\Helpers\QrCodeHelper::generateStandBookingQr($code);
                    break;
            }

            // Generate base64 PNG QR code for PDF compatibility
            $this->transaction->base64_qr_code = \App\Helpers\QrCodeHelper::generateBase64PngQr($code);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to generate QR code: ' . $e->getMessage());
        }
    }

    /**
     * Prepare the email data before composing
     * 
     * @return void
     */
    public function build()
    {
        try {
            // Generate QR Code for PDF only
            $this->generateQrCode();
        } catch (\Exception $e) {
            Log::error('Failed to build email data: ' . $e->getMessage());
        }

        return $this;
    }
}
