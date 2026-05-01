<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name'              => 'Admin GODEVI',
            'email'             => 'admin@godevi.com',
            'password'          => Hash::make(env('ADMIN_DEFAULT_PASSWORD', 'ChangeMe123!')),
            'email_verified_at' => now(),
            'is_active'         => true,
        ]);
        $admin->assignRole('admin');

        $villager = User::create([
            'name'              => 'Village Admin',
            'email'             => 'village@godevi.com',
            'password'          => Hash::make(env('VILLAGER_DEFAULT_PASSWORD', 'ChangeMe456!')),
            'email_verified_at' => now(),
            'is_active'         => true,
        ]);
        $villager->assignRole('villager');
    }
}
