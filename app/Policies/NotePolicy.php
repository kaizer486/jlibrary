<?php

namespace App\Policies;

use App\Models\Institution;
use App\Models\Note;
use App\Models\User;

class NotePolicy
{
    /**
     * Can the actor browse notes for this institution?
     * Any member of the institution.
     */
    public function viewAny(User $actor, Institution $institution): bool
    {
        return $actor->isMemberOf($institution->id);
    }

    /**
     * Can the actor view a specific note?
     */
    public function view(User $actor, Note $note): bool
    {
        return $actor->isMemberOf($note->institution_id);
    }

    /**
     * Can the actor download a note?
     */
    public function download(User $actor, Note $note): bool
    {
        return $actor->isMemberOf($note->institution_id);
    }

    /**
     * Can the actor create a note in this institution?
     * Instructors only. Institution admins cannot upload on behalf of instructors.
     */
    public function create(User $actor, Institution $institution): bool
    {
        if (!$actor->isMemberOf($institution->id)) {
            return false;
        }

        // Must be an instructor (has instructor role AND pivot instructor)
        return $actor->hasRole('instructor')
            && $actor->roleInInstitution($institution->id) === 'instructor';
    }

    /**
     * Can the actor edit this note?
     * Only the instructor who uploaded it.
     */
    public function update(User $actor, Note $note): bool
    {
        return $actor->id === $note->instructor_id;
    }

    /**
     * Can the actor delete this note?
     * The instructor who uploaded it, OR the institution owner.
     * Granted admins cannot delete notes (matches your rule).
     */
    public function delete(User $actor, Note $note): bool
    {
        if ($actor->id === $note->instructor_id) {
            return true;
        }

        return $actor->isInstitutionOwnerOf($note->institution_id);
    }
}