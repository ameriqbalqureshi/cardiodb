<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Clinic;
use App\Models\Country;

class ClinicsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $countries = Country::whereIn('name', ['Pakistan', 'India', 'United Arab Emirates', 'Saudi Arabia', 'United Kingdom', 'United States'])->pluck('id', 'name');

        $clinics = [
            // Hospitals in Pakistan
            [
                'name' => 'National Institute of Cardiovascular Diseases',
                'facility_type' => 'hospital',
                'address' => 'Rafiqui (H.J.) Shaheed Road',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 21 99201309',
                'about' => 'Leading cardiac care hospital in Pakistan offering comprehensive cardiovascular services including emergency care, interventional procedures, and cardiac surgery.',
                'specialization_focus' => 'Comprehensive cardiac care, interventional cardiology, cardiac surgery',
                'equipment_list' => ['Cath Lab', 'CT Scanner', 'MRI', 'Echocardiography', 'Holter Monitor'],
                'accreditation' => 'ISO 9001:2015 Certified',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => true,
            ],
            [
                'name' => 'Armed Forces Institute of Cardiology',
                'facility_type' => 'hospital',
                'address' => 'Mall Road',
                'city' => 'Rawalpindi',
                'state' => 'Punjab',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 51 9271011',
                'about' => 'Premier cardiac care facility providing advanced heart care services with state-of-the-art equipment and highly qualified cardiac specialists.',
                'specialization_focus' => 'Cardiac surgery, electrophysiology, interventional cardiology',
                'equipment_list' => ['Advanced Cath Lab', 'Cardiac MRI', 'Nuclear Cardiology', '3D Echo'],
                'accreditation' => 'JCI Accredited',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => true,
            ],
            [
                'name' => 'Punjab Institute of Cardiology',
                'facility_type' => 'hospital',
                'address' => 'Jail Road',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 42 99231274',
                'about' => 'One of the largest cardiac care centers in South Asia providing comprehensive diagnostic, interventional, and surgical services.',
                'specialization_focus' => 'CABG, valve surgery, pediatric cardiology, interventional procedures',
                'equipment_list' => ['Multiple Cath Labs', 'Cardiac CT', 'TEE', 'IVUS', 'FFR'],
                'accreditation' => 'ISO Certified, HEC Recognized',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => true,
            ],

            // Diagnostic Centers in Pakistan
            [
                'name' => 'Chughtai Lab - Cardiac Diagnostics Center',
                'facility_type' => 'diagnostic_center',
                'address' => 'Main Boulevard Gulberg',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 42 111 456 789',
                'about' => 'Advanced cardiac diagnostic center offering comprehensive cardiovascular testing and imaging services with online report delivery.',
                'specialization_focus' => 'Cardiac biomarkers, lipid profile, ECG, stress testing',
                'equipment_list' => ['ECG', 'Holter Monitor', 'Stress Test', 'Cardiac Biomarker Lab'],
                'accreditation' => 'CAP Accredited',
                'home_service_available' => true,
                'online_reports' => true,
                'emergency_services' => false,
            ],
            [
                'name' => 'IDC - Integrated Diagnostics Center',
                'facility_type' => 'diagnostic_center',
                'address' => 'Clifton Block 5',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 21 35870001',
                'about' => 'Multi-specialty diagnostic center with dedicated cardiology wing offering advanced cardiac testing and monitoring.',
                'specialization_focus' => 'Cardiac diagnostics, blood tests, ECG monitoring',
                'equipment_list' => ['12-Lead ECG', '24-Hour Holter', 'Event Recorder', 'Cardiac Lab'],
                'accreditation' => 'ISO 15189:2012',
                'home_service_available' => true,
                'online_reports' => true,
                'emergency_services' => false,
            ],

            // Imaging Centers in Pakistan
            [
                'name' => 'Aga Khan Cardiac Imaging Center',
                'facility_type' => 'imaging_center',
                'address' => 'Stadium Road',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 21 34864545',
                'about' => 'State-of-the-art cardiac imaging facility offering CT angiography, cardiac MRI, nuclear cardiology, and advanced echocardiography.',
                'specialization_focus' => 'Cardiac CT, cardiac MRI, nuclear imaging, 3D/4D echo',
                'equipment_list' => ['256-Slice CT Scanner', '3T Cardiac MRI', 'SPECT/PET Scanner', '3D Echo'],
                'accreditation' => 'JCI Accredited',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => false,
            ],
            [
                'name' => 'Advanced Cardiac Imaging - Islamabad',
                'facility_type' => 'imaging_center',
                'address' => 'F-8 Markaz',
                'city' => 'Islamabad',
                'state' => 'Islamabad Capital Territory',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 51 2345678',
                'about' => 'Specialized cardiac imaging center providing comprehensive non-invasive cardiac imaging services.',
                'specialization_focus' => 'CT coronary angiography, stress echo, cardiac MRI',
                'equipment_list' => ['CT Angiography', 'Cardiac MRI', 'Stress Echo', 'Holter Monitoring'],
                'accreditation' => 'PSHA Registered',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => false,
            ],

            // Clinics in Pakistan
            [
                'name' => 'Heart Care Clinic - Peshawar',
                'facility_type' => 'clinic',
                'address' => 'University Road',
                'city' => 'Peshawar',
                'state' => 'Khyber Pakhtunkhwa',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 91 5844444',
                'about' => 'Outpatient cardiology clinic providing consultations, ECG, echocardiography, and cardiac follow-up care.',
                'specialization_focus' => 'Preventive cardiology, hypertension management, lipid disorders',
                'equipment_list' => ['ECG', '2D Echo', 'Holter Monitor'],
                'accreditation' => null,
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => false,
            ],
            [
                'name' => 'CardioPlus Medical Center',
                'facility_type' => 'clinic',
                'address' => 'DHA Phase 6',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 21 35345678',
                'about' => 'Modern cardiology clinic offering comprehensive outpatient cardiac care with experienced cardiologists.',
                'specialization_focus' => 'General cardiology, preventive care, cardiac risk assessment',
                'equipment_list' => ['ECG', 'Echo', 'Treadmill Test', 'Holter Monitor'],
                'accreditation' => 'PMC Registered',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => false,
            ],

            // Rehabilitation Centers in Pakistan
            [
                'name' => 'Cardiac Rehabilitation Center - Lahore',
                'facility_type' => 'rehabilitation_center',
                'address' => 'Model Town',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 42 35165678',
                'about' => 'Specialized cardiac rehabilitation facility offering supervised exercise programs, dietary counseling, and psychological support for heart patients.',
                'specialization_focus' => 'Post-MI rehabilitation, post-surgery recovery, lifestyle modification',
                'equipment_list' => ['Exercise Monitoring', 'ECG Telemetry', 'Treadmill', 'Cycle Ergometer'],
                'accreditation' => null,
                'home_service_available' => true,
                'online_reports' => true,
                'emergency_services' => false,
            ],

            // Medical Laboratory
            [
                'name' => 'Cardio Diagnostics Lab',
                'facility_type' => 'laboratory',
                'address' => 'Satellite Town',
                'city' => 'Rawalpindi',
                'state' => 'Punjab',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 51 4567890',
                'about' => 'Specialized cardiac laboratory offering comprehensive cardiac biomarker testing, lipid profiles, and coagulation studies.',
                'specialization_focus' => 'Cardiac enzymes, troponin testing, BNP, lipid panels',
                'equipment_list' => ['Automated Chemistry Analyzer', 'Immunoassay System', 'Coagulation Analyzer'],
                'accreditation' => 'CAP Accredited',
                'home_service_available' => true,
                'online_reports' => true,
                'emergency_services' => false,
            ],

            // International - Dubai
            [
                'name' => 'Dubai Heart Center',
                'facility_type' => 'hospital',
                'address' => 'Al Khail Road',
                'city' => 'Dubai',
                'state' => 'Dubai',
                'country_id' => $countries['United Arab Emirates'] ?? null,
                'phone' => '+971 4 362 4000',
                'about' => 'International cardiac care center providing world-class cardiovascular services to patients from across the Middle East and South Asia.',
                'specialization_focus' => 'Complex cardiac surgery, TAVR, advanced electrophysiology',
                'equipment_list' => ['Hybrid Cath Lab', 'Robotic Surgery', 'Cardiac MRI', 'CT Scanner'],
                'accreditation' => 'JCI Accredited, DHA Licensed',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => true,
            ],

            // International - India
            [
                'name' => 'Fortis Escorts Heart Institute',
                'facility_type' => 'hospital',
                'address' => 'Okhla Road',
                'city' => 'New Delhi',
                'state' => 'Delhi',
                'country_id' => $countries['India'] ?? null,
                'phone' => '+91 11 4713 5000',
                'about' => 'Premier cardiac care hospital in India with advanced facilities for complex cardiac procedures and research.',
                'specialization_focus' => 'Adult & pediatric cardiac surgery, heart transplant, VAD',
                'equipment_list' => ['Multiple Cath Labs', 'Cardiac MRI', 'Hybrid OR', '3D Mapping System'],
                'accreditation' => 'JCI & NABH Accredited',
                'home_service_available' => false,
                'online_reports' => true,
                'emergency_services' => true,
            ],

            // Biomedical Services
            [
                'name' => 'CardioTech Biomedical Services',
                'facility_type' => 'biomedical_engineering',
                'address' => 'Industrial Area',
                'city' => 'Faisalabad',
                'state' => 'Punjab',
                'country_id' => $countries['Pakistan'] ?? null,
                'phone' => '+92 41 8765432',
                'about' => 'Specialized biomedical engineering services for cardiovascular equipment maintenance, calibration, and technical support.',
                'specialization_focus' => 'Cardiac equipment maintenance, cath lab support, pacemaker programming',
                'equipment_list' => ['Diagnostic Tools', 'Calibration Equipment', 'Spare Parts Inventory'],
                'accreditation' => null,
                'home_service_available' => true,
                'online_reports' => false,
                'emergency_services' => true,
            ],
        ];

        foreach ($clinics as $clinicData) {
            Clinic::create($clinicData);
        }

        $this->command->info('Healthcare services seeded successfully!');
        $this->command->info('Total clinics created: ' . count($clinics));
    }
}
