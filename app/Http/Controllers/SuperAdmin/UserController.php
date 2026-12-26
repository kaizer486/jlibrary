<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Define all available roles
    protected $availableRoles = [
        'super_admin' => '👑 Super Admin',
        'admin' => '🛡️ Administrator',
        'media_team' => '🎨 Media Team',
        'institution_admin' => '🏢 Institution Admin',
        'school_admin' => '🏫 School Admin',
        'college_admin' => '🎓 College Admin',
        'university_admin' => '🏛️ University Admin',
        'library_admin' => '📚 Library Admin',
        'bookstore_admin' => '📖 Bookstore Admin',
        'publisher_admin' => '📰 Publisher Admin',
        'librarian' => '📚 Librarian',
        'instructor' => '👨‍🏫 Instructor',
        'researcher' => '🔬 Researcher',
        'author' => '✍️ Author',
        'user' => '👤 Member',
    ];

    public function index(Request $request)
    {
        $query = User::query();

        // Search
        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('full_name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }

        // Filter by role
        if ($request->role && $request->role !== 'all') {
            $query->where('role', $request->role);
        }

        // Filter by institution
        if ($request->institution_id && $request->institution_id !== 'all') {
            $query->where('institution_id', $request->institution_id);
        }

        // Filter by institution assignment status
        if ($request->institution_status === 'with_institution') {
            $query->whereNotNull('institution_id');
        } elseif ($request->institution_status === 'without_institution') {
            $query->whereNull('institution_id');
        }

        // Sort
        switch ($request->sort) {
            case 'oldest':
                $query->oldest();
                break;
            case 'name_asc':
                $query->orderBy('full_name', 'asc');
                break;
            case 'name_desc':
                $query->orderBy('full_name', 'desc');
                break;
            default:
                $query->latest();
        }

        $users = $query->paginate(15);

        // Stats
        $totalUsers = User::count();
        $superAdminCount = User::where('role', 'super_admin')->count();
        $adminCount = User::where('role', 'admin')->count();
        $userCount = User::where('role', 'user')->count();
        $institutionAdminCount = User::where('role', 'institution_admin')->count();
        $withInstitutionCount = User::whereNotNull('institution_id')->count();
        $withoutInstitutionCount = User::whereNull('institution_id')->count();

        $roleCounts = [];
        foreach (array_keys($this->availableRoles) as $role) {
            $roleCounts[$role] = User::where('role', $role)->count();
        }

        $institutions = Institution::where('status', 'approved')->get();

        return view('super-admin.users.index', compact(
            'users',
            'totalUsers',
            'superAdminCount',
            'adminCount',
            'institutionAdminCount',
            'userCount',
            'withInstitutionCount',
            'withoutInstitutionCount',
            'roleCounts',
            'institutions'
        ));
    }

    public function create()
    {
        $institutions = Institution::where('status', 'approved')->get();
        $availableRoles = $this->availableRoles;
        return view('super-admin.users.create', compact('institutions', 'availableRoles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(array_keys($this->availableRoles))],
            'institution_id' => 'nullable|exists:institutions,id',
            'is_institution_admin' => 'boolean',
        ]);

        // Guard: prevent creating second admin for the same institution
        if ($request->institution_id && in_array($request->role, [
            'institution_admin', 'school_admin', 'college_admin', 'university_admin',
            'library_admin', 'bookstore_admin', 'publisher_admin'
        ], true)) {
            $otherAdmins = \Illuminate\Support\Facades\DB::table('institution_members')
                ->where('institution_id', $request->institution_id)
                ->whereIn('role', [
                    'institution_admin', 'school_admin', 'college_admin', 'university_admin',
                    'library_admin', 'bookstore_admin', 'publisher_admin'
                ])
                ->count();

            if ($otherAdmins > 0) {
                return redirect()->back()
                    ->withInput($request->all())
                    ->with('error', 'This institution already has an admin. Only one admin is allowed per institution.');
            }
        }

        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'wallet_balance' => 0,
            'referral_code' => User::generateReferralCode(),
            'institution_id' => $this->shouldAssignInstitution($request) ? $request->institution_id : null,
            'is_institution_admin' => $this->shouldAssignInstitution($request) ? $request->boolean('is_institution_admin') : false,
        ]);

        $user->assignRole($request->role);

        if ($this->shouldAssignInstitution($request) && $request->institution_id) {
            $user->addToInstitution($request->institution_id, $request->role);

            $isAdminRole = in_array($request->role, [
                'institution_admin', 'school_admin', 'college_admin', 'university_admin',
                'library_admin', 'bookstore_admin', 'publisher_admin'
            ], true);

            if ($isAdminRole) {
                try {
                    $institution = Institution::find($request->institution_id);
                    if ($institution) {
                        \Illuminate\Support\Facades\Mail::to($user->email)
                            ->send(new \App\Mail\InstitutionAccessMail($user, $institution, 'owner_assigned'));
                    }
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Institution access email failed', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        return redirect()->route('super-admin.users.index')->with('success', 'User created successfully!');
    }

    public function show(User $user)
    {
        $user->load(['books', 'certificates', 'institution']);
        return view('super-admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $institutions = Institution::where('status', 'approved')->get();
        $availableRoles = $this->availableRoles;
        return view('super-admin.users.edit', compact('user', 'institutions', 'availableRoles'));
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'role' => ['required', Rule::in(array_keys($this->availableRoles))],
            'institution_id' => 'nullable|exists:institutions,id',
            'is_institution_admin' => 'boolean',
        ]);

        $oldInstitutionId = $user->institution_id;
        $assignsInstitution = $this->shouldAssignInstitution($request);
        $newInstitutionId = $assignsInstitution ? $request->institution_id : null;
        $newIsAdmin = $assignsInstitution ? $request->boolean('is_institution_admin') : false;

        $adminRoles = [
            'institution_admin', 'school_admin', 'college_admin', 'university_admin',
            'library_admin', 'bookstore_admin', 'publisher_admin'
        ];

        // ── GUARD 1: prevent creating a second admin for the same institution
        if ($newInstitutionId && in_array($request->role, $adminRoles, true)) {
            $alreadyAdminHere = \Illuminate\Support\Facades\DB::table('institution_members')
                ->where('institution_id', $newInstitutionId)
                ->where('user_id', $user->id)
                ->whereIn('role', $adminRoles)
                ->exists();

            if (!$alreadyAdminHere) {
                $otherAdmins = \Illuminate\Support\Facades\DB::table('institution_members')
                    ->where('institution_id', $newInstitutionId)
                    ->where('user_id', '!=', $user->id)
                    ->whereIn('role', $adminRoles)
                    ->count();

                if ($otherAdmins > 0) {
                    return redirect()->back()
                        ->withInput($request->all())
                        ->with('error', 'This institution already has an admin. Only one admin per institution is allowed — demote the current admin first or transfer ownership.');
                }
            }
        }

        // ── GUARD 2: prevent removing the last owner
        if ($oldInstitutionId && $newInstitutionId === null && $user->is_institution_admin) {
            $isOwnerOfOld = \Illuminate\Support\Facades\DB::table('institution_members')
                ->where('institution_id', $oldInstitutionId)
                ->where('user_id', $user->id)
                ->where('is_owner', true)
                ->exists();

            if ($isOwnerOfOld) {
                $otherOwners = \Illuminate\Support\Facades\DB::table('institution_members')
                    ->where('institution_id', $oldInstitutionId)
                    ->where('is_owner', true)
                    ->where('user_id', '!=', $user->id)
                    ->count();

                if ($otherOwners === 0) {
                    return redirect()->back()
                        ->withInput($request->all())
                        ->with('error', 'Cannot remove admin — this user is the last owner of the institution. Transfer ownership first, or add another admin.');
                }
            }
        }

        // ── Detect if this is a PROMOTION (not admin before → admin now)
        $wasAdmin = $user->is_institution_admin || in_array($user->role, $adminRoles, true);
        $isBecomingAdmin = in_array($request->role, $adminRoles, true);
        $isPromotion = $isBecomingAdmin && !$wasAdmin;

        $tempPassword = null;
        if ($isPromotion) {
            $tempPassword = \App\Services\TempPasswordService::generate(8);
            $user->password = \Illuminate\Support\Facades\Hash::make($tempPassword);
            $user->must_change_password = true;
        }

        $user->full_name = $request->full_name;
        $user->email = $request->email;
        $user->role = $request->role;
        $user->institution_id = $newInstitutionId;
        $user->is_institution_admin = $newIsAdmin;
        $user->save();

        $user->syncRoles([$request->role]);

        // ── MANUAL PASSWORD RESET (works for ALL roles, not only institution roles)
        // Only applies when no temp password was generated by a promotion.
        if ($request->filled('password') && !$tempPassword) {
            $request->validate(['password' => 'required|string|min:8|confirmed']);
            $user->password = Hash::make($request->password);
            $user->must_change_password = false;
            $user->remember_token = null;
            $user->save();
        }

        if ($newInstitutionId) {
            $existingPivot = \Illuminate\Support\Facades\DB::table('institution_members')
                ->where('user_id', $user->id)
                ->where('institution_id', $newInstitutionId)
                ->first();

            $isOwner = $existingPivot ? (bool) $existingPivot->is_owner : false;

            \Illuminate\Support\Facades\DB::table('institution_members')->updateOrInsert(
                ['user_id' => $user->id, 'institution_id' => $newInstitutionId],
                [
                    'role'       => $request->role,
                    'status'     => 'active',
                    'is_owner'   => $isOwner,
                    'joined_at'  => $existingPivot->joined_at ?? now(),
                    'updated_at' => now(),
                    'created_at' => $existingPivot->created_at ?? now(),
                ]
            );

            if ($oldInstitutionId && $oldInstitutionId !== $newInstitutionId) {
                \Illuminate\Support\Facades\DB::table('institution_members')
                    ->where('user_id', $user->id)
                    ->where('institution_id', $oldInstitutionId)
                    ->delete();
            }

            // Send access email if new admin role
            $wasAdminOfOld = $oldInstitutionId && $user->is_institution_admin;
            $changedInstitution = $oldInstitutionId !== $newInstitutionId;

            $institution = Institution::find($newInstitutionId);

            $emailSent = false;
            $emailError = null;

            if ($isBecomingAdmin && ($isPromotion || !$wasAdminOfOld || $changedInstitution)) {
                if ($institution) {
                    try {
                        \Illuminate\Support\Facades\Mail::to($user->email)
                            ->send(new \App\Mail\InstitutionAccessMail($user, $institution, 'owner_assigned', $tempPassword));
                        $emailSent = true;
                    } catch (\Throwable $e) {
                        $emailError = $e->getMessage();
                        \Illuminate\Support\Facades\Log::error('Institution access email failed', [
                            'user_id' => $user->id,
                            'institution_id' => $newInstitutionId,
                            'error' => $emailError,
                        ]);
                    }
                }

                // Flash popup data — only when temp password was generated (promotion)
                if ($isPromotion && $institution) {
                    $nameParts = $user->loginNameParts();
                    $loginFormat = $institution->institution_code . '/' . ($nameParts['first'] ?? '') . '/' . ($nameParts['last'] ?? '');

                    session()->flash('institution_admin_promotion', [
                        'user_id' => $user->id,
                        'user_name' => $user->full_name,
                        'user_email' => $user->email,
                        'institution_name' => $institution->name,
                        'institution_code' => $institution->institution_code,
                        'login_format' => $loginFormat,
                        'temporary_password' => $tempPassword,
                        'email_sent' => $emailSent,
                        'email_error' => $emailError,
                    ]);
                }
            }
        } else {
            \Illuminate\Support\Facades\DB::table('institution_members')
                ->where('user_id', $user->id)
                ->delete();
        }

        return redirect()->route('super-admin.users.index')->with('success', 'User updated successfully!');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()->back()->with('error', 'You cannot delete your own account.');
        }

        $user->delete();

        return redirect()->route('super-admin.users.index')->with('success', 'User deleted successfully!');
    }

    /**
     * Check if institution should be assigned based on role
     */
    protected function shouldAssignInstitution($request): bool
    {
        $institutionRoles = [
            'institution_admin',
            'school_admin',
            'college_admin',
            'university_admin',
            'library_admin',
            'bookstore_admin',
            'publisher_admin',
            'librarian',
            'instructor'
        ];

        return in_array($request->role, $institutionRoles, true)
            || $request->boolean('is_institution_admin');
    }
}