@extends('layouts.tenant')

@section('title', $institute->name . ' - Premier Coaching Institute')
@section('description', $institute->description)

@section('content')
<!-- Hero Section -->
<section class="relative bg-gradient-to-r from-blue-600 to-purple-700 text-white overflow-hidden">
    <div class="absolute inset-0 bg-black opacity-20"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
        <div class="text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Welcome to {{ $institute->name }}
            </h1>
            <p class="text-xl md:text-2xl text-blue-100 max-w-3xl mx-auto mb-8">
                {{ $institute->tagline ?? 'Excellence in Education, Success in Every Step' }}
            </p>
            <div class="flex flex-col sm:flex-row gap-4 justify-center">
                <a href="{{ route('student.register') }}" class="bg-white text-blue-600 font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-colors">
                    Enroll Now
                </a>
                <a href="{{ route('tenant.courses') }}" class="border-2 border-white text-white font-semibold px-8 py-4 rounded-lg hover:bg-white hover:text-blue-600 transition-colors">
                    View Courses
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
@if($institute->show_stats ?? true)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
            <div class="p-6">
                <div class="text-4xl font-bold text-primary mb-2">{{ $institute->students_count ?? '500+' }}</div>
                <div class="text-gray-600">Students Enrolled</div>
            </div>
            <div class="p-6">
                <div class="text-4xl font-bold text-primary mb-2">{{ $institute->teachers_count ?? '25+' }}</div>
                <div class="text-gray-600">Expert Teachers</div>
            </div>
            <div class="p-6">
                <div class="text-4xl font-bold text-primary mb-2">{{ $institute->courses_count ?? '15+' }}</div>
                <div class="text-gray-600">Courses Offered</div>
            </div>
            <div class="p-6">
                <div class="text-4xl font-bold text-primary mb-2">{{ $institute->success_rate ?? '95%' }}</div>
                <div class="text-gray-600">Success Rate</div>
            </div>
        </div>
    </div>
</section>
@endif

<!-- About Section -->
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">
                    About {{ $institute->name }}
                </h2>
                <p class="text-lg text-gray-600 mb-6">
                    {{ $institute->description }}
                </p>
                
                @if($institute->features)
                <div class="space-y-4">
                    @foreach(json_decode($institute->features, true) as $feature)
                    <div class="flex items-start">
                        <svg class="w-6 h-6 text-primary mt-1 mr-3" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                        </svg>
                        <span class="text-gray-700">{{ $feature }}</span>
                    </div>
                    @endforeach
                </div>
                @endif
                
                <div class="mt-8">
                    <a href="{{ route('tenant.about') }}" class="bg-primary hover:bg-blue-700 text-white px-6 py-3 rounded-lg transition-colors">
                        Learn More About Us
                    </a>
                </div>
            </div>
            
            <div class="relative">
                @if($institute->hero_image)
                    <img src="{{ $institute->hero_image_url }}" alt="{{ $institute->name }}" class="rounded-lg shadow-xl">
                @else
                    <div class="bg-gradient-to-br from-blue-400 to-purple-500 rounded-lg shadow-xl h-96 flex items-center justify-center">
                        <div class="text-center text-white">
                            <div class="text-6xl font-bold mb-4">{{ substr($institute->name, 0, 1) }}</div>
                            <div class="text-xl">{{ $institute->name }}</div>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

<!-- Featured Courses -->
@if($courses->count() > 0)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Our Featured Courses
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Discover our comprehensive range of courses designed to help you achieve your academic and career goals.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($courses as $course)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center">
                    @if($course->image)
                        <img src="{{ $course->image_url }}" alt="{{ $course->name }}" class="h-full w-full object-cover">
                    @else
                        <div class="text-white text-center">
                            <div class="text-4xl font-bold mb-2">{{ substr($course->name, 0, 1) }}</div>
                            <div class="text-sm">{{ $course->name }}</div>
                        </div>
                    @endif
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $course->name }}</h3>
                    <p class="text-gray-600 mb-4 line-clamp-3">{{ Str::limit($course->description, 120) }}</p>
                    
                    <div class="flex items-center justify-between mb-4">
                        <span class="text-sm text-gray-500">Duration: {{ $course->duration ?? 'Flexible' }}</span>
                        @if($course->price)
                            <span class="text-lg font-bold text-primary">₹{{ number_format($course->price) }}</span>
                        @endif
                    </div>
                    
                    <a href="{{ route('student.register') }}" class="w-full bg-primary hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-center block transition-colors">
                        Enroll Now
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('tenant.courses') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg transition-colors">
                View All Courses
            </a>
        </div>
    </div>
