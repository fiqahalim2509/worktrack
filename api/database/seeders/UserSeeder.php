<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name'            => 'Admin User',
            'email'           => 'admin@worktrack.test',
            'password'        => Hash::make('password'),
            'organization_id' => 1,
            'role'            => 'admin',
            'job_title'       => 'Engineering Manager',
            'is_active'       => true,
        ]);

        // Employees
        $employees = [
            ['name' => 'Alice Rahman',  'email' => 'alice@worktrack.test',  'job_title' => 'Frontend Developer'],
            ['name' => 'Bob Tan',       'email' => 'bob@worktrack.test',    'job_title' => 'Backend Developer'],
            ['name' => 'Chloe Lee',     'email' => 'chloe@worktrack.test',  'job_title' => 'UI/UX Designer'],
        ];

        foreach ($employees as $employee) {
            User::create([
                ...$employee,
                'password'        => Hash::make('password'),
                'organization_id' => 1,
                'role'            => 'employee',
                'is_active'       => true,
            ]);
        }
    }
}
