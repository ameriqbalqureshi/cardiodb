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
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('personal_phone', 20)->nullable()->after('about');
            $table->string('business_phone', 20)->nullable()->after('personal_phone');
            $table->string('linkedin_url')->nullable()->after('business_phone');
            $table->string('facebook_url')->nullable()->after('linkedin_url');
            $table->string('instagram_url')->nullable()->after('facebook_url');
            $table->string('youtube_channel')->nullable()->after('instagram_url');
            $table->string('intro_video_url')->nullable()->after('youtube_channel');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropColumn([
                'personal_phone',
                'business_phone',
                'linkedin_url',
                'facebook_url',
                'instagram_url',
                'youtube_channel',
                'intro_video_url',
            ]);
        });
    }
};
