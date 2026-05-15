<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enums\UserRole;


class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        User::create([
            'name' => 'Admin Level 1',
            'email' => 'admin1@test.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ADMIN_LEVEL_1,
        ]);

        User::create([
            'name' => 'Admin Level 2',
            'email' => 'admin2@test.com',
            'password' => bcrypt('password'),
            'role' => UserRole::ADMIN_LEVEL_2,
        ]);
    }
}
