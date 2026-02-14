<?php

namespace Database\Seeders;

use App\Models\Employee;
use App\Models\OfficeLocation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Buat data lokasi kantor
        OfficeLocation::create([
            'name' => 'Kantor Pusat Jakarta',
            'latitude' => -6.200000,
            'longitude' => 106.816666,
            'radius' => 100,
            'work_start_time' => '08:00:00',
            'work_end_time' => '17:00:00',
            'is_active' => true,
        ]);

        // Buat data karyawan dummy
        Employee::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'phone' => '081234567890',
            'nip' => 'EMP001',
            'position' => 'Staff IT',
            'department' => 'IT',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        Employee::create([
            'name' => 'Jane Smith',
            'email' => 'jane@example.com',
            'phone' => '081234567891',
            'nip' => 'EMP002',
            'position' => 'Manager HRD',
            'department' => 'HRD',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        Employee::create([
            'name' => 'Bob Wilson',
            'email' => 'bob@example.com',
            'phone' => '081234567892',
            'nip' => 'EMP003',
            'position' => 'Staff Marketing',
            'department' => 'Marketing',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
    }
}
