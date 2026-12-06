<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Note;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if (!$user->hasRole('instructor')) {
            abort(403, 'Instructor role required.');
        }

        $institution = $user->institution;

        if (!$institution) {
            abort(403, 'You are not associated with any institution.');
        }

        $notesQuery = Note::where('instructor_id', $user->id);

        $stats = [
            'my_notes' => (clone $notesQuery)->count(),
            'total_downloads' => (clone $notesQuery)->sum('downloads'),
            'this_month' => (clone $notesQuery)->where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        $recentNotes = (clone $notesQuery)->latest()->limit(5)->get();

        return view('instructor.dashboard', compact('institution', 'stats', 'recentNotes'));
    }
}