<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('instructor_id')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('subject')->nullable();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('file_type', 20);          // pdf | doc | docx | ppt | pptx | xls | xlsx
            $table->unsignedBigInteger('file_size');  // bytes
            $table->unsignedInteger('downloads')->default(0);
            $table->timestamps();

            $table->index(['institution_id', 'created_at']);
            $table->index(['institution_id', 'instructor_id']);
            $table->index(['institution_id', 'subject']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notes');
    }
};