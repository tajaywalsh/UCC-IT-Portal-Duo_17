{{-- Blade template documentation:
     resources/views/admin/staff/create.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Add Staff Member | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Add New Staff Member</h1>
        <p>Enter the information below to add a staff member to the department.</p>
    </div>

    <section class="courses-section">

        <article class="course-card">

            <h2>Staff Information</h2>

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

            <form
                action="{{ route('admin.staff.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter full name"
                        required>
                </div>

                <div class="form-group">
                    <label for="position">Position</label>
                    <input
                        type="text"
                        id="position"
                        name="position"
                        value="{{ old('position') }}"
                        placeholder="Example: Head of Department"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="Enter email address"
                        required>
                </div>

                <div class="form-group">
                    <label for="phone">Telephone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Example: 8765551234"
                        maxlength="10"
                        pattern="[0-9]{10}"
                        title="Enter exactly 10 digits.">
                </div>

                <div class="form-group">
                    <label for="photo">Staff Photograph</label>
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/jpg,image/webp">
                    <p>Accepted formats: JPG, JPEG, PNG and WEBP. Maximum size: 2 MB.</p>
                </div>

                <button type="submit" class="course-button">
                    Save Staff Member
                </button>

                <a href="{{ route('admin.staff.index') }}" class="course-button">
                    Cancel
                </a>

            </form>

        </article>

    </section>

@endsection
