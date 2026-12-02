<?php

/**
 * Source-file documentation:
 * database/seeders/AdminUserSeeder.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Implements the AdminUserSeeder class used by this application.
 */
class AdminUserSeeder extends Seeder
{
    /**
     * Executes the run operation for this file.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@ucc.edu.jm'],
            [
                'name' => 'IT Portal Administrator',
                'password' => Hash::make('Admin@12345'),
                'is_admin' => true,
            ]
        );
    }
}
