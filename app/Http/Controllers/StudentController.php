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

    // Save Student Registration with Optional CV Upload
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
            'recovery_pin' => 'required|digits:6|confirmed',

            // Optional CV Upload (PDF, Maximum 5 MB)
            'cv' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        // Hash Password
        $validated['password'] = Hash::make(
            $validated['password']
        );

        // Hash Recovery PIN
        $validated['recovery_pin'] = Hash::make(
            $validated['recovery_pin']
        );

        $validated['recovery_pin_attempts'] = 0;
        $validated['recovery_pin_locked_until'] = null;

        // Upload CV to Supabase Storage
        if ($request->hasFile('cv')) {
            try {
                $cvPath = $request->file('cv')->store('cvs', 's3');

                if (!$cvPath) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'cv' => 'CV upload failed. Please try again.'
                        ]);
                }

                $validated['cv'] = $cvPath;

            } catch (\Throwable $e) {
                \Log::error(
                    'Registration CV upload failed: ' . $e->getMessage()
                );

                return back()
                    ->withInput()
                    ->withErrors([
                        'cv' => 'Unable to upload CV. Please try again.'
                    ]);
            }
        }

        // Create Student
        Student::create($validated);

        return redirect()
            ->route('student.login')
            ->with('success', 'Registration successful! Please login.');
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


    // View Student CV from Supabase Storage
    public function viewCv()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $student = Student::findOrFail(session('student_id'));

        if (!$student->cv) {
            return redirect()
                ->route('student.profile')
                ->with('error', 'CV not found.');
        }

        try {
            $disk = Storage::disk('s3');

            if (!$disk->exists($student->cv)) {
                return redirect()
                    ->route('student.profile')
                    ->with('error', 'CV file not found in Supabase Storage.');
            }

            return $disk->response(
                $student->cv,
                basename($student->cv),
                [
                    'Content-Type' => 'application/pdf',
                    'Content-Disposition' => 'inline; filename="' .
                        basename($student->cv) . '"'
                ]
            );

        } catch (\Throwable $e) {
            \Log::error('Student CV view failed: ' . $e->getMessage());

            return redirect()
                ->route('student.profile')
                ->with('error', 'Unable to open CV. Please try again.');
        }
    }


    // Update Student Profile and Upload CV to Supabase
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

        // Upload new CV to Supabase first
        $oldCv = $student->cv;
        $newCvPath = null;

        if ($request->hasFile('cv')) {
            $newCvPath = $request->file('cv')->store('cvs', 's3');

            if (!$newCvPath) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'cv' => 'CV upload failed. Please try again.'
                    ]);
            }
        }

        // Update student information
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

        // Save new CV path
        if ($newCvPath) {
            $student->cv = $newCvPath;
            $student->save();

            // Delete old CV from Supabase
            if ($oldCv) {
                Storage::disk('s3')->delete($oldCv);

                // Also clean up an older CV stored locally
                Storage::disk('public')->delete($oldCv);
            }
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
