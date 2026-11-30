<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('articles_research', function (Blueprint $table) {
            $table->id();

            // Author
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            // Basic info
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->text('abstract')->nullable();
            $table->string('category')->nullable();

            // Files
            $table->string('file_path');
            $table->string('cover_image')->nullable();

            // Academic metadata
            $table->integer('total_pages')->default(0);
            $table->year('publication_year')->nullable();
            $table->string('co_authors')->nullable();
            $table->string('institution_affiliation')->nullable();
            $table->string('doi')->nullable();
            $table->string('keywords')->nullable();

            // Stats
            $table->unsignedBigInteger('views_count')->default(0);
            $table->unsignedBigInteger('downloads')->default(0);

            // Moderation — always 'published' on creation per your requirement
            $table->enum('status', ['published', 'pending', 'rejected'])->default('published');

            $table->timestamps();
            $table->softDeletes();

            // Indexes for filtering/sorting
            $table->index('status');
            $table->index('category');
            $table->index('publication_year');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('articles_research');
    }
};