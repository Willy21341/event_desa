<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class PaymentReminder extends Mailable implements ShouldQueue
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
     * Create a new message instance.
     * 
     * @param string $type
     * @param mixed $transaction
     * @param string $paymentUrl
     */
    public function __construct($type, $transaction, $paymentUrl)
    {
        $this->type = $type;
        $this->transaction = $transaction;
        $this->paymentUrl = $paymentUrl;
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
                $subject = "Pengingat Pembayaran Tiket - {$eventName}";
                break;
            case 'form':
                $subject = "Pengingat Pembayaran Pendaftaran - {$eventName}";
                break;
            case 'stand':
                $subject = "Pengingat Pembayaran Stand - {$eventName}";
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
        return new Content(
            view: 'emails.payment_reminder',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [];
    }
}
