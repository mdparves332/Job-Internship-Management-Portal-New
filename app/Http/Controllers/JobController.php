<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Company;
use App\Models\JobApplication;

class JobController extends Controller
{
    // Show Job Creation Form
    public function create()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        return view('jobs.create');
    }

    // Save New Job
    public function store(Request $request)
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $company = Company::findOrFail(session('company_id'));

        $validated = $request->validate([
            'job_title' => 'required|string|max:255',
            'location' => 'nullable|string|max:255',
            'job_type' => 'required|in:Full-time,Part-time,Internship',
            'salary' => 'nullable|string|max:100',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'deadline' => 'nullable|date|after_or_equal:today',
        ]);

        $validated['company_id'] = $company->id;
        $validated['company_name'] = $company->company_name;

        // New jobs wait for Admin approval
        $validated['status'] = 'Pending';

        Job::create($validated);

        return redirect()
            ->route('company.dashboard')
            ->with('success', 'Job posted successfully! Waiting for admin approval.');
    }

    // Explore All Active Jobs
    // Everyone can view without registration
    public function index()
    {
        $query = Job::where('status', 'Active');

        // Hide already-applied jobs from logged-in student's job list
        if (session()->has('student_id')) {

            $appliedJobIds = JobApplication::where(
                'student_id',
                session('student_id')
            )->pluck('job_id');

            $query->whereNotIn('id', $appliedJobIds);
        }

        $jobs = $query->latest()->get();

        return view('jobs.index', compact('jobs'));
    }

    // Explore Internship Jobs
    // Everyone can view without registration
    public function internships()
    {
        $query = Job::where('status', 'Active')
            ->where('job_type', 'Internship');

        // Hide already-applied internships from logged-in student's list
        if (session()->has('student_id')) {

            $appliedJobIds = JobApplication::where(
                'student_id',
                session('student_id')
            )->pluck('job_id');

            $query->whereNotIn('id', $appliedJobIds);
        }

        $jobs = $query->latest()->get();

        return view('jobs.index', compact('jobs'));
    }

    // Show Job Details to Everyone
    public function show($id)
    {
        $job = Job::where('status', 'Active')
            ->findOrFail($id);

        // Everyone can view job details,
        // including students who already applied.

        return view('jobs.show', compact('job'));
    }
}
