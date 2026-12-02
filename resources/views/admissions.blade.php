{{-- Blade template documentation:
     resources/views/admissions.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Admissions | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Admissions</h1>
        <p>Start your journey with the University of the Commonwealth Caribbean.</p>
    </div>

    <section class="courses-section">

        <article class="course-card">
            <h2>Welcome to UCC</h2>

            <p>
                The University of the Commonwealth Caribbean (UCC)
                provides students with opportunities to develop their
                knowledge and skills through higher education.
            </p>

            <p>
                The Department of Information Technology welcomes
                students who are interested in technology, computing,
                programming and other areas of information technology.
            </p>
        </article>

        <article class="course-card">
            <h2>How to Apply</h2>

            <p>Students interested in applying can follow these general steps:</p>

            <ol>
                <li>Visit the official UCC website.</li>
                <li>Review the available programmes and admission requirements.</li>
                <li>Complete the application process.</li>
                <li>Prepare and submit the required supporting documents.</li>
                <li>Follow the instructions provided by the Admissions Office.</li>
            </ol>

            <a href="https://ucc.edu.jm/"
               class="course-button"
               target="_blank"
               rel="noopener noreferrer">
                Visit Official UCC Website
            </a>
        </article>

        <article class="course-card">
            <h2>Admission Requirements</h2>

            <p>
                Admission requirements may vary depending on the
                programme and level of study.
            </p>

            <p>
                Applicants should contact the UCC Admissions Office
                or visit the official website to confirm the current
                entry requirements and supporting documents needed.
            </p>
        </article>

        <article class="course-card">
            <h2>Need More Information?</h2>

            <p>
                If you have questions about studying Information
                Technology, you can contact the department for
                additional guidance.
            </p>

            <a href="{{ route('contact') }}" class="course-button">
                Contact the Department
            </a>
        </article>

    </section>

@endsection
