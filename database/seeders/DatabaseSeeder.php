<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['name' => 'admin'],
            [
                'email'     => 'admin@sucofindo.co.id',
                'password'  => Hash::make('Admin@1234'),
                'role'      => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );

        // Supervisor
        User::updateOrCreate(
            ['name' => 'supervisor'],
            [
                'email'     => 'supervisor@sucofindo.co.id',
                'password'  => Hash::make('Supervisor@1234'),
                'role'      => User::ROLE_SUPERVISOR,
                'is_active' => true,
            ]
        );
    }
}
