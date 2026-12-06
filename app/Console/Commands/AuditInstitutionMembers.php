<?php

namespace App\Console\Commands;

use App\Models\Institution;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AuditInstitutionMembers extends Command
{
    protected $signature = 'institution:audit-owners';
    protected $description = 'Find institutions with no owner and users with institution_id but no pivot row.';

    public function handle(): int
    {
        $orphanInstitutions = DB::select("
            SELECT i.id, i.name, i.created_at
            FROM institutions i
            WHERE i.deleted_at IS NULL
              AND NOT EXISTS (
                SELECT 1 FROM institution_members im
                WHERE im.institution_id = i.id AND im.is_owner = 1
              )
        ");

        $orphanUsers = DB::select("
            SELECT u.id, u.full_name, u.email, u.institution_id
            FROM users u
            WHERE u.institution_id IS NOT NULL
              AND u.deleted_at IS NULL
              AND NOT EXISTS (
                SELECT 1 FROM institution_members im
                WHERE im.user_id = u.id
                  AND im.institution_id = u.institution_id
              )
        ");

        if (count($orphanInstitutions) === 0 && count($orphanUsers) === 0) {
            $this->info('✓ No orphan institutions or detached users.');
            return self::SUCCESS;
        }

        if (count($orphanInstitutions) > 0) {
            $this->warn('⚠ Institutions without an owner (' . count($orphanInstitutions) . '):');
            $this->table(
                ['ID', 'Name', 'Created'],
                collect($orphanInstitutions)->map(fn ($i) => [
                    $i->id, $i->name, $i->created_at,
                ])->toArray()
            );
        }

        if (count($orphanUsers) > 0) {
            $this->warn('⚠ Users with institution_id but no pivot row (' . count($orphanUsers) . '):');
            $this->table(
                ['ID', 'Name', 'Email', 'Institution ID'],
                collect($orphanUsers)->map(fn ($u) => [
                    $u->id, $u->full_name, $u->email, $u->institution_id,
                ])->toArray()
            );
        }

        return self::FAILURE;
    }
}