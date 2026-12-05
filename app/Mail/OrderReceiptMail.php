<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public Order $order;

    /**
     * Create a new message instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order->loadMissing(['user', 'items.project']);
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Order Receipt #' . $this->order->order_number . ' - ProjectHub')
                    ->markdown('emails.orders.receipt');
    }
}
