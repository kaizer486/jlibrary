<?php

namespace App\Policies;

use App\Models\Institution;
use App\Models\User;

class InstitutionPolicy
{
    /**
     * Can the user browse institutions in admin listings?
     */
    public function viewAny(User $user): bool
    {
        return $user->isSuperAdmin() || $user->isAdmin();
    }

    /**
     * Can the user view the institution?
     */
    public function view(User $user, Institution $institution): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isInstitutionAdmin() && $user->institution_id === $institution->id) {
            return true;
        }

        if ($user->institution_id === $institution->id) {
            return true;
        }

        return false;
    }

    /**
     * Can the user create institutions? Super admin only.
     */
    public function create(User $user): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Can the user update the institution (settings, profile, etc.)?
     *
     * Super admin: yes.
     * Institution owner: yes for their own institution.
     * Granted institution admin: yes for their own institution.
     */
    public function update(User $user, Institution $institution): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        return $user->isInstitutionAdmin()
            && $user->institution_id === $institution->id;
    }

    /**
     * Can the user delete the institution? Super admin only.
     */
    public function delete(User $user, Institution $institution): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Can the user approve the institution? Super admin only.
     */
    public function approve(User $user, Institution $institution): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Can the user suspend the institution? Super admin only.
     */
    public function suspend(User $user, Institution $institution): bool
    {
        return $user->isSuperAdmin();
    }

    /**
     * Can the user view members of the institution?
     *
     * Super admin: NO (privacy — super admin manages institutions, not members).
     * Platform admin: NO.
     * Institution owner: YES for their own institution.
     * Granted institution admin: YES for their own institution.
     * Regular member: YES for their own institution (directory view).
     */
    public function viewMembers(User $user, Institution $institution): bool
    {
        if ($user->isSuperAdmin()) {
            return false;
        }

        if ($user->isAdmin()) {
            return false;
        }

        return $user->institution_id === $institution->id;
    }

    /**
     * Can the user transfer ownership of this institution to another member?
     * Only the current owner, and only for their own institution.
     */
    public function transferOwnership(User $user, Institution $institution): bool
    {
        if ($user->isSuperAdmin()) {
            return false;
        }

        if ($user->institution_id !== $institution->id) {
            return false;
        }

        return $user->isInstitutionOwnerOf($institution->id);
    }

    /**
     * Can the user manage the institution's subscription?
     * Same as update — super admin OR institution admin for their own.
     */
    public function manageSubscription(User $user, Institution $institution): bool
    {
        return $this->update($user, $institution);
    }
}