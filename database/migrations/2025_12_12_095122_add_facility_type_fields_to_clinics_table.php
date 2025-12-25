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
        Schema::table('clinics', function (Blueprint $table) {
            $table->enum('facility_type', [
                'hospital',
                'clinic', 
                'diagnostic_center',
                'imaging_center',
                'laboratory',
                'rehabilitation_center',
                'physiotherapy_center',
                'biomedical_engineering',
                'biomedical_sales',
                'medical_supplies',
                'other'
            ])->default('clinic')->after('name');
            
            $table->string('specialization_focus')->nullable()->after('about');
            $table->text('equipment_list')->nullable()->after('specialization_focus')->comment('JSON array of equipment');
            $table->text('operating_hours')->nullable()->after('equipment_list')->comment('JSON object of operating hours');
            $table->string('accreditation')->nullable()->after('operating_hours')->comment('Certifications: ISO, NABH, JCI, etc.');
            $table->boolean('home_service_available')->default(false)->after('accreditation');
            $table->boolean('online_reports')->default(false)->after('home_service_available');
            $table->boolean('emergency_services')->default(false)->after('online_reports');
            
            $table->index('facility_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('clinics', function (Blueprint $table) {
            $table->dropIndex(['facility_type']);
            $table->dropColumn([
                'facility_type',
                'specialization_focus',
                'equipment_list',
                'operating_hours',
                'accreditation',
                'home_service_available',
                'online_reports',
                'emergency_services'
            ]);
        });
    }
};
