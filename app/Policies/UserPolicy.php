<?php

namespace App\Policies;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserPolicy
{
    /**
     * Resolve the institution context the actor and target share.
     * Returns null if they don't share any institution.
     */
    private function sharedInstitution(User $actor, ?User $target): ?Institution
    {
        if (!$target) {
            return null;
        }

        // Legacy single-institution shortcut
        if ($actor->institution_id && $actor->institution_id === $target->institution_id) {
            $inst = Institution::find($actor->institution_id);
            if ($inst) {
                return $inst;
            }
        }

        // Pivot-based (multi-institution)
        $shared = DB::table('institution_members as a')
            ->join('institution_members as b', 'a.institution_id', '=', 'b.institution_id')
            ->where('a.user_id', $actor->id)
            ->where('b.user_id', $target->id)
            ->select('a.institution_id')
            ->first();

        return $shared ? Institution::find($shared->institution_id) : null;
    }

    /**
     * Is actor a founder (owner) of the given institution?
     */
    private function isOwnerOf(User $actor, ?Institution $institution): bool
    {
        return $institution && $actor->isInstitutionOwnerOf($institution->id);
    }

    /**
     * Is actor an institution admin (owner OR granted admin) of the given institution?
     */
    private function isInstitutionAdminOf(User $actor, ?Institution $institution): bool
    {
        if (!$institution) {
            return false;
        }

        if ($actor->isInstitutionOwnerOf($institution->id)) {
            return true;
        }

        return DB::table('institution_members')
            ->where('institution_id', $institution->id)
            ->where('user_id', $actor->id)
            ->whereIn('role', ['institution_admin', 'admin'])
            ->exists();
    }

    // ==========================================
    // PERMISSIONS
    // ==========================================

    /**
     * Can the actor view the member list / directory of an institution?
     */
    public function viewAny(User $actor): bool
    {
        // Platform admins get their own panel — they don't use institution member lists.
        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        // Any institution member can view the directory.
        return $actor->institutions()->exists();
    }

    /**
     * Can the actor create a new member inside their institution?
     */
    public function create(User $actor): bool
    {
        // Super-admin / platform admin do NOT add institution members.
        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        if (!$actor->institution_id) {
            return false;
        }

        return $this->isInstitutionAdminOf($actor, Institution::find($actor->institution_id));
    }

    /**
     * Can the actor view this specific member?
     */
    public function view(User $actor, User $target): bool
    {
        if ($actor->id === $target->id) {
            return true;
        }

        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        $inst = $this->sharedInstitution($actor, $target);

        return $inst !== null;
    }

    /**
     * Can the actor update this member's profile (name/email)?
     *
     * Super-admin: NO (uses platform routes).
     * Owner: YES for anyone in their institution except themselves.
     * Granted admin: YES for non-admins in their institution.
     */
    public function update(User $actor, User $target): bool
    {
        if ($actor->id === $target->id) {
            return false; // self-edit goes through Profile, not MemberController
        }

        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        $inst = $this->sharedInstitution($actor, $target);

        if (!$inst) {
            return false;
        }

        // Owner can update anyone else in their institution.
        if ($this->isOwnerOf($actor, $inst)) {
            return true;
        }

        // Granted admin cannot update another admin or the owner.
        if ($this->isInstitutionAdminOf($actor, $inst)) {
            return !$this->isInstitutionAdminOf($target, $inst);
        }

        return false;
    }

    /**
     * Can the actor change the target's role?
     */
    public function updateRole(User $actor, User $target): bool
    {
        if ($actor->id === $target->id) {
            return false;
        }

        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        $inst = $this->sharedInstitution($actor, $target);

        if (!$inst) {
            return false;
        }

        // Owner can change anyone's role except their own.
        if ($this->isOwnerOf($actor, $inst)) {
            return true;
        }

        // Granted admin can change non-admin members' roles.
        if ($this->isInstitutionAdminOf($actor, $inst)) {
            return !$this->isInstitutionAdminOf($target, $inst);
        }

        return false;
    }

    /**
     * Can the actor remove this member from the institution?
     */
    public function delete(User $actor, User $target): bool
    {
        if ($actor->id === $target->id) {
            return false;
        }

        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        $inst = $this->sharedInstitution($actor, $target);

        if (!$inst) {
            return false;
        }

        // Never allow removing the founder.
        if ($target->isInstitutionOwnerOf($inst->id)) {
            return false;
        }

        if ($this->isOwnerOf($actor, $inst)) {
            return true;
        }

        if ($this->isInstitutionAdminOf($actor, $inst)) {
            return !$this->isInstitutionAdminOf($target, $inst);
        }

        return false;
    }

    /**
     * Can the actor view the trash for their institution?
     */
    public function restore(User $actor): bool
    {
        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        if (!$actor->institution_id) {
            return false;
        }

        return $this->isInstitutionAdminOf($actor, Institution::find($actor->institution_id));
    }

    /**
     * Can the actor permanently delete a trashed member?
     */
    public function forceDelete(User $actor): bool
    {
        // Only the founder can force-delete, and only within their institution.
        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        if (!$actor->institution_id) {
            return false;
        }

        return $this->isOwnerOf($actor, Institution::find($actor->institution_id));
    }

    /**
     * Can the actor export the member list?
     */
    public function export(User $actor): bool
    {
        if ($actor->isSuperAdmin() || $actor->isAdmin()) {
            return false;
        }

        if (!$actor->institution_id) {
            return false;
        }

        return $this->isInstitutionAdminOf($actor, Institution::find($actor->institution_id));
    }

    /**
     * Can the actor run bulk actions (remove/activate/deactivate) on members?
     */
    public function bulkAction(User $actor): bool
    {
        return $this->export($actor);
    }
}