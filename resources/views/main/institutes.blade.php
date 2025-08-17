@extends('layouts.main')

@section('title', 'Browse Coaching Institutes - CoachHub')
@section('description', 'Discover and compare coaching institutes. Find the perfect institute for your learning needs with advanced search and filtering.')

@section('content')
<!-- Hero Section -->
<section class="bg-gradient-to-r from-blue-600 to-purple-700 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl md:text-5xl font-bold mb-6">
                Browse Coaching Institutes
            </h1>
            <p class="text-xl text-blue-100 max-w-2xl mx-auto">
                Find the perfect coaching institute from our extensive directory
            </p>
        </div>
    </div>
</section>

<!-- Search and Filters -->
<section class="py-8 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <form method="GET" action="{{ route('institutes') }}" class="bg-white p-6 rounded-lg shadow-lg">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                    <input type="text" name="search" id="search" 
                           placeholder="Search institutes, subjects, locations..."
                           value="{{ request('search') }}"
                           class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                </div>
                
                <!-- City Filter -->
                <div>
                    <label for="city" class="block text-sm font-medium text-gray-700 mb-2">City</label>
                    <select name="city" id="city" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Cities</option>
                        @foreach($cities as $city)
                            <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>
                                {{ $city }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <!-- Plan Filter -->
                <div>
                    <label for="plan" class="block text-sm font-medium text-gray-700 mb-2">Plan</label>
                    <select name="plan" id="plan" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">All Plans</option>
                        <option value="basic" {{ request('plan') == 'basic' ? 'selected' : '' }}>Basic</option>
                        <option value="pro" {{ request('plan') == 'pro' ? 'selected' : '' }}>Professional</option>
                        <option value="enterprise" {{ request('plan') == 'enterprise' ? 'selected' : '' }}>Enterprise</option>
                    </select>
                </div>
            </div>
            
            <div class="mt-4 flex flex-col sm:flex-row gap-4">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg transition-colors">
                    Search Institutes
                </button>
                <a href="{{ route('institutes') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg transition-colors text-center">
                    Clear Filters
                </a>
            </div>
        </form>
    </div>
</section>

<!-- Results Section -->
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Results Header -->
        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $institutes->total() }} Coaching Institutes Found
                </h2>
                @if(request('search') || request('city') || request('plan'))
                    <p class="text-gray-600 mt-1">
                        Showing results for: 
                        @if(request('search'))
                            <span class="font-medium">"{{ request('search') }}"</span>
                        @endif
                        @if(request('city'))
                            <span class="font-medium">in {{ request('city') }}</span>
                        @endif
                        @if(request('plan'))
                            <span class="font-medium">{{ ucfirst(request('plan')) }} plan</span>
                        @endif
                    </p>
                @endif
            </div>
        </div>
        
        @if($institutes->count() > 0)
            <!-- Institutes Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($institutes as $institute)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                    <!-- Institute Header -->
                    <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                        @if($institute->logo)
                            <img src="{{ $institute->logo_url }}" alt="{{ $institute->name }}" class="h-20 w-20 object-contain bg-white rounded-lg p-2">
                        @else
                            <div class="h-20 w-20 bg-white rounded-lg flex items-center justify-center">
                                <span class="text-2xl font-bold text-blue-600">{{ substr($institute->name, 0, 1) }}</span>
                            </div>
                        @endif
                    </div>
                    
                    <!-- Institute Content -->
                    <div class="p-6">
                        <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $institute->name }}</h3>
                        <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit($institute->description, 120) }}</p>
                        
                        <!-- Institute Details -->
                        <div class="space-y-2 mb-4">
                            @if($institute->city)
                            <div class="flex items-center text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $institute->city }}, {{ $institute->state }}
                            </div>
                            @endif
                            
                            @if($institute->owner_name)
                            <div class="flex items-center text-gray-500">
                                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                                </svg>
                                {{ $institute->owner_name }}
                            </div>
                            @endif
                        </div>
                        
                        <!-- Plan Badge -->
                        <div class="flex items-center justify-between mb-4">
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                {{ $institute->plan_display_name }}
                            </span>
                            
                            @if($institute->isOnTrial())
                                <span class="bg-yellow-100 text-yellow-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                    Trial
                                </span>
                            @elseif($institute->isSubscriptionActive())
                                <span class="bg-green-100 text-green-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                    Active
                                </span>
                            @endif
                        </div>
                        
                        <!-- Action Buttons -->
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
            
            <!-- Pagination -->
            <div class="mt-12">
                {{ $institutes->appends(request()->query())->links() }}
            </div>
        @else
            <!-- No Results -->
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6-4h6m2 5.291A7.962 7.962 0 0112 15c-2.34 0-4.47-.881-6.08-2.33"></path>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">No institutes found</h3>
                <p class="mt-1 text-sm text-gray-500">Try adjusting your search criteria or browse all institutes.</p>
                <div class="mt-6">
                    <a href="{{ route('institutes') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                        Browse All Institutes
                    </a>
                </div>
            </div>
        @endif
    </div>
</section>

<!-- Call to Action -->
<section class="py-16 bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl font-bold mb-4">
            Don't see your institute listed?
        </h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            Join our platform and start managing your coaching institute with our comprehensive tools
        </p>
        
        <a href="{{ route('onboarding.index') }}" class="bg-white text-blue-600 font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-colors">
            Add Your Institute
        </a>
    </div>
</section>
@endsection

