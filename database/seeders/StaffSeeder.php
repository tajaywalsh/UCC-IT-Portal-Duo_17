<?php

/**
 * Source-file documentation:
 * database/seeders/StaffSeeder.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Database\Seeders;

use App\Models\Staff;
use Illuminate\Database\Seeder;

/**
 * Implements the StaffSeeder class used by this application.
 */
class StaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $staffMembers = [
            [
                'name' => 'Steve Ford',
                'position' => 'Head of Department',
                'phone' => '876-661-8268',
                'email' => 'ithod@ucc.edu.jm',
                'photo' => 'steve.jpg',
            ],
            [
                'name' => 'Danjae Port',
                'position' => 'Database Lecturer',
                'phone' => '876-569-3769',
                'email' => 'dblecturerhod@ucc.edu.jm',
                'photo' => 'DB.jpg',
            ],
            [
                'name' => 'Jody Wallace',
                'position' => 'Programming Lecturer',
                'phone' => '876-486-3762',
                'email' => 'programminglecturer@ucc.edu.jm',
                'photo' => 'mark.jpg',
            ],
            [
                'name' => 'Johnny Test',
                'position' => 'Program Coordinator',
                'phone' => '876-416-8143',
                'email' => 'programcoordinator@ucc.edu.jm',
                'photo' => 'Pc.jpg',
            ],
            [
                'name' => 'Nick Smith',
                'position' => 'IT Lecturer',
                'phone' => '876-456-8101',
                'email' => 'itlecturer1@ucc.edu.jm',
                'photo' => 'nick.jpg',
            ],
        ];

        foreach ($staffMembers as $staff) {
            Staff::updateOrCreate(
                ['email' => $staff['email']],
                $staff
            );
        }
    }
}
