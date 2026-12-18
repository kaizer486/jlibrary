<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('note_files', function (Blueprint $table) {
            $table->dropForeign(['note_id']);
        });
        Schema::table('note_files', function (Blueprint $table) {
            $table->unsignedBigInteger('note_id')->nullable()->change();
            $table->foreign('note_id')->references('id')->on('notes')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('note_files', function (Blueprint $table) {
            $table->dropForeign(['note_id']);
        });
        Schema::table('note_files', function (Blueprint $table) {
            $table->unsignedBigInteger('note_id')->nullable(false)->change();
            $table->foreign('note_id')->references('id')->on('notes')->cascadeOnDelete();
        });
    }
};