{{-- Blade template documentation:
     resources/views/layouts/portal.blade.php renders application HTML and Livewire/Blade UI content.
     Comments alongside control directives explain the data and user interactions shown here. --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    @PwaHead

    <title>@yield('title', 'IT Department Portal')</title>

    <link rel="stylesheet" href="{{ asset('css/portal.css') }}">
</head>

<body>

    <!-- Website Header -->
    <header class="site-header">

        <div class="header-content">

            <!-- UCC Logo and Portal Name -->
            <a href="{{ route('home') }}" class="brand">

                <img src="{{ asset('images/logo.png') }}"
                     alt="UCC Logo"
                     class="site-logo">

                <span>IT Department Portal</span>

            </a>


            <!-- Navigation Menu -->
            
<nav class="main-nav">

    <ul class="nav-links">

        {{-- Home link --}}
        <li>
            <a href="{{ route('home') }}">Home</a>
        </li>

        {{-- Show different course links for admins and visitors --}}
        @auth
            @if(auth()->user()->is_admin)
                <li>
                    <a href="{{ route('admin.courses.index') }}">Courses</a>
                </li>
            @else
                <li>
                    <a href="{{ route('courses.index') }}">Courses</a>
                </li>
            @endif
        @else
            <li>
                <a href="{{ route('courses.index') }}">Courses</a>
            </li>
        @endauth

        {{-- Show different staff links for admins and visitors --}}
        @auth
            @if(auth()->user()->is_admin)
                <li>
                    <a href="{{ route('admin.staff.index') }}">Staff</a>
                </li>
            @else
                <li>
                    <a href="{{ route('staff.index') }}">Staff</a>
                </li>
            @endif
        @else
            <li>
                <a href="{{ route('staff.index') }}">Staff</a>
            </li>
        @endauth

        {{-- Contact the HOD --}}
        <li>
            <a href="{{ route('contact') }}">Contact the HOD</a>
        </li>

        {{-- Admin and visitor navigation --}}
        @auth

            @if(auth()->user()->is_admin)

                <li>
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                </li>

            @endif

            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="nav-logout">
                        Logout
                    </button>
                </form>
            </li>

        @else

            <li>
                <a href="{{ route('login') }}">Staff Login</a>
            </li>

        @endauth

    </ul>

</nav>


        </div>

    </header>


    <!-- Main Page Content -->
    <main class="page-content">

        @if(session('success'))
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')

    </main>


    <!-- Website Footer -->
    <footer class="site-footer">

        <p>
            &copy; {{ date('Y') }} IT Department Portal
        </p>

    </footer>


    <!-- Floating Email Button -->
    <a href="mailto:ithod@ucc.edu.jm"
       class="email-button"
       aria-label="Email the Head of Department">

        Email the HOD

    </a>
    
    @RegisterServiceWorkerScript

</body>

</html>
