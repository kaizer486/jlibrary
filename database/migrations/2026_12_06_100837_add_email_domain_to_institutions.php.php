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
            $table->string('email_domain')->nullable()->after('slug');
        });

        // Backfill: every institution gets its slug + .co.tz
        DB::table('institutions')->whereNull('email_domain')->orderBy('id')->each(function ($inst) {
            DB::table('institutions')->where('id', $inst->id)->update([
                'email_domain' => $inst->slug . '.co.tz',
            ]);
        });

        Schema::table('institutions', function (Blueprint $table) {
            $table->unique('email_domain');
        });
    }

    public function down(): void
    {
        Schema::table('institutions', function (Blueprint $table) {
            $table->dropUnique(['email_domain']);
            $table->dropColumn('email_domain');
        });
    }
};