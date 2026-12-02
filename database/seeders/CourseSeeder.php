<?php

/**
 * Source-file documentation:
 * database/seeders/CourseSeeder.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace Database\Seeders;

use App\Models\Course;
use Illuminate\Database\Seeder;

/**
 * Implements the CourseSeeder class used by this application.
 */
class CourseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $courses = [
            [
                'code' => 'ITT103',
                'name' => 'Programming Techniques',
                'credits' => 3,
                'prerequisites' => 'ITT107 Computer Information Essentials',
                'description' => 'Introduces programming logic, algorithms, problem-solving, writing, testing and debugging programs.',
            ],
            [
                'code' => 'ITT107',
                'name' => 'Computer Information Essentials',
                'credits' => 3,
                'prerequisites' => null,
                'description' => 'Introduces computer hardware, software, networks and basic information technology security.',
            ],
            [
                'code' => 'ITT116',
                'name' => 'Computer Essentials & Troubleshooting I',
                'credits' => 3,
                'prerequisites' => 'ITT107 Computer Information Essentials',
                'description' => 'Covers computer hardware, maintenance and diagnosing common desktop and laptop problems.',
            ],
            [
                'code' => 'ITT208',
                'name' => 'Internet Authoring I',
                'credits' => 3,
                'prerequisites' => 'ITT103 Programming Techniques',
                'description' => 'Introduces web application development using HTML and CSS.',
            ],
            [
                'code' => 'ITT200',
                'name' => 'Object-Oriented Programming using C++',
                'credits' => 3,
                'prerequisites' => 'ITT103 Programming Techniques',
                'description' => 'Introduces object-oriented programming and reusable software components using C++.',
            ],
            [
                'code' => 'ITT211',
                'name' => 'Computer Data Analysis',
                'credits' => 3,
                'prerequisites' => null,
                'description' => 'Develops analytical skills using tools such as spreadsheets and Python.',
            ],
            [
                'code' => 'ITT216',
                'name' => 'Computer Essentials & Troubleshooting II',
                'credits' => 3,
                'prerequisites' => 'ITT116 Computer Essentials & Troubleshooting I',
                'description' => 'Covers advanced computer diagnostics, maintenance and troubleshooting.',
            ],
            [
                'code' => 'ITT307',
                'name' => 'Internet Authoring II',
                'credits' => 3,
                'prerequisites' => 'ITT208 Internet Authoring I',
                'description' => 'Develops full-stack web application development skills.',
            ],
            [
                'code' => 'ITT412',
                'name' => 'Entrepreneurship for IT Professionals',
                'credits' => 3,
                'prerequisites' => null,
                'description' => 'Explores business development, entrepreneurship and monetizing technology skills.',
            ],
            [
                'code' => 'ITT420',
                'name' => 'Mobile Application Development',
                'credits' => 3,
                'prerequisites' => null,
                'description' => 'Introduces the development of applications designed for mobile devices.',
            ],
        ];

        foreach ($courses as $course) {
            Course::updateOrCreate(
                ['code' => $course['code']],
                $course
            );
        }
    }
}
