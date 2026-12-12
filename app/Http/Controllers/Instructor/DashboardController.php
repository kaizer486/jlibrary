<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Note;
use Illuminate\Support\Facades\DB;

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

        $notesQuery = Note::where('institution_id', $institution->id)
            ->where('instructor_id', $user->id);

        // Stats
        $stats = [
            'my_notes'        => (clone $notesQuery)->count(),
            'published'       => (clone $notesQuery)->where('status', 'published')->count(),
            'drafts'          => (clone $notesQuery)->where('status', 'draft')->count(),
            'total_downloads' => (int) (clone $notesQuery)->sum('downloads'),
            'this_month'      => (clone $notesQuery)->where('created_at', '>=', now()->startOfMonth())->count(),
        ];

        // Breakdown by material type (top 5)
        $byType = (clone $notesQuery)
            ->select('material_type', DB::raw('COUNT(*) as count'))
            ->groupBy('material_type')
            ->orderByDesc('count')
            ->limit(5)
            ->pluck('count', 'material_type')
            ->toArray();

        // Recent uploads with placements loaded
        $recentNotes = (clone $notesQuery)
            ->with(['placements.subject', 'placements.programme'])
            ->latest()
            ->limit(5)
            ->get();

        // Subjects this instructor teaches (for "My Subjects" quick card)
        $mySubjects = $user->teachingSubjects()
            ->where('subjects.institution_id', $institution->id)
            ->with('programme')
            ->get();

        return view('instructor.dashboard', compact(
            'institution',
            'stats',
            'byType',
            'recentNotes',
            'mySubjects'
        ));
    }
}