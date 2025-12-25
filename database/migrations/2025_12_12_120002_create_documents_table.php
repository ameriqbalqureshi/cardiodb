<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('file_path');
            $table->string('file_name');
            $table->string('thumbnail_path')->nullable();
            $table->enum('file_type', ['article', 'book', 'poster', 'presentation', 'video', 'other'])->default('other');
            $table->string('mime_type');
            $table->bigInteger('file_size'); // in bytes
            $table->integer('download_count')->default(0);
            $table->boolean('is_approved')->default(true);
            $table->boolean('is_public')->default(true);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('user_id');
            $table->index('slug');
            $table->index(['is_approved', 'is_public']);
            $table->index('file_type');
            $table->index('published_at');
            $table->index('download_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
