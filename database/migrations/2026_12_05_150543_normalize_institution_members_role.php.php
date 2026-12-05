<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Normalize legacy 'admin' -> 'institution_admin' in the pivot.
        DB::table('institution_members')
            ->where('role', 'admin')
            ->update(['role' => 'institution_admin']);

        // Legacy 'member' -> 'user' so it matches Spatie role names.
        DB::table('institution_members')
            ->where('role', 'member')
            ->update(['role' => 'user']);
    }

    public function down(): void
    {
        DB::table('institution_members')
            ->where('role', 'institution_admin')
            ->update(['role' => 'admin']);

        DB::table('institution_members')
            ->where('role', 'user')
            ->update(['role' => 'member']);
    }
};