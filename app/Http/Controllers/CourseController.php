<?php

/**
 * Source-file documentation:
 * app/Http/Controllers/CourseController.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Controllers;

use App\Models\Course;

/**
 * Implements the CourseController class used by this application.
 */
class CourseController extends Controller
{
    /**
     * Executes the index operation for this file.
     */
    public function index()
    {
        $courses = Course::orderBy('code')->get();

        return view('courses.index', compact('courses'));
    }

    /**
     * Executes the show operation for this file.
     */
    public function show(Course $course)
    {
        return view('courses.show', compact('course'));
    }
}
