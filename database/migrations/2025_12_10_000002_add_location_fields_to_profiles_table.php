<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->string('city')->nullable()->after('about');
            $table->string('state')->nullable()->after('city');
            $table->foreignId('country_id')->nullable()->after('state')->constrained('countries')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('profiles', function (Blueprint $table) {
            $table->dropForeign(['country_id']);
            $table->dropColumn(['city', 'state', 'country_id']);
        });
    }
};
