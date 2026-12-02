{{-- Blade template documentation:
     resources/views/staff/index.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}

@extends('layouts.portal')

@section('title', 'Staff Directory | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Our Staff</h1>
        <p>Meet the Information Technology Department staff members.</p>
    </div>

    @if ($staff->isEmpty())

        <p>No staff members are currently available.</p>

    @else

        <section class="courses-section" aria-label="Department staff">

            @foreach ($staff as $member)

                <article class="course-card">

                    @if ($member->photo)
                        <img src="{{ asset('storage/' . $member->photo) }}"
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
                            <a href="tel:{{ $member->phone }}">
                                {{ $member->phone }}
                            </a>
                        @else
                            Not provided
                        @endif
                    </p>

                    <a href="{{ route('staff.show', $member) }}"
                       class="course-button">
                        View Profile
                    </a>

                </article>

            @endforeach

        </section>

    @endif

@endsection
