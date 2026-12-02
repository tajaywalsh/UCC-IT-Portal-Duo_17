{{-- Blade template documentation:
     resources/views/staff/show.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', $staff->name . ' | Staff Details')

@section('content')

    <div class="page-heading">
        <h1>{{ $staff->name }}</h1>
        <p>Information about this department staff member.</p>
    </div>

    <section class="courses-section">
        <div class="course-card">

            @if ($staff->photo)
                <img src="{{ asset('storage/' . $staff->photo) }}"
                     alt="Photograph of {{ $staff->name }}"
                     class="staff-photo">
            @else
                <p>No photograph available.</p>
            @endif

            <h2>{{ $staff->name }}</h2>

            <p>
                <strong>Position:</strong>
                {{ $staff->position }}
            </p>

            <p>
                <strong>Email:</strong>
                <a href="mailto:{{ $staff->email }}">
                    {{ $staff->email }}
                </a>
            </p>

            <p>
                <strong>Telephone:</strong>

                @if ($staff->phone)
                    <a href="tel:{{ $staff->phone }}">
                        {{ $staff->phone }}
                    </a>
                @else
                    Not provided
                @endif
            </p>

            <a href="{{ route('staff.index') }}" class="course-button">
                Back to Staff Directory
            </a>

        </div>
    </section>

@endsection
