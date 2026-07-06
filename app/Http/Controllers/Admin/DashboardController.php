<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Notice;
use App\Models\JobCircular;
use App\Models\Resume;
use App\Models\Subscriber;
use App\Models\ContactSubmission;
use App\Models\BanLog;
use App\Models\LiveDataPlan;

class DashboardController extends Controller
{
    /**
     * Show the main admin dashboard.
     */
    public function index()
    {
        $stats = [
            'posts' => Post::count(),
            'notices' => Notice::count(),
            'jobs' => JobCircular::where('status', 'active')->count(),
            'resumes' => Resume::count(),
            'subscribers' => Subscriber::where('status', 'subscribed')->count(),
            'submissions' => ContactSubmission::where('status', 'unread')->count(),
            'bans' => BanLog::active()->count(),
            'social_plans' => LiveDataPlan::where('status', 'planned')->count(),
        ];

        $recentSubmissions = ContactSubmission::latest()->limit(5)->get();
        $recentResumes = Resume::with('jobCircular')->latest()->limit(5)->get();
        $upcomingSocialPlans = LiveDataPlan::where('status', 'planned')->orderBy('scheduled_at', 'asc')->limit(5)->get();

        return view('admin.dashboard', compact('stats', 'recentSubmissions', 'recentResumes', 'upcomingSocialPlans'));
    }
}
