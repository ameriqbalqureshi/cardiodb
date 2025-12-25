<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create 
                            {--email= : Admin email address}
                            {--name= : Admin name}
                            {--password= : Admin password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating Admin User');
        $this->info('==================');
        $this->newLine();

        // Get email
        $email = $this->option('email') ?? $this->ask('Email address');
        
        // Validate email
        $validator = Validator::make(['email' => $email], [
            'email' => 'required|email|unique:users,email',
        ]);

        if ($validator->fails()) {
            $this->error($validator->errors()->first('email'));
            return 1;
        }

        // Get name
        $name = $this->option('name') ?? $this->ask('Full name', 'System Administrator');

        // Get password
        $password = $this->option('password') ?? $this->secret('Password (min 8 characters)');
        
        if (strlen($password) < 8) {
            $this->error('Password must be at least 8 characters');
            return 1;
        }

        // Confirm password if interactive
        if (!$this->option('password')) {
            $passwordConfirm = $this->secret('Confirm password');
            if ($password !== $passwordConfirm) {
                $this->error('Passwords do not match');
                return 1;
            }
        }

        // Create user
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Assign admin role
        $user->assignRole('admin');

        // Create profile
        $user->profile()->create([
            'display_name' => $name,
        ]);

        $this->newLine();
        $this->info('✓ Admin user created successfully!');
        $this->newLine();
        $this->table(
            ['Field', 'Value'],
            [
                ['Name', $user->name],
                ['Email', $user->email],
                ['Role', 'admin'],
                ['Status', 'Active'],
            ]
        );

        return 0;
    }
}
