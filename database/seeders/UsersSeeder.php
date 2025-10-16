<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Check if users already exist to avoid duplicates
        if (User::count() >= 3) {
            $this->command->warn('Users already exist. Skipping user creation.');
            return;
        }

        // Create test users for Issue Tracker
        $users = [
            [
                'name' => 'Ahmed Ali',
                'email' => 'ahmed.ali@issuetracker.test',
                'phone_number' => '+201001234567',
                'account_verified_at' => now(),
                'language' => 'en',
            ],
            [
                'name' => 'Sara Mohamed',
                'email' => 'sara.mohamed@issuetracker.test',
                'phone_number' => '+201002345678',
                'account_verified_at' => now(),
                'language' => 'ar',
            ],
            [
                'name' => 'Khaled Hassan',
                'email' => 'khaled.hassan@issuetracker.test',
                'phone_number' => '+201003456789',
                'account_verified_at' => now(),
                'language' => 'en',
            ],
            [
                'name' => 'Fatima Nour',
                'email' => 'fatima.nour@issuetracker.test',
                'phone_number' => '+201004567890',
                'account_verified_at' => now(),
                'language' => 'ar',
            ],
            [
                'name' => 'Omar Youssef',
                'email' => 'omar.youssef@issuetracker.test',
                'phone_number' => '+201005678901',
                'account_verified_at' => now(),
                'language' => 'en',
            ],
        ];

        foreach ($users as $userData) {
            // Check if user with this email already exists
            if (!User::where('email', $userData['email'])->exists()) {
                User::create($userData);
                $this->command->info("Created user: {$userData['name']} ({$userData['email']})");
            }
        }

        $this->command->info('✅ Users seeded successfully!');
        $this->command->info('Total users created: ' . count($users));
        $this->command->info('Total users in database: ' . User::count());
        $this->command->line('');
        $this->command->line('📝 Test Users:');
        foreach ($users as $userData) {
            $this->command->line("  - {$userData['name']} ({$userData['email']})");
        }
    }
}

