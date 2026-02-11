<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use App\Models\Application;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Display the dashboard.
     */
    public function index()
    {
        $userId = auth()->id();

        $stats = [
            'total_jobs' => JobPosting::where('posted_by', $userId)->count(),
            'active_jobs' => JobPosting::where('posted_by', $userId)->where('status', 'active')->count(),
            'total_applications' => Application::whereHas('jobPosting', function($query) use ($userId) {
                $query->where('posted_by', $userId);
            })->count(),
            'pending_applications' => Application::whereHas('jobPosting', function($query) use ($userId) {
                $query->where('posted_by', $userId);
            })->where('status', 'pending')->count(),
        ];

        $recentJobs = JobPosting::where('posted_by', $userId)
            ->withCount('applications')
            ->latest()
            ->take(5)
            ->get();

        $recentApplications = Application::whereHas('jobPosting', function($query) use ($userId) {
                $query->where('posted_by', $userId);
            })
            ->with('jobPosting')
            ->latest()
            ->take(5)
            ->get();

        return Inertia::render('Dashboard/Index', [
            'stats' => $stats,
            'recentJobs' => $recentJobs,
            'recentApplications' => $recentApplications,
        ]);
    }
}