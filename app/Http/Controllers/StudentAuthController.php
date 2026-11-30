<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class StudentAuthController extends Controller
{
    // Student Login Page
    public function showLogin()
    {
        return view('student.login');
    }

    // Student Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        try {
            $student = Student::where('email', $request->email)->first();

            if (!$student || !Hash::check($request->password, $student->password)) {
                return back()->withErrors([
                    'email' => 'Invalid email or password.',
                ])->onlyInput('email');
            }

            session([
                'student_id' => $student->id,
                'student_name' => $student->name,
            ]);

            return redirect()->route('student.dashboard');

        } catch (\Throwable $e) {

            Log::error('Student login error', [
                'message' => $e->getMessage(),
                'email' => $request->email,
            ]);

            return back()->withErrors([
                'email' => 'Login failed due to a server error. Please try again.',
            ])->onlyInput('email');
        }
    }

    // Student Dashboard
    public function dashboard()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login')
                ->withErrors([
                    'email' => 'Please login first.'
                ]);
        }

        try {
            $student = Student::findOrFail(session('student_id'));

            return view('student.dashboard', compact('student'));

        } catch (\Throwable $e) {

            Log::error('Student dashboard error', [
                'student_id' => session('student_id'),
                'message' => $e->getMessage(),
            ]);

            return response(
                'Student dashboard could not be loaded. Please check the server error log.',
                500
            );
        }
    }

    // Student Logout
    public function logout()
    {
        session()->forget([
            'student_id',
            'student_name'
        ]);

        return redirect()->route('student.login');
    }

    // Upload Profile Picture to Supabase Storage
    public function updateProfilePicture(Request $request)
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:102400',
        ]);

        try {
            $student = Student::findOrFail(session('student_id'));

            $path = $request->file('profile_picture')
                ->store('profile-pictures', 's3');

            if (!$path) {
                return back()->with(
                    'error',
                    'Profile picture upload failed. Please try again.'
                );
            }

            if ($student->profile_picture) {
                Storage::disk('s3')->delete($student->profile_picture);
            }

            $student->profile_picture = $path;
            $student->save();

            return redirect()
                ->route('student.profile')
                ->with('success', 'Profile picture uploaded successfully!');

        } catch (\Throwable $e) {

            Log::error('Profile picture upload failed', [
                'message' => $e->getMessage(),
            ]);

            return back()->with(
                'error',
                'Profile picture upload failed. Please try again.'
            );
        }
    }
}
