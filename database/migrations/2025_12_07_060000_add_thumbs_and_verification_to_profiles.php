<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (! Schema::hasColumn('profiles', 'profile_picture_thumb')) {
                $table->string('profile_picture_thumb')->nullable()->after('profile_picture');
            }
            if (! Schema::hasColumn('profiles', 'verification_requested_at')) {
                $table->timestamp('verification_requested_at')->nullable()->after('profile_picture_thumb');
            }
            if (! Schema::hasColumn('profiles', 'verification_evidence')) {
                $table->string('verification_evidence')->nullable()->after('verification_requested_at');
            }
            if (! Schema::hasColumn('profiles', 'verification_status')) {
                $table->string('verification_status')->default('none')->after('verification_evidence');
            }
            if (! Schema::hasColumn('profiles', 'verification_notes')) {
                $table->text('verification_notes')->nullable()->after('verification_status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            if (Schema::hasColumn('profiles', 'profile_picture_thumb')) {
                $table->dropColumn('profile_picture_thumb');
            }
            if (Schema::hasColumn('profiles', 'verification_requested_at')) {
                $table->dropColumn('verification_requested_at');
            }
            if (Schema::hasColumn('profiles', 'verification_evidence')) {
                $table->dropColumn('verification_evidence');
            }
            if (Schema::hasColumn('profiles', 'verification_status')) {
                $table->dropColumn('verification_status');
            }
            if (Schema::hasColumn('profiles', 'verification_notes')) {
                $table->dropColumn('verification_notes');
            }
        });
    }
};
