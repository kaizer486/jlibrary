<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->string('institution_code', 10)->nullable()->after('slug');
        });

        // Backfill existing institutions with S0001, S0002, ...
        $counter = 1;
        DB::table('institutions')->orderBy('id')->each(function ($inst) use (&$counter) {
            DB::table('institutions')->where('id', $inst->id)->update([
                'institution_code' => 'S' . str_pad((string) $counter, 4, '0', STR_PAD_LEFT),
            ]);
            $counter++;
        });

        Schema::table('institutions', function (Blueprint $table) {
            $table->unique('institution_code');
        });
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropUnique(['institution_code']);
            $table->dropColumn('institution_code');
        });
    }
};