<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->decimal('weekly_price', 10, 2)->nullable()->after('subscription_price');
            $table->decimal('monthly_price', 10, 2)->nullable()->after('weekly_price');
            $table->decimal('yearly_price', 10, 2)->nullable()->after('monthly_price');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['weekly_price', 'monthly_price', 'yearly_price']);
        });
    }
};