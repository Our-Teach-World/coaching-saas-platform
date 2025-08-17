<?php

namespace App\Http\Controllers;

use App\Models\CoachingInstitute;
use Illuminate\Http\Request;

class MainController extends Controller
{
    /**
     * Display the main landing page.
     */
    public function index()
    {
        $featuredInstitutes = CoachingInstitute::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        $totalInstitutes = CoachingInstitute::where('status', 'active')->count();
        
        return view('main.index', compact('featuredInstitutes', 'totalInstitutes'));
    }

    /**
     * Display all coaching institutes.
     */
    public function institutes(Request $request)
    {
        $query = CoachingInstitute::where('status', 'active');

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Filter by city
        if ($request->has('city') && !empty($request->city)) {
            $query->where('city', $request->city);
        }

        // Filter by plan
        if ($request->has('plan') && !empty($request->plan)) {
            $query->where('plan', $request->plan);
        }

        $institutes = $query->orderBy('name', 'asc')->paginate(12);
        
        // Get unique cities for filter dropdown
        $cities = CoachingInstitute::where('status', 'active')
            ->whereNotNull('city')
            ->distinct()
            ->pluck('city')
            ->sort();

        return view('main.institutes', compact('institutes', 'cities'));
    }

    /**
     * Display a specific coaching institute.
     */
    public function showInstitute(CoachingInstitute $institute)
    {
        if ($institute->status !== 'active') {
            abort(404);
        }

        return view('main.institute-detail', compact('institute'));
    }

    /**
     * Display pricing plans.
     */
    public function pricing()
    {
        $plans = [
            'basic' => [
                'name' => 'Basic',
                'price' => 29,
                'features' => [
                    'Up to 50 students',
                    '5 teachers',
                    'Basic reporting',
                    'Email support',
                    'Student portal',
                    'Assignment management'
                ]
            ],
            'pro' => [
                'name' => 'Professional',
                'price' => 79,
                'features' => [
                    'Up to 200 students',
                    '15 teachers',
                    'Advanced reporting',
                    'Priority support',
                    'Custom branding',
                    'Attendance tracking',
                    'Fee management',
                    'Parent portal'
                ]
            ],
            'enterprise' => [
                'name' => 'Enterprise',
                'price' => 199,
                'features' => [
                    'Unlimited students',
                    'Unlimited teachers',
                    'Custom features',
                    '24/7 support',
                    'API access',
                    'Advanced analytics',
                    'Multi-location support',
                    'Custom integrations'
                ]
            ]
        ];

        return view('main.pricing', compact('plans'));
    }

    /**
     * Display about page.
     */
    public function about()
    {
        return view('main.about');
    }

    /**
     * Display contact page.
     */
    public function contact()
    {
        return view('main.contact');
    }

    /**
     * Handle contact form submission.
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Here you would typically send an email or store the message
        // For now, we'll just redirect back with a success message
        
        return redirect()->back()->with('success', 'Thank you for your message! We\'ll get back to you soon.');
    }
}
