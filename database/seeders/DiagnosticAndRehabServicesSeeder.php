<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

class DiagnosticAndRehabServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $diagnosticServices = [
            // Imaging Services
            ['name' => 'CT Scan', 'slug' => 'ct-scan', 'description' => 'Computed Tomography scanning', 'is_active' => true],
            ['name' => 'MRI Scan', 'slug' => 'mri-scan', 'description' => 'Magnetic Resonance Imaging', 'is_active' => true],
            ['name' => 'X-Ray', 'slug' => 'x-ray', 'description' => 'Radiography imaging', 'is_active' => true],
            ['name' => 'Ultrasound', 'slug' => 'ultrasound', 'description' => 'Sonography imaging', 'is_active' => true],
            ['name' => 'Mammography', 'slug' => 'mammography', 'description' => 'Breast imaging', 'is_active' => true],
            ['name' => 'PET Scan', 'slug' => 'pet-scan', 'description' => 'Positron Emission Tomography', 'is_active' => true],
            ['name' => 'Bone Density Scan', 'slug' => 'bone-density-scan', 'description' => 'DEXA scan for osteoporosis', 'is_active' => true],
            
            // Cardiac Diagnostics
            ['name' => 'Echocardiography', 'slug' => 'echocardiography', 'description' => 'Cardiac ultrasound', 'is_active' => true],
            ['name' => 'ECG/EKG', 'slug' => 'ecg-ekg', 'description' => 'Electrocardiogram', 'is_active' => true],
            ['name' => 'Stress Test', 'slug' => 'stress-test', 'description' => 'Cardiac stress testing', 'is_active' => true],
            ['name' => 'Holter Monitor', 'slug' => 'holter-monitor', 'description' => '24-hour ECG monitoring', 'is_active' => true],
            ['name' => 'Angiography', 'slug' => 'angiography', 'description' => 'Vascular imaging', 'is_active' => true],
            
            // Laboratory Services
            ['name' => 'Blood Tests', 'slug' => 'blood-tests', 'description' => 'Complete blood count and chemistry', 'is_active' => true],
            ['name' => 'Urine Analysis', 'slug' => 'urine-analysis', 'description' => 'Urinalysis testing', 'is_active' => true],
            ['name' => 'Pathology', 'slug' => 'pathology', 'description' => 'Tissue examination', 'is_active' => true],
            ['name' => 'Microbiology', 'slug' => 'microbiology', 'description' => 'Culture and sensitivity tests', 'is_active' => true],
            ['name' => 'Genetic Testing', 'slug' => 'genetic-testing', 'description' => 'DNA and genetic analysis', 'is_active' => true],
            ['name' => 'Biopsy', 'slug' => 'biopsy', 'description' => 'Tissue sample examination', 'is_active' => true],
            ['name' => 'Hormone Testing', 'slug' => 'hormone-testing', 'description' => 'Endocrine function tests', 'is_active' => true],
            ['name' => 'Allergy Testing', 'slug' => 'allergy-testing', 'description' => 'Allergen sensitivity tests', 'is_active' => true],
            
            // Specialized Diagnostics
            ['name' => 'Endoscopy', 'slug' => 'endoscopy', 'description' => 'Internal examination procedures', 'is_active' => true],
            ['name' => 'Colonoscopy', 'slug' => 'colonoscopy', 'description' => 'Colon examination', 'is_active' => true],
            ['name' => 'Bronchoscopy', 'slug' => 'bronchoscopy', 'description' => 'Airway examination', 'is_active' => true],
            ['name' => 'EEG', 'slug' => 'eeg', 'description' => 'Electroencephalogram - brain activity', 'is_active' => true],
            ['name' => 'EMG', 'slug' => 'emg', 'description' => 'Electromyography - muscle testing', 'is_active' => true],
            ['name' => 'Doppler Ultrasound', 'slug' => 'doppler-ultrasound', 'description' => 'Blood flow imaging', 'is_active' => true],
        ];

        $rehabilitationServices = [
            // Physiotherapy
            ['name' => 'Physiotherapy', 'slug' => 'physiotherapy', 'description' => 'Physical rehabilitation therapy', 'is_active' => true],
            ['name' => 'Sports Rehabilitation', 'slug' => 'sports-rehabilitation', 'description' => 'Sports injury recovery', 'is_active' => true],
            ['name' => 'Orthopedic Rehabilitation', 'slug' => 'orthopedic-rehabilitation', 'description' => 'Bone and joint recovery', 'is_active' => true],
            ['name' => 'Post-Surgical Rehabilitation', 'slug' => 'post-surgical-rehabilitation', 'description' => 'Recovery after surgery', 'is_active' => true],
            ['name' => 'Manual Therapy', 'slug' => 'manual-therapy', 'description' => 'Hands-on treatment techniques', 'is_active' => true],
            ['name' => 'Exercise Therapy', 'slug' => 'exercise-therapy', 'description' => 'Therapeutic exercise programs', 'is_active' => true],
            
            // Specialized Therapy
            ['name' => 'Occupational Therapy', 'slug' => 'occupational-therapy', 'description' => 'Daily living skills therapy', 'is_active' => true],
            ['name' => 'Speech Therapy', 'slug' => 'speech-therapy', 'description' => 'Communication and swallowing therapy', 'is_active' => true],
            ['name' => 'Cardiac Rehabilitation', 'slug' => 'cardiac-rehabilitation', 'description' => 'Heart condition recovery', 'is_active' => true],
            ['name' => 'Pulmonary Rehabilitation', 'slug' => 'pulmonary-rehabilitation', 'description' => 'Lung condition recovery', 'is_active' => true],
            ['name' => 'Neurological Rehabilitation', 'slug' => 'neurological-rehabilitation', 'description' => 'Nerve and brain injury recovery', 'is_active' => true],
            ['name' => 'Pediatric Rehabilitation', 'slug' => 'pediatric-rehabilitation', 'description' => 'Child development therapy', 'is_active' => true],
            ['name' => 'Geriatric Rehabilitation', 'slug' => 'geriatric-rehabilitation', 'description' => 'Elderly care therapy', 'is_active' => true],
            
            // Pain Management
            ['name' => 'Pain Management', 'slug' => 'pain-management', 'description' => 'Chronic pain treatment', 'is_active' => true],
            ['name' => 'Back Pain Treatment', 'slug' => 'back-pain-treatment', 'description' => 'Spinal rehabilitation', 'is_active' => true],
            ['name' => 'Joint Pain Treatment', 'slug' => 'joint-pain-treatment', 'description' => 'Arthritis and joint care', 'is_active' => true],
            
            // Specialized Modalities
            ['name' => 'Electrotherapy', 'slug' => 'electrotherapy', 'description' => 'Electrical stimulation therapy', 'is_active' => true],
            ['name' => 'Hydrotherapy', 'slug' => 'hydrotherapy', 'description' => 'Water-based therapy', 'is_active' => true],
            ['name' => 'Massage Therapy', 'slug' => 'massage-therapy', 'description' => 'Therapeutic massage', 'is_active' => true],
            ['name' => 'Dry Needling', 'slug' => 'dry-needling', 'description' => 'Trigger point therapy', 'is_active' => true],
            ['name' => 'Ultrasound Therapy', 'slug' => 'ultrasound-therapy', 'description' => 'Therapeutic ultrasound', 'is_active' => true],
            ['name' => 'Laser Therapy', 'slug' => 'laser-therapy', 'description' => 'Low-level laser treatment', 'is_active' => true],
            ['name' => 'Balance Training', 'slug' => 'balance-training', 'description' => 'Vestibular rehabilitation', 'is_active' => true],
            ['name' => 'Gait Training', 'slug' => 'gait-training', 'description' => 'Walking pattern correction', 'is_active' => true],
        ];

        foreach ($diagnosticServices as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                $service
            );
        }

        foreach ($rehabilitationServices as $service) {
            Service::firstOrCreate(
                ['name' => $service['name']],
                $service
            );
        }

        $this->command->info('Diagnostic and rehabilitation services seeded successfully!');
    }
}
