{{-- Blade template documentation:
     resources/views/admin/courses/create.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Add Course | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Add New Course</h1>
        <p>Enter the information below to add a course to the IT Department Portal.</p>
    </div>

    <section class="courses-section">

        <article class="course-card">

            <h2>Course Information</h2>

            @if ($errors->any())
                <div class="error-message">
                    <strong>Please correct the following errors:</strong>

                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.courses.store') }}" method="POST">

                @csrf

                <div class="form-group">
                    <label for="code">Course Code</label>

                    <input
                        type="text"
                        id="code"
                        name="code"
                        value="{{ old('code') }}"
                        placeholder="Example: ITT307"
                        maxlength="6"
                        style="text-transform: uppercase;"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="name">Course Name</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter course name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="credits">Credits</label>

                    <input
                        type="number"
                        id="credits"
                        name="credits"
                        value="{{ old('credits') }}"
                        min="1"
                        placeholder="Enter number of credits"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="prerequisites">Prerequisites</label>

                    <input
                        type="text"
                        id="prerequisites"
                        name="prerequisites"
                        value="{{ old('prerequisites') }}"
                        placeholder="Enter prerequisites or leave blank"
                    >
                </div>

                <div class="form-group">
                    <label for="description">Course Description</label>

                    <textarea
                        id="description"
                        name="description"
                        rows="6"
                        placeholder="Enter course description"
                        required
                    >{{ old('description') }}</textarea>
                </div>

                <button type="submit" class="course-button">
                    Save Course
                </button>

                <a href="{{ route('admin.courses.index') }}"
                   class="course-button">
                    Cancel
                </a>

            </form>

        </article>

    </section>

@endsection
