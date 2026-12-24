<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'subscription_commission_percent')) {
                $table->decimal('subscription_commission_percent', 5, 2)->nullable()->after('subscription_price');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'subscription_commission_percent')) {
                $table->dropColumn('subscription_commission_percent');
            }
        });
    }
};