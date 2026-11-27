<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use App\Models\Student;

class StudentRecoveryPinController extends Controller
{
    // Show Recovery PIN Settings Page
    public function edit()
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login')
                ->withErrors(['error' => 'Please login first.']);
        }

        $student = Student::find(session('student_id'));

        if (!$student) {
            session()->forget(['student_id', 'student_name']);

            return redirect()->route('student.login')
                ->withErrors(['error' => 'Student account not found.']);
        }

        return view('student.recovery-pin', compact('student'));
    }


    // Set or Change Recovery PIN
    public function update(Request $request)
    {
        if (!session()->has('student_id')) {
            return redirect()->route('student.login');
        }

        $student = Student::find(session('student_id'));

        if (!$student) {
            session()->forget(['student_id', 'student_name']);

            return redirect()->route('student.login')
                ->withErrors(['error' => 'Student account not found.']);
        }

        $rules = [
            'current_password' => ['required', 'string'],
            'recovery_pin' => ['required', 'digits:6'],
            'recovery_pin_confirmation' => ['required', 'same:recovery_pin'],
        ];

        $validated = $request->validate($rules);

        // Verify Current Password
        if (!Hash::check($validated['current_password'], $student->password)) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.'
            ])->withInput($request->except([
                'current_password',
                'recovery_pin',
                'recovery_pin_confirmation'
            ]));
        }

        // Save Hashed Recovery PIN
        $student->recovery_pin = Hash::make($validated['recovery_pin']);

        // Reset Wrong Attempt Counter and Lock
        $student->recovery_pin_attempts = 0;
        $student->recovery_pin_locked_until = null;

        $student->save();

        return redirect()->route('student.recovery-pin.edit')
            ->with('success', 'Your Recovery PIN has been set/updated successfully.');
    }
}
