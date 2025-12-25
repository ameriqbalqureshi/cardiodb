<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;

class UpdateUserRoles extends Command
{
    protected $signature = 'users:update-system-roles';
    protected $description = 'Assign user system role to all users without a Spatie role';

    public function handle()
    {
        $users = User::whereDoesntHave('roles')->get();
        
        if ($users->isEmpty()) {
            $this->info('All users already have system roles.');
            return 0;
        }

        $bar = $this->output->createProgressBar($users->count());
        $bar->start();

        foreach ($users as $user) {
            $user->assignRole('user');
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info("Assigned 'user' system role to {$users->count()} users.");
        
        return 0;
    }
}
