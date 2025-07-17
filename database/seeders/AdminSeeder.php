<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@example.com'], // email unique
            [
                'name' => 'Administrateur Principal',
                'password' => bcrypt('motdepassefort'),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
            ]
        );
    }
}
