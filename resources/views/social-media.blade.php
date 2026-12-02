{{-- Blade template documentation:
     resources/views/social-media.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Social Media | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Connect With Us</h1>
        <p>Stay connected with UCC and keep up with university news, activities and updates.</p>
    </div>

    <section class="courses-section">

        <article class="course-card">
            <h2>University of the Commonwealth Caribbean</h2>

            <p>
                Follow the official UCC social media accounts to stay
                informed about university announcements, events,
                programmes and student activities.
            </p>
        </article>

        <article class="course-card">
            <h2>Facebook</h2>

            <p>
                Visit UCC on Facebook for university announcements,
                photos, events and updates.
            </p>

            <a href="https://www.facebook.com/UCCJamaica/"
               class="course-button"
               target="_blank"
               rel="noopener noreferrer">
                Visit Facebook
            </a>
        </article>

        <article class="course-card">
            <h2>Instagram</h2>

            <p>
                Follow UCC on Instagram to see university activities,
                student experiences and campus updates.
            </p>

            <a href="https://www.instagram.com/uccjamaica/"
               class="course-button"
               target="_blank"
               rel="noopener noreferrer">
                Visit Instagram
            </a>
        </article>

        <article class="course-card">
            <h2>YouTube</h2>

            <p>
                Visit the UCC YouTube channel for videos,
                presentations and university-related content.
            </p>

            <a href="https://www.youtube.com/@uccjamaica"
               class="course-button"
               target="_blank"
               rel="noopener noreferrer">
                Visit YouTube
            </a>
        </article>

        <article class="course-card">
            <h2>Official UCC Website</h2>

            <p>
                Visit the official website for more information
                about UCC programmes, services and announcements.
            </p>

            <a href="https://ucc.edu.jm/"
               class="course-button"
               target="_blank"
               rel="noopener noreferrer">
                Visit UCC Website
            </a>
        </article>

    </section>

@endsection
