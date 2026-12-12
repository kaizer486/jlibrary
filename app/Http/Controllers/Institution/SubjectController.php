<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Programme;
use App\Models\Subject;
use Illuminate\Http\Request;

class SubjectController extends Controller
{
    public function index(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        $query = Subject::where('institution_id', $institution->id)
            ->with('programme')
            ->withCount('instructors');

        if ($request->filled('programme_id')) {
            $query->where('programme_id', $request->programme_id);
        }

        if ($request->filled('year')) {
            $query->where('year_of_study', $request->year);
        }

        if ($request->filled('semester')) {
            $query->where('semester', $request->semester);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('code', 'LIKE', "%{$search}%");
            });
        }

        $subjects = $query->orderBy('programme_id')->orderBy('year_of_study')->paginate(20);

        $programmes = Programme::where('institution_id', $institution->id)
            ->orderBy('name')
            ->get();

        return view('institution.subjects.index', compact('institution', 'subjects', 'programmes'));
    }

    public function create()
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        $programmes = Programme::where('institution_id', $institution->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('institution.subjects.create', compact('institution', 'programmes'));
    }

    public function store(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'programme_id' => 'nullable|exists:programmes,id',
            'year_of_study' => 'required|integer|min:1|max:10',
            'semester' => 'required|in:I,II',
            'credits' => 'nullable|integer|min:0|max:100',
            'description' => 'nullable|string|max:2000',
        ]);

        if ($validated['programme_id']) {
            $programme = Programme::find($validated['programme_id']);
            abort_unless($programme->institution_id === $institution->id, 403);
        }

        $exists = Subject::where('institution_id', $institution->id)
            ->where('code', strtoupper($validated['code']))
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->withErrors(['code' => 'A subject with this code already exists.']);
        }

        Subject::create([
            'institution_id' => $institution->id,
            'programme_id' => $validated['programme_id'] ?? null,
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'year_of_study' => $validated['year_of_study'],
            'semester' => $validated['semester'],
            'credits' => $validated['credits'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('institution.subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    public function edit(Subject $subject)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        abort_unless($subject->institution_id === $institution->id, 404);

        $programmes = Programme::where('institution_id', $institution->id)
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        return view('institution.subjects.edit', compact('institution', 'subject', 'programmes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        abort_unless($subject->institution_id === $institution->id, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'programme_id' => 'nullable|exists:programmes,id',
            'year_of_study' => 'required|integer|min:1|max:10',
            'semester' => 'required|in:I,II',
            'credits' => 'nullable|integer|min:0|max:100',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'boolean',
        ]);

        $duplicate = Subject::where('institution_id', $institution->id)
            ->where('code', strtoupper($validated['code']))
            ->where('id', '!=', $subject->id)
            ->exists();

        if ($duplicate) {
            return back()->withInput()
                ->withErrors(['code' => 'Another subject uses this code.']);
        }

        $subject->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'programme_id' => $validated['programme_id'] ?? null,
            'year_of_study' => $validated['year_of_study'],
            'semester' => $validated['semester'],
            'credits' => $validated['credits'] ?? null,
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('institution.subjects.index')
            ->with('success', 'Subject updated.');
    }

    public function destroy(Subject $subject)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        abort_unless($subject->institution_id === $institution->id, 404);

        if ($subject->notePlacements()->exists()) {
            return back()->with('error', 'Cannot delete a subject that still has uploaded materials.');
        }

        $subject->delete();

        return redirect()->route('institution.subjects.index')
            ->with('success', 'Subject deleted.');
    }

    private function getAuthInstitution(): Institution
    {
        $institution = auth()->user()->institution;
        abort_unless($institution, 403, 'You do not belong to any institution.');
        return $institution;
    }

    private function authorizeInstitutionAdmin(): void
    {
        $user = auth()->user();
        abort_unless($user->isInstitutionAdmin() || $user->isSuperAdmin(), 403);
    }
}