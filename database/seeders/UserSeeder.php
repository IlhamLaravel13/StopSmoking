<?php

namespace Database\Seeders;

use App\Models\Profile;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin SmokeGuard',
            'email' => 'admin@smokeguard.com',
            'password' => 'password',
            'role' => 'admin',
            'is_active' => true,
        ]);

        Profile::create([
            'user_id' => $admin->id,
            'age' => 30,
            'gender' => 'male',
        ]);

        $user = User::create([
            'name' => 'User Demo',
            'email' => 'user@smokeguard.com',
            'password' => 'password',
            'role' => 'user',
            'is_active' => true,
        ]);

        Profile::create([
            'user_id' => $user->id,
            'age' => 30,
            'gender' => 'male',
            'cigarettes_per_day' => 10,
        ]);
    }
}
