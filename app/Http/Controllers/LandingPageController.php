<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LandingPageController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        $featuredJobs = JobPosting::with('user')
            ->active()
            ->latest()
            ->take(6)
            ->get();

        $stats = [
            'total_jobs' => JobPosting::active()->count(),
            'total_companies' => JobPosting::distinct('company')->count(),
            'total_applications' => \App\Models\Application::count(),
        ];

        return Inertia::render('Landing', [
            'featuredJobs' => $featuredJobs,
            'stats' => $stats,
        ]);
    }
}