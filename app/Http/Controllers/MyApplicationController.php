<?php
namespace App\Http\Controllers;
use App\Models\JobApplication;
class MyApplicationController extends Controller
{
    // Show Student Applications
    public function index()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $applications = JobApplication::with('job')
            ->where('student_id', session('student_id'))
            ->latest()
            ->get();

        return view('student.my-applications', compact('applications'));
    }
}
