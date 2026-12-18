<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class CustomResetPasswordNotification extends Notification
{
    use Queueable;

    public $token;

    public function __construct($token)
    {
        $this->token = $token;
    }

    public function via($notifiable)
    {
        return ['mail'];
    }

    public function toMail($notifiable)
    {
        $email = $notifiable->getEmailForPasswordReset();
        $name  = $notifiable->name ?? $notifiable->full_name ?? 'User';

        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $email,
        ], false));

        return (new MailMessage)
            ->subject('Reset Your JLIBRARY Password')
            ->view('emails.reset-password', [
                'url'  => $url,
                'name' => $name,
            ]);
    }
}