</section>
@endif

<!-- Featured Teachers -->
@if($teachers->count() > 0 && ($institute->show_teachers ?? true))
<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Meet Our Expert Teachers
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Learn from experienced professionals who are passionate about your success.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($teachers as $teacher)
            <div class="bg-white rounded-lg shadow-lg overflow-hidden text-center hover:shadow-xl transition-shadow">
                <div class="h-48 bg-gradient-to-r from-gray-400 to-gray-600 flex items-center justify-center">
                    @if($teacher->photo)
                        <img src="{{ $teacher->photo_url }}" alt="{{ $teacher->name }}" class="h-full w-full object-cover">
                    @else
                        <div class="h-24 w-24 bg-white rounded-full flex items-center justify-center">
                            <span class="text-2xl font-bold text-gray-600">{{ substr($teacher->name, 0, 1) }}</span>
                        </div>
                    @endif
                </div>
                
                <div class="p-6">
                    <h3 class="text-xl font-semibold text-gray-900 mb-2">{{ $teacher->name }}</h3>
                    <p class="text-primary font-medium mb-2">{{ $teacher->subject ?? 'Subject Expert' }}</p>
                    <p class="text-gray-600 text-sm mb-4">{{ $teacher->qualification ?? 'Experienced Educator' }}</p>
                    
                    @if($teacher->experience)
                        <div class="text-sm text-gray-500">
                            {{ $teacher->experience }} years experience
                        </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        
        <div class="text-center mt-12">
            <a href="{{ route('tenant.teachers') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-8 py-3 rounded-lg transition-colors">
                Meet All Teachers
            </a>
        </div>
    </div>
</section>
@endif

<!-- Testimonials -->
@if($institute->show_testimonials ?? true)
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                What Our Students Say
            </h2>
            <p class="text-lg text-gray-600 max-w-2xl mx-auto">
                Hear from our successful students about their learning experience.
            </p>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Sample testimonials - in real implementation, these would come from database -->
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="h-12 w-12 bg-primary rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">A</span>
                    </div>
                    <div class="ml-4">
                        <div class="font-semibold">Arjun Sharma</div>
                        <div class="text-sm text-gray-600">JEE Topper 2023</div>
                    </div>
                </div>
                <p class="text-gray-700">"The teaching methodology and personalized attention helped me crack JEE with excellent rank. Highly recommended!"</p>
            </div>
            
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="h-12 w-12 bg-primary rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">P</span>
                    </div>
                    <div class="ml-4">
                        <div class="font-semibold">Priya Patel</div>
                        <div class="text-sm text-gray-600">NEET Qualifier</div>
                    </div>
                </div>
                <p class="text-gray-700">"Amazing faculty and comprehensive study material. The mock tests really prepared me for the actual exam."</p>
            </div>
            
            <div class="bg-gray-50 rounded-lg p-6">
                <div class="flex items-center mb-4">
                    <div class="h-12 w-12 bg-primary rounded-full flex items-center justify-center">
                        <span class="text-white font-bold">R</span>
                    </div>
                    <div class="ml-4">
                        <div class="font-semibold">Rahul Kumar</div>
                        <div class="text-sm text-gray-600">Board Topper</div>
                    </div>
                </div>
                <p class="text-gray-700">"The individual attention and doubt clearing sessions made all the difference in my board exam preparation."</p>
            </div>
        </div>
    </div>
</section>
@endif

<!-- Call to Action -->
<section class="py-16 bg-primary text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold mb-4">
            Ready to Start Your Journey?
        </h2>
        <p class="text-xl mb-8 text-blue-100 max-w-2xl mx-auto">
            Join thousands of successful students who have achieved their dreams with {{ $institute->name }}.
        </p>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('student.register') }}" class="bg-white text-primary font-semibold px-8 py-4 rounded-lg hover:bg-gray-100 transition-colors">
                Enroll Now
            </a>
            <a href="{{ route('tenant.contact') }}" class="border-2 border-white text-white font-semibold px-8 py-4 rounded-lg hover:bg-white hover:text-primary transition-colors">
                Contact Us
            </a>
        </div>
    </div>
</section>
@endsection

