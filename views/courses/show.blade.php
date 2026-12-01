{{-- Blade template documentation:
     resources/views/courses/show.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', $course->code . ' - Course Details')

@section('content')

<section class="page-heading">
    <h1>{{ $course->name }}</h1>
    <p>Course Information and Details</p>
</section>

<section class="courses-section">

    <div class="course-card">

        <p class="course-code">
            Course Code: {{ $course->code }}
        </p>

        <h2>{{ $course->name }}</h2>

        <p>
            <strong>Credits:</strong>
            {{ $course->credits }}
        </p>

        <p>
            <strong>Prerequisites:</strong>
            {{ $course->prerequisites ?: 'None' }}
        </p>

        <h3>Course Description</h3>

        <p>{{ $course->description }}</p>

        <a href="{{ route('courses.index') }}" class="course-button">
            Back to All Courses
        </a>

    </div>

</section>

@endsection
