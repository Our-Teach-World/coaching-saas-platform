<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Assignment;
use App\Models\CoachingInstitute;
use App\Models\Course;
use App\Models\Notification;
use App\Models\Student;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard.
     */
    public function index()
    {
        // Get the current user's coaching institute
        $institute = $this->getCurrentInstitute();
        
        // Get dashboard statistics
        $stats = [
            'total_students' => Student::count(),
            'active_students' => Student::where('status', 'active')->count(),
            'total_teachers' => Teacher::count(),
            'active_teachers' => Teacher::where('status', 'active')->count(),
            'total_courses' => Course::count(),
            'active_courses' => Course::where('status', 'active')->count(),
            'total_assignments' => Assignment::count(),
            'pending_assignments' => Assignment::where('status', 'pending')->count(),
        ];
        
        // Get recent activities
        $recentStudents = Student::orderBy('created_at', 'desc')->limit(5)->get();
        $recentAssignments = Assignment::with('course')
            ->orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        // Get upcoming deadlines
        $upcomingDeadlines = Assignment::where('due_date', '>=', now())
            ->where('due_date', '<=', now()->addDays(7))
            ->orderBy('due_date', 'asc')
            ->limit(5)
            ->get();
        
        // Get recent notifications
        $notifications = Notification::orderBy('created_at', 'desc')
            ->limit(5)
            ->get();
        
        return view('admin.dashboard', compact(
            'institute',
            'stats',
            'recentStudents',
            'recentAssignments',
            'upcomingDeadlines',
            'notifications'
        ));
    }
    
    /**
     * Get the current user's coaching institute.
     * For now, we'll use the first institute. In a real multi-tenant setup,
     * this would be determined by the current tenant context.
     */
    private function getCurrentInstitute()
    {
        // For demo purposes, we'll associate the logged-in user with the first institute
        // In a real application, this would be based on user roles and relationships
        return CoachingInstitute::first() ?? new CoachingInstitute([
            'name' => 'Demo Institute',
            'description' => 'Demo coaching institute for testing',
        ]);
    }
}
