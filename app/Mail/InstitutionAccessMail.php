<?php

namespace App\Mail;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class InstitutionAccessMail extends Mailable
{
    use Queueable, SerializesModels;

    public User $user;
    public Institution $institution;
    public string $context;
    public ?string $temporaryPassword;

    public function __construct(User $user, Institution $institution, string $context = 'owner_assigned', ?string $temporaryPassword = null)
    {
        $this->user = $user;
        $this->institution = $institution;
        $this->context = $context;
        $this->temporaryPassword = $temporaryPassword;
    }

    public function envelope(): Envelope
    {
        $subject = $this->context === 'request_approved'
            ? 'Your Institution is Approved — ' . $this->institution->name . ' on JLIBRARY'
            : 'You are now the Owner of ' . $this->institution->name . ' on JLIBRARY';

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.institution-access',
            with: [
                'user' => $this->user,
                'institution' => $this->institution,
                'context' => $this->context,
                'loginUrl' => route('login'),
                'temporaryPassword' => $this->temporaryPassword,
                'loginEmail' => $this->user->email,
            ]
        );
    }
}