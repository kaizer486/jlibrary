<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique('books_book_code_unique');
            $table->unique(['institution_id', 'book_code'], 'books_institution_book_code_unique');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropUnique('books_institution_book_code_unique');
            $table->unique('book_code', 'books_book_code_unique');
        });
    }
};