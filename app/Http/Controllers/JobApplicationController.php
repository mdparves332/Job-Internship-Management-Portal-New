<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;
use App\Models\Student;
use App\Models\JobApplication;

class JobApplicationController extends Controller
{
    // Apply for a Job
    public function apply(Request $request, $id)
    {
        // 1. Check Student Login
        if (!session()->has('student_id')) {
            return redirect()
                ->route('student.login')
                ->with('error', 'Please register or login before applying for a job.');
        }

        // 2. Get Logged-in Student
        $student = Student::find(session('student_id'));

        if (!$student) {
            session()->forget(['student_id', 'student_name']);

            return redirect()
                ->route('student.login')
                ->with('error', 'Student account not found. Please login again.');
        }

        // 3. Find Active Job
        $job = Job::where('status', 'Active')->findOrFail($id);

        // 4. Check Application Deadline
        if ($job->deadline && $job->deadline < now()->toDateString()) {
            return back()->withErrors([
                'application' => 'Application deadline has passed.',
            ]);
        }

        // 5. Check Duplicate Application
        $alreadyApplied = JobApplication::where('student_id', $student->id)
            ->where('job_id', $job->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->withErrors([
                'application' => 'You have already applied for this job.',
            ]);
        }

        // 6. Check Student CV
        if (empty($student->cv)) {
            return redirect()
                ->route('student.profile')
                ->withErrors([
                    'cv' => 'Please upload your CV before applying for a job.',
                ]);
        }

        // 7. Validate Cover Letter
        $validated = $request->validate([
            'cover_letter' => 'nullable|string|max:3000',
        ]);

        // 8. Create Job Application
        JobApplication::create([
            'student_id' => $student->id,
            'job_id' => $job->id,
            'cover_letter' => $validated['cover_letter'] ?? null,
            'status' => 'Pending',
        ]);

        // 9. Success Message
        return redirect()
            ->route('jobs.show', $job->id)
            ->with('success', 'Job application submitted successfully!');
    }
}
