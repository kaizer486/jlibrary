<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── 1. note_files child table ─────────────────────────────
        Schema::create('note_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained('notes')->cascadeOnDelete();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type', 20);
            $table->unsignedBigInteger('file_size')->default(0);
            $table->unsignedBigInteger('downloads')->default(0);
            $table->string('upload_status', 20)->default('ready'); // ready | failed | uploading
            $table->string('original_group_key', 40)->nullable();
            $table->timestamps();

            $table->index('note_id');
        });

        // ── 2. publish_batch_id on notes ──────────────────────────
        Schema::table('notes', function (Blueprint $table) {
            $table->uuid('publish_batch_id')->nullable()->after('instructor_id');
            $table->index('publish_batch_id');
        });

        // ── 3. backfill the single existing note (safe, idempotent) ──
        $rows = DB::table('notes')
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->get();

        foreach ($rows as $row) {
            $alreadyMigrated = DB::table('note_files')
                ->where('note_id', $row->id)
                ->exists();

            if ($alreadyMigrated) {
                continue;
            }

            DB::table('note_files')->insert([
                'note_id'     => $row->id,
                'file_path'   => $row->file_path,
                'file_name'   => $row->file_name ?? basename($row->file_path),
                'file_type'   => $row->file_type ?? 'file',
                'file_size'   => $row->file_size ?? 0,
                'downloads'   => $row->downloads ?? 0,
                'upload_status' => 'ready',
                'created_at'  => $row->created_at ?? now(),
                'updated_at'  => $row->updated_at ?? now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropIndex(['publish_batch_id']);
            $table->dropColumn('publish_batch_id');
        });

        Schema::dropIfExists('note_files');
    }
};