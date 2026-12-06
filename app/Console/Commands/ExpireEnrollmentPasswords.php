<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ExpireEnrollmentPasswords extends Command
{
    protected $signature = 'enrollment:expire-passwords';
    protected $description = 'Clear plaintext temp passwords from enrollment rows older than 7 days.';

    public function handle(): int
    {
        $cutoff = now()->subDays(7);

        $count = DB::table('institution_enrollment_rows')
            ->whereNotNull('temp_password')
            ->where('created_at', '<', $cutoff)
            ->update(['temp_password' => null]);

        $this->info("Cleared {$count} expired password(s).");

        return self::SUCCESS;
    }
}