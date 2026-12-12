<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\Subject;
use App\Models\User;
use Illuminate\Http\Request;

class SubjectAssignmentController extends Controller
{
    public function show(Subject $subject)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();
        abort_unless($subject->institution_id === $institution->id, 404);

        $instructors = User::where('institution_id', $institution->id)
            ->where(function ($q) {
                $q->where('role', 'instructor')
                  ->orWhereHas('roles', fn ($r) => $r->where('name', 'instructor'));
            })
            ->orderBy('full_name')
            ->get();

        $assignedIds = $subject->instructors()->pluck('users.id')->toArray();

        return view('institution.subjects.assign', compact('institution', 'subject', 'instructors', 'assignedIds'));
    }

    public function update(Request $request, Subject $subject)
    {
        $institution = $this->getAuthInstitution();
        $this->authorizeInstitutionAdmin();
        abort_unless($subject->institution_id === $institution->id, 404);

        $validated = $request->validate([
            'instructor_ids' => 'nullable|array',
            'instructor_ids.*' => 'integer|exists:users,id',
        ]);

        $subject->instructors()->sync($validated['instructor_ids'] ?? []);

        return redirect()->route('institution.subjects.index')
            ->with('success', 'Instructor assignments updated.');
    }

    private function getAuthInstitution(): Institution
    {
        $institution = auth()->user()->institution;
        abort_unless($institution, 403);
        return $institution;
    }

    private function authorizeInstitutionAdmin(): void
    {
        abort_unless(auth()->user()->isInstitutionAdmin() || auth()->user()->isSuperAdmin(), 403);
    }
}