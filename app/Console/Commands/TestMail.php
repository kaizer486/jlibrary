<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class TestMail extends Command
{
    protected $signature = 'mail:test {to}';
    protected $description = 'Send a plain test email to check SMTP';

    public function handle()
    {
        try {
            Mail::raw('Test message from the JLIBRARY server. Please ignore.', function ($m) {
                $m->to($this->argument('to'))->subject('SMTP test');
            });
            $this->info('Sent OK.');
        } catch (\Throwable $e) {
            $this->error(get_class($e));
            $this->error($e->getMessage());
        }
    }
}