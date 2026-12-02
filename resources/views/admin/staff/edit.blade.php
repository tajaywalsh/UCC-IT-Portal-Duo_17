{{-- Blade template documentation:
     resources/views/admin/staff/edit.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Edit Staff Member | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Edit Staff Member</h1>
        <p>Update the information for this department staff member.</p>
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
                action="{{ route('admin.staff.update', $staff) }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $staff->name) }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="position">Position</label>
                    <input
                        type="text"
                        id="position"
                        name="position"
                        value="{{ old('position', $staff->position) }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $staff->email) }}"
                        required>
                </div>

                <div class="form-group">
                    <label for="phone">Telephone Number</label>
                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $staff->phone) }}"
                        placeholder="Example: 8765551234"
                        maxlength="10"
                        pattern="[0-9]{10}"
                        title="Enter exactly 10 digits.">
                </div>

                <div class="form-group">

                    <label>Current Photograph</label>

                    @if ($staff->photo)

                        <img
                            src="{{ asset('storage/' . $staff->photo) }}"
                            alt="Photograph of {{ $staff->name }}"
                            class="staff-photo">

                    @else

                        <p>No photograph currently uploaded.</p>

                    @endif

                </div>

                <div class="form-group">
                    <label for="photo">Upload New Photograph</label>
                    <input
                        type="file"
                        id="photo"
                        name="photo"
                        accept="image/jpeg,image/png,image/jpg,image/webp">

                    <p>
                        Leave this field empty to keep the current photograph.
                        Accepted formats: JPG, JPEG, PNG and WEBP.
                        Maximum size: 2 MB.
                    </p>
                </div>

                <button type="submit" class="course-button">
                    Update Staff Member
                </button>

                <a href="{{ route('admin.staff.index') }}" class="course-button">
                    Cancel
                </a>

            </form>

        </article>

    </section>

@endsection
