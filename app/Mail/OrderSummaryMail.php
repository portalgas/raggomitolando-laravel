<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Lunar\Models\Order;

class OrderSummaryMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Order $order,
        public bool $isAdminCopy = false,
    ) {}

    public function envelope(): Envelope
    {
        $prefix = $this->isAdminCopy ? '[ADMIN] ' : '';

        return new Envelope(
            subject: $prefix . 'Riepilogo ordine #' . ($this->order->reference ?? $this->order->id),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.orders.summary',
            with: [
                'order' => $this->order,
                'isAdminCopy' => $this->isAdminCopy,
            ],
        );
    }
}