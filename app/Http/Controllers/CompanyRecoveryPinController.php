<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;

class CompanyRecoveryPinController extends Controller
{
    public function edit()
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login')
                ->withErrors(['error' => 'Please login first.']);
        }

        $company = Company::find(session('company_id'));

        if (!$company) {
            session()->forget(['company_id', 'company_name']);

            return redirect()->route('company.login')
                ->withErrors(['error' => 'Company account not found.']);
        }

        return view('company.recovery-pin', compact('company'));
    }

    public function update(Request $request)
    {
        if (!session()->has('company_id')) {
            return redirect()->route('company.login');
        }

        $company = Company::find(session('company_id'));

        if (!$company) {
            session()->forget(['company_id', 'company_name']);

            return redirect()->route('company.login')
                ->withErrors(['error' => 'Company account not found.']);
        }

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'recovery_pin' => ['required', 'digits:6'],
            'recovery_pin_confirmation' => [
                'required',
                'same:recovery_pin'
            ],
        ]);

        if (!Hash::check(
            $validated['current_password'],
            $company->password
        )) {
            return back()->withErrors([
                'current_password' => 'Current password is incorrect.'
            ]);
        }

        $company->recovery_pin = Hash::make($validated['recovery_pin']);
        $company->recovery_pin_attempts = 0;
        $company->recovery_pin_locked_until = null;

        $company->save();

        return redirect()->route('company.recovery-pin.edit')
            ->with('success', 'Your Recovery PIN has been set/updated successfully.');
    }
}
