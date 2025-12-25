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
        // Add view counter to profiles
        Schema::table('profiles', function (Blueprint $table) {
            $table->unsignedBigInteger('view_count')->default(0)->after('is_verified');
            $table->decimal('profile_score', 5, 2)->default(0)->after('view_count')->comment('Profile completeness score 0-100');
            $table->index('view_count');
            $table->index('profile_score');
        });

        // Add view counter and ranking fields to clinics
        Schema::table('clinics', function (Blueprint $table) {
            $table->unsignedBigInteger('view_count')->default(0)->after('longitude');
            $table->decimal('ranking_score', 8, 2)->default(0)->after('view_count')->comment('Overall ranking score');
            $table->index('view_count');
            $table->index('ranking_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropIndex(['view_count']);
            $table->dropIndex(['profile_score']);
            $table->dropColumn(['view_count', 'profile_score']);
        });

        Schema::table('clinics', function (Blueprint $table) {
            $table->dropIndex(['view_count']);
            $table->dropIndex(['ranking_score']);
            $table->dropColumn(['view_count', 'ranking_score']);
        });
    }
};
