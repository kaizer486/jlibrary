<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('institution_members', 'is_owner')) {
            Schema::table('institution_members', function (Blueprint $table) {
                $table->boolean('is_owner')->default(false)->after('status');
                $table->index(['institution_id', 'is_owner'], 'im_inst_owner_idx');
            });
        }

        // Backfill: earliest admin per institution becomes owner.
        // Falls back to earliest member if no admin exists.
        $institutionIds = DB::table('institution_members')
            ->select('institution_id')
            ->distinct()
            ->pluck('institution_id');

        foreach ($institutionIds as $iid) {
            $owner = DB::table('institution_members')
                ->where('institution_id', $iid)
                ->where('role', 'admin')
                ->orderBy('id')
                ->first()
                ?? DB::table('institution_members')
                    ->where('institution_id', $iid)
                    ->orderBy('id')
                    ->first();

            if ($owner) {
                DB::table('institution_members')
                    ->where('id', $owner->id)
                    ->update(['is_owner' => true]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('institution_members', 'is_owner')) {
            Schema::table('institution_members', function (Blueprint $table) {
                $table->dropIndex('im_inst_owner_idx');
                $table->dropColumn('is_owner');
            });
        }
    }
};