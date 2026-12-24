<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_payment_splits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_payment_id')->constrained('subscription_payments')->cascadeOnDelete();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->foreignId('uploader_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('book_amount', 12, 2);
            $table->decimal('uploader_commission_percent', 5, 2);
            $table->decimal('platform_commission_percent', 5, 2);
            $table->decimal('uploader_amount', 12, 2);
            $table->decimal('platform_amount', 12, 2);
            $table->decimal('remainder_amount', 12, 2)->default(0);
            $table->timestamp('uploader_credited_at')->nullable();
            $table->timestamps();

            $table->index(['subscription_payment_id']);
            $table->index(['uploader_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_payment_splits');
    }
};