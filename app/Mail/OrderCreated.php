<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Dompdf\Dompdf;
use Dompdf\Options;

// use Illuminate\Support\Facades\Storage;
// use Milon\Barcode\DNS1D;

class OrderCreated extends Mailable
{
    use Queueable, SerializesModels;

    public $invoicePDF;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Order $order,
        $pdf
    ) {
        $this->invoicePDF = $pdf;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Je bestelling bij HuurbijDaniek.nl is ontvangen✅',
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order.order_created',
            with: [
                'order' => $this->order,
            ],
            text: 'emails.order.order_created_plain',
        );
    }

    /**
     * Get the attachments for the message.
     *
     * @return array<int, \Illuminate\Mail\Mailables\Attachment>
     */
    public function attachments(): array
    {
        return [
            Attachment::fromData(fn () => $this->invoicePDF, 'Factuur-' . $this->order->invoice_number . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}
