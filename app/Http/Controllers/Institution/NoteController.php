<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NoteController extends Controller
{
    /**
     * Notes library for the institution. All members can browse.
     */
    public function index(Request $request)
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('viewAny', [Note::class, $institution]);

        $query = Note::where('institution_id', $institution->id)
            ->with('instructor');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%")
                  ->orWhereHas('instructor', function ($iq) use ($search) {
                      $iq->where('full_name', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Filter: instructor
        if ($request->filled('instructor_id')) {
            $query->where('instructor_id', $request->instructor_id);
        }

        // Filter: subject
        if ($request->filled('subject') && $request->subject !== 'all') {
            $query->where('subject', $request->subject);
        }

        // Filter: file type
        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('file_type', $request->type);
        }

        $notes = $query->latest()->paginate(15)->appends($request->query());

        // Filter option data
        $instructors = \App\Models\User::where('institution_id', $institution->id)
            ->whereHas('roles', fn ($q) => $q->where('name', 'instructor'))
            ->orderBy('full_name')
            ->get(['id', 'full_name']);

        $subjects = Note::where('institution_id', $institution->id)
            ->whereNotNull('subject')
            ->where('subject', '!=', '')
            ->distinct()
            ->pluck('subject')
            ->sort()
            ->values();

        return view('institution.notes.index', compact(
            'institution', 'notes', 'instructors', 'subjects'
        ));
    }

    public function show(Note $note)
    {
        $institution = $this->getAuthInstitution();

        abort_unless($note->institution_id === $institution->id, 404);

        $this->authorize('view', $note);

        $relatedNotes = Note::where('institution_id', $institution->id)
            ->where('instructor_id', $note->instructor_id)
            ->where('id', '!=', $note->id)
            ->latest()
            ->limit(5)
            ->get();

        return view('institution.notes.show', compact('institution', 'note', 'relatedNotes'));
    }

    public function download(Note $note)
    {
        $institution = $this->getAuthInstitution();

        abort_unless($note->institution_id === $institution->id, 404);

        $this->authorize('download', $note);

        if (!Storage::disk('public')->exists($note->file_path)) {
            abort(404, 'File not found.');
        }

        // Increment download counter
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