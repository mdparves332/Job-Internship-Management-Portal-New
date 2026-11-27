<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Student;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // Registration Page
    public function create()
    {
        return view('student.register');
    }

    // Save Student Registration
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:students,email',
            'phone' => 'nullable|string|max:20',
            'university' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'student_id' => 'nullable|string|max:100',
            'age' => 'nullable|integer|min:13|max:100',
            'gender' => 'nullable|in:Male,Female,Other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',

            'password' => 'required|string|min:8|confirmed',

            // Recovery PIN
            'recovery_pin' => 'required|digits:6|confirmed',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        // Hash Recovery PIN
        $validated['recovery_pin'] = Hash::make(
            $validated['recovery_pin']
        );

        $validated['recovery_pin_attempts'] = 0;
        $validated['recovery_pin_locked_until'] = null;

        Student::create($validated);

        return redirect()
            ->route('student.register')
            ->with('success', 'Registration successful!');
    }

    // Show Student Profile
    public function profile()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $student = Student::findOrFail(session('student_id'));

        return view('student.profile', compact('student'));
    }

    // Update Student Profile and CV Only
    public function updateProfile(Request $request)
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $student = Student::findOrFail(session('student_id'));

        $validated = $request->validate([
            'name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                Rule::unique('students', 'email')->ignore($student->id),
            ],

            'phone' => 'nullable|string|max:20',
            'university' => 'nullable|string|max:255',
            'department' => 'nullable|string|max:255',
            'student_id' => 'nullable|string|max:100',
            'age' => 'nullable|integer|min:13|max:100',
            'gender' => 'nullable|in:Male,Female,Other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,AB+,AB-,O+,O-',

            'cv' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        $student->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'university' => $validated['university'] ?? null,
            'department' => $validated['department'] ?? null,
            'student_id' => $validated['student_id'] ?? null,
            'age' => $validated['age'] ?? null,
            'gender' => $validated['gender'] ?? null,
            'blood_group' => $validated['blood_group'] ?? null,
        ]);

        // Upload New CV
        if ($request->hasFile('cv')) {

            if ($student->cv && Storage::disk('public')->exists($student->cv)) {
                Storage::disk('public')->delete($student->cv);
            }

            $cvPath = $request->file('cv')->store('cvs', 'public');

            $student->cv = $cvPath;
            $student->save();
        }

        return redirect()
            ->route('student.profile')
            ->with('success', 'Student profile updated successfully!');
    }

    // Update Student Password Separately
    public function updatePassword(Request $request)
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $student = Student::findOrFail(session('student_id'));

        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $student->password)) {
            return back()->withErrors([
                'current_password' => 'Your current password is incorrect.'
            ]);
        }

        $student->password = Hash::make($request->new_password);
        $student->save();

        return redirect()
            ->route('student.profile')
            ->with('password_success', 'Password changed successfully!');
    }
}
