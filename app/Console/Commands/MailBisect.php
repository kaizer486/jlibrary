<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class MailBisect extends Command
{
    protected $signature = 'mail:bisect {to}';
    protected $description = 'Find which part of the reset email triggers the spam filter';

    public function handle()
    {
        $to  = $this->argument('to');
        $url = 'https://jlibrary.co.tz/reset-password/abc123?email=' . urlencode($to);

        $html = '<html><body><p>Hello,</p><p>We received a request to reset the password for your JLIBRARY account.</p>'
              . '<p><a href="' . $url . '">Reset Password</a></p>'
              . '<p>If you did not request this, ignore this email.</p></body></html>';

        $variants = [
            'A: plain text, no link' => fn ($m) => $m->subject('Account help')
                ->text("Hello,\n\nWe received a request about your JLIBRARY account.\n\nRegards,\nJLIBRARY Team"),

            'B: plain text with link' => fn ($m) => $m->subject('Account help')
                ->text("Hello,\n\nWe received a request about your JLIBRARY account.\nOpen this link: $url\n\nRegards,\nJLIBRARY Team"),

            'C: plain text, reset subject' => fn ($m) => $m->subject('Reset Your JLIBRARY Password')
                ->text("Hello,\n\nWe received a request to reset your password.\nOpen this link: $url\n\nRegards,\nJLIBRARY Team"),

            'D: HTML only' => fn ($m) => $m->subject('Reset Your JLIBRARY Password')->html($html),

            'E: HTML + plain text' => fn ($m) => $m->subject('Reset Your JLIBRARY Password')
                ->html($html)
                ->text("Hello,\n\nReset your password: $url\n\nRegards,\nJLIBRARY Team"),
        ];

        foreach ($variants as $label => $build) {
            try {
                Mail::send([], [], function ($m) use ($to, $build) {
                    $m->to($to);
                    $build($m);
                });
                $this->info("$label  ->  OK");
            } catch (\Throwable $e) {
                $this->error("$label  ->  FAILED: " . substr($e->getMessage(), 0, 80));
            }
            sleep(3);
        }
    }
}