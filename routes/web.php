<?php

/**
 * Source-file documentation:
 * routes/web.php contains application source code.
 * It defines the behavior, data structure, or framework integration for this project.
 */
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
// Public Controllers
use App\Http\Controllers\Admin\MessageController as AdminMessageController;
use App\Http\Controllers\Admin\StaffController as AdminStaffController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\DashboardController;
// Administrator Controllers
use App\Http\Controllers\MessageController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Home Page
|--------------------------------------------------------------------------
*/

Route::view('/', 'welcome')->name('home');

/*
|--------------------------------------------------------------------------
| Dashboard
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified', 'admin'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Public Website Routes
|--------------------------------------------------------------------------
*/

// Courses
Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->name('courses.show');

// Staff Directory
Route::get('/staff', [StaffController::class, 'index'])
    ->name('staff.index');

Route::get('/staff/{staff}', [StaffController::class, 'show'])
    ->name('staff.show');

// Contact HOD
Route::view('/contact', 'contact')
    ->name('contact');

Route::post('/contact', [MessageController::class, 'store'])
    ->name('contact.store');

// Admissions
Route::view('/admissions', 'admissions')
    ->name('admissions');

// Social Media
Route::view('/social-media', 'social-media')
    ->name('social-media');

/*
|--------------------------------------------------------------------------
| Administrator Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Course Management
        Route::resource('courses', AdminCourseController::class)
            ->except(['show']);

        // Staff Management
        Route::resource('staff', AdminStaffController::class)
            ->except(['show']);

        // Contact HOD Messages
        Route::get('/messages', [AdminMessageController::class, 'index'])
            ->name('messages.index');

        Route::get('/messages/{message}', [AdminMessageController::class, 'show'])
            ->name('messages.show');

        Route::delete('/messages/{message}', [AdminMessageController::class, 'destroy'])
            ->name('messages.destroy');
    });

/*
|--------------------------------------------------------------------------
| Authentication and Account Settings
|--------------------------------------------------------------------------
*/

require __DIR__.'/settings.php';
