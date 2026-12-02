<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class OrderConfirmationMail extends Mailable
{
    public function __construct(public Order $order) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Pesanan ' . $this->order->order_number . ' berhasil dibuat',
        );
    }

    public function content(): Content
    {
        return new Content(markdown: 'emails.order-confirmation');
    }
}
