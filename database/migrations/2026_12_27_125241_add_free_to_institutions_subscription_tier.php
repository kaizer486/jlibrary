<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Allow 'free' as an institution subscription tier.
     */
    public function up(): void
    {
        DB::statement("
            ALTER TABLE institutions
            MODIFY subscription_tier
            ENUM('free', 'basic', 'premium', 'enterprise')
            NOT NULL DEFAULT 'basic'
        ");
    }

    /**
     * Restore the original enum.
     */
    public function down(): void
    {
        // Move 'free' rows first, or the ALTER would fail.
        // Note: these institutions become 'basic'.
        DB::table('institutions')
            ->where('subscription_tier', 'free')
            ->update(['subscription_tier' => 'basic']);

        DB::statement("
            ALTER TABLE institutions
            MODIFY subscription_tier
            ENUM('basic', 'premium', 'enterprise')
            NOT NULL DEFAULT 'basic'
        ");
    }
};