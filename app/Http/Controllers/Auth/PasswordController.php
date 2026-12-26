<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    /**
     * Update the user's password (normal profile settings — requires current password).
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }

    /**
     * Show the forced password change form (first login with temp password).
     */
    public function showForceChange()
    {
        // If they don't actually need to change, send them on their way
        if (! auth()->user()->must_change_password) {
            return redirect()->route('dashboard');
        }

        return view('auth.force-password-change');
    }

    /**
     * Save the new password and clear the must_change_password flag.
     */
    public function updateForce(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $user = $request->user();
        $user->password = Hash::make($validated['password']);
        $user->must_change_password = false;
        $user->save();

        // Send them to the correct dashboard for their role
        if ($user->hasRole('super_admin')) {
            return redirect()->route('super-admin.dashboard')->with('success', 'Password changed successfully.');
        }
        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard')->with('success', 'Password changed successfully.');
        }
        if ($user->hasRole('institution_admin') || $user->is_institution_admin) {
            return redirect()->route('institution.dashboard')->with('success', 'Password changed successfully.');
        }
        if ($user->hasRole('librarian')) {
            return redirect()->route('librarian.dashboard')->with('success', 'Password changed successfully.');
        }
        if ($user->hasRole('instructor')) {
            return redirect()->route('instructor.dashboard')->with('success', 'Password changed successfully.');
        }
        if ($user->hasRole('author')) {
            return redirect()->route('author.dashboard')->with('success', 'Password changed successfully.');
        }

        return redirect()->route('dashboard')->with('success', 'Password changed successfully.');
    }
}