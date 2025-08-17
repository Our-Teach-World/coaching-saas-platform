<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', $institute->name ?? 'Coaching Institute')</title>
    <meta name="description" content="@yield('description', $institute->description ?? 'Professional coaching institute')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary-color: {{ $institute->primary_color ?? '#3B82F6' }};
            --secondary-color: {{ $institute->secondary_color ?? '#8B5CF6' }};
        }
        
        .bg-primary { background-color: var(--primary-color); }
        .text-primary { color: var(--primary-color); }
        .border-primary { border-color: var(--primary-color); }
        .bg-secondary { background-color: var(--secondary-color); }
        .text-secondary { color: var(--secondary-color); }
    </style>
</head>
<body class="font-sans antialiased">
    <div class="min-h-screen bg-gray-100">
        <!-- Navigation -->
        <nav class="bg-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <!-- Logo -->
                        <div class="flex-shrink-0 flex items-center">
                            @if($institute->logo ?? false)
                                <img class="h-8 w-auto" src="{{ $institute->logo_url }}" alt="{{ $institute->name }}">
                            @else
                                <div class="h-8 w-8 bg-primary rounded flex items-center justify-center">
                                    <span class="text-white font-bold text-sm">{{ substr($institute->name ?? 'C', 0, 1) }}</span>
                                </div>
                            @endif
                            <span class="ml-2 text-xl font-bold text-gray-900">{{ $institute->name ?? 'Coaching Institute' }}</span>
                        </div>

                        <!-- Navigation Links -->
                        <div class="hidden md:ml-10 md:flex md:space-x-8">
                            <a href="{{ route('tenant.home') }}" class="text-gray-900 hover:text-primary px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tenant.home') ? 'text-primary' : '' }}">
                                Home
                            </a>
                            <a href="{{ route('tenant.about') }}" class="text-gray-900 hover:text-primary px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tenant.about') ? 'text-primary' : '' }}">
                                About
                            </a>
                            <a href="{{ route('tenant.courses') }}" class="text-gray-900 hover:text-primary px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tenant.courses') ? 'text-primary' : '' }}">
                                Courses
                            </a>
                            <a href="{{ route('tenant.teachers') }}" class="text-gray-900 hover:text-primary px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tenant.teachers') ? 'text-primary' : '' }}">
                                Teachers
                            </a>
                            <a href="{{ route('tenant.contact') }}" class="text-gray-900 hover:text-primary px-3 py-2 rounded-md text-sm font-medium {{ request()->routeIs('tenant.contact') ? 'text-primary' : '' }}">
                                Contact
                            </a>
                        </div>
                    </div>

                    <!-- Right side buttons -->
                    <div class="hidden md:flex md:items-center md:space-x-4">
                        <a href="{{ route('student.login') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">
                            Student Login
                        </a>
                        <a href="{{ route('teacher.login') }}" class="text-gray-700 hover:text-primary px-3 py-2 rounded-md text-sm font-medium">
                            Teacher Login
                        </a>
                        <a href="{{ route('student.register') }}" class="bg-primary hover:bg-blue-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors">
                            Enroll Now
                        </a>
                    </div>

                    <!-- Mobile menu button -->
                    <div class="md:hidden flex items-center">
                        <button type="button" class="mobile-menu-button text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-inset focus:ring-primary p-2 rounded-md">
                            <span class="sr-only">Open main menu</span>
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Mobile menu -->
                <div class="mobile-menu hidden md:hidden">
                    <div class="px-2 pt-2 pb-3 space-y-1 sm:px-3">
                        <a href="{{ route('tenant.home') }}" class="text-gray-900 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Home</a>
                        <a href="{{ route('tenant.about') }}" class="text-gray-900 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">About</a>
                        <a href="{{ route('tenant.courses') }}" class="text-gray-900 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Courses</a>
                        <a href="{{ route('tenant.teachers') }}" class="text-gray-900 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Teachers</a>
                        <a href="{{ route('tenant.contact') }}" class="text-gray-900 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Contact</a>
                        <div class="border-t border-gray-200 pt-4">
                            <a href="{{ route('student.login') }}" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Student Login</a>
                            <a href="{{ route('teacher.login') }}" class="text-gray-700 hover:text-primary block px-3 py-2 rounded-md text-base font-medium">Teacher Login</a>
                            <a href="{{ route('student.register') }}" class="bg-primary hover:bg-blue-700 text-white block px-3 py-2 rounded-md text-base font-medium mt-2">Enroll Now</a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <main>
            @yield('content')
        </main>

        <!-- Footer -->
        <footer class="bg-gray-800 text-white">
            <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                    <!-- Institute Info -->
                    <div class="col-span-1 md:col-span-2">
                        <div class="flex items-center mb-4">
                            @if($institute->logo ?? false)
                                <img class="h-8 w-auto" src="{{ $institute->logo_url }}" alt="{{ $institute->name }}">
                            @else
                                <div class="h-8 w-8 bg-primary rounded flex items-center justify-center">
                                    <span class="text-white font-bold text-sm">{{ substr($institute->name ?? 'C', 0, 1) }}</span>
                                </div>
                            @endif
                            <span class="ml-2 text-xl font-bold">{{ $institute->name ?? 'Coaching Institute' }}</span>
                        </div>
                        <p class="text-gray-300 mb-4">{{ $institute->description ?? 'Professional coaching institute providing quality education.' }}</p>
                        
                        @if($institute->address ?? false)
                        <div class="mb-2">
                            <span class="font-medium">Address:</span>
                            <p class="text-gray-300">{{ $institute->address }}</p>
                        </div>
                        @endif
                        
                        @if($institute->phone ?? false)
                        <div class="mb-2">
                            <span class="font-medium">Phone:</span>
                            <span class="text-gray-300">{{ $institute->phone }}</span>
                        </div>
                        @endif
                        
                        @if($institute->email ?? false)
                        <div class="mb-2">
                            <span class="font-medium">Email:</span>
                            <span class="text-gray-300">{{ $institute->email }}</span>
                        </div>
                        @endif
                    </div>

                    <!-- Quick Links -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Quick Links</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('tenant.home') }}" class="text-gray-300 hover:text-white">Home</a></li>
                            <li><a href="{{ route('tenant.about') }}" class="text-gray-300 hover:text-white">About Us</a></li>
                            <li><a href="{{ route('tenant.courses') }}" class="text-gray-300 hover:text-white">Our Courses</a></li>
                            <li><a href="{{ route('tenant.teachers') }}" class="text-gray-300 hover:text-white">Our Teachers</a></li>
                            <li><a href="{{ route('tenant.contact') }}" class="text-gray-300 hover:text-white">Contact Us</a></li>
                        </ul>
                    </div>

                    <!-- Student Portal -->
                    <div>
                        <h3 class="text-lg font-semibold mb-4">Student Portal</h3>
                        <ul class="space-y-2">
                            <li><a href="{{ route('student.login') }}" class="text-gray-300 hover:text-white">Student Login</a></li>
                            <li><a href="{{ route('student.register') }}" class="text-gray-300 hover:text-white">Student Registration</a></li>
                            <li><a href="{{ route('teacher.login') }}" class="text-gray-300 hover:text-white">Teacher Login</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-gray-700 mt-8 pt-8 text-center">
                    <p class="text-gray-300">
                        &copy; {{ date('Y') }} {{ $institute->name ?? 'Coaching Institute' }}. All rights reserved.
                        <span class="ml-4">Powered by <a href="{{ url('/') }}" class="text-primary hover:text-blue-300">CoachHub</a></span>
                    </p>
                </div>
            </div>
        </footer>
    </div>

    <!-- Mobile Menu Toggle Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuButton = document.querySelector('.mobile-menu-button');
            const mobileMenu = document.querySelector('.mobile-menu');

            if (mobileMenuButton && mobileMenu) {
                mobileMenuButton.addEventListener('click', function() {
                    mobileMenu.classList.toggle('hidden');
                });
            }
        });
    </script>
</body>
</html>

