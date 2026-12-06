<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;


class MemberController extends Controller
{
    /**
     * Roles that can be assigned to institution members.
     * Ordered lowest → highest.
     */
    private const ASSIGNABLE_ROLES = [
        'user',
        'instructor',
        'librarian',
        'institution_admin',
    ];

    // ==========================================
    // LISTING
    // ==========================================

    public function index(Request $request)
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('viewAny', User::class);

        $query = User::where('institution_id', $institution->id);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        if ($request->filled('role') && $request->role !== 'all') {
            $query->whereHas('institutions', function ($q) use ($institution, $request) {
                $q->where('institutions.id', $institution->id)
                  ->where('institution_members.role', $request->role);
            });
        }

        $members = $query->latest()->paginate($request->per_page ?? 15)
            ->appends($request->query());

        $stats = [
            'total' => DB::table('institution_members')
                ->where('institution_id', $institution->id)
                ->count(),
            'admins' => DB::table('institution_members')
                ->where('institution_id', $institution->id)
                ->where('role', 'institution_admin')
                ->count(),
            'librarians' => DB::table('institution_members')
                ->where('institution_id', $institution->id)
                ->where('role', 'librarian')
                ->count(),
            'instructors' => DB::table('institution_members')
                ->where('institution_id', $institution->id)
                ->where('role', 'instructor')
                ->count(),
        ];

