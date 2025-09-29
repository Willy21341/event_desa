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
class PaymentSuccess extends Mailable /*implements ShouldQueue*/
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
    public $detailUrl;

    /**
     * Create a new message instance.
     * 
     * @param string $type
     * @param mixed $transaction
     * @param string $detailUrl
     */
    public function __construct($type, $transaction, $detailUrl)
    {
        $this->type = $type;
        $this->transaction = $transaction;
        $this->detailUrl = $detailUrl;

        Log::info('Creating payment success email', [
            'type' => $type,
            'transaction_id' => $transaction->id ?? 'unknown',
            'detailUrl' => $detailUrl
        ]);
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $eventName = $this->transaction->event->title ?? 'Event';
        $subject = '';

        switch ($this->type) {
            case 'ticket':
                $subject = "Pembayaran Tiket Sukses - {$eventName}";
                break;
            case 'form':
                $subject = "Pembayaran Pendaftaran Sukses - {$eventName}";
                break;
            case 'stand':
                $subject = "Pembayaran Stand Sukses - {$eventName}";
                break;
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
        // Ensure we've built the data for the email
        $this->build();

        return new Content(
            view: 'emails.payment_success',
        );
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

            // Add QR data URL for PDF invoice only
            if ($this->type == 'ticket' || $this->type == 'form') {
                $qrContent = $this->transaction->registration_number;
            } else {
                $qrContent = $this->transaction->booking_number;
            }

            // Make sure base64_qr_code is set in the transaction for the PDF
            if (empty($this->transaction->base64_qr_code)) {
                $this->transaction->base64_qr_code = \App\Helpers\QrCodeHelper::generateBase64PngQr($qrContent);
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Failed to build email data: ' . $e->getMessage());
        }

        return $this;
    }
    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */    public function attachments(): array
    {
        try {
            // Make sure we've prepared the email data
            $this->build();            // Buat PDF invoice
            $invoiceData = [
                'transaction' => $this->transaction,
                'type' => $this->type
            ];

            // Log data yang akan digunakan untuk invoice
            if ($this->type == 'form') {
                Log::debug('Form response data for invoice', [
                    'id' => $this->transaction->id,
                    'registration_number' => $this->transaction->registration_number,
                    'name' => $this->transaction->getParticipantName(),
                    'email' => $this->transaction->getParticipantEmail(),
                    'phone' => $this->transaction->getParticipantPhone()
                ]);
            } // Configure PDF with options for better compatibility and single page layout
            $options = [
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'dpi' => 120,                 // Turunkan DPI sedikit untuk file yang lebih kecil
                'defaultFont' => 'sans-serif',
                'pdf_backend' => 'CPDF',      // Force CPDF backend, no ImageMagick needed
                'enable_remote' => true,
                'font_cache' => storage_path('fonts/'),
                'font_dir' => storage_path('fonts/'),
                'defaultPaperSize' => 'a4',
                'defaultMediaType' => 'screen',
                'defaultPaperOrientation' => 'portrait',
                'debugKeepTemp' => false,
                'debugCss' => false
            ];

            // Get reference number for file name
            $refNumber = $this->type == 'stand' ? $this->transaction->booking_number : $this->transaction->registration_number;

            // Use a direct path in storage/app/public which should be writable
            $directoryPath = storage_path('app/public/invoices');
            $tempFileName = 'invoice-' . $refNumber . '-' . time() . '.pdf';
            $tempFilePath = $directoryPath . '/' . $tempFileName;

            // Make sure the directory exists with proper permissions
            if (!file_exists($directoryPath)) {
                mkdir($directoryPath, 0777, true);
                chmod($directoryPath, 0777); // Set full permissions to ensure writability
            }            // Gunakan cara alternatif untuk menghindari ketergantungan pada ImageMagick
            try {                // Coba instantiate raw Dompdf untuk lebih banyak kontrol
                $dompdf = new \Dompdf\Dompdf([
                    'logOutputFile' => storage_path('logs/dompdf.log'),
                    'isPhpEnabled' => false,
                    'isRemoteEnabled' => true,
                    'defaultMediaType' => 'screen',
                    'defaultPaperSize' => 'a4',
                    'defaultFont' => 'sans-serif',
                    'pdfBackend' => 'CPDF', // Force CPDF backend
                    'fontCache' => storage_path('fonts/'),
                    'fontDir' => storage_path('fonts/'),
                    'dpi' => 120, // Turunkan DPI untuk file lebih kecil
                    'defaultPaperOrientation' => 'portrait',
                    'fontHeightRatio' => 0.9, // Sedikit kompres jarak antar baris
                ]);                // Render view dan load HTML
                $html = view('pdf.invoice', $invoiceData)->render();
                $dompdf->loadHtml($html);
                $dompdf->setPaper('a4', 'portrait');
                $dompdf->render();

                // Set margin dan forcefully limit ke satu halaman
                $canvas = $dompdf->getCanvas();
                if (method_exists($canvas, 'get_page_count') && $canvas->get_page_count() > 1) {
                    // Log warning jika masih lebih dari 1 halaman
                    \Illuminate\Support\Facades\Log::warning('Invoice masih lebih dari 1 halaman, mungkin perlu kompres konten lagi');
                }

                // Generate output
                $pdfOutput = $dompdf->output();

                \Illuminate\Support\Facades\Log::info('Berhasil menghasilkan PDF dengan Dompdf direct');
            } catch (\Exception $innerEx) {
                // Jika pendekatan langsung gagal, coba pendekatan normal melalui facade
                \Illuminate\Support\Facades\Log::warning('Direct Dompdf failed, falling back to facade: ' . $innerEx->getMessage());

                $pdf = PDF::loadView('pdf.invoice', $invoiceData)->setOptions($options);
                $pdfOutput = $pdf->output();
            }
            file_put_contents($tempFilePath, $pdfOutput);

            // Verify the file was created
            if (!file_exists($tempFilePath)) {
                throw new \Exception("PDF file was not created at: " . $tempFilePath);
            }

            // Log success with file size info
            \Illuminate\Support\Facades\Log::info('Invoice PDF created successfully', [
                'type' => $this->type,
                'id' => $refNumber,
                'path' => $tempFilePath,
                'size' => filesize($tempFilePath),
                'exists' => file_exists($tempFilePath)
            ]);            // Return attachment using the disk path
            return [
                Attachment::fromPath($tempFilePath)
                    ->as('invoice-' . $refNumber . '.pdf')
                    ->withMime('application/pdf'),
            ];
        } catch (\Exception $e) {
            // Log detailed error information
            \Illuminate\Support\Facades\Log::error('Failed to generate invoice PDF: ' . $e->getMessage(), [
                'exception' => $e->getMessage(),
                'exception_class' => get_class($e),
                'trace' => $e->getTraceAsString(),
                'type' => $this->type ?? 'unknown',
                'transaction_id' => $this->transaction->id ?? 'unknown'
            ]);

            // Coba gunakan cara sederhana untuk membuat PDF
            try {
                \Illuminate\Support\Facades\Log::info('Mencoba alternatif membuat PDF sederhana');

                // Opsi minimum dan paling sederhana
                $basicOptions = [
                    'isPhpEnabled' => false,
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => false,
                ];

                // Buat renderer sendiri dengan opsi minimal
                $pdf = PDF::loadView('pdf.invoice_simple', [
                    'transaction' => $this->transaction,
                    'type' => $this->type
                ])->setOptions($basicOptions);

                // Coba gunakan Storage untuk menghindari issue permission
                $storagePath = 'app/public/invoices/simple-invoice-' . $refNumber . '.pdf';
                $fullPath = storage_path($storagePath);
                $pdf->save($fullPath);

                if (file_exists($fullPath)) {
                    \Illuminate\Support\Facades\Log::info('Berhasil membuat PDF alternatif', [
                        'path' => $fullPath,
                        'size' => filesize($fullPath)
                    ]);

                    return [
                        Attachment::fromPath($fullPath)
                            ->as('invoice-' . $refNumber . '.pdf')
                            ->withMime('application/pdf'),
                    ];
                }
            } catch (\Exception $innerEx) {
                \Illuminate\Support\Facades\Log::error('Gagal membuat PDF alternatif: ' . $innerEx->getMessage());
            }

            // Jika semua cara gagal, kembalikan array kosong tapi tetap kirim email tanpa attachment
            \Illuminate\Support\Facades\Log::warning('Melanjutkan pengiriman email tanpa attachment invoice');
            return [];
        }
    }

    /**
     * Generate QR code and save it to storage
     * 
     * @return void
     */    protected function generateQrCode(): void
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
}
