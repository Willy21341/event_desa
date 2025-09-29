<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateSuperAdmin extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'admin:create-super {--name=} {--email=} {--user-id=} {--password=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a new super admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Creating Super Admin User...');

        // Get input values
        $name = $this->option('name') ?: $this->ask('Enter name');
        $email = $this->option('email') ?: $this->ask('Enter email');
        $userId = $this->option('user-id') ?: $this->ask('Enter user ID');
        $password = $this->option('password') ?: $this->secret('Enter password');

        // Validate input
        $validator = Validator::make([
            'name' => $name,
            'email' => $email,
            'user_id' => $userId,
            'password' => $password,
        ], [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'user_id' => 'required|string|unique:users',
            'password' => 'required|min:8',
        ]);

        if ($validator->fails()) {
            $this->error('Validation failed:');
            foreach ($validator->errors()->all() as $error) {
                $this->error("- $error");
            }
            return 1;
        }

        // Create super admin
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'user_id' => $userId,
            'password' => Hash::make($password),
            'role' => 'super_admin',
        ]);

        $this->info("Super Admin created successfully!");
        $this->table(
            ['Field', 'Value'],
            [
                ['ID', $user->id],
                ['Name', $user->name],
                ['Email', $user->email],
                ['User ID', $user->user_id],
                ['Role', $user->role],
                ['Created At', $user->created_at],
            ]
        );

        return 0;
    }
}
