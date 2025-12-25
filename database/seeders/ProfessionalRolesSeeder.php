<?php

namespace Database\Seeders;

use App\Models\ProfessionalRole;
use Illuminate\Database\Seeder;

class ProfessionalRolesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            // Medical Specialists
            ['name' => 'Cardiac Surgeon', 'slug' => 'cardiac-surgeon', 'description' => 'Specialist in surgical treatment of heart conditions', 'sort_order' => 1, 'is_active' => true],
            ['name' => 'Cardiovascular/Thoracic Surgeon', 'slug' => 'cardiovascular-thoracic-surgeon', 'description' => 'Specialist in heart and chest surgery', 'sort_order' => 2, 'is_active' => true],
            ['name' => 'Pediatric Cardiac Surgeon', 'slug' => 'pediatric-cardiac-surgeon', 'description' => 'Specialist in pediatric heart surgery', 'sort_order' => 3, 'is_active' => true],
            ['name' => 'Cardiologist', 'slug' => 'cardiologist', 'description' => 'Specialist in diagnosis and non-surgical treatment of heart conditions', 'sort_order' => 4, 'is_active' => true],
            ['name' => 'Interventional Cardiologist', 'slug' => 'interventional-cardiologist', 'description' => 'Specialist in catheter-based cardiac procedures', 'sort_order' => 5, 'is_active' => true],
            ['name' => 'Electrophysiologist', 'slug' => 'electrophysiologist', 'description' => 'Specialist in heart rhythm disorders', 'sort_order' => 6, 'is_active' => true],
            ['name' => 'Cardiac Anesthesiologist', 'slug' => 'cardiac-anesthesiologist', 'description' => 'Specialist in anesthesia for cardiac procedures', 'sort_order' => 7, 'is_active' => true],
            ['name' => 'Cardiac Intensivist', 'slug' => 'cardiac-intensivist', 'description' => 'Specialist in cardiac critical care medicine', 'sort_order' => 8, 'is_active' => true],
            ['name' => 'Vascular Surgeon', 'slug' => 'vascular-surgeon', 'description' => 'Specialist in vascular and blood vessel surgery', 'sort_order' => 9, 'is_active' => true],
            
            // Nursing Professionals
            ['name' => 'Critical Care Nurse (CCU/ICU)', 'slug' => 'critical-care-nurse', 'description' => 'Specializes in cardiac intensive care', 'sort_order' => 10, 'is_active' => true],
            ['name' => 'Cardiac Scrub Nurse', 'slug' => 'cardiac-scrub-nurse', 'description' => 'Assists in cardiac surgical procedures', 'sort_order' => 11, 'is_active' => true],
            ['name' => 'Cardiac Catheterization Lab Nurse', 'slug' => 'cath-lab-nurse', 'description' => 'Specialist nurse in cardiac catheterization lab', 'sort_order' => 12, 'is_active' => true],
            ['name' => 'CVICU Nurse', 'slug' => 'cvicu-nurse', 'description' => 'Cardiovascular intensive care unit nurse', 'sort_order' => 13, 'is_active' => true],
            ['name' => 'Operating Room Nurse (Cardiac)', 'slug' => 'or-nurse-cardiac', 'description' => 'Operating room nurse specialized in cardiac surgery', 'sort_order' => 14, 'is_active' => true],
            ['name' => 'Cardiac Rehabilitation Nurse', 'slug' => 'cardiac-rehab-nurse', 'description' => 'Specialist in cardiac rehabilitation programs', 'sort_order' => 15, 'is_active' => true],
            ['name' => 'Heart Failure Nurse Specialist', 'slug' => 'heart-failure-nurse', 'description' => 'Specialist in managing heart failure patients', 'sort_order' => 16, 'is_active' => true],
            
            // Allied Health Professionals
            ['name' => 'Perfusionist', 'slug' => 'perfusionist', 'description' => 'Operates heart-lung machines during cardiac surgery', 'sort_order' => 17, 'is_active' => true],
            ['name' => 'Cardiovascular Technologist', 'slug' => 'cardiovascular-technologist', 'description' => 'Performs cardiovascular diagnostic procedures', 'sort_order' => 18, 'is_active' => true],
            ['name' => 'Echocardiography Technician', 'slug' => 'echo-technician', 'description' => 'Performs cardiac ultrasound examinations', 'sort_order' => 19, 'is_active' => true],
            ['name' => 'Cardiac Sonographer', 'slug' => 'cardiac-sonographer', 'description' => 'Specialist in cardiac imaging using ultrasound', 'sort_order' => 20, 'is_active' => true],
            ['name' => 'Catheterization Lab Technologist', 'slug' => 'cath-lab-technologist', 'description' => 'Technical specialist in cardiac catheterization', 'sort_order' => 21, 'is_active' => true],
            ['name' => 'Electrophysiology Lab Technician', 'slug' => 'ep-lab-technician', 'description' => 'Technical specialist in electrophysiology procedures', 'sort_order' => 22, 'is_active' => true],
            ['name' => 'Vascular Technologist', 'slug' => 'vascular-technologist', 'description' => 'Specialist in vascular diagnostic imaging', 'sort_order' => 23, 'is_active' => true],
            
            // Imaging & Diagnostics
            ['name' => 'Cardiac Radiographer', 'slug' => 'cardiac-radiographer', 'description' => 'Specialist in cardiac radiology imaging', 'sort_order' => 24, 'is_active' => true],
            ['name' => 'CT/MRI Technologist (Cardiac)', 'slug' => 'ct-mri-technologist-cardiac', 'description' => 'Specialist in cardiac CT and MRI imaging', 'sort_order' => 25, 'is_active' => true],
            ['name' => 'Nuclear Medicine Technologist', 'slug' => 'nuclear-medicine-technologist', 'description' => 'Specialist in cardiac nuclear imaging', 'sort_order' => 26, 'is_active' => true],
            ['name' => 'Stress Test Technician', 'slug' => 'stress-test-technician', 'description' => 'Performs cardiac stress testing', 'sort_order' => 27, 'is_active' => true],
            ['name' => 'Holter Monitor Technician', 'slug' => 'holter-monitor-technician', 'description' => 'Specialist in ambulatory ECG monitoring', 'sort_order' => 28, 'is_active' => true],
            
            // Physiotherapy & Rehabilitation
            ['name' => 'Cardiac Physiotherapist', 'slug' => 'cardiac-physiotherapist', 'description' => 'Specialist in cardiac rehabilitation and exercise therapy', 'sort_order' => 29, 'is_active' => true],
            ['name' => 'Cardiopulmonary Physiotherapist', 'slug' => 'cardiopulmonary-physiotherapist', 'description' => 'Specialist in heart and lung rehabilitation', 'sort_order' => 30, 'is_active' => true],
            ['name' => 'Cardiac Rehabilitation Specialist', 'slug' => 'cardiac-rehab-specialist', 'description' => 'Coordinates cardiac rehabilitation programs', 'sort_order' => 31, 'is_active' => true],
            ['name' => 'Respiratory Therapist', 'slug' => 'respiratory-therapist', 'description' => 'Specialist in respiratory care for cardiac patients', 'sort_order' => 32, 'is_active' => true],
            
            // Biomedical & Technical Support
            ['name' => 'Biomedical Engineer', 'slug' => 'biomedical-engineer', 'description' => 'Maintains and repairs cardiac medical equipment', 'sort_order' => 33, 'is_active' => true],
            ['name' => 'Clinical Engineer (Cardiovascular)', 'slug' => 'clinical-engineer-cardiovascular', 'description' => 'Specialist in cardiovascular equipment management', 'sort_order' => 34, 'is_active' => true],
            ['name' => 'Medical Equipment Technician', 'slug' => 'medical-equipment-technician', 'description' => 'Technician for cardiac medical devices', 'sort_order' => 35, 'is_active' => true],
            ['name' => 'Cardiac Device Specialist', 'slug' => 'cardiac-device-specialist', 'description' => 'Specialist in pacemakers and ICDs', 'sort_order' => 36, 'is_active' => true],
            
            // Other Healthcare Professionals
            ['name' => 'Cardiac Pharmacist', 'slug' => 'cardiac-pharmacist', 'description' => 'Specialist in cardiovascular medications', 'sort_order' => 37, 'is_active' => true],
            ['name' => 'Clinical Nutritionist (Cardiac)', 'slug' => 'clinical-nutritionist-cardiac', 'description' => 'Specialist in cardiac nutrition management', 'sort_order' => 38, 'is_active' => true],
            ['name' => 'Exercise Physiologist', 'slug' => 'exercise-physiologist', 'description' => 'Specialist in cardiac exercise programs', 'sort_order' => 39, 'is_active' => true],
            ['name' => 'Healthcare Administrator', 'slug' => 'healthcare-administrator', 'description' => 'Manages cardiac healthcare facilities', 'sort_order' => 40, 'is_active' => true],
            ['name' => 'Medical Representative', 'slug' => 'medical-representative', 'description' => 'Represents cardiac devices and pharmaceuticals', 'sort_order' => 41, 'is_active' => true],
            ['name' => 'Research Coordinator', 'slug' => 'research-coordinator', 'description' => 'Coordinates cardiac clinical trials', 'sort_order' => 42, 'is_active' => true],
        ];

        foreach ($roles as $roleData) {
            ProfessionalRole::firstOrCreate(
                ['slug' => $roleData['slug']],
                $roleData
            );
        }
        
        $this->command->info('Professional roles seeded successfully!');
    }
}
