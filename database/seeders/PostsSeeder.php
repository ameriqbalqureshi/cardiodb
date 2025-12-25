<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\PostReaction;
use App\Models\PostComment;
use Illuminate\Support\Facades\DB;

class PostsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = User::whereHas('roles', function($q) {
            $q->where('name', 'user');
        })->get();

        if ($users->count() < 5) {
            $this->command->error('Not enough users found. Please run UsersSeeder first.');
            return;
        }

        $posts = [
            [
                'user_index' => 0,
                'content' => 'Excited to share that we successfully performed a complex CABG surgery today on a 62-year-old patient with triple vessel disease. The patient is recovering well in ICU. Teamwork makes the dream work! 🏥❤️',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 1,
                'content' => 'Just completed a challenging TAVR procedure using the latest transcatheter technology. Minimally invasive cardiac interventions are truly revolutionizing patient care. The future of cardiology is here! 💉',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 2,
                'content' => '📢 ANNOUNCEMENT: Our electrophysiology department is now offering advanced 3D mapping-guided ablation for complex arrhythmias. If you have patients with AFib or VT, feel free to refer them to our clinic.',
                'post_type' => 'announcement',
                'visibility' => 'public',
            ],
            [
                'user_index' => 3,
                'content' => 'Attended the International Pediatric Cardiology Conference today. Amazing presentations on latest advances in congenital heart surgery. Knowledge sharing is so important in our field! 📚',
                'post_type' => 'text',
                'visibility' => 'connections',
            ],
            [
                'user_index' => 4,
                'content' => '🎓 EVENT ALERT: Hosting a CME workshop on "Advanced Echocardiography Techniques" next month. Topics include: 3D echo, strain imaging, and TEE. Limited seats available!',
                'post_type' => 'event',
                'visibility' => 'public',
                'event_date' => now()->addMonth()->format('Y-m-d H:i:s'),
                'event_location' => 'Karachi Medical Center, Conference Hall',
            ],
            [
                'user_index' => 5,
                'content' => 'Today marks my 10th year as a cardiac nurse! Grateful for every patient I\'ve cared for and every life I\'ve helped save. This profession is more than a job - it\'s a calling. 💙',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 6,
                'content' => 'New research shows cardiac MRI is superior to CT for detecting myocardial fibrosis. Just published our findings in the latest journal. Link to full paper in comments. #CardiacImaging #Research',
                'post_type' => 'article',
                'visibility' => 'public',
            ],
            [
                'user_index' => 7,
                'content' => 'Performing cardiac anesthesia never gets routine. Every case teaches something new. Today\'s challenging case involved a patient with severe pulmonary hypertension undergoing mitral valve surgery.',
                'post_type' => 'text',
                'visibility' => 'connections',
            ],
            [
                'user_index' => 8,
                'content' => 'Our perfusion team successfully completed 15 CABG cases this week with excellent outcomes. Proud of our team\'s dedication and expertise! 🔬',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 9,
                'content' => '📢 IMPORTANT: Starting a new Cardiac Rehabilitation program at our center. Phase II & III rehab programs now available. Exercise is medicine! Contact us for patient referrals.',
                'post_type' => 'announcement',
                'visibility' => 'public',
            ],
            [
                'user_index' => 10,
                'content' => 'Incredible experience presenting at the Middle East Cardiac Surgery Symposium in Dubai. Met brilliant surgeons from around the world. International collaboration is key to advancing our field.',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 11,
                'content' => 'Just performed my 500th PCI procedure! Each intervention is a privilege and responsibility. Thank you to all my mentors and colleagues for their guidance throughout my career. 🙏',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 12,
                'content' => '🎯 EVENT: Free cardiac screening camp this weekend at City Hospital. We\'re offering ECG, BP monitoring, and cardiac risk assessment for the community. Healthcare is a right, not a privilege!',
                'post_type' => 'event',
                'visibility' => 'public',
                'event_date' => now()->addDays(5)->format('Y-m-d H:i:s'),
                'event_location' => 'City Hospital, Main Auditorium',
            ],
            [
                'user_index' => 13,
                'content' => 'Echo technicians are the unsung heroes of cardiology! Today we diagnosed a critical aortic stenosis that needed urgent intervention. Early detection saves lives. 🩺',
                'post_type' => 'text',
                'visibility' => 'connections',
            ],
            [
                'user_index' => 14,
                'content' => 'Upgraded our cath lab with the latest imaging equipment. The clarity and precision will significantly improve our interventional outcomes. Technology advancing healthcare! 🔧⚙️',
                'post_type' => 'announcement',
                'visibility' => 'public',
            ],
            [
                'user_index' => 15,
                'content' => 'Nuclear cardiology continues to evolve. PET imaging is now our gold standard for assessing myocardial viability. Fascinating case today - will share details in our next journal club.',
                'post_type' => 'text',
                'visibility' => 'connections',
            ],
            [
                'user_index' => 16,
                'content' => 'Heart failure management is advancing rapidly. New medications and device therapies are giving our patients better quality of life. Never give up on HF patients - there\'s always hope! 💚',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 17,
                'content' => 'Life in the cath lab is intense but incredibly rewarding. Today we assisted in a complex chronic total occlusion case. 4 hours of intense focus paid off with complete revascularization! 💪',
                'post_type' => 'text',
                'visibility' => 'public',
            ],
            [
                'user_index' => 18,
                'content' => '📚 ARTICLE: Published new guidelines on preventive cardiology in South Asian population. Focus on early lifestyle intervention and lipid management. Prevention is always better than cure!',
                'post_type' => 'article',
                'visibility' => 'public',
            ],
            [
                'user_index' => 19,
                'content' => 'Working with adult congenital heart disease patients is uniquely challenging and rewarding. These warriors have already been through so much. Honored to be part of their care team! 💙',
                'post_type' => 'text',
                'visibility' => 'connections',
            ],
        ];

        $createdPosts = [];

        foreach ($posts as $index => $postData) {
            if (!isset($users[$postData['user_index']])) {
                continue;
            }

            $user = $users[$postData['user_index']];
            
            $post = Post::create([
                'user_id' => $user->id,
                'content' => $postData['content'],
                'post_type' => $postData['post_type'],
                'visibility' => $postData['visibility'],
                'event_date' => $postData['event_date'] ?? null,
                'event_location' => $postData['event_location'] ?? null,
                'created_at' => now()->subDays(rand(0, 30)),
            ]);

            $createdPosts[] = $post;
        }

        // Add reactions to posts
        $this->addReactions($createdPosts, $users);

        // Add comments to posts
        $this->addComments($createdPosts, $users);

        $this->command->info('Posts seeded successfully!');
        $this->command->info('Total posts created: ' . count($createdPosts));
    }

    /**
     * Add reactions to posts
     */
    private function addReactions($posts, $users)
    {
        $reactionTypes = ['like', 'insightful', 'helpful', 'interesting'];
        $reactionCount = 0;

        foreach ($posts as $post) {
            // Each post gets 3-10 random reactions
            $numberOfReactions = rand(3, 10);
            $reactors = $users->random(min($numberOfReactions, $users->count()));

            foreach ($reactors as $reactor) {
                // Don't let users react to their own posts
                if ($reactor->id === $post->user_id) {
                    continue;
                }

                // Check if reaction already exists
                $exists = PostReaction::where('post_id', $post->id)
                    ->where('user_id', $reactor->id)
                    ->exists();

                if (!$exists) {
                    PostReaction::create([
                        'post_id' => $post->id,
                        'user_id' => $reactor->id,
                        'reaction_type' => $reactionTypes[array_rand($reactionTypes)],
                    ]);
                    $reactionCount++;
                }
            }
        }

        $this->command->info("Added {$reactionCount} reactions to posts");
    }

    /**
     * Add comments to posts
     */
    private function addComments($posts, $users)
    {
        $comments = [
            'Great work! Keep it up! 👍',
            'Congratulations on this achievement!',
            'This is really insightful. Thanks for sharing!',
            'Would love to learn more about this.',
            'Excellent outcome! Well done!',
            'This is exactly what our field needs.',
            'Very informative post. Thank you!',
            'Impressive work! Keep inspiring us!',
            'Looking forward to more updates on this.',
            'Fantastic achievement! Congratulations!',
            'This is a game-changer for cardiac care.',
            'Thank you for sharing your expertise!',
            'Really appreciate this post.',
            'Count me in for the event!',
            'This will help so many patients.',
            'Brilliant work as always!',
            'Very proud of this accomplishment!',
            'This is why I love our profession.',
            'Thank you for your dedication!',
            'Inspiring as always!',
        ];

        $commentCount = 0;

        foreach ($posts as $post) {
            // Each post gets 1-5 random comments
            $numberOfComments = rand(1, 5);
            $commenters = $users->random(min($numberOfComments, $users->count()));

            foreach ($commenters as $commenter) {
                // Don't let users comment on their own posts (sometimes)
                if ($commenter->id === $post->user_id && rand(0, 1) === 0) {
                    continue;
                }

                PostComment::create([
                    'post_id' => $post->id,
                    'user_id' => $commenter->id,
                    'content' => $comments[array_rand($comments)],
                    'created_at' => $post->created_at->addMinutes(rand(10, 1440)), // 10 mins to 24 hours after post
                ]);
                $commentCount++;
            }
        }

        $this->command->info("Added {$commentCount} comments to posts");
    }
}
