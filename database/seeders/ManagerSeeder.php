<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class ManagerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'manager@example.com'], // email unique
            [
                'name' => 'Manager Principal',
                'password' => bcrypt('motdepassefort'),
                'role' => User::ROLE_MANAGER,
                'is_active' => true,
            ]
        );
    }
}
