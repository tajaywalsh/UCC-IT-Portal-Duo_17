{{-- Blade template documentation:
     resources/views/courses/index.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}

@extends('layouts.portal')

@section('title', 'Courses | IT Department Portal')

@section('content')

    {{-- Page heading --}}
    <div class="page-heading">
        <h1>Our Courses</h1>
        <p>Explore the courses offered by the Information Technology Department.</p>
    </div>

    {{-- Check whether courses are available --}}
    @if ($courses->isEmpty())

        <p>No courses are available at this time. Please check back later.</p>

    @else

        <section class="courses-section" aria-label="Available courses">

            {{-- Display each course from the database --}}
            @foreach ($courses as $course)

                <article class="course-card">

                    {{-- Course code and name --}}
                    <p class="course-code">
                        {{ $course->code }}
                    </p>

                    <h2>{{ $course->name }}</h2>

                    {{-- Course credits --}}
                    <p>
                        <strong>Credits:</strong>
                        {{ $course->credits }}
                    </p>

                    {{-- Course prerequisites --}}
                    @if ($course->prerequisites)

                        <p>
                            <strong>Prerequisites:</strong>
                            {{ $course->prerequisites }}
                        </p>

                    @else

                        <p>
                            <strong>Prerequisites:</strong>
                            None
                        </p>

                    @endif

                    {{-- Course description --}}
                    <p>{{ $course->description }}</p>

                    {{-- Button to view individual course information --}}
                    <a href="{{ route('courses.show', $course) }}"
                       class="course-button">
                        View Course Details
                    </a>

                </article>

            @endforeach

        </section>

    @endif

@endsection
