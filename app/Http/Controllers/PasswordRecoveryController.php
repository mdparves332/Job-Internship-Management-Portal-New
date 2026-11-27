<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\Company;

class PasswordRecoveryController extends Controller
{
    // Get Student or Company Model
    private function getAccount($type, $id)
    {
        if ($type === 'student') {
            return Student::find($id);
        }

        if ($type === 'company') {
            return Company::find($id);
        }

        return null;
    }

    // Validate Account Type
    private function validateType($type)
    {
        if (!in_array($type, ['student', 'company'])) {
            abort(404);
        }
    }

    // Check Recovery Session
    private function getValidRecovery(Request $request, $type)
    {
        $recovery = $request->session()->get('password_recovery');

        if (
            !$recovery ||
            ($recovery['type'] ?? null) !== $type ||
            !isset($recovery['account_id']) ||
            !isset($recovery['verified_at']) ||
            now()->timestamp - $recovery['verified_at'] > 600
        ) {
            $request->session()->forget('password_recovery');

            return null;
        }

        return $recovery;
    }

    // Show Forgot Password Page
    public function showForm($type)
    {
        $this->validateType($type);

        return view('recovery.forgot-password', compact('type'));
    }

    // Verify Email and Recovery PIN
    public function verifyPin(Request $request, $type)
    {
        $this->validateType($type);

        $request->validate([
            'email' => 'required|email',
            'recovery_pin' => 'required|digits:6',
        ]);

        // Find Account
        if ($type === 'student') {
            $account = Student::where('email', $request->email)->first();
        } else {
            $account = Company::where('email', $request->email)->first();
        }

        if (!$account) {
            return back()->withErrors([
                'email' => 'Account not found. Please check your email.',
            ])->withInput($request->only('email'));
        }

        // Check PIN Exists
        if (!$account->recovery_pin) {
            return back()->withErrors([
                'recovery_pin' => 'Recovery PIN is not configured. Please contact Admin.',
            ])->withInput($request->only('email'));
        }

        // Check Lock
        if (
            $account->recovery_pin_locked_until &&
            now()->lt($account->recovery_pin_locked_until)
        ) {
            return back()->withErrors([
                'recovery_pin' => 'Recovery is locked for 30 minutes. Please try again later.',
            ])->withInput($request->only('email'));
        }

        // Verify PIN
        if (!Hash::check($request->recovery_pin, $account->recovery_pin)) {

            $account->recovery_pin_attempts =
                ($account->recovery_pin_attempts ?? 0) + 1;

            // Lock after 3 wrong attempts
            if ($account->recovery_pin_attempts >= 3) {

                $account->recovery_pin_attempts = 3;

                $account->recovery_pin_locked_until =
                    now()->addMinutes(30);
            }

            $account->save();

            if ($account->recovery_pin_attempts >= 3) {
                return back()->withErrors([
                    'recovery_pin' => 'Wrong PIN 3 times. Recovery locked for 30 minutes.',
                ])->withInput($request->only('email'));
            }

            return back()->withErrors([
                'recovery_pin' => 'Incorrect PIN. Attempts remaining: ' .
                    (3 - $account->recovery_pin_attempts),
            ])->withInput($request->only('email'));
        }

        // Correct PIN
        $account->recovery_pin_attempts = 0;
        $account->recovery_pin_locked_until = null;
        $account->save();

        // Regenerate Session
        $request->session()->regenerate();

        // Store Verified Account for 10 Minutes
        $request->session()->put('password_recovery', [
            'type' => $type,
            'account_id' => $account->id,
            'verified_at' => now()->timestamp,
            'recovery_pin_hash' => $account->recovery_pin,
        ]);

        return redirect()->route(
            $type . '.password.recovery.reset'
        );
    }

    // Show New Password Page
    public function showResetForm(Request $request, $type)
    {
        $this->validateType($type);

        $recovery = $this->getValidRecovery($request, $type);

        if (!$recovery) {
            return redirect()
                ->route($type . '.password.recovery')
                ->withErrors([
                    'email' => 'Recovery session expired. Verify your PIN again.',
                ]);
        }

        return view('recovery.reset-password', compact('type'));
    }

    // Save New Password
    public function resetPassword(Request $request, $type)
    {
        $this->validateType($type);

        $recovery = $this->getValidRecovery($request, $type);

        if (!$recovery) {
            return redirect()
                ->route($type . '.password.recovery')
                ->withErrors([
                    'email' => 'Recovery session expired. Verify your PIN again.',
                ]);
        }

        $request->validate([
            'new_password' => 'required|string|min:8|confirmed',
        ]);

        $account = $this->getAccount(
            $type,
            $recovery['account_id']
        );

        if (!$account) {
            $request->session()->forget('password_recovery');

            return redirect()
                ->route($type . '.password.recovery')
                ->withErrors([
                    'email' => 'Account not found.',
                ]);
        }

        // Check if Admin Generated a New PIN
        if (
            empty($account->recovery_pin) ||
            !hash_equals(
                $recovery['recovery_pin_hash'],
                $account->recovery_pin
            )
        ) {
            $request->session()->forget('password_recovery');

            return redirect()
                ->route($type . '.password.recovery')
                ->withErrors([
                    'recovery_pin' => 'Your Recovery PIN has changed. Please verify the new PIN again.',
                ]);
        }

        // Update Password
        $account->password = Hash::make($request->new_password);

        // IMPORTANT: Invalidate Used Recovery PIN
        $account->recovery_pin = null;

        // Clear Attempts and Lock
        $account->recovery_pin_attempts = 0;
        $account->recovery_pin_locked_until = null;

        $account->save();

        // Remove Recovery Session
        $request->session()->forget('password_recovery');

        $request->session()->regenerate();

        return redirect()
            ->route($type . '.login')
            ->with(
                'success',
                'Password reset successful! Please login with your new password.'
            );
    }
}
