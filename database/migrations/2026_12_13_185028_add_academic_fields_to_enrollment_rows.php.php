<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institution_enrollment_rows', function (Blueprint $table) {
            $table->foreignId('programme_id')->nullable()->after('user_id')
                ->constrained('programmes')->nullOnDelete();
            $table->unsignedTinyInteger('year_of_study')->nullable()->after('programme_id');
            $table->string('semester', 5)->nullable()->after('year_of_study');
            $table->string('class_level', 50)->nullable()->after('semester');
        });
    }

    public function down(): void
    {
        Schema::table('institution_enrollment_rows', function (Blueprint $table) {
            $table->dropForeign(['programme_id']);
            $table->dropColumn(['programme_id', 'year_of_study', 'semester', 'class_level']);
        });
    }
};