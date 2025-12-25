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
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('ranking_score', 8, 2)->default(0)->after('professional_role_id')->comment('Overall ranking score based on activity and contributions');
            $table->index('ranking_score');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['ranking_score']);
            $table->dropColumn('ranking_score');
        });
    }
};
