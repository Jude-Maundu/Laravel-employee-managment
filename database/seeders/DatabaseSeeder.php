<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        // Seed Employees
        Employee::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'department' => 'IT',
            'salary' => 75000,
            'hired_date' => '2023-01-15',
        ]);

        Employee::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'department' => 'HR',
            'salary' => 65000,
            'hired_date' => '2023-02-20',
        ]);

        Employee::create([
            'name' => 'Michael Johnson',
            'email' => 'michael@example.com',
            'department' => 'Sales',
            'salary' => 70000,
            'hired_date' => '2023-03-10',
        ]);

        Employee::create([
            'name' => 'Sarah Williams',
            'email' => 'sarah@example.com',
            'department' => 'IT',
            'salary' => 85000,
            'hired_date' => '2022-12-05',
        ]);

        Employee::create([
            'name' => 'Robert Brown',
            'email' => 'robert@example.com',
            'department' => 'Finance',
            'salary' => 80000,
            'hired_date' => '2023-01-30',
        ]);

        Employee::create([
            'name' => 'Emily Davis',
            'email' => 'emily@example.com',
            'department' => 'Marketing',
            'salary' => 72000,
            'hired_date' => '2023-04-12',
        ]);
    }
}
