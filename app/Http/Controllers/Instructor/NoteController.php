<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Note;
use App\Models\NotePlacement;
use App\Models\Programme;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class NoteController extends Controller
{
    private const MAX_FILE_SIZE_KB = 102400; // 100 MB
    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'];

    private const MATERIAL_TYPES = [
        'lecture_notes', 'reference', 'past_papers', 'assignments',
        'practical_manuals', 'tutorials', 'revision', 'presentations', 'other',
    ];

    // ==========================================
    // INDEX — My Uploaded Notes
    // ==========================================
    public function index(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $instructor  = auth()->user();

        $query = Note::where('institution_id', $institution->id)
            ->where('instructor_id', $instructor->id)
            ->with('placements.subject', 'placements.programme');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('topic', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('material_type') && $request->material_type !== 'all') {
            $query->where('material_type', $request->material_type);
        }

       $notes = $query->latest()->paginate(16)->appends($request->query());

        $stats = [
            'total'      => Note::where('institution_id', $institution->id)->where('instructor_id', $instructor->id)->count(),
            'published'  => Note::where('institution_id', $institution->id)->where('instructor_id', $instructor->id)->where('status', 'published')->count(),
            'drafts'     => Note::where('institution_id', $institution->id)->where('instructor_id', $instructor->id)->where('status', 'draft')->count(),
            'downloads'  => (int) Note::where('institution_id', $institution->id)->where('instructor_id', $instructor->id)->sum('downloads'),
        ];

        return view('instructor.notes.index', compact('institution', 'notes', 'stats'));
    }

    // ==========================================
    // CREATE — the form
    // ==========================================
public function create()
{
    $institution = $this->getAuthInstitution();
    $this->authorize('create', [Note::class, $institution]);

    $instructor = auth()->user();

    // Subjects assigned to this instructor
    $subjects = $instructor->teachingSubjects()
        ->where('subjects.institution_id', $institution->id)
        ->where('subjects.is_active', true)
        ->with('programme')
        ->get();

    // Map to a plain array for the JS layer (do it here, not in Blade)
    $subjectsData = $subjects->map(fn ($s) => [
        'id'            => $s->id,
        'name'          => $s->name,
        'code'          => $s->code,
        'programme_id'  => $s->programme_id,
        'year_of_study' => $s->year_of_study,
        'semester'      => $s->semester,
    ])->values();

    // Programmes relevant to those subjects
    $programmes = Programme::where('institution_id', $institution->id)
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    $materialTypes = $this->materialTypeOptions();
    $academicYearSuggestions = $this->academicYearSuggestions();

    return view('instructor.notes.create', compact(
        'institution',
        'subjects',
        'subjectsData',        
        'programmes',
        'materialTypes',
        'academicYearSuggestions'
    ));
}

    // ==========================================
    // STORE — save the note + placements
    // ==========================================
       public function store(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', [Note::class, $institution]);

        $validated = $request->validate([
            'groups'                                => 'required|array|min:1',
            'groups.*.title'                        => 'required|string|max:255',
            'groups.*.topic'                        => 'nullable|string|max:255',
            'groups.*.description'                  => 'nullable|string|max:2000',
            'groups.*.references'                   => 'nullable|string|max:2000',
            'groups.*.academic_year'                => 'required|string|max:20',
            'groups.*.material_type'                => 'required|in:' . implode(',', self::MATERIAL_TYPES),
            'groups.*.allow_downloads'              => 'boolean',
            'groups.*.placements'                   => 'required|array|min:1',
            'groups.*.placements.*.programme_id'    => 'nullable|exists:programmes,id',
            'groups.*.placements.*.subject_id'      => 'required|exists:subjects,id',
            'groups.*.placements.*.year_of_study'   => 'required|integer|min:1|max:10',
            'groups.*.placements.*.semester'        => 'required|in:I,II',
            'groups.*.file_ids'                     => 'required|array|min:1',
            'groups.*.file_ids.*'                   => 'integer|exists:note_files,id',
            'status'                                => 'required|in:draft,published',
            'published_at'                          => 'nullable|date',
        ]);

        // Validate every placement belongs to this instructor + institution
        foreach ($validated['groups'] as $i => $group) {
            $this->assertInstructorOwnsPlacements($group['placements'], $institution);
        }

        // All uploads share a single publish batch id
        $batchId = (string) \Illuminate\Support\Str::uuid();
        $status = $validated['status'];
        $publishedAt = $status === 'published'
            ? ($validated['published_at'] ?? now())
            : null;

        $createdNotes = 0;
        $attachedFiles = 0;

        try {
            DB::transaction(function () use (
                $institution, $validated, $batchId, $status, $publishedAt,
                &$createdNotes, &$attachedFiles
            ) {
                foreach ($validated['groups'] as $group) {
                    $note = Note::create([
                        'institution_id'  => $institution->id,
                        'instructor_id'   => auth()->id(),
                        'publish_batch_id'=> $batchId,
                        'title'           => $group['title'],
                        'topic'           => $group['topic'] ?? null,
                        'description'     => $group['description'] ?? null,
                        'references'      => $group['references'] ?? null,
                        'academic_year'   => $group['academic_year'],
                        'material_type'   => $group['material_type'],
                        'status'          => $status,
                        'published_at'    => $publishedAt,
                        'allow_downloads' => (bool) ($group['allow_downloads'] ?? true),
                    ]);

                    foreach ($group['placements'] as $placement) {
                        NotePlacement::create([
                            'note_id'       => $note->id,
                            'programme_id'  => $placement['programme_id'] ?? null,
                            'subject_id'    => $placement['subject_id'],
                            'year_of_study' => $placement['year_of_study'],
                            'semester'      => $placement['semester'],
                        ]);
                    }

                    // Attach the pre-uploaded files
                    $updated = \App\Models\NoteFile::whereIn('id', $group['file_ids'])
                        ->whereNull('note_id')
                        ->where('upload_status', 'ready')
                        ->update(['note_id' => $note->id]);

                    $attachedFiles += $updated;
                    $createdNotes++;
                }
            });
        } catch (\Throwable $e) {
            \Log::error('Note store failed: ' . $e->getMessage());
            throw ValidationException::withMessages([
                'groups' => 'Failed to save notes. Please try again.',
            ]);
        }

        $message = $status === 'published'
            ? "Published {$createdNotes} academic group(s) with {$attachedFiles} file(s)."
            : "Saved {$createdNotes} draft group(s) with {$attachedFiles} file(s).";

        return redirect()->route('instructor.notes.index')->with('success', $message);
    }

    // ==========================================
    // EDIT — load note + placements for re-edit
    // ==========================================
    public function edit(Note $note)
{
    $institution = $this->getAuthInstitution();
    $this->authorize('update', $note);

    $instructor = auth()->user();

    $subjects = $instructor->teachingSubjects()
        ->where('subjects.institution_id', $institution->id)
        ->where('subjects.is_active', true)
        ->with('programme')
        ->get();

    // Map to a plain array — same as create()
    $subjectsData = $subjects->map(fn ($s) => [
        'id'            => $s->id,
        'name'          => $s->name,
        'code'          => $s->code,
        'programme_id'  => $s->programme_id,
        'year_of_study' => $s->year_of_study,
        'semester'      => $s->semester,
    ])->values();

    $programmes = Programme::where('institution_id', $institution->id)
        ->where('is_active', true)
        ->orderBy('name')
        ->get();

    $materialTypes = $this->materialTypeOptions();
    $academicYearSuggestions = $this->academicYearSuggestions();

    return view('instructor.notes.edit', compact(
        'institution',
        'note',
        'subjects',
        'subjectsData',        // <-- add
        'programmes',
        'materialTypes',
        'academicYearSuggestions'
    ));
}
    // ==========================================
    // UPDATE — sync placements
    // ==========================================
    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $institution = $this->getAuthInstitution();

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'topic' => 'nullable|string|max:255',
            'description' => 'nullable|string|max:2000',
            'references' => 'nullable|string|max:2000',
            'academic_year' => 'required|string|max:20',
            'material_type' => 'required|in:' . implode(',', self::MATERIAL_TYPES),
            'allow_downloads' => 'boolean',
            'file' => 'nullable|file|max:' . self::MAX_FILE_SIZE_KB,
            'status' => 'required|in:draft,published',
            'published_at' => 'nullable|date',
            'placements' => 'required|array|min:1',
            'placements.*.programme_id' => 'nullable|exists:programmes,id',
            'placements.*.subject_id' => 'required|exists:subjects,id',
            'placements.*.year_of_study' => 'required|integer|min:1|max:10',
            'placements.*.semester' => 'required|in:I,II',
        ]);

        $this->assertInstructorOwnsPlacements($validated['placements'], $institution);

        $data = [
            'title' => $validated['title'],
            'topic' => $validated['topic'] ?? null,
            'description' => $validated['description'] ?? null,
            'references' => $validated['references'] ?? null,
            'academic_year' => $validated['academic_year'],
            'material_type' => $validated['material_type'],
            'status' => $validated['status'],
            'published_at' => $validated['status'] === 'published'
                ? ($note->published_at ?? $validated['published_at'] ?? now())
                : null,
            'allow_downloads' => (bool) ($validated['allow_downloads'] ?? true),
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());

            if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
                throw ValidationException::withMessages(['file' => 'Allowed types: ' . implode(', ', self::ALLOWED_EXTENSIONS)]);
            }

            if (Storage::disk('public')->exists($note->file_path)) {
                Storage::disk('public')->delete($note->file_path);
            }

            $storedPath = $file->store("notes/{$institution->id}/" . auth()->id(), 'public');

            $data['file_path'] = $storedPath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $extension;
            $data['file_size'] = $file->getSize();
        }

        try {
            DB::transaction(function () use ($note, $data, $validated) {
                $note->update($data);

                // Replace placements: delete old, insert new
                $note->placements()->delete();

                foreach ($validated['placements'] as $placement) {
                    NotePlacement::create([
                        'note_id'        => $note->id,
                        'programme_id'   => $placement['programme_id'] ?? null,
                        'subject_id'     => $placement['subject_id'],
                        'year_of_study'  => $placement['year_of_study'],
                        'semester'       => $placement['semester'],
                    ]);
                }
            });
        } catch (\Throwable $e) {
            \Log::error('Note update failed: ' . $e->getMessage());
            throw ValidationException::withMessages(['title' => 'Failed to save changes. Please try again.']);
        }

        return redirect()->route('instructor.notes.index')->with('success', 'Note updated.');
    }

    // ==========================================
    // DESTROY
    // ==========================================
    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        if (Storage::disk('public')->exists($note->file_path)) {
            Storage::disk('public')->delete($note->file_path);
        }

        $note->delete();

        return redirect()->route('instructor.notes.index')->with('success', 'Note deleted.');
    }

    // ==========================================
    // PUBLISH / UNPUBLISH — quick toggle from index
    // ==========================================
    public function togglePublish(Note $note)
    {
        $this->authorize('update', $note);

        if ($note->status === 'published') {
            $note->update(['status' => 'draft', 'published_at' => null]);
            return back()->with('success', 'Note moved back to draft.');
        }

        $note->update(['status' => 'published', 'published_at' => now()]);
        return back()->with('success', 'Note published.');
    }

    // ==========================================
    // HELPERS
    // ==========================================
    private function getAuthInstitution(): Institution
    {
        $institution = auth()->user()->institution;
        abort_unless($institution, 403, 'You do not belong to any institution.');
        return $institution;
    }

    /**
     * Every placement's subject must be one that this instructor teaches
     * and must belong to the same institution.
     */
    private function assertInstructorOwnsPlacements(array $placements, Institution $institution): void
    {
        $instructor = auth()->user();

        $teachingSubjectIds = $instructor->teachingSubjects()
            ->where('subjects.institution_id', $institution->id)
            ->pluck('subjects.id')
            ->toArray();

        if (empty($teachingSubjectIds)) {
            throw ValidationException::withMessages([
                'placements' => 'You have no subjects assigned. Contact your administrator.',
            ]);
        }

        foreach ($placements as $i => $placement) {
            $subjectId = (int) ($placement['subject_id'] ?? 0);

            if (!in_array($subjectId, $teachingSubjectIds, true)) {
                throw ValidationException::withMessages([
                    "placements.{$i}.subject_id" => 'You are not assigned to this subject.',
                ]);
            }

            // Also verify the subject's (programme, year, semester) matches the placement
            $subject = Subject::find($subjectId);
            if (!$subject) {
                throw ValidationException::withMessages([
                    "placements.{$i}.subject_id" => 'Subject not found.',
                ]);
            }

            if ($subject->year_of_study !== (int) $placement['year_of_study']
                || $subject->semester !== $placement['semester']) {
                throw ValidationException::withMessages([
                    "placements.{$i}.year_of_study" => 'The selected subject belongs to a different year/semester.',
                ]);
            }

            if (!empty($placement['programme_id']) && $subject->programme_id !== (int) $placement['programme_id']) {
                throw ValidationException::withMessages([
                    "placements.{$i}.programme_id" => 'The selected subject belongs to a different programme.',
                ]);
            }
        }
    }

    private function materialTypeOptions(): array
    {
        return [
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
    }

    private function academicYearSuggestions(): array
    {
        $current = (int) date('Y');
        $years = [];
        for ($i = -1; $i <= 3; $i++) {
            $start = $current + $i;
            $years[] = $start . '/' . ($start + 1);
        }
        return $years;
    }
        /**
     * AJAX per-file upload. Returns the stored NoteFile row as JSON so the
     * create page can submit file IDs with the final Publish All request.
     *
     * Storage: notes/{institution_id}/{instructor_id}/{uuid}.{ext}
     */
    public function uploadFile(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', [\App\Models\Note::class, $institution]);

        $request->validate([
            'file' => 'required|file|max:' . self::MAX_FILE_SIZE_KB,
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return response()->json([
                'success' => false,
                'message' => 'File type not allowed. Allowed: ' . implode(', ', self::ALLOWED_EXTENSIONS),
            ], 422);
        }

        try {
            $storedPath = $file->store(
                "notes/{$institution->id}/" . auth()->id(),
                'public'
            );

            $noteFile = \App\Models\NoteFile::create([
                'note_id'       => null, // will be attached on Publish All
                'file_path'     => $storedPath,
                'file_name'     => $file->getClientOriginalName(),
                'file_type'     => $extension,
                'file_size'     => $file->getSize(),
                'downloads'     => 0,
                'upload_status' => 'ready',
            ]);

            return response()->json([
                'success'   => true,
                'file_id'   => $noteFile->id,
                'file_name' => $noteFile->file_name,
                'file_type' => $noteFile->file_type,
                'file_size' => $noteFile->file_size,
                'size_human'=> $noteFile->file_size_human,
                'icon'      => $noteFile->file_icon,
                'color'     => $noteFile->file_color,
            ]);
        } catch (\Throwable $e) {
            \Log::error('Note file upload failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Upload failed. Please try again.',
            ], 500);
        }
    }
}