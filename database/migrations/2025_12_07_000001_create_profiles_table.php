<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('display_name')->nullable();
            $table->string('designation')->nullable();
            $table->unsignedSmallInteger('experience_years')->nullable();
            $table->text('certifications_text')->nullable();
            $table->string('package_type')->default('free');
            // ...existing code...
            $table->boolean('is_verified')->default(false);
            $table->string('profile_picture')->nullable();
            $table->json('visibility_settings')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
