<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Company;

class AdminRecoveryPinController extends Controller
{
    // Check Admin Login
    private function checkAdmin()
    {
        if (!session()->has('admin_id')) {
            return redirect()->route('admin.login');
        }

        return null;
    }

    // Show All Student and Company Accounts
    public function index()
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $students = Student::select(
            'id',
            'name',
            'email',
            'recovery_pin'
        )
        ->orderBy('id', 'desc')
        ->get();

        $companies = Company::select(
            'id',
            'company_name',
            'email',
            'recovery_pin'
        )
        ->orderBy('id', 'desc')
        ->get();

        return view('admin.recovery-pins', compact(
            'students',
            'companies'
        ));
    }

    // Generate Recovery PIN for Student
    public function generateStudentPin($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $student = Student::findOrFail($id);

        // Generate 6 Digit PIN
        $pin = (string) random_int(100000, 999999);

        // Save Hashed PIN
        $student->recovery_pin = Hash::make($pin);

        // Reset Failed Attempts
        $student->recovery_pin_attempts = 0;
        $student->recovery_pin_locked_until = null;

        $student->save();

        return redirect()
            ->route('admin.recovery-pins')
            ->with('generated_pin', $pin)
            ->with('generated_account', $student->name)
            ->with('generated_type', 'Student');
    }

    // Generate Recovery PIN for Company
    public function generateCompanyPin($id)
    {
        if ($redirect = $this->checkAdmin()) {
            return $redirect;
        }

        $company = Company::findOrFail($id);

        // Generate 6 Digit PIN
        $pin = (string) random_int(100000, 999999);

        // Save Hashed PIN
        $company->recovery_pin = Hash::make($pin);

        // Reset Failed Attempts
        $company->recovery_pin_attempts = 0;
        $company->recovery_pin_locked_until = null;

        $company->save();

        return redirect()
            ->route('admin.recovery-pins')
            ->with('generated_pin', $pin)
            ->with('generated_account', $company->company_name)
            ->with('generated_type', 'Company');
    }
}
