<?php

/**
 * Source-file documentation:
 * database/seeders/DatabaseSeeder.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Database\Seeders;

use Illuminate\Database\Seeder;

/**
 * Implements the DatabaseSeeder class used by this application.
 */
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            CourseSeeder::class,
            StaffSeeder::class,
            AdminUserSeeder::class,
        ]);
    }
}
