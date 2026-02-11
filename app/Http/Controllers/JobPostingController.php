<?php

namespace App\Http\Controllers;

use App\Models\JobPosting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class JobPostingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = JobPosting::query()->with('user');

        // Apply status filter - only show active jobs on public page
        $query->where('status', 'active');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('company', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Location filter
        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        // Employment type filter
        if ($request->filled('types') && is_array($request->types) && count($request->types) > 0) {
            $query->whereIn('employment_type', $request->types);
        }

        $jobs = $query->latest()->paginate(12)->withQueryString();

        return Inertia::render('Jobs/Index', [
            'jobs' => $jobs,
            'filters' => $request->only(['search', 'location', 'types'])
        ]);
    }

    /**
     * Display a listing of the user's job postings
     */
    public function myJobs()
    {
        $jobs = JobPosting::where('posted_by', auth()->id())
            ->withCount('applications')
            ->latest()
            ->get();

        return Inertia::render('Dashboard/MyJobs', [
            'jobs' => $jobs
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('Dashboard/CreateJob');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'employment_type' => 'required|in:Full-time,Part-time,Contract,Remote,Internship',
            'category' => 'nullable|string|max:255',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'status' => 'required|in:active,inactive,draft',
            'expires_at' => 'nullable|date',
        ]);

        $validated['posted_by'] = auth()->id();

        $job = JobPosting::create($validated);

        return redirect()->route('dashboard.jobs.index')
            ->with('success', 'Job posting created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(JobPosting $job)
    {
        $job->incrementViews();
        $job->load('user', 'applications');

        return Inertia::render('Jobs/Show', [
            'job' => $job
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(JobPosting $job)
    {
        $this->authorize('update', $job);

        return Inertia::render('Dashboard/EditJob', [
            'job' => $job
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, JobPosting $job)
    {
        $this->authorize('update', $job);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'description' => 'required|string',
            'location' => 'required|string|max:255',
            'salary_range' => 'nullable|string|max:255',
            'employment_type' => 'required|in:Full-time,Part-time,Contract,Remote,Internship',
            'category' => 'nullable|string|max:255',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'status' => 'required|in:active,inactive,closed,draft',
            'expires_at' => 'nullable|date',
        ]);

        $job->update($validated);

        return redirect()->route('dashboard.jobs.index')
            ->with('success', 'Job posting updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(JobPosting $job)
    {
        $this->authorize('delete', $job);

        $job->delete();

        return redirect()->route('dashboard.jobs.index')
            ->with('success', 'Job posting deleted successfully!');
    }
}