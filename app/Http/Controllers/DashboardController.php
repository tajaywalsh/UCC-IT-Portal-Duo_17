<?php

/**
 * Source-file documentation:
 * app/Http/Controllers/DashboardController.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Message;
use App\Models\Staff;

/**
 * Implements the DashboardController class used by this application.
 */
class DashboardController extends Controller
{
    /**
     * Display the administrator dashboard.
     */
    public function index()
    {
        // Count all courses in the database.
        $totalCourses = Course::count();

        // Count all staff members in the database.
        $totalStaff = Staff::count();

        // Count all messages received.
        $totalMessages = Message::count();

        // Display the dashboard with the statistics.
        return view('dashboard', compact(
            'totalCourses',
            'totalStaff',
            'totalMessages'
        ));
    }
}
