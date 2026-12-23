<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (!Schema::hasColumn('books', 'rights_confirmed')) {
                $table->boolean('rights_confirmed')->default(false)->after('hardcopy_available');
                $table->timestamp('rights_confirmed_at')->nullable()->after('rights_confirmed');
            }
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            if (Schema::hasColumn('books', 'rights_confirmed')) {
                $table->dropColumn(['rights_confirmed', 'rights_confirmed_at']);
            }
        });
    }
};