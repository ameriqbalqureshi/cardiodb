<?php

namespace Database\Seeders;

use App\Models\Specialty;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SpecialtiesTableSeeder extends Seeder
{
    public function run(): void
    {
        $specialties = [
            // Cardiac Surgery Specialties
            ['name' => 'Coronary Artery Bypass Grafting (CABG)', 'slug' => 'cabg-surgery'],
            ['name' => 'Valve Surgery (Repair/Replacement)', 'slug' => 'valve-surgery'],
            ['name' => 'Aortic Surgery', 'slug' => 'aortic-surgery'],
            ['name' => 'Congenital Heart Surgery', 'slug' => 'congenital-heart-surgery'],
            ['name' => 'Pediatric Cardiac Surgery', 'slug' => 'pediatric-cardiac-surgery'],
            ['name' => 'Heart Transplantation', 'slug' => 'heart-transplantation'],
            ['name' => 'Ventricular Assist Device (VAD) Implantation', 'slug' => 'vad-implantation'],
            ['name' => 'Minimally Invasive Cardiac Surgery (MICS)', 'slug' => 'minimally-invasive-cardiac-surgery'],
            ['name' => 'Robotic Cardiac Surgery', 'slug' => 'robotic-cardiac-surgery'],
            ['name' => 'Thoracic Aortic Surgery', 'slug' => 'thoracic-aortic-surgery'],
            ['name' => 'Cardiac Tumor Surgery', 'slug' => 'cardiac-tumor-surgery'],
            ['name' => 'Arrhythmia Surgery (Maze Procedure)', 'slug' => 'arrhythmia-surgery'],
            
            // Interventional Cardiology
            ['name' => 'Coronary Angiography', 'slug' => 'coronary-angiography'],
            ['name' => 'Percutaneous Coronary Intervention (PCI/Angioplasty)', 'slug' => 'pci-angioplasty'],
            ['name' => 'Transcatheter Aortic Valve Replacement (TAVR)', 'slug' => 'tavr'],
            ['name' => 'MitraClip/Transcatheter Mitral Valve Repair', 'slug' => 'mitraclip'],
            ['name' => 'Left Atrial Appendage Closure', 'slug' => 'laa-closure'],
            ['name' => 'Peripheral Vascular Intervention', 'slug' => 'peripheral-vascular-intervention'],
            ['name' => 'Carotid Artery Stenting', 'slug' => 'carotid-artery-stenting'],
            ['name' => 'Structural Heart Interventions', 'slug' => 'structural-heart-interventions'],
            
            // Electrophysiology
            ['name' => 'Cardiac Electrophysiology', 'slug' => 'cardiac-electrophysiology'],
            ['name' => 'Ablation Procedures (AFib, VT, SVT)', 'slug' => 'ablation-procedures'],
            ['name' => 'Pacemaker Implantation', 'slug' => 'pacemaker-implantation'],
            ['name' => 'ICD Implantation', 'slug' => 'icd-implantation'],
            ['name' => 'Cardiac Resynchronization Therapy (CRT)', 'slug' => 'crt'],
            ['name' => 'Loop Recorder Implantation', 'slug' => 'loop-recorder-implantation'],
            
            // Cardiac Imaging & Diagnostics
            ['name' => 'Echocardiography (TTE/TEE)', 'slug' => 'echocardiography'],
            ['name' => 'Cardiac CT/CT Angiography', 'slug' => 'cardiac-ct-angiography'],
            ['name' => 'Cardiac MRI', 'slug' => 'cardiac-mri'],
            ['name' => 'Nuclear Cardiology/SPECT/PET', 'slug' => 'nuclear-cardiology'],
            ['name' => 'Stress Echocardiography', 'slug' => 'stress-echocardiography'],
            ['name' => 'Cardiac Catheterization', 'slug' => 'cardiac-catheterization'],
            ['name' => 'Intravascular Ultrasound (IVUS)', 'slug' => 'ivus'],
            ['name' => 'Optical Coherence Tomography (OCT)', 'slug' => 'oct'],
            
            // Heart Failure & Transplant
            ['name' => 'Heart Failure Management', 'slug' => 'heart-failure-management'],
            ['name' => 'Advanced Heart Failure & Transplant Cardiology', 'slug' => 'advanced-heart-failure-transplant'],
            ['name' => 'Mechanical Circulatory Support', 'slug' => 'mechanical-circulatory-support'],
            ['name' => 'Cardiomyopathy Management', 'slug' => 'cardiomyopathy-management'],
            ['name' => 'Pulmonary Hypertension', 'slug' => 'pulmonary-hypertension'],
            
            // Preventive & Rehabilitation
            ['name' => 'Preventive Cardiology', 'slug' => 'preventive-cardiology'],
            ['name' => 'Cardiac Rehabilitation', 'slug' => 'cardiac-rehabilitation'],
            ['name' => 'Sports Cardiology', 'slug' => 'sports-cardiology'],
            ['name' => 'Lipid Management', 'slug' => 'lipid-management'],
            
            // Specialized Areas
            ['name' => 'Adult Congenital Heart Disease', 'slug' => 'adult-congenital-heart-disease'],
            ['name' => 'Cardio-Oncology', 'slug' => 'cardio-oncology'],
            ['name' => 'Women\'s Cardiovascular Health', 'slug' => 'womens-cardiovascular-health'],
            ['name' => 'Geriatric Cardiology', 'slug' => 'geriatric-cardiology'],
            ['name' => 'Critical Care Cardiology', 'slug' => 'critical-care-cardiology'],
        ];

        foreach ($specialties as $specialty) {
            Specialty::updateOrCreate(
                ['slug' => $specialty['slug']],
                $specialty
            );
        }
        
        $this->command->info('Specialties seeded successfully!');
    }
}
