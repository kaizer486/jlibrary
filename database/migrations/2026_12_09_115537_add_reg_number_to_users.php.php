<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('reg_number', 50)->nullable()->after('class_level');
            $table->unique(['institution_id', 'reg_number'], 'users_institution_reg_unique');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_institution_reg_unique');
            $table->dropColumn('reg_number');
        });
    }
};