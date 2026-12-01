{{-- Blade template documentation:
     resources/views/admin/courses/index.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@extends('layouts.portal')

@section('title', 'Manage Courses | IT Department Portal')

@section('content')

    <div class="page-heading">
        <h1>Manage Courses</h1>
        <p>Add, edit and manage courses offered by the IT Department.</p>
    </div>

    <section class="courses-section">

        <article class="course-card">

            <h2>Course Management</h2>

            <p>
                Use this section to manage the courses available
                to students through the IT Department Portal.
            </p>

            <a href="{{ route('admin.courses.create') }}"
               class="course-button">
                Add New Course
            </a>

        </article>

        @if ($courses->isEmpty())

            <article class="course-card">
                <h2>No Courses Found</h2>
                <p>There are currently no courses in the database.</p>
            </article>

        @else

            @foreach ($courses as $course)

                <article class="course-card">

                    <p class="course-code">
                        {{ $course->code }}
                    </p>

                    <h2>{{ $course->name }}</h2>

                    <p>
                        <strong>Credits:</strong>
                        {{ $course->credits }}
                    </p>

                    <p>
                        <strong>Prerequisites:</strong>
                        {{ $course->prerequisites ?: 'None' }}
                    </p>

                    <p>{{ $course->description }}</p>

                    <div class="admin-actions">

                        <a href="{{ route('admin.courses.edit', $course) }}"
                           class="course-button">
                            Edit Course
                        </a>

                        <form
                            action="{{ route('admin.courses.destroy', $course) }}"
                            method="POST"
                            class="delete-course-form"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                type="button"
                                class="course-button open-delete-modal"
                            >
                                Delete Course
                            </button>
                        </form>

                    </div>

                </article>

            @endforeach

        @endif

    </section>

    <!-- Custom Delete Confirmation Modal -->
    <div id="deleteConfirmModal"
         class="delete-modal"
         hidden>

        <div class="delete-modal-content"
             role="dialog"
             aria-modal="true"
             aria-labelledby="deleteModalTitle">

            <div class="delete-modal-icon">!</div>

            <h2 id="deleteModalTitle">Confirm Course Deletion</h2>

            <p>
                Are you sure you want to delete this course?
                This action cannot be undone.
            </p>

            <div class="delete-modal-actions">

                <button type="button"
                        id="cancelDelete"
                        class="modal-cancel-button">
                    Cancel
                </button>

                <button type="button"
                        id="confirmDelete"
                        class="modal-delete-button">
                    Delete Course
                </button>

            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const modal = document.getElementById('deleteConfirmModal');
            const cancelButton = document.getElementById('cancelDelete');
            const confirmButton = document.getElementById('confirmDelete');

            let selectedForm = null;

            // Open the modal when a Delete Course button is clicked.
            document.querySelectorAll('.open-delete-modal').forEach(function (button) {

                button.addEventListener('click', function () {

                    selectedForm = button.closest('form');

                    modal.hidden = false;

                    cancelButton.focus();

                });

            });

            // Close the modal without deleting anything.
            cancelButton.addEventListener('click', function () {

                modal.hidden = true;
                selectedForm = null;

            });

            // Delete the selected course only after confirmation.
            confirmButton.addEventListener('click', function () {

                if (selectedForm) {
                    selectedForm.submit();
                }

            });

            // Close the modal when the user clicks outside it.
            modal.addEventListener('click', function (event) {

                if (event.target === modal) {
                    modal.hidden = true;
                    selectedForm = null;
                }

            });

            // Allow the Escape key to close the modal.
            document.addEventListener('keydown', function (event) {

                if (event.key === 'Escape' && !modal.hidden) {
                    modal.hidden = true;
                    selectedForm = null;
                }

            });

        });
    </script>

@endsection
