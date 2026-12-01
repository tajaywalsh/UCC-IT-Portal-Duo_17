<?php

/**
 * Source-file documentation:
 * routes/api.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
use App\Models\Course;
use Illuminate\Support\Facades\Route;

Route::get('/courses', function () {

    $courses = Course::orderBy('code')->get([
        'id',
        'code',
        'name',
        'credits',
        'prerequisites',
        'description',
    ]);

    return response()->json([
        'success' => true,
        'data' => $courses,
    ]);

});
