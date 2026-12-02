{{-- Blade template documentation:
     resources/views/contact.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Contact the HOD | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Contact the Head of Department</h1>
        <p>
            Have a question or need assistance?
            Send a message to the Information Technology Department.
        </p>
    </div>

    <section class="courses-section">

        <article class="course-card">

            <h2>Send Us a Message</h2>

            <p>
                Complete the form below and provide your contact
                information so the department can respond to you.
            </p>

            @if ($errors->any())
                <div class="error-message">
                    <p><strong>Please correct the following errors:</strong></p>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('contact.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label for="name">Full Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter your full name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter your email address"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="subject">Subject</label>

                    <input
                        type="text"
                        id="subject"
                        name="subject"
                        value="{{ old('subject') }}"
                        placeholder="Enter the subject"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="message">Your Message</label>

                    <textarea
                        id="message"
                        name="message"
                        rows="6"
                        placeholder="Type your message here..."
                        required
                    >{{ old('message') }}</textarea>
                </div>

                <button type="submit" class="course-button">
                    Send Message
                </button>

            </form>

        </article>

    </section>

@endsection
