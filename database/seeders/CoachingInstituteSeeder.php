<?php

namespace Database\Seeders;

use App\Models\CoachingInstitute;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CoachingInstituteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $institutes = [
            [
                'name' => 'Elite Math Academy',
                'slug' => 'elite-math-academy',
                'subdomain' => 'elite-math',
                'description' => 'Premier mathematics coaching institute specializing in JEE, NEET, and board exam preparation. With over 15 years of experience and a proven track record of success.',
                'owner_name' => 'Dr. Rajesh Kumar',
                'owner_email' => 'rajesh@elitemath.com',
                'owner_phone' => '+91-9876543210',
                'address' => '123 Education Street, Sector 15',
                'city' => 'Delhi',
                'state' => 'Delhi',
                'country' => 'India',
                'postal_code' => '110001',
                'website' => 'https://elitemath.com',
                'status' => 'active',
                'plan' => 'pro',
                'trial_ends_at' => null,
                'subscription_ends_at' => now()->addYear(),
                'settings' => [
                    'show_teacher_slider' => true,
                    'show_testimonials' => true,
                    'primary_color' => '#3B82F6',
                    'secondary_color' => '#10B981'
                ]
            ],
            [
                'name' => 'Science Plus Coaching',
                'slug' => 'science-plus-coaching',
                'subdomain' => 'science-plus',
                'description' => 'Comprehensive science coaching for Physics, Chemistry, and Biology. Expert faculty with IIT and medical college backgrounds.',
                'owner_name' => 'Prof. Anita Sharma',
                'owner_email' => 'anita@scienceplus.com',
                'owner_phone' => '+91-9876543211',
                'address' => '456 Knowledge Park, Block A',
                'city' => 'Mumbai',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '400001',
                'website' => 'https://scienceplus.com',
                'status' => 'active',
                'plan' => 'basic',
                'trial_ends_at' => null,
                'subscription_ends_at' => now()->addMonths(6),
                'settings' => [
                    'show_teacher_slider' => true,
                    'show_testimonials' => false,
                    'primary_color' => '#10B981',
                    'secondary_color' => '#F59E0B'
                ]
            ],
            [
                'name' => 'English Mastery Institute',
                'slug' => 'english-mastery-institute',
                'subdomain' => 'english-mastery',
                'description' => 'Specialized English language coaching for IELTS, TOEFL, and competitive exams. Improve your communication skills with expert guidance.',
                'owner_name' => 'Ms. Sarah Johnson',
                'owner_email' => 'sarah@englishmastery.com',
                'owner_phone' => '+91-9876543212',
                'address' => '789 Language Center, Main Road',
                'city' => 'Bangalore',
                'state' => 'Karnataka',
                'country' => 'India',
                'postal_code' => '560001',
                'website' => 'https://englishmastery.com',
                'status' => 'active',
                'plan' => 'enterprise',
                'trial_ends_at' => null,
                'subscription_ends_at' => now()->addYears(2),
                'settings' => [
                    'show_teacher_slider' => false,
                    'show_testimonials' => true,
                    'primary_color' => '#8B5CF6',
                    'secondary_color' => '#EF4444'
                ]
            ],
            [
                'name' => 'Tech Coding Bootcamp',
                'slug' => 'tech-coding-bootcamp',
                'subdomain' => 'tech-coding',
                'description' => 'Learn programming and software development with hands-on projects. Full-stack development, data science, and AI/ML courses available.',
                'owner_name' => 'Mr. Arjun Patel',
                'owner_email' => 'arjun@techcoding.com',
                'owner_phone' => '+91-9876543213',
                'address' => '321 Tech Hub, IT Park',
                'city' => 'Pune',
                'state' => 'Maharashtra',
                'country' => 'India',
                'postal_code' => '411001',
                'website' => 'https://techcoding.com',
                'status' => 'active',
                'plan' => 'pro',
                'trial_ends_at' => null,
                'subscription_ends_at' => now()->addYear(),
                'settings' => [
                    'show_teacher_slider' => true,
                    'show_testimonials' => true,
                    'primary_color' => '#F59E0B',
                    'secondary_color' => '#3B82F6'
                ]
            ],
            [
                'name' => 'Commerce Excellence Center',
                'slug' => 'commerce-excellence-center',
                'subdomain' => 'commerce-excellence',
                'description' => 'CA, CS, CMA, and commerce coaching with experienced chartered accountants and company secretaries as faculty.',
                'owner_name' => 'CA Priya Gupta',
                'owner_email' => 'priya@commerceexcellence.com',
                'owner_phone' => '+91-9876543214',
                'address' => '654 Business District, Tower B',
                'city' => 'Chennai',
                'state' => 'Tamil Nadu',
                'country' => 'India',
                'postal_code' => '600001',
                'website' => 'https://commerceexcellence.com',
                'status' => 'active',
                'plan' => 'basic',
                'trial_ends_at' => null,
                'subscription_ends_at' => now()->addMonths(8),
                'settings' => [
                    'show_teacher_slider' => false,
                    'show_testimonials' => false,
                    'primary_color' => '#EF4444',
                    'secondary_color' => '#8B5CF6'
                ]
            ],
            [
                'name' => 'Art & Design Studio',
                'slug' => 'art-design-studio',
                'subdomain' => 'art-design',
                'description' => 'Creative arts coaching for NIFT, NID, and fine arts entrance exams. Portfolio development and skill enhancement programs.',
                'owner_name' => 'Ms. Kavya Reddy',
                'owner_email' => 'kavya@artdesign.com',
                'owner_phone' => '+91-9876543215',
                'address' => '987 Creative Hub, Arts Quarter',
                'city' => 'Hyderabad',
                'state' => 'Telangana',
                'country' => 'India',
                'postal_code' => '500001',
                'website' => 'https://artdesign.com',
                'status' => 'active',
                'plan' => 'pro',
                'trial_ends_at' => null,
                'subscription_ends_at' => now()->addYear(),
                'settings' => [
                    'show_teacher_slider' => true,
                    'show_testimonials' => true,
                    'primary_color' => '#EC4899',
                    'secondary_color' => '#10B981'
                ]
            ]
        ];

        foreach ($institutes as $instituteData) {
            CoachingInstitute::updateOrCreate(
                ['slug' => $instituteData['slug']],
                $instituteData
            );
        }
    }
}
