<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NoteController extends Controller
{
    private const MAX_FILE_SIZE_KB = 102400; // 100 MB
    private const ALLOWED_EXTENSIONS = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'];

    public function index(Request $request)
    {
        $institution = $this->getAuthInstitution();

        $query = Note::where('institution_id', $institution->id)
            ->where('instructor_id', auth()->id());

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('subject', 'LIKE', "%{$search}%");
            });
        }

        $notes = $query->latest()->paginate(15)->appends($request->query());

        return view('instructor.notes.index', compact('institution', 'notes'));
    }

    public function create()
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', [Note::class, $institution]);

        return view('instructor.notes.create', compact('institution'));
    }

    public function store(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', [Note::class, $institution]);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'subject' => 'nullable|string|max:100',
            'file' => 'required|file|max:' . self::MAX_FILE_SIZE_KB,
        ]);

        $file = $request->file('file');
        $extension = strtolower($file->getClientOriginalExtension());

        if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
            return back()->withInput()
                ->withErrors(['file' => 'Allowed file types: ' . implode(', ', self::ALLOWED_EXTENSIONS)]);
        }

        $storedPath = $file->store("notes/{$institution->id}/" . auth()->id(), 'public');

        Note::create([
            'institution_id' => $institution->id,
            'instructor_id' => auth()->id(),
            'title' => $request->title,
            'description' => $request->description,
            'subject' => $request->subject,
            'file_path' => $storedPath,
            'file_name' => $file->getClientOriginalName(),
            'file_type' => $extension,
            'file_size' => $file->getSize(),
        ]);

        return redirect()->route('instructor.notes.index')
            ->with('success', 'Note uploaded successfully!');
    }

    public function edit(Note $note)
    {
        $this->authorize('update', $note);

        $institution = $this->getAuthInstitution();

        return view('instructor.notes.edit', compact('institution', 'note'));
    }

    public function update(Request $request, Note $note)
    {
        $this->authorize('update', $note);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'subject' => 'nullable|string|max:100',
            'file' => 'nullable|file|max:' . self::MAX_FILE_SIZE_KB,
        ]);

        $data = [
            'title' => $request->title,
            'description' => $request->description,
            'subject' => $request->subject,
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $extension = strtolower($file->getClientOriginalExtension());

            if (!in_array($extension, self::ALLOWED_EXTENSIONS, true)) {
                return back()->withInput()
                    ->withErrors(['file' => 'Allowed file types: ' . implode(', ', self::ALLOWED_EXTENSIONS)]);
            }

            // Delete old file
            if (Storage::disk('public')->exists($note->file_path)) {
                Storage::disk('public')->delete($note->file_path);
            }

            $storedPath = $file->store("notes/{$note->institution_id}/" . auth()->id(), 'public');

            $data['file_path'] = $storedPath;
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_type'] = $extension;
            $data['file_size'] = $file->getSize();
        }

        $note->update($data);

        return redirect()->route('instructor.notes.index')
            ->with('success', 'Note updated successfully!');
    }

    public function destroy(Note $note)
    {
        $this->authorize('delete', $note);

        if (Storage::disk('public')->exists($note->file_path)) {
            Storage::disk('public')->delete($note->file_path);
        }

        $note->delete();

        return redirect()->back()->with('success', 'Note deleted.');
    }

    private function getAuthInstitution(): Institution
    {
        $institution = auth()->user()->institution;
        abort_unless($institution, 403, 'You do not belong to any institution.');
        return $institution;
    }
}