<?php

namespace App\Mail;

use App\Models\Order;
use App\Models\Quote;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class MissingPaymentInvoice extends Mailable
{
    use Queueable, SerializesModels;

    public $invoicePDF;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Order $order,
        $invoicePDF
    ) {
        $this->invoicePDF = $invoicePDF;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Ontbrekende betaling factuur ' . $this->order->invoice_number
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order.missing_payment_invoice',
            with: [
                'order' => $this->order,
            ]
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
