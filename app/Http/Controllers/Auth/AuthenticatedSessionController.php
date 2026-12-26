<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();
if ($user->remember_token) {
    $user->remember_token = null;
    $user->save();
}

        $request->session()->regenerate();

        $user = Auth::user();

        $request->session()->put('login_channel', 'platform');

        // Clear any previously saved intended URL — role-based landing wins
        $request->session()->forget('url.intended');

        // ==========================================
        // FORCED PASSWORD CHANGE — promoted institution admins only
        // Normal users have must_change_password = false → skipped
        // ==========================================
        if ($user->must_change_password) {
            return redirect()->to(route('password.force.change'))
                ->with('warning', 'You must change your temporary password before continuing.');
        }

        // ==========================================
        // PLATFORM ROLES FIRST
        // ==========================================
        if ($user->isSuperAdmin()) {
            return redirect()->to(route('super-admin.dashboard'));
        }

        if ($user->isAdmin()) {
            return redirect()->to(route('admin.dashboard'));
        }

        if ($user->hasRole('media_team')) {
            return redirect()->to(route('super-admin.media.dashboard'));
        }

        if ($user->hasRole('author') || $user->hasRole('bookseller') || $user->hasRole('seller')) {
            return redirect()->to(route('author.dashboard'));
        }

        // ==========================================
        // INSTITUTION ROLES
        // ==========================================
        if ($user->institution_id) {
            $institution = \App\Models\Institution::find($user->institution_id);

            if ($institution) {
                if ($user->isInstitutionAdmin()) {
                    return redirect()->to(route('institution.dashboard'));
                }

                if ($user->hasRole('librarian')) {
                    return redirect()->to(route('librarian.dashboard'));
                }

                if ($user->hasRole('instructor')) {
                    return redirect()->to(route('instructor.dashboard'));
                }

                return redirect()->to(route('institution.public.index', $institution->id));
            }
        }

        return redirect()->to(route('dashboard'));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        $request->session()->forget('login_channel');
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}