{{-- Blade template documentation:
     resources/views/components/auth-session-status.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
@props([
    'status',
])

@if ($status)
    <div {{ $attributes->merge(['class' => 'font-medium text-sm text-green-600']) }}>
        {{ $status }}
    </div>
@endif
