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
            // Change user_role from varchar to foreign key
            $table->dropColumn('user_role');
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('professional_role_id')->nullable()->after('email')->constrained('professional_roles')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['professional_role_id']);
            $table->dropColumn('professional_role_id');
        });
        
        Schema::table('users', function (Blueprint $table) {
            $table->string('user_role', 50)->default('surgeon')->after('email');
        });
    }
};
