<?php

namespace App\Console\Commands;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReassignInstitutionOwner extends Command
{
    protected $signature = 'institution:reassign-owner {institution_id} {user_id}';
    protected $description = 'Transfer institution ownership to another user (must already be an institution admin in the institution).';

    public function handle(): int
    {
        $institutionId = (int) $this->argument('institution_id');
        $userId        = (int) $this->argument('user_id');

        $institution = Institution::find($institutionId);
        if (!$institution) {
            $this->error("Institution {$institutionId} not found.");
            return self::FAILURE;
        }

        $user = User::find($userId);
        if (!$user) {
            $this->error("User {$userId} not found.");
            return self::FAILURE;
        }

        $pivot = DB::table('institution_members')
            ->where('institution_id', $institutionId)
            ->where('user_id', $userId)
            ->first();

        if (!$pivot) {
            $this->error("User {$userId} is not a member of institution {$institutionId}.");
            return self::FAILURE;
        }

        // Accept both spellings during/after the normalization migration.
        if (!in_array($pivot->role, ['admin', 'institution_admin'], true)) {
            $this->error("User {$userId} must have role 'institution_admin' in this institution first. Current role: {$pivot->role}.");
            return self::FAILURE;
        }

        $currentOwner = $institution->owner();
        if ($currentOwner && $currentOwner->id === $userId) {
            $this->info("User {$userId} ({$user->full_name}) is already the owner of institution {$institutionId}. Nothing to do.");
            return self::SUCCESS;
        }

        DB::transaction(function () use ($institutionId, $userId) {
            // Clear any previous owner
            DB::table('institution_members')
                ->where('institution_id', $institutionId)
                ->update([
                    'is_owner'   => false,
                    'updated_at' => now(),
                ]);

            // Promote the new owner + ensure canonical role
            DB::table('institution_members')
                ->where('institution_id', $institutionId)
                ->where('user_id', $userId)
                ->update([
                    'is_owner'   => true,
                    'role'       => 'institution_admin',
                    'updated_at' => now(),
                ]);
        });

        // Mirror onto the user record (legacy single-institution fields)
        $user->refresh();

        $updates = ['is_institution_admin' => true];

        if ((int) $user->institution_id === (int) $institutionId) {
            $updates['role'] = 'institution_admin';
        }

        $user->update($updates);

        if ((int) $user->institution_id === (int) $institutionId) {
            $user->syncRoles(['institution_admin']);
        }

        $this->info("✔ Institution {$institutionId} ownership transferred to user {$userId} ({$user->full_name}).");
        return self::SUCCESS;
    }
}