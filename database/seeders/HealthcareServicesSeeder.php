<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Clinic;
use App\Models\Country;

class HealthcareServicesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pakistan = Country::where('name', 'Pakistan')->first();
        $india = Country::where('name', 'India')->first();
        $usa = Country::where('name', 'United States')->first();
        $uk = Country::where('name', 'United Kingdom')->first();
        $uae = Country::where('name', 'United Arab Emirates')->first();
        $saudi = Country::where('name', 'Saudi Arabia')->first();

        $services = [
            // Hospitals
            [
                'name' => 'National Institute of Cardiovascular Diseases',
                'facility_type' => 'hospital',
                'address' => 'Rafiqui (H.J.) Shahrah-e-Faisal',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $pakistan?->id,
                'phone' => '+92-21-99201401',
                'about' => 'Leading cardiac care center in Pakistan with state-of-the-art facilities for cardiovascular treatment and research.',
                'specialization_focus' => 'Cardiovascular Surgery & Interventional Cardiology',
                'accreditation' => 'ISO 9001:2015',
                'emergency_services' => true,
            ],
            [
                'name' => 'Armed Forces Institute of Cardiology',
                'facility_type' => 'hospital',
                'address' => 'Main Mall Road',
                'city' => 'Rawalpindi',
                'state' => 'Punjab',
                'country_id' => $pakistan?->id,
                'phone' => '+92-51-9271011',
                'about' => 'Premier cardiac care facility providing comprehensive cardiovascular services.',
                'specialization_focus' => 'Advanced Cardiac Surgery & Critical Care',
                'accreditation' => 'ISO 15189, JCI',
                'emergency_services' => true,
            ],
            
            // Clinics
            [
                'name' => 'Heart & Vascular Clinic',
                'facility_type' => 'clinic',
                'address' => 'DHA Phase 5',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country_id' => $pakistan?->id,
                'phone' => '+92-42-35714601',
                'about' => 'Specialized outpatient cardiology clinic offering comprehensive heart care services.',
                'specialization_focus' => 'Preventive Cardiology & Heart Health',
                'online_reports' => true,
            ],
            [
                'name' => 'Dubai Cardiac Center',
                'facility_type' => 'clinic',
                'address' => 'Healthcare City',
                'city' => 'Dubai',
                'state' => 'Dubai',
                'country_id' => $uae?->id,
                'phone' => '+971-4-3629999',
                'about' => 'Modern cardiology clinic with international standards of care.',
                'specialization_focus' => 'Non-Invasive Cardiology',
                'accreditation' => 'JCI, DHA',
                'online_reports' => true,
            ],
            
            // Diagnostic Centers
            [
                'name' => 'Karachi Cardiac Diagnostics',
                'facility_type' => 'diagnostic_center',
                'address' => 'Clifton Block 5',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $pakistan?->id,
                'phone' => '+92-21-35837101',
                'about' => 'Comprehensive cardiac diagnostic services including stress tests, ECG, and Holter monitoring.',
                'specialization_focus' => 'Cardiac Diagnostics & Monitoring',
                'online_reports' => true,
            ],
            [
                'name' => 'Islamabad Heart Diagnostics',
                'facility_type' => 'diagnostic_center',
                'address' => 'F-7 Markaz',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'country_id' => $pakistan?->id,
                'phone' => '+92-51-2651234',
                'about' => 'Advanced diagnostic center specializing in cardiovascular testing and assessment.',
                'specialization_focus' => 'ECG, Echocardiography, Stress Testing',
                'accreditation' => 'ISO 15189',
                'online_reports' => true,
            ],
            
            // Imaging Centers
            [
                'name' => 'Advanced Cardiac Imaging Center',
                'facility_type' => 'imaging_center',
                'address' => 'Gulberg III',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country_id' => $pakistan?->id,
                'phone' => '+92-42-35760000',
                'about' => 'State-of-the-art cardiac imaging with CT angiography and cardiac MRI.',
                'specialization_focus' => 'Cardiac CT & MRI',
                'equipment_list' => ['128-Slice CT Scanner', 'Cardiac MRI', 'Nuclear Medicine'],
                'accreditation' => 'ACR, ISO 9001',
                'online_reports' => true,
            ],
            [
                'name' => 'Mumbai Heart Imaging',
                'facility_type' => 'imaging_center',
                'address' => 'Andheri West',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'country_id' => $india?->id,
                'phone' => '+91-22-26737373',
                'about' => 'Premier cardiac imaging facility with latest technology.',
                'specialization_focus' => 'Coronary CT Angiography',
                'equipment_list' => ['256-Slice CT', 'PET-CT'],
                'accreditation' => 'NABH',
                'online_reports' => true,
            ],
            
            // Medical Laboratories
            [
                'name' => 'Chughtai Lab - Cardiac Panel',
                'facility_type' => 'laboratory',
                'address' => 'Main Boulevard',
                'city' => 'Faisalabad',
                'state' => 'Punjab',
                'country_id' => $pakistan?->id,
                'phone' => '+92-41-8711911',
                'about' => 'Comprehensive cardiac biomarker testing and lipid profiles.',
                'specialization_focus' => 'Cardiac Biomarkers & Lipid Testing',
                'accreditation' => 'CAP, ISO 15189',
                'online_reports' => true,
                'home_service_available' => true,
            ],
            [
                'name' => 'Aga Khan Laboratory Services',
                'facility_type' => 'laboratory',
                'address' => 'Stadium Road',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $pakistan?->id,
                'phone' => '+92-21-34864819',
                'about' => 'Advanced laboratory services for cardiac health monitoring.',
                'specialization_focus' => 'Cardiac Enzymes & Coagulation Studies',
                'accreditation' => 'CAP, JCI',
                'online_reports' => true,
                'home_service_available' => true,
            ],
            
            // Rehabilitation Centers
            [
                'name' => 'Cardiac Rehabilitation Institute',
                'facility_type' => 'rehabilitation_center',
                'address' => 'Model Town',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country_id' => $pakistan?->id,
                'phone' => '+92-42-35165432',
                'about' => 'Specialized cardiac rehabilitation programs for post-surgery and heart disease patients.',
                'specialization_focus' => 'Post-Cardiac Surgery Rehabilitation',
            ],
            [
                'name' => 'Heart Recovery Center Riyadh',
                'facility_type' => 'rehabilitation_center',
                'address' => 'King Fahd Road',
                'city' => 'Riyadh',
                'state' => 'Riyadh',
                'country_id' => $saudi?->id,
                'phone' => '+966-11-4647272',
                'about' => 'Comprehensive cardiac rehabilitation with exercise physiology and nutrition counseling.',
                'specialization_focus' => 'Cardiac Exercise & Lifestyle Medicine',
                'accreditation' => 'CBAHI',
            ],
            
            // Physiotherapy Centers
            [
                'name' => 'CardioFit Physiotherapy',
                'facility_type' => 'physiotherapy_center',
                'address' => 'Bahria Town',
                'city' => 'Islamabad',
                'state' => 'ICT',
                'country_id' => $pakistan?->id,
                'phone' => '+92-51-5732100',
                'about' => 'Specialized physiotherapy for cardiac and respiratory patients.',
                'specialization_focus' => 'Cardiopulmonary Physiotherapy',
                'home_service_available' => true,
            ],
            [
                'name' => 'Heart Health Physio Clinic',
                'facility_type' => 'physiotherapy_center',
                'address' => 'Kensington',
                'city' => 'London',
                'state' => 'England',
                'country_id' => $uk?->id,
                'phone' => '+44-20-7946-0958',
                'about' => 'Expert physiotherapy services for cardiovascular health and recovery.',
                'specialization_focus' => 'Cardiac Rehabilitation Physiotherapy',
            ],
            
            // Biomedical Engineering Services
            [
                'name' => 'MedTech Solutions Pakistan',
                'facility_type' => 'biomedical_engineering',
                'address' => 'I.I. Chundrigar Road',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $pakistan?->id,
                'phone' => '+92-21-32416789',
                'about' => 'Biomedical equipment maintenance, calibration, and installation services for cardiac equipment.',
                'specialization_focus' => 'Cardiac Equipment Maintenance & Calibration',
                'equipment_list' => ['ECG Machines', 'Defibrillators', 'Patient Monitors', 'Ventilators'],
            ],
            [
                'name' => 'CardioTech Engineering Services',
                'facility_type' => 'biomedical_engineering',
                'address' => 'Liberty Market',
                'city' => 'Lahore',
                'state' => 'Punjab',
                'country_id' => $pakistan?->id,
                'phone' => '+92-42-37563210',
                'about' => 'Specialized in cardiac catheterization lab equipment and imaging systems.',
                'specialization_focus' => 'Cath Lab & Cardiac Imaging Systems',
                'equipment_list' => ['Cath Lab Systems', 'Angiography Units', 'IVUS Systems'],
            ],
            
            // Biomedical Sales & Distribution
            [
                'name' => 'HeartCare Medical Supplies',
                'facility_type' => 'biomedical_sales',
                'address' => 'Saddar',
                'city' => 'Rawalpindi',
                'state' => 'Punjab',
                'country_id' => $pakistan?->id,
                'phone' => '+92-51-5562233',
                'about' => 'Authorized distributor of leading cardiac equipment and devices.',
                'specialization_focus' => 'Cardiac Monitoring & Diagnostic Equipment',
                'equipment_list' => ['ECG Machines', 'Holter Monitors', 'BP Monitors', 'Pulse Oximeters'],
            ],
            [
                'name' => 'Global Cardiac Solutions',
                'facility_type' => 'biomedical_sales',
                'address' => 'Healthcare City',
                'city' => 'Dubai',
                'state' => 'Dubai',
                'country_id' => $uae?->id,
                'phone' => '+971-4-3751234',
                'about' => 'International supplier of cardiovascular equipment and medical devices.',
                'specialization_focus' => 'Advanced Cardiac Equipment Distribution',
                'equipment_list' => ['Cath Lab Equipment', 'ECMO Systems', 'Heart-Lung Machines'],
            ],
            
            // Medical Supplies & Disposables
            [
                'name' => 'Cardiac Supplies Pakistan',
                'facility_type' => 'medical_supplies',
                'address' => 'Industrial Area',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $pakistan?->id,
                'phone' => '+92-21-32564111',
                'about' => 'Supplier of cardiovascular disposables including stents, valves, and surgical supplies.',
                'specialization_focus' => 'Cardiac Disposables & Implants',
                'equipment_list' => ['Coronary Stents', 'Heart Valves', 'PTCA Balloons', 'Guide Wires', 'Introducers'],
            ],
            [
                'name' => 'MedSupply International',
                'facility_type' => 'medical_supplies',
                'address' => 'Queens',
                'city' => 'New York',
                'state' => 'NY',
                'country_id' => $usa?->id,
                'phone' => '+1-718-555-0123',
                'about' => 'Global supplier of cardiac surgery disposables and perfusion equipment.',
                'specialization_focus' => 'Oxygenators, Cardiac Surgery Supplies',
                'equipment_list' => ['Oxygenators', 'Arterial Filters', 'Cardioplegia Delivery', 'Cannulae', 'Sutures'],
            ],
            
            // Other (2 more services)
            [
                'name' => 'Telemedicine Cardiac Care',
                'facility_type' => 'other',
                'address' => 'Virtual',
                'city' => 'Karachi',
                'state' => 'Sindh',
                'country_id' => $pakistan?->id,
                'phone' => '+92-300-1234567',
                'about' => 'Remote cardiac consultation and monitoring services.',
                'specialization_focus' => 'Telecardiology & Remote Monitoring',
                'online_reports' => true,
            ],
            [
                'name' => 'Heart Health Research Center',
                'facility_type' => 'other',
                'address' => 'University Road',
                'city' => 'Peshawar',
                'state' => 'KPK',
                'country_id' => $pakistan?->id,
                'phone' => '+92-91-9216742',
                'about' => 'Cardiovascular research and clinical trials facility.',
                'specialization_focus' => 'Cardiovascular Research & Trials',
                'accreditation' => 'GCP, ISO 9001',
            ],
        ];

        foreach ($services as $service) {
            Clinic::create($service);
        }
        
        $this->command->info('Healthcare services seeded successfully!');
    }
}
