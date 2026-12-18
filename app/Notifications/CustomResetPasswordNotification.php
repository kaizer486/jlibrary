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
        $email  = $notifiable->getEmailForPasswordReset();
        $name   = $notifiable->name ?? $notifiable->full_name ?? 'User';
        $expire = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire', 60);

        $url = url(route('password.reset', [
            'token' => $this->token,
            'email' => $email,
        ], false));

        $data = [
            'url'    => $url,
            'name'   => $name,
            'expire' => $expire,
        ];

        // HTML version + plain-text version (multipart/alternative)
        return (new MailMessage)
            ->subject('Reset Your JLIBRARY Password')
            ->view('emails.reset-password', $data)
            ->text('emails.reset-password-text', $data);
    }
}