<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class TalasSystemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'userid' => 'ADM001',
            'name' => 'System Administrator',
            'email' => 'admin@talas.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'office' => 'Main Office',
            'email_verified_at' => now(),
        ]);

        // Create sample teacher users
        User::create([
            'userid' => 'TCH001',
            'name' => 'John Smith',
            'email' => 'john.smith@talas.com',
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
            'office' => 'Education Department',
            'email_verified_at' => now(),
        ]);

        User::create([
            'userid' => 'TCH002',
            'name' => 'Sarah Johnson',
            'email' => 'sarah.johnson@talas.com',
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
            'office' => 'Education Department',
            'email_verified_at' => now(),
        ]);

        // Create sample office head users
        User::create([
            'userid' => 'OFH001',
            'name' => 'Michael Brown',
            'email' => 'michael.brown@talas.com',
            'password' => Hash::make('office123'),
            'role' => 'office head',
            'office' => 'Administration Office',
            'email_verified_at' => now(),
        ]);

        User::create([
            'userid' => 'OFH002',
            'name' => 'Emily Davis',
            'email' => 'emily.davis@talas.com',
            'password' => Hash::make('office123'),
            'role' => 'office head',
            'office' => 'Finance Office',
            'email_verified_at' => now(),
        ]);

        // Create additional sample users
        User::create([
            'userid' => 'TCH003',
            'name' => 'Robert Wilson',
            'email' => 'robert.wilson@talas.com',
            'password' => Hash::make('teacher123'),
            'role' => 'teacher',
            'office' => 'Science Department',
            'email_verified_at' => now(),
        ]);

        User::create([
            'userid' => 'OFH003',
            'name' => 'Lisa Anderson',
            'email' => 'lisa.anderson@talas.com',
            'password' => Hash::make('office123'),
            'role' => 'office head',
            'office' => 'Human Resources',
            'email_verified_at' => now(),
        ]);
    }
}
