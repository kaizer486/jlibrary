<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── Add book_code_prefix to institutions ──
        if (Schema::hasTable('institutions') && !Schema::hasColumn('institutions', 'book_code_prefix')) {
            Schema::table('institutions', function (Blueprint $table) {
                $table->string('book_code_prefix', 16)->nullable()->after('institution_code');
            });
        }

        // ── Create book_code_abbreviations table ──
        if (!Schema::hasTable('book_code_abbreviations')) {
            Schema::create('book_code_abbreviations', function (Blueprint $table) {
                $table->id();
                $table->string('category', 100)->unique();
                $table->string('abbreviation', 16);
                $table->boolean('is_active')->default(true);
                $table->timestamps();
            });
        }

        // ── Drop the composite unique index on books (institution_id, book_code) ──
        //    Allows manual duplicate codes per client's request.
        if (Schema::hasTable('books')) {
            $indexes = Schema::getIndexes('books');
            foreach ($indexes as $idx) {
                if (!empty($idx['unique'])
                    && count($idx['columns'] ?? []) === 2
                    && in_array('institution_id', $idx['columns'], true)
                    && in_array('book_code', $idx['columns'], true)
                ) {
                    Schema::table('books', function (Blueprint $table) use ($idx) {
                        $table->dropUnique($idx['name']);
                    });
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('institutions') && Schema::hasColumn('institutions', 'book_code_prefix')) {
            Schema::table('institutions', function (Blueprint $table) {
                $table->dropColumn('book_code_prefix');
            });
        }

        if (Schema::hasTable('book_code_abbreviations')) {
            Schema::dropIfExists('book_code_abbreviations');
        }

        // Note: the composite unique index is NOT recreated on rollback —
        // restoring it could fail if duplicate codes exist. If you need it back,
        // deduplicate first, then add manually.
    }
};