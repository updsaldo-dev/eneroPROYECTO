<?php

namespace App\Mail;

use App\Models\Purchase;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class VerificationApproved extends Mailable
{
    use Queueable, SerializesModels;

    public $purchase;
    public $documentUrl;

    /**
     * Create a new message instance.
     */
    public function __construct(Purchase $purchase, $documentUrl)
    {
        $this->purchase = $purchase;
        $this->documentUrl = $documentUrl;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '✅ Tu documento ha sido verificado y aprobado',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.verification-approved',
            with: [
                'purchase' => $this->purchase,
                'documentUrl' => $this->documentUrl,
                'documentName' => $this->purchase->document->code,
            ],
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
