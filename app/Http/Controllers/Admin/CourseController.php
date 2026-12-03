<?php

/**
 * Source-file documentation:
 * app/Http/Controllers/Admin/CourseController.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;

/**
 * Implements the CourseController class used by this application.
 */
class CourseController extends Controller
{
    // Display all courses
    /**
     * Executes the index operation for this file.
     */
    public function index()
    {
        $courses = Course::orderBy('code')->get();

        return view('admin.courses.index', compact('courses'));
    }

    // Display the form for adding a course
    /**
     * Executes the create operation for this file.
     */
    public function create()
    {
        return view('admin.courses.create');
    }

    // Save a new course
    /**
     * Executes the store operation for this file.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:6|unique:courses,code',
            'name' => 'required|string|max:100',
            'credits' => 'required|integer|min:1',
            'prerequisites' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        // Convert the course code to uppercase
        $validated['code'] = strtoupper($validated['code']);

        Course::create($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course added successfully.');
    }

    // Display the form for editing a course
    /**
     * Executes the edit operation for this file.
     */
    public function edit(Course $course)
    {
        return view('admin.courses.edit', compact('course'));
    }

    // Update an existing course
    /**
     * Executes the update operation for this file.
     */
    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'code' => 'required|string|max:6|unique:courses,code,'.$course->id,
            'name' => 'required|string|max:100',
            'credits' => 'required|integer|min:1',
            'prerequisites' => 'nullable|string|max:255',
            'description' => 'required|string',
        ]);

        // Convert the course code to uppercase
        $validated['code'] = strtoupper($validated['code']);

        $course->update($validated);

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course updated successfully.');
    }

    // Delete a course
    /**
     * Executes the destroy operation for this file.
     */
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('success', 'Course deleted successfully.');
    }
}
