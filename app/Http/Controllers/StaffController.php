<?php

/**
 * Source-file documentation:
 * app/Http/Controllers/StaffController.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Controllers;

use App\Models\Staff;

/**
 * Implements the StaffController class used by this application.
 */
class StaffController extends Controller
{
    // Display all staff members.
    /**
     * Executes the index operation for this file.
     */
    public function index()
    {
        $staff = Staff::orderBy('name')->get();

        return view('staff.index', compact('staff'));
    }

    // Display an individual staff member.
    /**
     * Executes the show operation for this file.
     */
    public function show(Staff $staff)
    {
        return view('staff.show', compact('staff'));
    }
}
