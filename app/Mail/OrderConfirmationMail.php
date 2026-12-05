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
            subject: 'Pesanan ' . $this->order->order_number . ' diterima, menunggu pembayaran',
        );
    }

    public function content(): Content
    {
        // Versi HTML untuk tampilan rapi, versi teks sebagai cadangan
        // (membantu email tidak masuk spam dan terbaca di aplikasi email sederhana).
        return new Content(
            view: 'emails.order-confirmation',
            text: 'emails.order-confirmation-text',
        );
    }
}
