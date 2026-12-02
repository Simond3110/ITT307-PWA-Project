<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Staff;

class StaffSeeder extends Seeder
{
    public function run(): void
    {
        $staff = [
            ['name' => 'Dr. Otis Osbourne', 'position' => 'Lecturer', 'email' => 'otis.osbourne@ucc.edu.jm', 'phone' => '876-555-0101'],
            ['name' => 'Jane Smith', 'position' => 'Senior Lecturer', 'email' => 'jane.smith@ucc.edu.jm', 'phone' => '876-555-0102'],
            ['name' => 'John Doe', 'position' => 'Lab Technician', 'email' => 'john.doe@ucc.edu.jm', 'phone' => '876-555-0103'],
            ['name' => 'Mary Johnson', 'position' => 'Program Director', 'email' => 'mary.johnson@ucc.edu.jm', 'phone' => '876-555-0104'],
            ['name' => 'Robert Brown', 'position' => 'Lecturer', 'email' => 'robert.brown@ucc.edu.jm', 'phone' => '876-555-0105'],
        ];

        foreach ($staff as $member) {
            Staff::create($member);
        }
    }
}