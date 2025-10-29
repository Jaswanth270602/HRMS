<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class AdminUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Employee 1: Palavalasa Jaswanth Kumar - Senior Software Engineer
        $user1 = User::create([
            'name' => 'Palavalasa Jaswanth Kumar',
            'email' => 'jaswanth@agdpfintech.com',
            'password' => Hash::make('password123'), // Change this to a secure password
            'role' => 'employee',
            'mobile' => '9182833262',
            'personal_email' => 'pjaswanthkumar270602@gmail.com',
            'designation' => 'Senior Software Engineer',
            'city' => 'Hyderabad',
            'is_active' => true,
        ]);

        Employee::create([
            'user_id' => $user1->id,
            'employee_code' => 'EMP001',
            'department' => 'Technology',
            'joining_date' => now()->subYears(2), // 2 years ago
        ]);

        // Admin & HR: Nasam Priya
        $user2 = User::create([
            'name' => 'Nasam Priya',
            'email' => 'npriya@agdpfintech.com',
            'password' => Hash::make('password123'), // Change this to a secure password
            'role' => 'admin',
            'mobile' => '8050544794',
            'personal_email' => 'nasampriya8@gmail.com',
            'designation' => 'HR Manager',
            'city' => 'Bangalore',
            'is_active' => true,
        ]);

        Employee::create([
            'user_id' => $user2->id,
            'employee_code' => 'EMP002',
            'department' => 'Human Resources',
            'joining_date' => now()->subYears(3), // 3 years ago
        ]);

        // Employee 3: Nasam Rajesh Reddy (Raja) - Junior Software Developer
        $user3 = User::create([
            'name' => 'Nasam Rajesh Reddy',
            'email' => 'rajesh.n@agdpfintech.com',
            'password' => Hash::make('password123'), // Change this to a secure password
            'role' => 'employee',
            'mobile' => '9701409806',
            'personal_email' => 'nasamrajeshreddy@gmail.com',
            'designation' => 'Junior Software Developer',
            'city' => 'Hyderabad',
            'is_active' => true,
        ]);

        Employee::create([
            'user_id' => $user3->id,
            'employee_code' => 'EMP003',
            'department' => 'Technology',
            'joining_date' => now()->subMonths(6), // 6 months ago
        ]);

        // Employee 4: Rudra Usha - Junior Software Developer
        $user4 = User::create([
            'name' => 'Rudra Usha',
            'email' => 'usha.r@agdpfintech.com',
            'password' => Hash::make('password123'), // Change this to a secure password
            'role' => 'employee',
            'mobile' => '8790430846',
            'personal_email' => 'usharudra73@gmail.com',
            'designation' => 'Junior Software Developer',
            'city' => 'Bangalore',
            'is_active' => true,
        ]);

        Employee::create([
            'user_id' => $user4->id,
            'employee_code' => 'EMP004',
            'department' => 'Technology',
            'joining_date' => now()->subMonths(4), // 4 months ago
        ]);

        $this->command->info('Users seeded successfully!');
        $this->command->info('Only Priya (npriya@agdpfintech.com) has admin access.');
        $this->command->info('Default password for all users: password123');
    }
}
