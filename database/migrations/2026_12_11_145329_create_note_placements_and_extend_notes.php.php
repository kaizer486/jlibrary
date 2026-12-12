<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Extend the notes table with academic metadata
        Schema::table('notes', function (Blueprint $table) {
            $table->string('academic_year', 20)->nullable()->after('subject');
            $table->string('material_type', 30)->default('lecture_notes')->after('academic_year');
            $table->string('topic')->nullable()->after('material_type');
            $table->text('references')->nullable()->after('topic');
            $table->enum('status', ['draft', 'published'])->default('draft')->after('references');
            $table->timestamp('published_at')->nullable()->after('status');
            $table->boolean('allow_downloads')->default(true)->after('published_at');
        });

        // Pivot: one note can be placed in multiple academic contexts
        Schema::create('note_placements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('note_id')->constrained()->cascadeOnDelete();
            $table->foreignId('programme_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('subject_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedTinyInteger('year_of_study');
            $table->enum('semester', ['I', 'II']);
            $table->timestamps();

            $table->index(['note_id']);
            $table->index(['programme_id', 'year_of_study', 'semester']);
            $table->index(['subject_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('note_placements');

        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn([
                'academic_year', 'material_type', 'topic', 'references',
                'status', 'published_at', 'allow_downloads',
            ]);
        });
    }
};