<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['email' => 'admin@bai.lan'],
            [
                'name' => 'Administrateur',
                'password' => \Illuminate\Support\Facades\Hash::make('Admin123!'), // Mdp robuste temporaire pour le dev
                'role' => \App\Models\User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );
    }
}
