<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class OrderCreatedAdmin extends Mailable
{
    use Queueable, SerializesModels;

    public $invoice;
    public $packing_slip;

    /**
     * Create a new message instance.
     */
    public function __construct(
        public Order $order,
        $invoice,
        $packing_slip
    ) {
        $this->invoice = $invoice;
        $this->packing_slip = $packing_slip;
    }

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Nieuwe bestelling ' . $this->order->order_number,
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order.order_created_admin',
            with: [
                'order' => $this->order,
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
        return [
            Attachment::fromData(fn () => $this->invoice, 'Factuur-' . $this->order->wefact_invoice_number . '.pdf')
                ->withMime('application/pdf'),
            Attachment::fromData(fn () => $this->packing_slip, 'Packing-Slip-' . $this->order->order_number . '.pdf')
                ->withMime('application/pdf'),
        ];
    }
}