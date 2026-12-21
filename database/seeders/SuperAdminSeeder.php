<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@clearancecentral.co.za');
        $password = env('ADMIN_PASSWORD') ?: Str::password(16);

        $user = User::firstOrNew(['email' => $email]);
        if (! $user->exists) {
            $user->forceFill(['name' => 'Super Admin', 'password' => $password, 'role' => 'super_admin', 'is_active' => true])->save();
            $this->command?->warn("Super admin created: {$email} / {$password}  (change it after first login)");
        }
    }
}
