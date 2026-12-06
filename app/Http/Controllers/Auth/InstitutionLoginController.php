<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class InstitutionLoginController extends Controller
{
    public function create(): View
    {
        return view('auth.institution-login');
    }

    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

            $request->session()->put('login_channel', 'platform');

        // Mark this as the user's first successful login — unlocks institution code
        $user = Auth::user();
        $user->forceFill(['last_active_at' => now()])->save();

        // Forced password change on first login
        if ($user->must_change_password) {
            return redirect()->route('password.force.change');
        }

       return redirect()->to($this->redirectPathFor($user));
    }

protected function redirectPathFor($user): string
{
    // Platform roles win even on institution login
    if ($user->isSuperAdmin()) {
        return route('super-admin.dashboard');
    }

    if ($user->isAdmin()) {
        return route('admin.dashboard');
    }

    if ($user->hasRole('media_team')) {
        return route('super-admin.media.dashboard');
    }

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