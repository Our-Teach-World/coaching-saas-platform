@extends('layouts.main')

@section('title', 'CoachHub - Find the Best Coaching Institutes')
@section('description', 'Discover top coaching institutes and manage your coaching business with our comprehensive platform. Join thousands of successful institutes.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Find the Perfect
                <span class="text-yellow-300">Coaching Institute</span>
            </h1>
            <p class="text-xl md:text-2xl mb-8 text-blue-100 max-w-3xl mx-auto">
                Connect with top coaching institutes or grow your own with our comprehensive management platform
            </p>
            
            <!-- Search Bar -->
            <div class="max-w-2xl mx-auto mb-8">
                <form action="{{ route('institutes') }}" method="GET" class="flex flex-col sm:flex-row gap-4">
                    <div class="flex-1">
                        <input type="text" name="search" placeholder="Search for coaching institutes, subjects, or locations..." 
                               class="w-full px-6 py-4 rounded-lg text-gray-900 text-lg focus:outline-none focus:ring-4 focus:ring-blue-300"
                               value="{{ request('search') }}">
                    </div>
                    <button type="submit" class="bg-yellow-500 hover:bg-yellow-600 text-gray-900 font-semibold px-8 py-4 rounded-lg transition-colors">
                        Search
                    </button>
                </form>
            </div>
            
            <!-- CTA Buttons -->
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('institutes') }}" class="bg-white text-blue-600 font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-colors">
                    Browse All Institutes
                </a>
                <a href="{{ route('onboarding.index') }}" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-8 py-4 rounded-lg transition-colors">
                    Start Your Institute
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-center">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="text-3xl font-bold text-blue-600 mb-2">{{ $totalInstitutes }}+</div>
                <div class="text-gray-600">Active Institutes</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="text-3xl font-bold text-green-600 mb-2">10,000+</div>
                <div class="text-gray-600">Students Enrolled</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="text-3xl font-bold text-purple-600 mb-2">500+</div>
                <div class="text-gray-600">Expert Teachers</div>
            </div>
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <div class="text-3xl font-bold text-orange-600 mb-2">50+</div>
                <div class="text-gray-600">Cities Covered</div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Institutes -->
@if($featuredInstitutes->count() > 0)
<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Featured Coaching Institutes
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Discover top-rated coaching institutes that are making a difference in students' lives
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($featuredInstitutes as $institute)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                    @if($institute->logo)
                        <img src="{{ $institute->logo_url }}" alt="{{ $institute->name }}" class="h-20 w-20 object-contain bg-white rounded-lg p-2">
                    @else
                        <div class="h-20 w-20 bg-white rounded-lg flex items-center justify-center">
                            <span class="text-2xl font-bold text-blue-600">{{ substr($institute->name, 0, 1) }}</span>
                        </div>
                    @endif
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $institute->name }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit($institute->description, 120) }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        @if($institute->city)
                        <div class="flex items-center text-gray-500">
                            <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                            </svg>
                            {{ $institute->city }}
                        </div>
                        @endif
                        
                        <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                            {{ $institute->plan_display_name }}
                        </span>
                    </div>
                    
                    <div class="flex justify-between items-center">
                        <a href="{{ $institute->url }}" target="_blank" class="text-blue-600 hover:text-blue-800 font-medium">
                            Visit Institute →
                        </a>
                        <a href="{{ route('institute.show', $institute) }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm transition-colors">
                            Learn More
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('institutes') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-8 py-4 rounded-lg transition-colors">
                View All Institutes
            </a>
        </div>
    </div>
</section>
@endif

<!-- Features Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Why Choose CoachHub?
            </h2>
            <p class="text-xl text-gray-600 max-w-2xl mx-auto">
                Everything you need to find the perfect coaching institute or manage your own
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Easy Discovery</h3>
                <p class="text-gray-600">Find coaching institutes by location, subject, rating, and more with our advanced search and filtering system.</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Verified Quality</h3>
                <p class="text-gray-600">All institutes are verified and rated by real students. Read reviews and make informed decisions.</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Complete Management</h3>
                <p class="text-gray-600">Comprehensive platform for institutes to manage students, teachers, courses, assignments, and more.</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Fast & Reliable</h3>
                <p class="text-gray-600">Lightning-fast platform with 99.9% uptime. Your data is secure and always accessible.</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">24/7 Support</h3>
                <p class="text-gray-600">Round-the-clock customer support to help you with any questions or technical issues.</p>
            </div>
            
            <div class="bg-white p-8 rounded-lg shadow-lg text-center">
                <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-900 mb-4">Affordable Pricing</h3>
                <p class="text-gray-600">Flexible pricing plans that grow with your institute. Start free and upgrade as you expand.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-16 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            Ready to Get Started?
        </h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            Join thousands of successful coaching institutes or find the perfect one for your learning journey
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('onboarding.index') }}" class="bg-white text-blue-600 font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-colors">
                Start Your Institute
            </a>
            <a href="{{ route('institutes') }}" class="bg-blue-700 hover:bg-blue-800 text-white font-semibold px-8 py-4 rounded-lg transition-colors border-2 border-blue-400">
                Find an Institute
            </a>
        </div>
    </div>
</section>
@endsection

