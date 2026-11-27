<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CompanyController extends Controller
{
    // Company Registration Page
    public function showRegister()
    {
        return view('company.register');
    }

    // Company Registration
    public function register(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email',
            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',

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

        // New company status will be Pending
        $validated['status'] = 'Pending';

        Company::create($validated);

        return redirect()
            ->route('company.login')
            ->with('success', 'Registration successful! Please wait for admin approval.');
    }

    // Company Login Page
    public function showLogin()
    {
        return view('company.login');
    }

    // Company Login
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $company = Company::where('email', $request->email)->first();

        if ($company && Hash::check($request->password, $company->password)) {

            if ($company->status !== 'Approved') {
                return back()->withErrors([
                    'email' => 'Your account is pending admin approval or has been rejected.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();

            session([
                'company_id' => $company->id,
                'company_name' => $company->company_name,
            ]);

            return redirect()->route('company.dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password.',
        ])->onlyInput('email');
    }

    // Company Dashboard
    public function dashboard()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $company = Company::findOrFail(session('company_id'));

        $jobs = $company->jobs()
            ->latest()
            ->get();

        return view('company.dashboard', compact('company', 'jobs'));
    }

    // Company Profile Page
    public function profile()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $company = Company::findOrFail(session('company_id'));

        return view('company.profile', compact('company'));
    }

    // Update Company Information
    public function updateProfile(Request $request)
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $company = Company::findOrFail(session('company_id'));

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',

            'email' => [
                'required',
                'email',
                Rule::unique('companies', 'email')->ignore($company->id),
            ],

            'phone' => 'nullable|string|max:20',
            'website' => 'nullable|url',
            'location' => 'nullable|string|max:255',
            'description' => 'nullable|string',
        ]);

        $company->update($validated);

        session([
            'company_name' => $company->company_name,
        ]);

        return redirect()
            ->route('company.profile')
            ->with('success', 'Company information updated successfully!');
    }

    // Separate Company Password Update
    public function updatePassword(Request $request)
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $company = Company::findOrFail(session('company_id'));

        $validated = $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($validated['current_password'], $company->password)) {
            return back()
                ->withErrors([
                    'current_password' => 'Your current password is incorrect.',
                ])
                ->withInput();
        }

        $company->password = Hash::make($validated['new_password']);
        $company->save();

        return redirect()
            ->route('company.profile')
            ->with('password_success', 'Company password changed successfully!');
    }

    // Company Logout
    public function logout(Request $request)
    {
        $request->session()->forget([
            'company_id',
            'company_name',
        ]);

        $request->session()->regenerateToken();

        return redirect()->route('company.login');
    }
}
