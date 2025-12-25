<?php

namespace App\Console\Commands;

use App\Models\ProfessionalRole;
use App\Models\User;
use Illuminate\Console\Command;

class MigrateUserRoleData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'users:migrate-roles';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate users with null professional_role_id to default Cardiac Surgeon role';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $defaultRole = ProfessionalRole::where('slug', 'surgeon')->first();
        
        if (!$defaultRole) {
            $this->error('Default role "surgeon" not found. Please run ProfessionalRolesSeeder first.');
            return 1;
        }

        $usersWithoutRole = User::whereNull('professional_role_id')->get();
        
        if ($usersWithoutRole->isEmpty()) {
            $this->info('All users already have a professional role assigned.');
            return 0;
        }

        $this->info("Found {$usersWithoutRole->count()} users without professional role.");
        
        $bar = $this->output->createProgressBar($usersWithoutRole->count());
        $bar->start();

        foreach ($usersWithoutRole as $user) {
            $user->update(['professional_role_id' => $defaultRole->id]);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Successfully assigned default role '{$defaultRole->name}' to {$usersWithoutRole->count()} users.");
        
        return 0;
    }
}
