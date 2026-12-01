{{-- Blade template documentation:
     resources/views/dashboard.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Admin Dashboard | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Administrator Dashboard</h1>
        <p>Welcome to the IT Department Portal administration area.</p>
    </div>

    <section class="courses-section">

        <article class="course-card">
            <h2>Portal Statistics</h2>
            <p>Here is an overview of the information currently stored in the portal.</p>

            <div class="dashboard-stats">

                <div class="stat-card">
                    <h3>Total Courses</h3>
                    <p>{{ $totalCourses }}</p>
                </div>

                <div class="stat-card">
                    <h3>Staff Members</h3>
                    <p>{{ $totalStaff }}</p>
                </div>

                <div class="stat-card">
                    <h3>Messages Received</h3>
                    <p>{{ $totalMessages }}</p>
                </div>

            </div>
        </article>

        <article class="course-card">
            <h2>Administration Options</h2>
            <p>Select an area below to manage the department portal.</p>

            <div class="admin-dashboard-links">

                <a href="{{ route('admin.courses.index') }}" class="course-button">
                    Manage Courses
                </a>

                <a href="{{ route('admin.staff.index') }}" class="course-button">
                    Manage Staff
                </a>

                <a href="{{ route('admin.messages.index') }}" class="course-button">
                    Messages Inbox
                </a>

            </div>
        </article>

    </section>

@endsection
