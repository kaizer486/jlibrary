<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LibrarianMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // Accept: librarians OR any institution admin (university_admin, school_admin, etc.)
        $isLibrarian = $user->hasRole('librarian');
        $isInstitutionAdmin = $user->isAnyInstitutionAdmin();

        if (!$isLibrarian && !$isInstitutionAdmin) {
            abort(403, 'You do not have permission to access the library management panel.');
        }

        // Both must belong to an institution
        if (!$user->institution_id && !$user->institution) {
            abort(403, 'You do not belong to any institution.');
        }

        return $next($request);
    }
}