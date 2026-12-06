<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ForcePasswordChangeController extends Controller
{
    public function show(): View
    {
        return view('auth.force-password-change');
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->validate([
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);

        $user->forceFill([
            'password' => Hash::make($request->password),
            'must_change_password' => false,
        ])->save();

        return redirect()->intended($this->redirectPathFor($user))
            ->with('success', 'Password changed successfully. Welcome to JLIBRARY!');
    }

    protected function redirectPathFor($user): string
    {
        if ($user->isInstitutionAdmin()) {
            return route('institution.dashboard');
        }

        if ($user->hasRole('librarian')) {
            return route('librarian.dashboard');
        }

        if ($user->hasRole('instructor')) {
            return route('instructor.dashboard');
        }

        $institution = $user->institution;

        if ($institution) {
            return route('institution.public.index', $institution->id);
        }

        return route('dashboard');
    }
}