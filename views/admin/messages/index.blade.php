{{-- Blade template documentation:
     resources/views/admin/messages/index.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Messages Inbox | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Messages Inbox</h1>
        <p>View and manage messages submitted by students.</p>
    </div>

    <section class="courses-section">

        @if ($messages->isEmpty())

            <article class="course-card">
                <h2>No Messages Found</h2>
                <p>There are currently no messages in your inbox.</p>
            </article>

        @else

            @foreach ($messages as $message)

                <article class="course-card">

                    <h2>{{ $message->subject }}</h2>

                    <p>
                        <strong>From:</strong>
                        {{ $message->name }}
                    </p>

                    <p>
                        <strong>Email:</strong>
                        <a href="mailto:{{ $message->email }}">
                            {{ $message->email }}
                        </a>
                    </p>

                    <p>
                        <strong>Date Received:</strong>
                        {{ $message->created_at->format('F j, Y - g:i A') }}
                    </p>

                    <div class="message-content">
                        <h3>Message</h3>
                        <p>{{ $message->message }}</p>
                    </div>

                    <form
                        action="{{ route('admin.messages.destroy', $message) }}"
                        method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this message?');"
                    >
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="course-button">
                            Delete Message
                        </button>
                    </form>

                </article>

            @endforeach

        @endif

    </section>

@endsection
