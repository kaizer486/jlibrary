<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Note;
use App\Models\NotePlacement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    /**
     * Notes library for the institution.
     * Students see only notes matching their academic context.
     * Staff see all published notes.
     */
    public function index(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $viewer = auth()->user();

        $this->authorize('viewAny', [Note::class, $institution]);

        $isStudent = !$viewer->isInstitutionAdmin()
            && !$viewer->hasRole('librarian')
            && !$viewer->hasRole('instructor');

        $query = Note::where('institution_id', $institution->id)
            ->where('status', 'published')
            ->where(function ($q) {
                $q->whereNull('published_at')
                  ->orWhere('published_at', '<=', now());
            })
            ->with(['instructor', 'placements.subject', 'placements.programme']);

        // Student filter — restrict to placements matching their context
        if ($isStudent) {
            $viewerYear = $viewer->yearOfStudy();
            $viewerProgramme = $viewer->programme_id;
            $viewerSemester = $viewer->current_semester;
            $includePreviousYears = $request->boolean('include_previous_years', false);

            $query->whereHas('placements', function ($q) use (
                $viewerYear, $viewerProgramme, $viewerSemester, $includePreviousYears
            ) {
                if ($viewerProgramme) {
                    $q->where(function ($qq) use ($viewerProgramme) {
                        $qq->whereNull('programme_id')
                           ->orWhere('programme_id', $viewerProgramme);
                    });
                }

                if ($viewerSemester) {
                    $q->where('semester', $viewerSemester);
                }

                if ($viewerYear !== null) {
                    if ($includePreviousYears) {
                        $q->where('year_of_study', '<=', $viewerYear);
                    } else {
                        $q->where('year_of_study', $viewerYear);
                    }
                }
            });
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('topic', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('references', 'LIKE', "%{$search}%")
                  ->orWhereHas('instructor', function ($iq) use ($search) {
                      $iq->where('full_name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Filter: instructor
        if ($request->filled('instructor_id')) {
            $query->where('instructor_id', $request->instructor_id);
        }

        // Filter: material type
        if ($request->filled('material_type') && $request->material_type !== 'all') {
            $query->where('material_type', $request->material_type);
        }

       $notes = $query->latest()->paginate(16)->appends($request->query());

        // Filter option data
        $instructors = \App\Models\User::where('institution_id', $institution->id)
            ->whereHas('roles', fn ($q) => $q->where('name', 'instructor'))
            ->orderBy('full_name')
            ->get(['id', 'full_name']);

        $materialTypes = [
            'lecture_notes'     => 'Lecture Notes',
            'reference'         => 'Reference Materials',
            'past_papers'       => 'Past Examination Papers',
            'assignments'       => 'Assignments',
            'practical_manuals' => 'Practical Manuals',
            'tutorials'         => 'Tutorials',
            'revision'          => 'Revision Materials',
            'presentations'     => 'Presentations',
            'other'             => 'Other',
        ];

        // Context data for the header
        $viewerContext = [
            'is_student' => $isStudent,
            'programme' => $isStudent && $viewer->programme_id ? $viewer->programme : null,
            'year' => $isStudent ? $viewer->yearOfStudy() : null,
            'semester' => $isStudent ? $viewer->current_semester : null,
            'include_previous_years' => $request->boolean('include_previous_years', false),
        ];

        return view('institution.notes.index', compact(
            'institution', 'notes', 'instructors', 'materialTypes', 'viewerContext'
        ));
    }

    /**
     * Show a single note.
     */
    public function show(Note $note)
    {
        $institution = $this->getAuthInstitution();
        abort_unless($note->institution_id === $institution->id, 404);

        $this->authorize('view', $note);

        // Student access check: must have at least one visible placement
        $viewer = auth()->user();
        $isStudent = !$viewer->isInstitutionAdmin()
            && !$viewer->hasRole('librarian')
            && !$viewer->hasRole('instructor');

        $note->load(['instructor', 'placements.subject', 'placements.programme']);

        if ($isStudent) {
            $canView = $note->placements->contains(fn ($p) => $viewer->canSeePlacement($p));
            abort_unless($canView, 403, 'You do not have access to this note.');
        }

        // Related notes from the same instructor
        $relatedNotes = Note::where('institution_id', $institution->id)
            ->where('instructor_id', $note->instructor_id)
            ->where('id', '!=', $note->id)
            ->where('status', 'published')
            ->latest()
            ->limit(4)
            ->get();

        return view('institution.notes.show', compact('institution', 'note', 'relatedNotes'));
    }

    /**
     * Download a note file.
     */
    public function download(Note $note)
    {
        $institution = $this->getAuthInstitution();
        abort_unless($note->institution_id === $institution->id, 404);

        $this->authorize('download', $note);

        // Students must have access
        $viewer = auth()->user();
        $isStudent = !$viewer->isInstitutionAdmin()
            && !$viewer->hasRole('librarian')
            && !$viewer->hasRole('instructor');

        if ($isStudent) {
            $note->load('placements');
            $canView = $note->placements->contains(fn ($p) => $viewer->canSeePlacement($p));
            abort_unless($canView, 403);
        }

        // Respect the allow_downloads flag for students
        if ($isStudent && !$note->allow_downloads) {
            abort(403, 'Downloads are disabled for this material.');
        }

        if (!Storage::disk('public')->exists($note->file_path)) {
            abort(404, 'File not found.');
        }

        $note->increment('downloads');

        return Storage::disk('public')->download($note->file_path, $note->file_name);
    }

    private function getAuthInstitution(): Institution
    {
        $institution = auth()->user()->institution;
        abort_unless($institution, 403, 'You do not belong to any institution.');
        return $institution;
    }
}