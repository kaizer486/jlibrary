<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('programme_id')->nullable()->after('institution_id')->constrained('programmes')->nullOnDelete();
            $table->enum('current_semester', ['I', 'II'])->nullable()->after('class_level');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['programme_id']);
            $table->dropColumn(['programme_id', 'current_semester']);
        });
    }
};