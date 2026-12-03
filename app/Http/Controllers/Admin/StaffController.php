<?php

/**
 * Source-file documentation:
 * app/Http/Controllers/Admin/StaffController.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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

        return view('admin.staff.index', compact('staff'));
    }

    // Show the form for adding staff.
    /**
     * Executes the create operation for this file.
     */
    public function create()
    {
        return view('admin.staff.create');
    }

    // Save a new staff member.
    /**
     * Executes the store operation for this file.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'phone' => ['nullable', 'regex:/^[0-9]{10}$/'],
            'email' => 'required|email|max:255|unique:staff,email',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'phone.regex' => 'The telephone number must contain exactly 10 digits.',
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')
                ->store('staff', 'public');
        }

        Staff::create($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member added successfully.');
    }

    // Show the form for editing staff.
    /**
     * Executes the edit operation for this file.
     */
    public function edit(Staff $staff)
    {
        return view('admin.staff.edit', compact('staff'));
    }

    // Update an existing staff member.
    /**
     * Executes the update operation for this file.
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'position' => 'required|string|max:100',
            'phone' => ['nullable', 'regex:/^[0-9]{10}$/'],
            'email' => 'required|email|max:255|unique:staff,email,'.$staff->id,
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'phone.regex' => 'The telephone number must contain exactly 10 digits.',
        ]);

        if ($request->hasFile('photo')) {
            if ($staff->photo) {
                Storage::disk('public')->delete($staff->photo);
            }

            $validated['photo'] = $request->file('photo')
                ->store('staff', 'public');
        }

        $staff->update($validated);

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member updated successfully.');
    }

    // Delete a staff member and their photograph.
    /**
     * Executes the destroy operation for this file.
     */
    public function destroy(Staff $staff)
    {
        if ($staff->photo) {
            Storage::disk('public')->delete($staff->photo);
        }

        $staff->delete();

        return redirect()
            ->route('admin.staff.index')
            ->with('success', 'Staff member deleted successfully.');
    }
}
