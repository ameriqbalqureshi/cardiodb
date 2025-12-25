<?php

namespace App\Console\Commands;

use App\Models\Profile;
use App\Models\Clinic;
use Illuminate\Console\Command;

class CalculateRankingScores extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'ranking:calculate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate ranking scores for all profiles and clinics';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Calculating profile scores...');
        
        $profiles = Profile::with('user.specialties', 'user.clinics', 'user.professionalRole')->get();
        $bar = $this->output->createProgressBar($profiles->count());
        $bar->start();
        
        foreach ($profiles as $profile) {
            $profile->updateProfileScore();
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("Updated {$profiles->count()} profile scores.");
        
        $this->info('Calculating clinic ranking scores...');
        
        $clinics = Clinic::with('users', 'services', 'photos', 'activeSubscription.plan')->get();
        $bar = $this->output->createProgressBar($clinics->count());
        $bar->start();
        
        foreach ($clinics as $clinic) {
            $clinic->updateRankingScore();
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info("Updated {$clinics->count()} clinic ranking scores.");
        
        $this->info('All ranking scores calculated successfully!');
        
        return 0;
    }
}
