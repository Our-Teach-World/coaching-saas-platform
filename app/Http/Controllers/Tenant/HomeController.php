<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\CoachingInstitute;
use App\Models\Course;
use App\Models\Teacher;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the tenant homepage.
     */
    public function index()
    {
        // Get current tenant's coaching institute
        $institute = $this->getCurrentInstitute();
        
        // Get featured courses (limit to 6)
        $courses = Course::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();
        
        // Get featured teachers (limit to 4)
        $teachers = Teacher::where('status', 'active')
            ->orderBy('created_at', 'desc')
            ->limit(4)
            ->get();
        
        return view('tenant.home.index', compact('institute', 'courses', 'teachers'));
    }

    /**
     * Display the about page.
     */
    public function about()
    {
        $institute = $this->getCurrentInstitute();
        
        return view('tenant.home.about', compact('institute'));
    }

    /**
     * Display the courses page.
     */
    public function courses()
    {
        $institute = $this->getCurrentInstitute();
        
        $courses = Course::where('status', 'active')
            ->orderBy('name', 'asc')
            ->paginate(12);
        
        return view('tenant.home.courses', compact('institute', 'courses'));
    }

    /**
     * Display the teachers page.
     */
    public function teachers()
    {
        $institute = $this->getCurrentInstitute();
        
        $teachers = Teacher::where('status', 'active')
            ->orderBy('name', 'asc')
            ->paginate(12);
        
        return view('tenant.home.teachers', compact('institute', 'teachers'));
    }

    /**
     * Display the contact page.
     */
    public function contact()
    {
        $institute = $this->getCurrentInstitute();
        
        return view('tenant.home.contact', compact('institute'));
    }

    /**
     * Handle contact form submission.
     */
    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:2000',
        ]);

        // Here you would typically send an email or store the message
        // For now, we'll just redirect back with a success message
        
        return redirect()->back()->with('success', 'Thank you for your message! We\'ll get back to you soon.');
    }

    /**
     * Get the current tenant's coaching institute.
     */
    private function getCurrentInstitute()
    {
        // Get the current tenant's subdomain
        $subdomain = tenant('id');
        
        // Find the coaching institute by subdomain
        $institute = CoachingInstitute::where('subdomain', $subdomain)->first();
        
        if (!$institute) {
            abort(404, 'Institute not found');
        }
        
        return $institute;
    }
}
