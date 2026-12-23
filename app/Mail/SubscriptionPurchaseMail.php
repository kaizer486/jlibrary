<?php

namespace App\Mail;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SubscriptionPurchaseMail extends Mailable
{
    use Queueable, SerializesModels;

    public $userName;
    public $subscription;
    public $rows; // array of ['title','url','pin']

    public function __construct($userName, Subscription $subscription, array $rows)
    {
        $this->userName = $userName;
        $this->subscription = $subscription;
        $this->rows = $rows;
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '📚 Your JLIBRARY Book Subscription is Active',
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.subscription-purchase',
            with: [
                'userName' => $this->userName,
                'subscription' => $this->subscription,
                'rows' => $this->rows,
                'headerTitle' => 'Subscription Activated! 🎉',
            ]
        );
    }
}