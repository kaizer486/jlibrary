<?php

namespace App\Services;

use App\Models\Institution;
use App\Models\InstitutionEnrollmentBatch;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class InstitutionEnrollmentService
{
    /**
     * Enroll a single person.
     * Returns [status, reason, user|null, temp_password|null].
     * $status is one of: created | skipped | failed.
     */
    public function enrollOne(
        Institution $institution,
        string $fullName,
        ?string $email,
        string $role,
        ?string $position = null,
        ?string $classLevel = null
    ): array {
        $fullName = trim($fullName);
        $email = $email ? strtolower(trim($email)) : null;

        if ($fullName === '') {
            return ['failed', 'Full name is required', null, null];
        }

        // Enforce unique full name within institution (case-insensitive)
        $nameTaken = User::where('institution_id', $institution->id)
            ->whereRaw('LOWER(TRIM(full_name)) = ?', [strtolower($fullName)])
            ->exists();

        if ($nameTaken) {
            return [
                'failed',
                'A person named "' . $fullName . '" already exists in this institution. Add a middle name or distinguishing suffix.',
                null,
                null,
            ];
        }

        // If a real email was given, it must be unique
        if ($email) {
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return ['failed', 'Invalid email address', null, null];
            }

            if (User::where('email', $email)->exists()) {
                return ['failed', 'This email is already used by another account', null, null];
            }
        }

        $tempPassword = $this->generatePassword();
        $emailIsPlaceholder = false;

        // If no email provided, generate a non-routable placeholder so the UNIQUE constraint passes
        if (!$email) {
            $email = $this->generatePlaceholderEmail($institution, $fullName);
            $emailIsPlaceholder = true;
        }

        try {
            $user = DB::transaction(function () use (
                $institution, $fullName, $email, $role, $position, $classLevel, $tempPassword, $emailIsPlaceholder
            ) {
                $user = User::create([
                    'full_name' => $fullName,
                    'email' => $email,
                    'email_is_placeholder' => $emailIsPlaceholder,
                    'password' => Hash::make($tempPassword),
                    'must_change_password' => true,
                    'role' => $role,
                    'position' => $role === 'instructor' ? $position : null,
                    'class_level' => $classLevel,
                    'institution_id' => $institution->id,
                    'wallet_balance' => 0,
                    'referral_code' => User::generateReferralCode(),
                ]);

                $user->institutions()->syncWithoutDetaching([
                    $institution->id => [
                        'role' => $role,
                        'status' => 'active',
                        'joined_at' => now(),
                    ],
                ]);

                $user->assignRole($role);

                return $user;
            });
        } catch (\Throwable $e) {
            Log::error('Enrollment failed for ' . $email . ': ' . $e->getMessage());
            return ['failed', 'Unexpected error while creating the user', null, null];
        }

        // Send welcome email only if a real email was provided
        if (!$emailIsPlaceholder) {
            try {
                \Mail::to($user->email)->send(
                    new \App\Mail\InstitutionWelcomeMail($user, $institution, $tempPassword)
                );
            } catch (\Throwable $e) {
                Log::error('Welcome email failed for ' . $email . ': ' . $e->getMessage());
            }
        }

        return ['created', 'Enrolled successfully', $user, $tempPassword];
    }

    /**
     * Bulk enroll from an array of rows (each row: full_name, email?, class_level?).
     */
    public function bulkEnroll(
        Institution $institution,
        User $uploader,
        array $rows,
        string $role,
        ?string $position,
        ?string $originalFilename = null,
        ?string $defaultClassLevel = null
    ): InstitutionEnrollmentBatch {
        $batch = InstitutionEnrollmentBatch::create([
            'institution_id' => $institution->id,
            'uploaded_by' => $uploader->id,
            'role' => $role,
            'position' => $position,
            'original_filename' => $originalFilename,
            'total_rows' => count($rows),
        ]);

        $created = $skipped = $failed = 0;
        foreach ($rows as $row) {
         [$status, $reason, $user, $tempPassword] = $this->enrollOne(
    $institution,
    $row['full_name'] ?? '',
    $row['email'] ?? null,
    $role,
    $row['position'] ?? $position,   // per-row position wins, fallback to form
    $row['class_level'] ?? $defaultClassLevel
);
                     $batch->rows()->create([
                'email' => !empty($row['email']) ? $row['email'] : null,
                'full_name' => $row['full_name'] ?? null,
                'status' => $status,
                'reason' => $reason,
                'temp_password' => $status === 'created' ? $tempPassword : null,
                'user_id' => $user?->id,
            ]);

            match ($status) {
                'created' => $created++,
                'skipped' => $skipped++,
                'failed' => $failed++,
            };
        }

        $batch->update([
            'created_count' => $created,
            'skipped_count' => $skipped,
            'failed_count' => $failed,
        ]);

        return $batch->fresh('rows');
    }

    /**
     * Generate a 6-char temp password that is easy to read/type.
     */
    private function generatePassword(): string
    {
        return strtoupper(Str::random(6));
    }

    /**
     * Generate a non-routable placeholder email so the DB unique constraint passes.
     * Format: placeholder+{slug}+{random}@no-email.local
     */
    private function generatePlaceholderEmail(Institution $institution, string $fullName): string
    {
        do {
            $candidate = sprintf(
                'placeholder+%s+%s@no-email.local',
                Str::slug($institution->institution_code ?? 'inst'),
                Str::random(8)
            );
        } while (User::where('email', $candidate)->exists());

        return $candidate;
    }
}