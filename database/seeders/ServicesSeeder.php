<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class ServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            ['name' => 'Cardiac Surgery Services', 'slug' => 'cardiac-surgery-services', 'description' => 'Open heart surgery, valve surgery, CABG, bypass procedures', 'sort_order' => 1],
            ['name' => 'Interventional Cardiology', 'slug' => 'interventional-cardiology', 'description' => 'Angiography, angioplasty, stenting, TAVR, structural heart procedures', 'sort_order' => 2],
            ['name' => 'Electrophysiology & Pacing', 'slug' => 'electrophysiology-pacing', 'description' => 'Pacemaker/ICD implantation, ablation procedures, arrhythmia management', 'sort_order' => 3],
            ['name' => 'Coronary Care Unit (CCU)', 'slug' => 'coronary-care-unit', 'description' => 'Intensive cardiac monitoring and critical care', 'sort_order' => 4],
            ['name' => 'Emergency Cardiac Services', 'slug' => 'emergency-cardiac-services', 'description' => '24/7 emergency care, heart attack management, acute care', 'sort_order' => 5],
            ['name' => 'Electrocardiography (ECG)', 'slug' => 'electrocardiography-ecg', 'description' => 'Routine ECG, resting ECG, diagnostic ECG', 'sort_order' => 6],
            ['name' => 'Echocardiography', 'slug' => 'echocardiography', 'description' => '2D/3D echo, stress echo, TEE services', 'sort_order' => 7],
            ['name' => 'Advanced Cardiac Imaging', 'slug' => 'advanced-cardiac-imaging', 'description' => 'Cardiac CT, MRI, nuclear cardiology, angiography', 'sort_order' => 8],
            ['name' => 'Cardiac Stress Testing', 'slug' => 'cardiac-stress-testing', 'description' => 'Exercise stress test, treadmill test, pharmacological stress test', 'sort_order' => 9],
            ['name' => 'Holter & Ambulatory Monitoring', 'slug' => 'holter-ambulatory-monitoring', 'description' => '24-48 hour monitoring, event recording, BP monitoring', 'sort_order' => 10],
            ['name' => 'Cardiac Catheterization Lab', 'slug' => 'cardiac-catheterization-lab', 'description' => 'Diagnostic catheterization, coronary angiography', 'sort_order' => 11],
            ['name' => 'Cardiac Laboratory Services', 'slug' => 'cardiac-laboratory-services', 'description' => 'Cardiac enzymes, lipid profiles, biomarker testing', 'sort_order' => 12],
            ['name' => 'Cardiac Rehabilitation', 'slug' => 'cardiac-rehabilitation', 'description' => 'Exercise programs, lifestyle modification, post-surgery rehabilitation', 'sort_order' => 13],
            ['name' => 'Physiotherapy Services', 'slug' => 'physiotherapy-services', 'description' => 'Cardiovascular physiotherapy, respiratory therapy', 'sort_order' => 14],
            ['name' => 'Preventive Cardiology', 'slug' => 'preventive-cardiology', 'description' => 'Risk assessment, screening, health education', 'sort_order' => 15],
            ['name' => 'Heart Failure Management', 'slug' => 'heart-failure-management', 'description' => 'Outpatient heart failure clinic, chronic care', 'sort_order' => 16],
            ['name' => 'Hypertension & Lipid Clinic', 'slug' => 'hypertension-lipid-clinic', 'description' => 'Blood pressure management, cholesterol treatment', 'sort_order' => 17],
            ['name' => 'Biomedical Equipment Services', 'slug' => 'biomedical-equipment-services', 'description' => 'Equipment maintenance, repair, calibration', 'sort_order' => 18],
            ['name' => 'Medical Equipment & Devices', 'slug' => 'medical-equipment-devices', 'description' => 'Sales and distribution of cardiac equipment', 'sort_order' => 19],
            ['name' => 'Home Healthcare Services', 'slug' => 'home-healthcare-services', 'description' => 'Home monitoring, telecardiology, sample collection', 'sort_order' => 20],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }

        $this->command->info('Services seeded successfully!');
        $this->command->info('Total services created: ' . count($services));
    }
}
