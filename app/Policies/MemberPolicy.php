<?php

namespace App\Policies;

use App\Models\User;

class MemberPolicy
{
    /**
     * Can the user browse the members list of their institution?
     *
     * Everyone in an institution can browse — but the controller scopes
     * the query to their institution, and librarians have no Members menu.
     */
    public function viewAny(User $user): bool
    {
        return $user->institution_id !== null;
    }

    /**
     * Can the user view a specific member profile?
     *
     * Same-institution only, and not a super admin (privacy).
     */
    public function view(User $user, User $member): bool
    {
        if ($member->isSuperAdmin() || $member->isAdmin()) {
            return false;
        }

        if (!$user->institution_id || $user->institution_id !== $member->institution_id) {
            return false;
        }

        return true;
    }

    /**
     * Can the user add a new member to their institution?
     *
     * Institution admins only (owner + granted admins).
     * Librarians cannot create members.
     */
    public function create(User $user): bool
    {
        return $user->institution_id !== null && $user->isInstitutionAdmin();
    }

    /**
     * Can the user edit the target member?
     *
     * Delegates to User::canManageUser() which encodes the hierarchy:
     *   - owner   → can manage anyone in institution (except self)
     *   - granted → can manage non-admins only
     *   - cannot  → cannot manage owner, other admins, or super admins
     */
    public function update(User $user, User $member): bool
    {
        return $user->canManageUser($member);
    }

    /**
     * Can the user change the target member's role?
     *
     * Same rule as update — the controller then checks canAssignRole()
     * for the specific role being requested.
     */
    public function updateRole(User $user, User $member): bool
    {
        return $user->canManageUser($member);
    }

    /**
     * Can the user remove the target member from the institution?
     *
     * Delegates to User::canDeleteUser():
     *   - owner   → can remove anyone except self
     *   - granted → can remove non-admins only
     *   - cannot  → cannot remove owner, other admins, super admins, or self
     */
    public function delete(User $user, User $member): bool
    {
        return $user->canDeleteUser($member);
    }

    /**
     * Can the user export the members list?
     */
    public function export(User $user): bool
    {
        return $user->institution_id !== null && $user->isInstitutionAdmin();
    }

    /**
     * Can the user perform bulk actions on members?
     */
    public function bulkAction(User $user): bool
    {
        return $user->institution_id !== null && $user->isInstitutionAdmin();
    }

    /**
     * Can the user restore a soft-deleted member?
     *
     * Super admin only — matches the current controller behavior.
     */
    public function restore(User $user, User $member): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Can the user permanently delete a soft-deleted member?
     *
     * Super admin only — matches the current controller behavior.
     */
    public function forceDelete(User $user, User $member): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Can the user transfer institution ownership to the target member?
     *
     * Only the current owner of the institution can transfer — no one
     * else, not even super admin (super admin uses the artisan command).
     * The target must already be an admin in the institution.
     */
    public function transferOwnership(User $user, User $member): bool
    {
        if ($user->id === $member->id) {
            return false;
        }

        if (!$user->institution_id || $user->institution_id !== $member->institution_id) {
            return false;
        }

        if (!$user->isInstitutionOwnerOf($user->institution_id)) {
            return false;
        }

        // Target must already be an admin to accept ownership
        return $member->isInstitutionAdmin();
    }
}