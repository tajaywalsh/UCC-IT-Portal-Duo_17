{{-- Blade template documentation:
     resources/views/admin/staff/index.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Manage Staff | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Manage Staff</h1>
        <p>Add, edit and manage staff members in the IT Department.</p>
    </div>

    <section class="courses-section">

        <article class="course-card">
            <h2>Staff Management</h2>

            <p>
                Use this section to manage the staff members displayed
                in the IT Department Portal.
            </p>

            <a href="{{ route('admin.staff.create') }}" class="course-button">
                Add New Staff Member
            </a>
        </article>

        @if ($staff->isEmpty())

            <article class="course-card">
                <h2>No Staff Members Found</h2>
                <p>There are currently no staff members in the database.</p>
            </article>

        @else

            @foreach ($staff as $member)

                <article class="course-card">

                    @if ($member->photo)

                        <img
                            src="{{ asset('storage/' . $member->photo) }}"
                            alt="Photograph of {{ $member->name }}"
                            class="staff-photo">

                    @else

                        <p>No photograph available.</p>

                    @endif

                    <h2>{{ $member->name }}</h2>

                    <p>
                        <strong>Position:</strong>
                        {{ $member->position }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <a href="mailto:{{ $member->email }}">
                            {{ $member->email }}
                        </a>
                    </p>

                    <p>
                        <strong>Telephone:</strong>

                        @if ($member->phone)
                            {{ $member->phone }}
                        @else
                            Not provided
                        @endif
                    </p>

                    <div class="admin-actions">

                        <a
                            href="{{ route('admin.staff.edit', $member) }}"
                            class="course-button">
                            Edit Staff
                        </a>

                        <form
                            action="{{ route('admin.staff.destroy', $member) }}"
                            method="POST"
                            onsubmit="return confirm('Are you sure you want to delete this staff member?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="course-button">
                                Delete Staff
                            </button>

                        </form>

                    </div>

                </article>

            @endforeach

        @endif

    </section>

@endsection
