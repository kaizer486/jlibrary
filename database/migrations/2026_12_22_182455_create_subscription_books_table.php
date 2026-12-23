<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subscription_books', function (Blueprint $table) {
            $table->id();
            $table->foreignId('subscription_id')->constrained('subscriptions')->cascadeOnDelete();
            $table->foreignId('book_id')->constrained('books')->cascadeOnDelete();
            $table->string('pin', 4)->nullable();
            $table->timestamps();

            $table->unique(['subscription_id', 'book_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscription_books');
    }
};