<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'type' => User::TYPE_ADMIN, // 3
                'phone' => '0123456789',
                'province_id' => 1,
                'ward_id' => 1,
            ]
        );

        // Create member user for testing
        User::updateOrCreate(
            ['email' => 'member@example.com'],
            [
                'name' => 'Member User',
                'email' => 'member@example.com',
                'password' => Hash::make('password123'),
                'type' => User::TYPE_MEMBER, // 1
                'phone' => '0987654321',
                'province_id' => 1,
                'ward_id' => 1,
            ]
        );

        // Create parent user for testing
        User::updateOrCreate(
            ['email' => 'parent@example.com'],
            [
                'name' => 'Parent User',
                'email' => 'parent@example.com',
                'password' => Hash::make('password123'),
                'type' => User::TYPE_PARENT, // 2
                'phone' => '0369852147',
                'province_id' => 1,
                'ward_id' => 1,
            ]
        );

        $this->command->info('Users created successfully!');
        $this->command->info('Admin - Email: admin@example.com, Password: password123');
        $this->command->info('Member - Email: member@example.com, Password: password123');
        $this->command->info('Parent - Email: parent@example.com, Password: password123');
    }
}
