<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'employee_id' => 'EMP001',
            'first_name' => 'Admin',
            'last_name' => 'User',
            'email' => 'admin@acme.com',
            'department' => 'IT',
            'position' => 'System Administrator',
            'phone' => '+1-555-0101',
            'bio' => 'System administrator for ACME Corp donation platform.',
            'role' => 'admin',
            'is_active' => true,
            'password' => Hash::make('password'),
        ]);

        // Create employee users
        $employees = [
            [
                'employee_id' => 'EMP002',
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'employee@acme.com',
                'department' => 'Marketing',
                'position' => 'Marketing Manager',
                'phone' => '+1-555-0102',
                'bio' => 'Passionate about community service and charitable giving.',
                'role' => 'employee',
            ],
            [
                'employee_id' => 'EMP003',
                'first_name' => 'Jane',
                'last_name' => 'Smith',
                'email' => 'jane.smith@acme.com',
                'department' => 'HR',
                'position' => 'HR Specialist',
                'phone' => '+1-555-0103',
                'bio' => 'Dedicated to employee engagement and social responsibility.',
                'role' => 'employee',
            ],
            [
                'employee_id' => 'EMP004',
                'first_name' => 'Mike',
                'last_name' => 'Johnson',
                'email' => 'mike.johnson@acme.com',
                'department' => 'Sales',
                'position' => 'Sales Representative',
                'phone' => '+1-555-0104',
                'bio' => 'Believes in giving back to the community.',
                'role' => 'employee',
            ],
            [
                'employee_id' => 'EMP005',
                'first_name' => 'Sarah',
                'last_name' => 'Wilson',
                'email' => 'sarah.wilson@acme.com',
                'department' => 'Finance',
                'position' => 'Financial Analyst',
                'phone' => '+1-555-0105',
                'bio' => 'Committed to making a positive impact through charitable donations.',
                'role' => 'employee',
            ],
            [
                'employee_id' => 'EMP006',
                'first_name' => 'David',
                'last_name' => 'Brown',
                'email' => 'david.brown@acme.com',
                'department' => 'Engineering',
                'position' => 'Software Engineer',
                'phone' => '+1-555-0106',
                'bio' => 'Technology enthusiast with a heart for social causes.',
                'role' => 'employee',
            ],
        ];

        foreach ($employees as $employee) {
            User::create([
                ...$employee,
                'is_active' => true,
                'password' => Hash::make('password'),
            ]);
        }
    }
} 