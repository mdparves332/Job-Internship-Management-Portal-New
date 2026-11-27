<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class StudentAuthController extends Controller
{
    // Show Login Page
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
                ->withErrors(['email' => 'Please login first.']);
        }

        $student = Student::findOrFail(session('student_id'));

        return view('student.dashboard', compact('student'));
    }

    // Student Logout
    public function logout()
    {
        session()->forget(['student_id', 'student_name']);

        return redirect()->route('student.login');
    }

    // Upload Profile Picture
    public function updateProfilePicture(Request $request)
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $request->validate([
            'profile_picture' => 'required|image|mimes:jpg,jpeg,png,webp|max:102400',
        ]);

        $student = Student::findOrFail(session('student_id'));

        if ($student->profile_picture) {
            Storage::disk('public')->delete($student->profile_picture);
        }

        $path = $request->file('profile_picture')
            ->store('profile-pictures', 'public');

        $student->profile_picture = $path;
        $student->save();

        return redirect()
            ->route('student.dashboard')
            ->with('success', 'Profile picture uploaded successfully!');
    }
}