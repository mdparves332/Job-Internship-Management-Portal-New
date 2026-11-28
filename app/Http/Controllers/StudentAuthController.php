<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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

        $student = Student::where('email', $request->email)->first();

        if ($student && Hash::check($request->password, $student->password)) {

            session([
                'student_id' => $student->id,
                'student_name' => $student->name,
            ]);

            return redirect()->route('student.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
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

        $student = Student::findOrFail(session('student_id'));

        return view('student.dashboard', compact('student'));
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

        // Validate profile picture (Maximum 100 MB)
        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:102400',
        ]);

        $student = Student::findOrFail(session('student_id'));

        try {

            // Upload new picture to Supabase S3
            $path = $request->file('profile_picture')
                ->store('profile-pictures', 's3');

            if (!$path) {
                return back()->with(
                    'error',
                    'Profile picture upload failed. Please try again.'
                );
            }

            // Delete previous picture from Supabase if it exists
            if (
                $student->profile_picture &&
                Storage::disk('s3')->exists($student->profile_picture)
            ) {
                Storage::disk('s3')->delete($student->profile_picture);
            }

            // Save new picture path
            $student->profile_picture = $path;
            $student->save();

            return redirect()
                ->route('student.profile')
                ->with('success', 'Profile picture uploaded successfully!');

        } catch (\Exception $e) {

            \Log::error('Profile picture upload failed: ' . $e->getMessage());

            return back()->with(
                'error',
                'Profile picture upload failed. Please try again.'
            );
        }
    }
}