        return view('institution.members.index', compact('members', 'institution', 'stats'));
    }

    /**
     * Directory view of members grouped by role.
     */
    public function directory()
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('viewAny', User::class);

        $allMembers = User::where('institution_id', $institution->id)
            ->whereNull('deleted_at')
            ->get();

        $groupedMembers = $allMembers->groupBy(function ($user) use ($institution) {
            return $user->roleInInstitution($institution->id) ?? 'user';
        });

        $roleLabels = [
            'librarian' => '📚 Librarians',
            'instructor' => '👨‍🏫 Instructors',
            'institution_admin' => '🏢 Institution Admins',
            'user' => '👤 Members',
        ];

        $roleColors = [
            'librarian' => 'from-blue-500 to-cyan-400',
            'instructor' => 'from-emerald-500 to-green-400',
            'institution_admin' => 'from-purple-500 to-pink-500',
            'user' => 'from-gray-500 to-gray-400',
        ];

        $roleBadgeColors = [
            'librarian' => 'bg-blue-500/20 text-blue-300',
            'instructor' => 'bg-emerald-500/20 text-emerald-300',
            'institution_admin' => 'bg-purple-500/20 text-purple-300',
            'user' => 'bg-gray-500/20 text-gray-300',
        ];

        $roleBadgeLabels = [
            'librarian' => '📚 Librarian',
            'instructor' => '👨‍🏫 Instructor',
            'institution_admin' => '🏢 Admin',
            'user' => '👤 Member',
        ];

        return view('institution.members.directory', compact(
            'institution',
            'allMembers',
            'groupedMembers',
            'roleLabels',
            'roleColors',
            'roleBadgeColors',
            'roleBadgeLabels'
        ));
    }

    // ==========================================
    // CREATE / STORE
    // ==========================================

    public function create()
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('create', User::class);

        $actor = auth()->user();
        $assignableRoles = array_values(array_filter(
            self::ASSIGNABLE_ROLES,
            fn ($role) => $actor->canAssignRole(null, $role)
        ));

        return view('institution.members.create', compact('institution', 'assignableRoles'));
    }

        public function store(Request $request, \App\Services\InstitutionEnrollmentService $enrollment)
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', User::class);

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'nullable|email|unique:users,email',
            'role' => 'required|in:' . implode(',', self::ASSIGNABLE_ROLES),
            'position' => 'nullable|in:teacher,lecturer,professor',
            'class_level' => 'required_unless:role,institution_admin,librarian|string|max:50',
        ]);

        $actor = auth()->user();

        if (!$actor->canAssignRole(null, $request->role)) {
            return back()->withInput()
                ->with('error', 'You do not have permission to assign the ' . $request->role . ' role.');
        }

        [$status, $reason, $user, $tempPassword] = $enrollment->enrollOne(
            $institution,
            $request->full_name,
            $request->email ?: null,
            $request->role,
            $request->position,
            $request->class_level
        );

        if ($status !== 'created') {
            return back()->withInput()->with('error', $reason);
        }

        // Build flash data so admin can see/copy credentials
              $creds = [
            'name' => $user->full_name,
            'login' => $user->loginIdentity(),
            'password' => $tempPassword,
            'email' => $user->email_is_placeholder ? null : $user->email,
        ];

        return redirect()->route('institution.members.index')
            ->with('success', $user->email_is_placeholder
                ? 'Member created. Copy the login credentials below and share with them.'
                : 'Member added successfully! A welcome email has been sent.')
            ->with('new_member_credentials', $creds)
            ->with('new_member_print_url', route('institution.enrollment.print-single', [
                'user' => $user->id,
                'password' => $tempPassword,
            ]));
    }

    // ==========================================
    // SHOW / EDIT
    // ==========================================

    public function show(User $member)
    {
        $institution = $this->getAuthInstitution();

        $this->assertMemberBelongsToInstitution($member, $institution);
        $this->authorize('view', $member);

        return view('institution.members.show', compact('member', 'institution'));
    }

    public function edit(User $member)
    {
        $institution = $this->getAuthInstitution();

        $this->assertMemberBelongsToInstitution($member, $institution);
        $this->authorize('update', $member);

        if (request()->ajax()) {
            return response()->json([
                'success' => true,
                'member' => [
                    'id' => $member->id,
                    'full_name' => $member->full_name,
                    'email' => $member->email,
                    'role' => $member->roleInInstitution($institution->id) ?? 'user',
                    'position' => $member->position,
                ]
            ]);
        }

        $actor = auth()->user();
        $assignableRoles = array_values(array_filter(
            self::ASSIGNABLE_ROLES,
            fn ($role) => $actor->canAssignRole($member, $role)
        ));

        return view('institution.members.edit', compact('member', 'institution', 'assignableRoles'));
    }

    /**
     * Get member data for AJAX edit modal.
     */
    public function editJson($id)
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('create', User::class);

        $member = User::where('institution_id', $institution->id)->findOrFail($id);

        return response()->json([
            'success' => true,
                    'member' => [
                'id' => $member->id,
                'full_name' => $member->full_name,
                'email' => $member->email_is_placeholder ? null : $member->email,
                'role' => $member->roleInInstitution($institution->id) ?? 'user',
                'position' => $member->position,
                'class_level' => $member->class_level,
            ]
        ]);
    }

    // ==========================================
    // UPDATE
    // ==========================================

    public function update(Request $request, User $member)
    {
        $institution = $this->getAuthInstitution();

        $this->assertMemberBelongsToInstitution($member, $institution);
        $this->authorize('update', $member);

        if ($member->id === auth()->id()) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You cannot change your own role.'
                ], 403);
            }
            return redirect()->back()->with('error', 'You cannot change your own role.');
        }

        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $member->id,
            'role' => 'required|in:' . implode(',', self::ASSIGNABLE_ROLES),
            'position' => 'nullable|in:teacher,lecturer,professor',
            'class_level' => 'nullable|string|max:50',
        ]);

        $actor = auth()->user();

        if (!$actor->canAssignRole($member, $request->role)) {
            if ($request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'You do not have permission to assign the ' . $request->role . ' role.'
                ], 403);
            }
            return redirect()->back()->withInput()
                ->with('error', 'You do not have permission to assign the ' . $request->role . ' role.');
        }

        $member->update([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'role' => $request->role,
            'class_level' => $request->class_level,
            'position' => $request->role === 'instructor' ? $request->position : null,
            'is_institution_admin' => ($request->role === 'institution_admin'),
        ]);

        $member->syncRoles([$request->role]);

        $member->setRoleInInstitution($institution->id, $request->role);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Member updated successfully!'
            ]);
        }

        return redirect()->route('institution.members.index')
            ->with('success', 'Member updated successfully!');
    }

    /**
     * Dedicated role update endpoint (AJAX).
     */
    public function updateRole(Request $request, User $member)
    {
        $institution = $this->getAuthInstitution();

        $this->assertMemberBelongsToInstitution($member, $institution);
        $this->authorize('updateRole', $member);

        if ($member->id === auth()->id()) {
            return response()->json([
                'success' => false,
                'message' => 'You cannot change your own role.'
            ], 403);
        }

        $request->validate([
            'role' => 'required|in:' . implode(',', self::ASSIGNABLE_ROLES),
            'position' => 'nullable|in:teacher,lecturer,professor',
        ]);

        $actor = auth()->user();

        if (!$actor->canAssignRole($member, $request->role)) {
            return response()->json([
                'success' => false,
                'message' => 'You do not have permission to assign the ' . $request->role . ' role.'
            ], 403);
        }

        $member->syncRoles([$request->role]);
        $member->update([
            'role' => $request->role,
            'position' => $request->role === 'instructor' ? $request->position : null,
            'is_institution_admin' => ($request->role === 'institution_admin'),
        ]);

        $member->setRoleInInstitution($institution->id, $request->role);

        return response()->json([
            'success' => true,
            'message' => 'Role updated to ' . ucfirst(str_replace('_', ' ', $request->role)) . ' successfully!',
            'new_role' => $request->role,
            'new_badge' => $this->getRoleBadge($request->role),
        ]);
    }

    // ==========================================
    // DESTROY
    // ==========================================

    /**
     * Remove the member from THIS institution.
     * Does NOT delete the user account — that's super-admin-only.
     */
    public function destroy(User $member)
    {
        $institution = $this->getAuthInstitution();

        $this->assertMemberBelongsToInstitution($member, $institution);
        $this->authorize('delete', $member);

        if ($member->id === auth()->id()) {
            return redirect()->back()->with('error', 'You cannot remove yourself. Use "Leave Institution" instead.');
        }

        // Cannot remove the institution owner via this path
        if ($member->isInstitutionOwnerOf($institution->id)) {
            return redirect()->back()->with('error', 'The institution owner cannot be removed. Transfer ownership first.');
        }

        // Prevent removing the last institution admin
        if ($member->isInstitutionAdmin()) {
            $adminCount = User::where('institution_id', $institution->id)
                ->where(function ($q) {
                    $q->where('is_institution_admin', true)
                      ->orWhereHas('roles', fn ($rq) => $rq->whereIn('name', [
                          'institution_admin', 'university_admin', 'school_admin',
                          'college_admin', 'library_admin', 'bookstore_admin',
                      ]));
                })
                ->count();

            if ($adminCount <= 1) {
                return redirect()->back()->with('error', 'You cannot remove the only institution admin. Promote another member first.');
            }
        }

        $name = $member->full_name;

        // Detach from pivot for this institution only
        $member->institutions()->detach($institution->id);

        // Clear legacy institution_id if it was this one
        if ($member->institution_id == $institution->id) {
            $member->institution_id = null;
            $member->save();
        }

        // If user belongs to no institutions anymore, downgrade their role
        if ($member->institutions()->count() === 0) {
            $member->update(['is_institution_admin' => false, 'role' => 'user', 'position' => null]);
            $member->syncRoles(['user']);
        } else {
            $member->removeRole('institution_admin');
            $member->removeRole('librarian');
            $member->removeRole('instructor');
        }

        return redirect()->route('institution.members.index')
            ->with('success', "{$name} has been removed from this institution. Their account remains active.");
    }

    // ==========================================
    // TRASHED / RESTORE / FORCE DELETE (super admin only)
    // ==========================================

    public function trashed(Request $request)
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('restore', User::class);

        $members = User::where('institution_id', $institution->id)
            ->onlyTrashed()
            ->latest()
            ->paginate(15);

        $stats = [
            'total' => User::where('institution_id', $institution->id)->count(),
            'trashed' => $members->total(),
        ];

        return view('institution.members.trashed', compact('members', 'institution', 'stats'));
    }

    public function restore($id)
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('restore', User::class);

        $member = User::where('institution_id', $institution->id)
            ->onlyTrashed()
            ->findOrFail($id);

        $member->restore();
        $member->addToInstitution($institution->id, 'user');

        return redirect()->route('institution.members.trashed')
            ->with('success', "{$member->full_name} has been restored.");
    }

    public function forceDelete($id)
    {
        $this->authorize('forceDelete', User::class);

        $member = User::onlyTrashed()->findOrFail($id);

        $name = $member->full_name;
        $member->syncRoles([]);
        $member->forceDelete();

        return redirect()->back()
            ->with('success', "{$name} has been permanently deleted.");
    }

    // ==========================================
    // EXPORT / BULK
    // ==========================================

    public function export(Request $request)
    {
        $institution = $this->getAuthInstitution();

        $this->authorize('export', User::class);

        $format = $request->query('format', 'csv');
        $members = User::where('institution_id', $institution->id)->get();

        if ($format === 'csv') {
            return $this->exportCsv($members, $institution);
        } elseif ($format === 'pdf') {
            return $this->exportPdf($members, $institution);
        }

        return redirect()->back()->with('error', 'Unsupported export format.');
    }

    private function exportCsv($members, $institution)
    {
        $filename = "members_{$institution->id}_" . date('Y-m-d') . ".csv";

               return response()->streamDownload(function () use ($members, $institution) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Role', 'Position', 'Joined At']);

            foreach ($members as $member) {
                fputcsv($handle, [
                    $member->id,
                    $member->full_name,
                    $member->email,
                    $member->roleInInstitution($institution->id) ?? 'user',
                    $member->position ?? '',
                    $member->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, ['Content-Type' => 'text/csv']);
    }

    private function exportPdf($members, $institution)
    {
        try {
            $pdf = Pdf::loadView('institution.members.export-pdf', [
                'members' => $members,
                'institution' => $institution,
                'date' => now()->format('Y-m-d H:i:s'),
                'total' => $members->count(),
            ]);

            $filename = "members_{$institution->id}_" . date('Y-m-d') . ".pdf";
            return $pdf->download($filename);
        } catch (\Exception $e) {
            \Log::error('PDF Export Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to generate PDF. Please try again.');
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'member_ids' => 'required|array',
            'member_ids.*' => 'exists:users,id',
            'action' => 'required|string|in:remove,activate,deactivate',
        ]);

        $institution = $this->getAuthInstitution();

        $this->authorize('bulkAction', User::class);

        $members = User::where('institution_id', $institution->id)
            ->whereIn('id', $request->member_ids)
            ->get();

        $skipped = [];

        foreach ($members as $member) {
            if ($request->action === 'remove') {
                $actor = auth()->user();
                if (!$actor->canDeleteUser($member, $institution->id)) {
                    $skipped[] = $member->full_name;
                    continue;
                }
                $member->institutions()->detach($institution->id);
                if ((int) $member->institution_id === (int) $institution->id) {
                    $member->update(['institution_id' => null]);
                }
            }
        }

        $message = 'Bulk action completed successfully!';
        if (!empty($skipped)) {
            $message .= ' Skipped (protected): ' . implode(', ', $skipped);
        }

        return redirect()->back()->with('success', $message);
    }

    // ==========================================
    // HELPERS
    // ==========================================

    private function getAuthInstitution(): Institution
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        return $institution;
    }

    private function assertMemberBelongsToInstitution(User $member, Institution $institution): void
    {
        if ($member->institution_id !== $institution->id) {
            abort(403, 'This member does not belong to your institution.');
        }
    }

    private function getRoleBadge($role): string
    {
        $badges = [
            'librarian' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">📚 Librarian</span>',
            'instructor' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">👨‍🏫 Instructor</span>',
            'institution_admin' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">🏢 Institution Admin</span>',
            'user' => '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">👤 Member</span>',
        ];

        return $badges[$role] ?? '<span class="px-2 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700">' . ucfirst($role) . '</span>';
    }

    private function addUserToInstitution(User $user, Institution $institution, string $role = 'user'): void
    {
        $user->institutions()->syncWithoutDetaching([
            $institution->id => [
                'role' => $role,
                'status' => 'active',
                'joined_at' => now(),
            ]
        ]);

        if (!$user->institution_id) {
            $user->update(['institution_id' => $institution->id]);
        }
    }
}