<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Profile;
use App\Models\ProfessionalRole;
use App\Models\Specialty;
use App\Models\Clinic;
use App\Models\Country;
use App\Models\Connection;
use Illuminate\Support\Facades\Hash;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $professionalRoles = ProfessionalRole::all();
        $specialties = Specialty::all();
        $clinics = Clinic::all();
        $countries = Country::whereIn('name', ['Pakistan', 'India', 'United Arab Emirates', 'Saudi Arabia'])->get();

        $users = [
            [
                'name' => 'Dr. Ahmed Hassan',
                'email' => 'ahmed.hassan@cardiodb.test',
                'role' => 'Cardiac Surgeon',
                'city' => 'Karachi',
                'country' => 'Pakistan',
                'specialties' => ['Coronary Artery Bypass Grafting (CABG)', 'Valve Surgery (Repair/Replacement)', 'Minimally Invasive Cardiac Surgery (MICS)'],
                'experience' => 15,
                'designation' => 'Senior Cardiac Surgeon',
            ],
            [
                'name' => 'Dr. Fatima Malik',
                'email' => 'fatima.malik@cardiodb.test',
                'role' => 'Interventional Cardiologist',
                'city' => 'Lahore',
                'country' => 'Pakistan',
                'specialties' => ['Percutaneous Coronary Intervention (PCI/Angioplasty)', 'Coronary Angiography', 'Transcatheter Aortic Valve Replacement (TAVR)'],
                'experience' => 12,
                'designation' => 'Consultant Interventional Cardiologist',
            ],
            [
                'name' => 'Dr. Muhammad Raza',
                'email' => 'muhammad.raza@cardiodb.test',
                'role' => 'Cardiac Electrophysiologist',
                'city' => 'Islamabad',
                'country' => 'Pakistan',
                'specialties' => ['Cardiac Electrophysiology', 'Ablation Procedures (AFib, VT, SVT)', 'Pacemaker Implantation'],
                'experience' => 10,
                'designation' => 'Electrophysiology Specialist',
            ],
            [
                'name' => 'Dr. Ayesha Khan',
                'email' => 'ayesha.khan@cardiodb.test',
                'role' => 'Pediatric Cardiac Surgeon',
                'city' => 'Rawalpindi',
                'country' => 'Pakistan',
                'specialties' => ['Pediatric Cardiac Surgery', 'Congenital Heart Surgery', 'Minimally Invasive Cardiac Surgery (MICS)'],
                'experience' => 8,
                'designation' => 'Pediatric Cardiac Surgeon',
            ],
            [
                'name' => 'Dr. Imran Ali',
                'email' => 'imran.ali@cardiodb.test',
                'role' => 'General Cardiologist',
                'city' => 'Peshawar',
                'country' => 'Pakistan',
                'specialties' => ['Echocardiography (TTE/TEE)', 'Stress Echocardiography', 'Heart Failure Management'],
                'experience' => 14,
                'designation' => 'Senior Cardiologist',
            ],
            [
                'name' => 'Nurse Sarah Ahmed',
                'email' => 'sarah.ahmed@cardiodb.test',
                'role' => 'Cardiac Nurse Specialist',
                'city' => 'Karachi',
                'country' => 'Pakistan',
                'specialties' => ['Heart Failure Management', 'Cardiac Rehabilitation'],
                'experience' => 7,
                'designation' => 'Head Nurse - CCU',
            ],
            [
                'name' => 'Dr. Zainab Qureshi',
                'email' => 'zainab.qureshi@cardiodb.test',
                'role' => 'Cardiac Imaging Specialist',
                'city' => 'Lahore',
                'country' => 'Pakistan',
                'specialties' => ['Cardiac CT/CT Angiography', 'Cardiac MRI', 'Echocardiography (TTE/TEE)'],
                'experience' => 9,
                'designation' => 'Consultant Radiologist',
            ],
            [
                'name' => 'Dr. Rashid Mahmood',
                'email' => 'rashid.mahmood@cardiodb.test',
                'role' => 'Cardiac Anesthesiologist',
                'city' => 'Karachi',
                'country' => 'Pakistan',
                'specialties' => ['Coronary Artery Bypass Grafting (CABG)', 'Valve Surgery (Repair/Replacement)'],
                'experience' => 11,
                'designation' => 'Senior Anesthesiologist',
            ],
            [
                'name' => 'Ali Khan',
                'email' => 'ali.khan@cardiodb.test',
                'role' => 'Cardiac Perfusionist',
                'city' => 'Rawalpindi',
                'country' => 'Pakistan',
                'specialties' => ['Coronary Artery Bypass Grafting (CABG)', 'Heart Transplantation'],
                'experience' => 6,
                'designation' => 'Chief Perfusionist',
            ],
            [
                'name' => 'Dr. Mehwish Akhtar',
                'email' => 'mehwish.akhtar@cardiodb.test',
                'role' => 'Cardiac Rehabilitation Specialist',
                'city' => 'Lahore',
                'country' => 'Pakistan',
                'specialties' => ['Cardiac Rehabilitation', 'Preventive Cardiology', 'Sports Cardiology'],
                'experience' => 5,
                'designation' => 'Rehabilitation Physician',
            ],
            [
                'name' => 'Dr. Khalid Sheikh',
                'email' => 'khalid.sheikh@cardiodb.test',
                'role' => 'Cardiac Surgeon',
                'city' => 'Dubai',
                'country' => 'United Arab Emirates',
                'specialties' => ['Aortic Surgery', 'Thoracic Aortic Surgery', 'Valve Surgery (Repair/Replacement)'],
                'experience' => 18,
                'designation' => 'Head of Cardiac Surgery',
            ],
            [
                'name' => 'Dr. Priya Sharma',
                'email' => 'priya.sharma@cardiodb.test',
                'role' => 'Interventional Cardiologist',
                'city' => 'New Delhi',
                'country' => 'India',
                'specialties' => ['Percutaneous Coronary Intervention (PCI/Angioplasty)', 'Structural Heart Interventions', 'MitraClip/Transcatheter Mitral Valve Repair'],
                'experience' => 13,
                'designation' => 'Director - Interventional Cardiology',
            ],
            [
                'name' => 'Amir Hussain',
                'email' => 'amir.hussain@cardiodb.test',
                'role' => 'Cardiac Physiotherapist',
                'city' => 'Karachi',
                'country' => 'Pakistan',
                'specialties' => ['Cardiac Rehabilitation'],
                'experience' => 4,
                'designation' => 'Senior Physiotherapist',
            ],
            [
                'name' => 'Dr. Sana Rehman',
                'email' => 'sana.rehman@cardiodb.test',
                'role' => 'Echocardiography Technician',
                'city' => 'Islamabad',
                'country' => 'Pakistan',
                'specialties' => ['Echocardiography (TTE/TEE)', 'Stress Echocardiography'],
                'experience' => 6,
                'designation' => 'Lead Echo Technician',
            ],
            [
                'name' => 'Muhammad Farooq',
                'email' => 'muhammad.farooq@cardiodb.test',
                'role' => 'Biomedical Engineer',
                'city' => 'Faisalabad',
                'country' => 'Pakistan',
                'specialties' => [],
                'experience' => 8,
                'designation' => 'Senior Biomedical Engineer',
            ],
            [
                'name' => 'Dr. Nadia Aziz',
                'email' => 'nadia.aziz@cardiodb.test',
                'role' => 'Nuclear Cardiologist',
                'city' => 'Lahore',
                'country' => 'Pakistan',
                'specialties' => ['Nuclear Cardiology/SPECT/PET', 'Myocardial Perfusion Imaging'],
                'experience' => 10,
                'designation' => 'Consultant Nuclear Medicine',
            ],
            [
                'name' => 'Dr. Tariq Jameel',
                'email' => 'tariq.jameel@cardiodb.test',
                'role' => 'Heart Failure Specialist',
                'city' => 'Karachi',
                'country' => 'Pakistan',
                'specialties' => ['Heart Failure Management', 'Advanced Heart Failure & Transplant Cardiology', 'Mechanical Circulatory Support'],
                'experience' => 16,
                'designation' => 'Director - Heart Failure Program',
            ],
            [
                'name' => 'Nurse Hina Abbas',
                'email' => 'hina.abbas@cardiodb.test',
                'role' => 'Cardiac Cath Lab Nurse',
                'city' => 'Lahore',
                'country' => 'Pakistan',
                'specialties' => ['Percutaneous Coronary Intervention (PCI/Angioplasty)', 'Coronary Angiography'],
                'experience' => 5,
                'designation' => 'Cath Lab Coordinator',
            ],
            [
                'name' => 'Dr. Salman Khan',
                'email' => 'salman.khan@cardiodb.test',
                'role' => 'Preventive Cardiologist',
                'city' => 'Riyadh',
                'country' => 'Saudi Arabia',
                'specialties' => ['Preventive Cardiology', 'Lipid Management', 'Cardiac Risk Assessment'],
                'experience' => 9,
                'designation' => 'Preventive Cardiology Consultant',
            ],
            [
                'name' => 'Dr. Maria Ali',
                'email' => 'maria.ali@cardiodb.test',
                'role' => 'Adult Congenital Heart Disease Specialist',
                'city' => 'Islamabad',
                'country' => 'Pakistan',
                'specialties' => ['Adult Congenital Heart Disease', 'Congenital Heart Surgery'],
                'experience' => 11,
                'designation' => 'ACHD Specialist',
            ],
        ];

        $createdUsers = [];
        
        foreach ($users as $index => $userData) {
            // Find professional role
            $professionalRole = $professionalRoles->firstWhere('name', $userData['role']);
            
            // Create or find user
            $user = User::firstOrCreate(
                ['email' => $userData['email']],
                [
                    'name' => $userData['name'],
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'professional_role_id' => $professionalRole ? $professionalRole->id : null,
                ]
            );

            // Assign user role if not already assigned
            if (!$user->hasRole('user')) {
                $user->assignRole('user');
            }

            // Create or update profile
            $country = $countries->firstWhere('name', $userData['country']);
            $profile = Profile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'display_name' => $userData['name'],
                    'designation' => $userData['designation'],
                    'experience_years' => $userData['experience'],
                    'city' => $userData['city'],
                    'country_id' => $country ? $country->id : null,
                    'about' => "Experienced {$userData['role']} with {$userData['experience']} years of clinical experience in cardiovascular medicine.",
                    'profile_score' => rand(60, 95),
                ]
            );

            // Attach specialties (sync to avoid duplicates)
            if (!empty($userData['specialties'])) {
                $userSpecialties = $specialties->whereIn('name', $userData['specialties']);
                $user->specialties()->sync($userSpecialties->pluck('id'));
            }

            // Attach to clinics (sync to avoid duplicates)
            if ($clinics->count() > 0) {
                $randomClinics = $clinics->random(min(rand(1, 3), $clinics->count()));
                $user->clinics()->sync($randomClinics->pluck('id'));
            }

            $createdUsers[] = $user;
        }

        // Create network connections between users
        $this->createNetworkConnections($createdUsers);

        $this->command->info('Users seeded successfully!');
        $this->command->info('Total users created: ' . count($createdUsers));
        $this->command->info('Network connections established between users');
    }

    /**
     * Create network connections between users
     */
    private function createNetworkConnections($users)
    {
        $connectionCount = 0;

        foreach ($users as $index => $user) {
            // Each user connects with 3-8 other users
            $numberOfConnections = rand(3, 8);
            
            // Get random users to connect with (excluding self and existing connections)
            $potentialConnections = collect($users)->filter(function($otherUser) use ($user) {
                return $otherUser->id !== $user->id;
            })->shuffle()->take($numberOfConnections);

            foreach ($potentialConnections as $connectedUser) {
                // Check if connection already exists (in either direction)
                $existsForward = Connection::where('requester_id', $user->id)
                    ->where('recipient_id', $connectedUser->id)
                    ->exists();
                
                $existsBackward = Connection::where('requester_id', $connectedUser->id)
                    ->where('recipient_id', $user->id)
                    ->exists();

                if (!$existsForward && !$existsBackward) {
                    // Create connection (accepted status)
                    Connection::create([
                        'requester_id' => $user->id,
                        'recipient_id' => $connectedUser->id,
                        'status' => 'accepted',
                        'accepted_at' => now(),
                    ]);

                    $connectionCount++;
                }
            }
        }

        $this->command->info("Created {$connectionCount} connection records");
    }
}
