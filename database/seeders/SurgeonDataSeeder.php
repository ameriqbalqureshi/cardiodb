<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Profile;
use App\Models\Clinic;
use App\Models\Specialty;
use App\Models\Country;
use App\Models\Post;
use App\Models\Connection;
use App\Models\ProfessionalRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class SurgeonDataSeeder extends Seeder
{
    /**
     * Get professional role ID by slug
     */
    private function getRoleId(string $slug): ?int
    {
        static $roles = null;
        
        if ($roles === null) {
            $roles = ProfessionalRole::pluck('id', 'slug');
        }
        
        return $roles->get($slug);
    }

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $userRole = Role::firstOrCreate(['name' => 'user']);
        $clinics = Clinic::all();
        $specialties = Specialty::all();
        $countries = Country::all();

        if ($clinics->isEmpty() || $specialties->isEmpty() || $countries->isEmpty()) {
            $this->command->error('Please run CountriesTableSeeder, SpecialtiesTableSeeder and ClinicsTableSeeder first!');
            return;
        }

        // Get specific countries for surgeons
        $usa = $countries->where('code', 'USA')->first();
        $uk = $countries->where('code', 'GBR')->first();
        $india = $countries->where('code', 'IND')->first();
        $uae = $countries->where('code', 'ARE')->first();
        $spain = $countries->where('code', 'ESP')->first();
        $australia = $countries->where('code', 'AUS')->first();
        $japan = $countries->where('code', 'JPN')->first();

        // Sample surgeon data
        $surgeons = [
            [
                'name' => 'Dr. Sarah Johnson',
                'email' => 'sarah.johnson@cardiodb.com',
                'professional_role_slug' => 'surgeon',
                'display_name' => 'Dr. Sarah M. Johnson',
                'designation' => 'Chief of Cardiac Surgery',
                'experience_years' => 18,
                'about' => 'Specialized in minimally invasive cardiac procedures with over 18 years of experience. Published researcher in valve replacement techniques.',
                'city' => 'Boston',
                'state' => 'Massachusetts',
                'country_id' => $usa?->id,
                'personal_phone' => '+1-617-555-0101',
            ],
            [
                'name' => 'Dr. Michael Chen',
                'email' => 'michael.chen@cardiodb.com',
                'professional_role_slug' => 'cardiologist',
                'display_name' => 'Prof. Michael Chen, MD',
                'designation' => 'Professor of Cardiology',
                'experience_years' => 25,
                'about' => 'Leading expert in congenital heart defect diagnosis and non-surgical interventions. Former president of the American College of Cardiology.',
                'city' => 'San Francisco',
                'state' => 'California',
                'country_id' => $usa?->id,
                'personal_phone' => '+1-415-555-0102',
            ],
            [
                'name' => 'Dr. Priya Sharma',
                'email' => 'priya.sharma@cardiodb.com',
                'professional_role_slug' => 'surgeon',
                'display_name' => 'Dr. Priya Sharma',
                'designation' => 'Consultant Cardiac Surgeon',
                'experience_years' => 12,
                'about' => 'Specializes in coronary artery bypass grafting and heart transplantation. Active in medical education and training programs.',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'country_id' => $india?->id,
                'personal_phone' => '+91-22-555-0103',
            ],
            [
                'name' => 'Maria Rodriguez',
                'email' => 'maria.rodriguez@cardiodb.com',
                'professional_role_slug' => 'cardiac_perfusionist',
                'display_name' => 'Maria Rodriguez, CCP',
                'designation' => 'Chief Perfusionist',
                'experience_years' => 14,
                'about' => 'Certified Clinical Perfusionist with expertise in cardiac bypass operations and ECMO management.',
                'city' => 'Houston',
                'state' => 'Texas',
                'country_id' => $usa?->id,
                'personal_phone' => '+1-713-555-0104',
            ],
            [
                'name' => 'Dr. Emily Watson',
                'email' => 'emily.watson@cardiodb.com',
                'professional_role_slug' => 'surgeon',
                'display_name' => 'Dr. Emily Watson, FRCS',
                'designation' => 'Senior Cardiac Surgeon',
                'experience_years' => 15,
                'about' => 'Expert in pediatric cardiac surgery with focus on complex congenital heart diseases. Published over 50 research papers.',
                'city' => 'London',
                'state' => 'England',
                'country_id' => $uk?->id,
                'personal_phone' => '+44-20-555-0105',
            ],
            [
                'name' => 'Dr. Ahmed Hassan',
                'email' => 'ahmed.hassan@cardiodb.com',
                'professional_role_slug' => 'cardiac_anesthetist',
                'display_name' => 'Dr. Ahmed Hassan',
                'designation' => 'Chief Cardiac Anesthetist',
                'experience_years' => 22,
                'about' => 'Internationally recognized expert in cardiac anesthesia with focus on high-risk cardiac procedures and ECMO management.',
                'city' => 'Dubai',
                'state' => 'Dubai',
                'country_id' => $uae?->id,
                'personal_phone' => '+971-4-555-0106',
            ],
            [
                'name' => 'Jennifer Thompson',
                'email' => 'jennifer.thompson@cardiodb.com',
                'professional_role_slug' => 'critical_care_nurse',
                'display_name' => 'Jennifer Thompson, RN, CCRN',
                'designation' => 'Cardiac ICU Nurse Specialist',
                'experience_years' => 10,
                'about' => 'Certified Critical Care Nurse specializing in post-operative cardiac care and hemodynamic monitoring.',
                'city' => 'Chicago',
                'state' => 'Illinois',
                'country_id' => $usa?->id,
                'personal_phone' => '+1-312-555-0107',
            ],
            [
                'name' => 'Laura Martinez',
                'email' => 'laura.martinez@cardiodb.com',
                'professional_role_slug' => 'scrub_nurse',
                'display_name' => 'Laura Martinez, RN',
                'designation' => 'Senior Cardiac Scrub Nurse',
                'experience_years' => 16,
                'about' => 'Experienced scrub nurse specializing in cardiac and thoracic surgery. Expert in minimally invasive procedures.',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'country_id' => $india?->id,
                'personal_phone' => '+91-11-555-0108',
            ],
            [
                'name' => 'Dr. Maria Garcia',
                'email' => 'maria.garcia@cardiodb.com',
                'professional_role_slug' => 'intensivist',
                'display_name' => 'Dr. Maria Garcia',
                'designation' => 'Cardiac Intensive Care Physician',
                'experience_years' => 19,
                'about' => 'Board certified intensivist specializing in cardiac critical care and mechanical circulatory support.',
                'city' => 'Barcelona',
                'state' => 'Catalonia',
                'country_id' => $spain?->id,
                'personal_phone' => '+34-93-555-0109',
            ],
            [
                'name' => 'Dr. Robert Taylor',
                'email' => 'robert.taylor@cardiodb.com',
                'professional_role_slug' => 'surgeon',
                'display_name' => 'Dr. Robert J. Taylor',
                'designation' => 'Cardiothoracic Surgeon',
                'experience_years' => 8,
                'about' => 'Young and dynamic surgeon specializing in mitral valve repair and minimally invasive procedures.',
                'city' => 'Sydney',
                'state' => 'New South Wales',
                'country_id' => $australia?->id,
                'personal_phone' => '+61-2-555-0110',
            ],
            [
                'name' => 'Dr. Yuki Tanaka',
                'email' => 'yuki.tanaka@cardiodb.com',
                'professional_role_slug' => 'cardiac_physiologist',
                'display_name' => 'Dr. Yuki Tanaka',
                'designation' => 'Cardiac Physiologist',
                'experience_years' => 14,
                'about' => 'Renowned expert in echocardiography, stress testing, and cardiac imaging for surgical planning.',
                'city' => 'Tokyo',
                'state' => 'Tokyo',
                'country_id' => $japan?->id,
                'personal_phone' => '+81-3-555-0111',
            ],
            [
                'name' => 'Dr. David Brown',
                'email' => 'david.brown@cardiodb.com',
                'professional_role_slug' => 'surgeon',
                'display_name' => 'Dr. David M. Brown',
                'designation' => 'Attending Cardiac Surgeon',
                'experience_years' => 11,
                'about' => 'Focuses on transcatheter valve interventions and hybrid cardiac procedures with excellent patient outcomes.',
                'city' => 'New York',
                'state' => 'New York',
                'country_id' => $usa?->id,
                'personal_phone' => '+1-212-555-0112',
            ],
        ];

        $createdUsers = [];

        foreach ($surgeons as $surgeonData) {
            // Get professional role ID
            $professionalRoleId = $this->getRoleId($surgeonData['professional_role_slug'] ?? 'surgeon');
            
            // Create user
            $user = User::create([
                'name' => $surgeonData['name'],
                'email' => $surgeonData['email'],
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'professional_role_id' => $professionalRoleId,
            ]);

            $user->assignRole($userRole);

            // Attach clinic to user (many-to-many)
            $clinic = $clinics->random();
            $user->clinics()->attach($clinic->id);

            // Create profile
            $profile = Profile::create([
                'user_id' => $user->id,
                'display_name' => $surgeonData['display_name'],
                'designation' => $surgeonData['designation'],
                'experience_years' => $surgeonData['experience_years'],
                'about' => $surgeonData['about'],
                'city' => $surgeonData['city'],
                'state' => $surgeonData['state'],
                'country_id' => $surgeonData['country_id'],
                'personal_phone' => $surgeonData['personal_phone'],
                'is_verified' => true,
                'verification_status' => 'approved',
                'verification_notes' => 'Verified by admin during initial setup.',
            ]);

            // Assign 1-3 random specialties to user (many-to-many)
            $userSpecialties = $specialties->random(rand(1, 3));
            $user->specialties()->attach($userSpecialties->pluck('id'));

            $createdUsers[] = $user;

            $this->command->info("Created surgeon: {$user->name}");
        }

        // Create posts for each surgeon
        $postTypes = ['text', 'announcement', 'event', 'article'];
        $reactionTypes = ['like', 'insightful', 'helpful', 'interesting'];

        $postContents = [
            'Just completed a successful CABG procedure using minimally invasive techniques. Patient recovery is progressing well!',
            'Excited to share our latest research on valve replacement outcomes published in the Journal of Thoracic Surgery.',
            'Attending the International Cardiac Surgery Conference next month. Looking forward to networking with colleagues!',
            'Grateful for the opportunity to mentor the next generation of cardiac surgeons. Teaching is truly rewarding.',
            'Interesting case today - complex aortic dissection repair. Team collaboration was key to success.',
            'Celebrating 10 years in cardiac surgery! Thankful for all the patients who trusted me with their care.',
            'New minimally invasive technique showing promising results in our clinical trials. Excited about the future!',
            'Honored to be invited as a speaker at the upcoming cardiology symposium in Geneva.',
            'Our department just received accreditation for the advanced cardiac surgery program. Proud moment!',
            'Reflecting on a challenging case that reminded me why precision and patience are crucial in our field.',
            'Congratulations to our team for achieving excellent patient outcomes this quarter!',
            'Just published a paper on innovative approaches to congenital heart defect repairs.',
            'Looking forward to collaborating with international colleagues on multi-center research.',
            'Participated in a life-saving emergency surgery today. The teamwork was exemplary.',
            'Grateful for advancements in cardiac imaging that help us plan surgeries more effectively.',
        ];

        foreach ($createdUsers as $user) {
            // Create 2-4 posts per surgeon
            $numPosts = rand(2, 4);
            for ($i = 0; $i < $numPosts; $i++) {
                $post = Post::create([
                    'user_id' => $user->id,
                    'content' => $postContents[array_rand($postContents)],
                    'post_type' => $postTypes[array_rand($postTypes)],
                    'visibility' => rand(0, 10) > 2 ? 'public' : 'connections', // 80% public
                ]);

                // Add some reactions from other surgeons
                $reactors = collect($createdUsers)->where('id', '!=', $user->id)->random(rand(1, 5));
                foreach ($reactors as $reactor) {
                    $post->reactions()->create([
                        'user_id' => $reactor->id,
                        'reaction_type' => $reactionTypes[array_rand($reactionTypes)],
                    ]);
                }

                // Add some comments
                if (rand(0, 10) > 5) {
                    $commenters = collect($createdUsers)->where('id', '!=', $user->id)->random(rand(1, 3));
                    foreach ($commenters as $commenter) {
                        $post->comments()->create([
                            'user_id' => $commenter->id,
                            'content' => 'Great work! This is very informative and helpful for our practice.',
                        ]);
                    }
                }
            }
        }

        $this->command->info("Created posts with reactions and comments");

        // Create some connections between surgeons
        $connectionCount = 0;
        foreach ($createdUsers as $user) {
            // Connect with 3-6 random other surgeons
            $connectWith = collect($createdUsers)
                ->where('id', '!=', $user->id)
                ->random(rand(3, 6));

            foreach ($connectWith as $connection) {
                // Check if connection already exists
                $existing = Connection::where(function ($query) use ($user, $connection) {
                    $query->where('requester_id', $user->id)
                          ->where('recipient_id', $connection->id);
                })->orWhere(function ($query) use ($user, $connection) {
                    $query->where('requester_id', $connection->id)
                          ->where('recipient_id', $user->id);
                })->first();

                if (!$existing) {
                    Connection::create([
                        'requester_id' => $user->id,
                        'recipient_id' => $connection->id,
                        'status' => 'accepted',
                        'accepted_at' => now(),
                    ]);
                    $connectionCount++;
                }
            }
        }

        $this->command->info("Created {$connectionCount} connections between surgeons");
        $this->command->info("All surgeons are verified and ready!");
    }
}
