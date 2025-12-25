<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            // 1. General Cardiology
            [
                'name' => 'General Cardiology',
                'slug' => 'general-cardiology',
                'description' => 'Comprehensive resources on general cardiology including ischemic heart disease and heart failure',
                'icon' => 'heart',
                'sort_order' => 1,
                'children' => [
                    [
                        'name' => 'Ischemic Heart Disease',
                        'slug' => 'ischemic-heart-disease',
                        'description' => 'Resources on coronary artery disease, angina, and acute coronary syndromes',
                        'sort_order' => 1,
                        'children' => [
                            [
                                'name' => 'Stable Angina & ACS',
                                'slug' => 'stable-angina-acs',
                                'description' => 'Management of stable angina and acute coronary syndromes',
                                'sort_order' => 1,
                            ],
                            [
                                'name' => 'STEMI/NSTEMI Management',
                                'slug' => 'stemi-nstemi-management',
                                'description' => 'Acute MI diagnosis and treatment protocols',
                                'sort_order' => 2,
                            ],
                        ],
                    ],
                    [
                        'name' => 'Heart Failure & Cardiomyopathy',
                        'slug' => 'heart-failure-cardiomyopathy',
                        'description' => 'Heart failure management and cardiomyopathy resources',
                        'sort_order' => 2,
                        'children' => [
                            [
                                'name' => 'Acute & Chronic Heart Failure',
                                'slug' => 'acute-chronic-heart-failure',
                                'description' => 'Management strategies for acute and chronic HF',
                                'sort_order' => 1,
                            ],
                            [
                                'name' => 'Advanced Heart Failure & Transplant',
                                'slug' => 'advanced-heart-failure-transplant',
                                'description' => 'Advanced HF therapies, VAD, and heart transplantation',
                                'sort_order' => 2,
                            ],
                        ],
                    ],
                ],
            ],

            // 2. Interventional Cardiology
            [
                'name' => 'Interventional Cardiology',
                'slug' => 'interventional-cardiology',
                'description' => 'Resources on coronary and structural heart interventions',
                'icon' => 'stethoscope',
                'sort_order' => 2,
                'children' => [
                    [
                        'name' => 'Coronary Interventions',
                        'slug' => 'coronary-interventions',
                        'description' => 'PCI, stenting, and complex coronary procedures',
                        'sort_order' => 1,
                        'children' => [
                            [
                                'name' => 'PCI, Stenting & Complex Lesions',
                                'slug' => 'pci-stenting-complex-lesions',
                                'description' => 'Percutaneous coronary interventions and complex cases',
                                'sort_order' => 1,
                            ],
                        ],
                    ],
                    [
                        'name' => 'Structural Interventions',
                        'slug' => 'structural-interventions',
                        'description' => 'TAVR, valve repairs, and structural heart procedures',
                        'sort_order' => 2,
                        'children' => [
                            [
                                'name' => 'TAVR, MitraClip & Septal Closures',
                                'slug' => 'tavr-mitraclip-septal-closures',
                                'description' => 'Transcatheter valve therapies and defect closures',
                                'sort_order' => 1,
                            ],
                        ],
                    ],
                ],
            ],

            // 3. Cardiac Surgery
            [
                'name' => 'Cardiac Surgery',
                'slug' => 'cardiac-surgery',
                'description' => 'Surgical techniques and perioperative care in cardiac surgery',
                'icon' => 'user-md',
                'sort_order' => 3,
                'children' => [
                    [
                        'name' => 'CABG & Coronary Surgery',
                        'slug' => 'cabg-coronary-surgery',
                        'description' => 'Coronary artery bypass grafting and related procedures',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Valve & Aortic Surgery',
                        'slug' => 'valve-aortic-surgery',
                        'description' => 'Valve repair/replacement and aortic surgery',
                        'sort_order' => 2,
                    ],
                ],
            ],

            // 4. Electrophysiology
            [
                'name' => 'Electrophysiology',
                'slug' => 'electrophysiology',
                'description' => 'Cardiac arrhythmias, ablation procedures, and device therapy',
                'icon' => 'heartbeat',
                'sort_order' => 4,
                'children' => [
                    [
                        'name' => 'Arrhythmias & Ablation',
                        'slug' => 'arrhythmias-ablation',
                        'description' => 'Diagnosis and ablation of cardiac arrhythmias',
                        'sort_order' => 1,
                        'children' => [
                            [
                                'name' => 'AFib, VT & SVT Management',
                                'slug' => 'afib-vt-svt-management',
                                'description' => 'Management of atrial and ventricular arrhythmias',
                                'sort_order' => 1,
                            ],
                        ],
                    ],
                    [
                        'name' => 'Cardiac Devices',
                        'slug' => 'cardiac-devices',
                        'description' => 'Implantable cardiac devices and programming',
                        'sort_order' => 2,
                        'children' => [
                            [
                                'name' => 'Pacemakers, ICDs & CRT',
                                'slug' => 'pacemakers-icds-crt',
                                'description' => 'Device implantation, programming, and follow-up',
                                'sort_order' => 1,
                            ],
                        ],
                    ],
                ],
            ],

            // 5. Cardiac Imaging
            [
                'name' => 'Cardiac Imaging',
                'slug' => 'cardiac-imaging',
                'description' => 'Diagnostic imaging modalities in cardiovascular medicine',
                'icon' => 'image',
                'sort_order' => 5,
                'children' => [
                    [
                        'name' => 'Echocardiography',
                        'slug' => 'echocardiography',
                        'description' => 'Transthoracic, transesophageal, and stress echocardiography',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Advanced Imaging (CT, MRI, Nuclear)',
                        'slug' => 'advanced-imaging-ct-mri-nuclear',
                        'description' => 'Cardiac CT, MRI, and nuclear cardiology imaging',
                        'sort_order' => 2,
                    ],
                ],
            ],

            // 6. Pediatric & Congenital
            [
                'name' => 'Pediatric & Congenital',
                'slug' => 'pediatric-congenital',
                'description' => 'Congenital heart disease and pediatric cardiology',
                'icon' => 'child',
                'sort_order' => 6,
                'children' => [
                    [
                        'name' => 'Congenital Heart Disease',
                        'slug' => 'congenital-heart-disease',
                        'description' => 'Diagnosis and management of congenital cardiac defects',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Pediatric Cardiac Surgery',
                        'slug' => 'pediatric-cardiac-surgery',
                        'description' => 'Surgical correction of congenital heart defects',
                        'sort_order' => 2,
                    ],
                ],
            ],

            // 7. Cardiac Anesthesia & Critical Care
            [
                'name' => 'Cardiac Anesthesia & Critical Care',
                'slug' => 'cardiac-anesthesia-critical-care',
                'description' => 'Perioperative anesthesia and intensive care for cardiac patients',
                'icon' => 'hospital',
                'sort_order' => 7,
                'children' => [
                    [
                        'name' => 'Cardiac Anesthesia',
                        'slug' => 'cardiac-anesthesia',
                        'description' => 'Anesthetic management for cardiac procedures',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'ICU & Perioperative Care',
                        'slug' => 'icu-perioperative-care',
                        'description' => 'Critical care and perioperative management',
                        'sort_order' => 2,
                    ],
                ],
            ],

            // 8. Guidelines & Protocols
            [
                'name' => 'Guidelines & Protocols',
                'slug' => 'guidelines-protocols',
                'description' => 'Clinical practice guidelines and management protocols',
                'icon' => 'file-medical',
                'sort_order' => 8,
                'children' => [
                    [
                        'name' => 'Clinical Guidelines',
                        'slug' => 'clinical-guidelines',
                        'description' => 'ACC/AHA, ESC, and other international guidelines',
                        'sort_order' => 1,
                    ],
                    [
                        'name' => 'Management Protocols',
                        'slug' => 'management-protocols',
                        'description' => 'Emergency, ICU, and perioperative protocols',
                        'sort_order' => 2,
                    ],
                ],
            ],
        ];

        $this->createCategories($categories);

        $this->command->info('Categories seeded successfully!');
        $this->command->info('Created 8 main categories with subcategories');
    }

    /**
     * Recursively create categories with their children
     */
    private function createCategories($categories, $parentId = null, $level = 1)
    {
        foreach ($categories as $categoryData) {
            $children = $categoryData['children'] ?? [];
            unset($categoryData['children']);

            $category = Category::updateOrCreate(
                ['slug' => $categoryData['slug']],
                array_merge($categoryData, ['parent_id' => $parentId])
            );

            $this->command->info("{'  ' * ($level - 1)}├─ {$category->name}");

            if (!empty($children)) {
                $this->createCategories($children, $category->id, $level + 1);
            }
        }
    }
}
