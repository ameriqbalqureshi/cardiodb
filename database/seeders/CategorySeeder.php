<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cardiology Categories
        $cardiology = Category::create([
            'name' => 'Cardiology',
            'slug' => 'cardiology',
            'description' => 'Cardiovascular medicine and cardiac care resources',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $cardiology->id,
            'name' => 'Interventional Cardiology',
            'slug' => 'interventional-cardiology',
            'description' => 'Catheter-based treatments and procedures',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $cardiology->id,
            'name' => 'Electrophysiology',
            'slug' => 'electrophysiology',
            'description' => 'Heart rhythm and electrical system disorders',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $cardiology->id,
            'name' => 'Heart Failure',
            'slug' => 'heart-failure',
            'description' => 'Heart failure management and treatment',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Research & Studies
        $research = Category::create([
            'name' => 'Research & Studies',
            'slug' => 'research-studies',
            'description' => 'Clinical trials, research papers, and medical studies',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $research->id,
            'name' => 'Clinical Trials',
            'slug' => 'clinical-trials',
            'description' => 'Clinical trial results and protocols',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $research->id,
            'name' => 'Case Reports',
            'slug' => 'case-reports',
            'description' => 'Individual patient case studies',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Education & Training
        $education = Category::create([
            'name' => 'Education & Training',
            'slug' => 'education-training',
            'description' => 'Educational materials and training resources',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $education->id,
            'name' => 'Textbooks',
            'slug' => 'textbooks',
            'description' => 'Medical textbooks and reference materials',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $education->id,
            'name' => 'Presentations',
            'slug' => 'presentations',
            'description' => 'Conference and educational presentations',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $education->id,
            'name' => 'Guidelines',
            'slug' => 'guidelines',
            'description' => 'Clinical practice guidelines and protocols',
            'sort_order' => 3,
            'is_active' => true,
        ]);

        // Imaging & Diagnostics
        $imaging = Category::create([
            'name' => 'Imaging & Diagnostics',
            'slug' => 'imaging-diagnostics',
            'description' => 'Medical imaging and diagnostic procedures',
            'sort_order' => 4,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $imaging->id,
            'name' => 'Echocardiography',
            'slug' => 'echocardiography',
            'description' => 'Cardiac ultrasound imaging',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $imaging->id,
            'name' => 'Cardiac CT & MRI',
            'slug' => 'cardiac-ct-mri',
            'description' => 'Advanced cardiac imaging techniques',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Surgical Procedures
        $surgery = Category::create([
            'name' => 'Surgical Procedures',
            'slug' => 'surgical-procedures',
            'description' => 'Cardiac and vascular surgical techniques',
            'sort_order' => 5,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $surgery->id,
            'name' => 'CABG',
            'slug' => 'cabg',
            'description' => 'Coronary artery bypass grafting',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        Category::create([
            'parent_id' => $surgery->id,
            'name' => 'Valve Surgery',
            'slug' => 'valve-surgery',
            'description' => 'Heart valve repair and replacement',
            'sort_order' => 2,
            'is_active' => true,
        ]);

        // Conference Materials
        Category::create([
            'name' => 'Conference Materials',
            'slug' => 'conference-materials',
            'description' => 'Posters, abstracts, and conference proceedings',
            'sort_order' => 6,
            'is_active' => true,
        ]);

        // Patient Education
        Category::create([
            'name' => 'Patient Education',
            'slug' => 'patient-education',
            'description' => 'Patient information and educational materials',
            'sort_order' => 7,
            'is_active' => true,
        ]);

        $this->command->info('Categories seeded successfully!');
    }
}
