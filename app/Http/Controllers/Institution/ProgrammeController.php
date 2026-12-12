<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Programme;
use Illuminate\Http\Request;

class ProgrammeController extends Controller
{
    public function index()
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        $programmes = Programme::where('institution_id', $institution->id)
            ->withCount('subjects')
            ->orderBy('name')
            ->paginate(15);

        return view('institution.programmes.index', compact('institution', 'programmes'));
    }

    public function create()
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        return view('institution.programmes.create', compact('institution'));
    }

    public function store(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'level' => 'nullable|string|max:50',
            'duration_years' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:2000',
        ]);

        $exists = Programme::where('institution_id', $institution->id)
            ->where('code', strtoupper($validated['code']))
            ->exists();

        if ($exists) {
            return back()->withInput()
                ->withErrors(['code' => 'A programme with this code already exists.']);
        }

        Programme::create([
            'institution_id' => $institution->id,
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'level' => $validated['level'],
            'duration_years' => $validated['duration_years'],
            'description' => $validated['description'] ?? null,
            'is_active' => true,
        ]);

        return redirect()->route('institution.programmes.index')
            ->with('success', 'Programme created successfully.');
    }

    public function edit(Programme $programme)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        abort_unless($programme->institution_id === $institution->id, 404);

        return view('institution.programmes.edit', compact('institution', 'programme'));
    }

    public function update(Request $request, Programme $programme)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        abort_unless($programme->institution_id === $institution->id, 404);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'code' => 'required|string|max:20',
            'level' => 'nullable|string|max:50',
            'duration_years' => 'required|integer|min:1|max:10',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'boolean',
        ]);

        $duplicate = Programme::where('institution_id', $institution->id)
            ->where('code', strtoupper($validated['code']))
            ->where('id', '!=', $programme->id)
            ->exists();

        if ($duplicate) {
            return back()->withInput()
                ->withErrors(['code' => 'Another programme uses this code.']);
        }

        $programme->update([
            'name' => $validated['name'],
            'code' => strtoupper($validated['code']),
            'level' => $validated['level'],
            'duration_years' => $validated['duration_years'],
            'description' => $validated['description'] ?? null,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('institution.programmes.index')
            ->with('success', 'Programme updated.');
    }

    public function destroy(Programme $programme)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();

        abort_unless($programme->institution_id === $institution->id, 404);

        if ($programme->subjects()->exists()) {
            return back()->with('error', 'Cannot delete a programme that still has subjects. Delete its subjects first.');
        }

        $programme->delete();

        return redirect()->route('institution.programmes.index')
            ->with('success', 'Programme deleted.');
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
        $institution = $this->getAuthInstitution();
        abort_unless($user->isInstitutionAdmin() || $user->isSuperAdmin(), 403, 'Only institution admins can manage programmes.');
    }
}