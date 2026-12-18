<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Notifications\CustomResetPasswordNotification;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class TestResetMail extends Command
{
    protected $signature = 'mail:test-reset {email}';
    protected $description = 'Send the real reset email to a user';

    public function handle()
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('User not found.');
            return;
        }

        try {
            $user->notifyNow(new CustomResetPasswordNotification('test-token-123'));
            $this->info('Reset email sent OK.');
        } catch (\Throwable $e) {
            $this->error($e->getMessage());
        }
    }
}