<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained()->cascadeOnDelete();
            $table->foreignId('programme_id')->nullable()->constrained()->nullOnDelete();
            // null programme_id = school-level subject (no programme hierarchy)
            $table->string('name');
            $table->string('code', 20); // e.g. CS101
            $table->unsignedTinyInteger('year_of_study')->default(1);
            $table->enum('semester', ['I', 'II'])->default('I');
            $table->unsignedTinyInteger('credits')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['institution_id', 'code']);
           $table->index(['institution_id', 'programme_id', 'year_of_study', 'semester'], 'subjects_scope_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};