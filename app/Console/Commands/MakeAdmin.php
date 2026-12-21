<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class MakeAdmin extends Command
{
    protected $signature = 'admin:make {email : Email of the account} {--name= : Name (only used when creating)} {--password= : Password (only used when creating)} {--staff : Make staff instead of super admin}';
    protected $description = 'Create a super admin (or promote an existing user to super admin / staff)';

    public function handle(): int
    {
        $email = strtolower(trim($this->argument('email')));
        $role = $this->option('staff') ? 'staff' : 'super_admin';
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->forceFill(['role' => $role, 'is_active' => true])->save();
            $this->info("{$email} is now {$role}. They can open /admin.");

            return self::SUCCESS;
        }

        $password = $this->option('password') ?: Str::password(14);
        User::create([
            'name' => $this->option('name') ?: 'Administrator', 'email' => $email, 'password' => $password,
            'role' => $role, 'is_active' => true,
        ]);
        $this->info("Created {$role}: {$email}");
        if (! $this->option('password')) {
            $this->warn("Password: {$password}");
        }

        return self::SUCCESS;
    }
}
