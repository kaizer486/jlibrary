<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * starts_at / ends_at were NOT NULL without a default, so a PENDING subscription
 * (created before the customer pays, when no dates exist yet) could never be inserted.
 * Existing values are kept as they are.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() !== 'mysql') {
            return;
        }

        DB::statement(
            'ALTER TABLE subscriptions
                MODIFY starts_at TIMESTAMP NULL DEFAULT NULL,
                MODIFY ends_at TIMESTAMP NULL DEFAULT NULL,
                MODIFY cancelled_at TIMESTAMP NULL DEFAULT NULL'
        );
    }

    public function down(): void
    {
        // Intentionally empty: restoring NOT NULL would fail as soon as a pending row exists.
    }
};
