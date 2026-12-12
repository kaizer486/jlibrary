<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institution_creation_requests', function (Blueprint $table) {
            if (!Schema::hasColumn('institution_creation_requests', 'institution_code')) {
                $table->string('institution_code', 10)->nullable()->after('name');
            }
            if (!Schema::hasColumn('institution_creation_requests', 'max_users')) {
                $table->unsignedInteger('max_users')->nullable()->after('address');
            }
            if (!Schema::hasColumn('institution_creation_requests', 'max_books')) {
                $table->unsignedInteger('max_books')->nullable()->after('max_users');
            }
        });
    }

    public function down(): void
    {
        Schema::table('institution_creation_requests', function (Blueprint $table) {
            $table->dropColumn(['institution_code', 'max_users', 'max_books']);
        });
    }
};