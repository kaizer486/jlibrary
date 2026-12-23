<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('book_access', function (Blueprint $table) {
            if (!Schema::hasColumn('book_access', 'subscription_id')) {
                $table->foreignId('subscription_id')
                    ->nullable()
                    ->after('payment_id')
                    ->constrained('subscriptions')
                    ->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('book_access', function (Blueprint $table) {
            if (Schema::hasColumn('book_access', 'subscription_id')) {
                $table->dropConstrainedForeignId('subscription_id');
            }
        });
    }
};