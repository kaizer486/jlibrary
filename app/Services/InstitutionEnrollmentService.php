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
       public function enrollOne(
        Institution $institution,
        string $fullName,
        ?string $email,
        string $role,
        ?string $position = null,
        ?string $classLevel = null,
        ?string $regNumber = null,
        ?int $programmeId = null,
        ?string $currentSemester = null,
        ?int $yearOfStudy = null
    ): array {
        $fullName = trim($fullName);
        $email = $email ? strtolower(trim($email)) : null;
        $regNumber = $regNumber ? trim($regNumber) : null;

        if ($fullName === '') {
            return ['failed', 'Full name is required', null, null];
        }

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

        if ($regNumber) {
            $regTaken = User::where('institution_id', $institution->id)
                ->where('reg_number', $regNumber)
                ->exists();

            if ($regTaken) {
                return [
                    'failed',
                    'A student with registration number "' . $regNumber . '" already exists in this institution.',
                    null,
                    null,
                ];
            }
        }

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

        if (!$email) {
            $email = $this->generatePlaceholderEmail($institution, $fullName);
            $emailIsPlaceholder = true;
        }

        try {
            $user = DB::transaction(function () use (
                              $institution, $fullName, $email, $role, $position,
                $classLevel, $regNumber, $tempPassword, $emailIsPlaceholder,
                $programmeId, $currentSemester, $yearOfStudy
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
                    'current_semester' => $currentSemester,
                    'reg_number' => $regNumber,
                    'programme_id' => $programmeId,
                    'year_of_study' => $yearOfStudy,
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
                        $programmeId = null;
            if (!empty($row['programme_code'])) {
                $programme = \App\Models\Programme::where('institution_id', $institution->id)
                    ->where('code', strtoupper(trim($row['programme_code'])))
                    ->first();
                $programmeId = $programme?->id;
            }

            $yearOfStudy = null;
            if (!empty($row['year_of_study'])) {
                $yearOfStudy = (int) $row['year_of_study'];
            } elseif (!empty($row['class_level']) && preg_match('/Year\s*(\d+)/i', $row['class_level'], $m)) {
                $yearOfStudy = (int) $m[1];
            }

            [$status, $reason, $user, $tempPassword] = $this->enrollOne(
                $institution,
                $row['full_name'] ?? '',
                $row['email'] ?? null,
                $role,
                $row['position'] ?? $position,
                $row['class_level'] ?? $defaultClassLevel,
                $row['reg_number'] ?? null,
                $programmeId,
                $row['current_semester'] ?? null,
                $yearOfStudy
            );

            $batch->rows()->create([
                'email' => !empty($row['email']) ? $row['email'] : null,
                'full_name' => $row['full_name'] ?? null,
                'status' => $status,
                'reason' => $reason,
                'temp_password' => $status === 'created' ? $tempPassword : null,
                'user_id' => $user?->id,
                'programme_id' => $programmeId,
                'year_of_study' => $yearOfStudy,
                'semester' => $row['current_semester'] ?? null,
                'class_level' => $row['class_level'] ?? $defaultClassLevel,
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

    private function generatePassword(): string
    {
        return strtoupper(Str::random(6));
    }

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