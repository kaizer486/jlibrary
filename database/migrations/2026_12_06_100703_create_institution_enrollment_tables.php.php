<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('institution_enrollment_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->string('role');                     // instructor | user (student)
            $table->string('position')->nullable();     // teacher | lecturer | professor (instructors only)
            $table->string('original_filename')->nullable();
            $table->unsignedInteger('total_rows')->default(0);
            $table->unsignedInteger('created_count')->default(0);
            $table->unsignedInteger('skipped_count')->default(0);
            $table->unsignedInteger('failed_count')->default(0);
            $table->timestamps();

            $table->index(['institution_id', 'created_at']);
        });

        Schema::create('institution_enrollment_rows', function (Blueprint $table) {
            $table->id();
            $table->foreignId('batch_id')->constrained('institution_enrollment_batches')->cascadeOnDelete();
            $table->string('email');
            $table->string('full_name')->nullable();
            $table->string('status');                   // created | skipped | failed
            $table->text('reason')->nullable();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();

            $table->index(['batch_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('institution_enrollment_rows');
        Schema::dropIfExists('institution_enrollment_batches');
    }
};