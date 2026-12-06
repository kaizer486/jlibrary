<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institution_enrollment_rows', function (Blueprint $table) {
            $table->string('temp_password', 20)->nullable()->after('reason');
        });
    }

    public function down(): void
    {
        Schema::table('institution_enrollment_rows', function (Blueprint $table) {
            $table->dropColumn('temp_password');
        });
    }
};