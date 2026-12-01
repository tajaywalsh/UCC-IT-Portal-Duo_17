{{-- Blade template documentation:
     resources/views/welcome.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Home | IT Department Portal')

@section('content')

    <!-- Welcome Section -->
    <section class="page-heading">
        <h1>Welcome to the UCC IT Department Portal</h1>

        <p>
            Your central place to explore Information Technology programmes,
            discover our academic staff and access important departmental information.
        </p>

        <div class="admin-dashboard-links">
            <a href="{{ route('courses.index') }}" class="course-button">
                Explore Our Courses
            </a>

            <a href="{{ route('staff.index') }}" class="course-button">
                Meet Our Staff
            </a>
        </div>
    </section>


    <!-- About the Department -->
    <section class="course-card">
        <h2>About the IT Department</h2>

        <p>
            The Information Technology Department provides students with
            opportunities to develop knowledge and practical skills in
            computing, programming, networking, web development and
            other areas of information technology.
        </p>

        <p>
            Our portal makes it easier for students and visitors to access
            information about our courses, academic staff and departmental services.
        </p>
    </section>


    <!-- Portal Services -->
    <section class="courses-section">

        <article class="course-card">
            <h2>Our Courses</h2>

            <p>
                Explore the Information Technology courses available
                and learn about their credits, prerequisites and descriptions.
            </p>

            <a href="{{ route('courses.index') }}" class="course-button">
                View Courses
            </a>
        </article>


        <article class="course-card">
            <h2>Staff Directory</h2>

            <p>
                Get to know our academic staff members and find their
                contact information.
            </p>

            <a href="{{ route('staff.index') }}" class="course-button">
                View Staff
            </a>
        </article>


        <article class="course-card">
            <h2>Admissions</h2>

            <p>
                Find information about studying Information Technology
                and getting started with your academic journey.
            </p>

            <a href="{{ route('admissions') }}" class="course-button">
                Learn More
            </a>
        </article>


        <article class="course-card">
            <h2>Contact the HOD</h2>

            <p>
                Have a question or need assistance?
                Send a message to the Head of Department through our contact page.
            </p>

            <a href="{{ route('contact') }}" class="course-button">
                Contact Us
            </a>
        </article>

    </section>


    <!-- Social Media -->
    <section class="course-card">
        <h2>Stay Connected</h2>

        <p>
            Follow our social media section to find departmental
            social media information and stay connected.
        </p>

        <a href="{{ route('social-media') }}" class="course-button">
            Visit Social Media
        </a>
    </section>

@endsection