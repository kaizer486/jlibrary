@extends('layouts.librarian')

@section('title', 'Edit Member')
@section('page-title', 'Edit Member')

@section('content')

@php
    $actor = auth()->user();
    $memberIsOwner = $member->isInstitutionOwnerOf($institution->id);
    $actorIsOwner = $actor->isInstitutionOwnerOf($institution->id);

    $currentRole = $member->roleInInstitution($institution->id) ?? 'user';
    $displayEmail = $member->email_is_placeholder ? '' : $member->email;
@endphp

<div class="max-w-2xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.members.index') }}" style="color: #5b21b6; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Members
        </a>
    </div>

    <div style="background: rgba(255,255,255,0.85); backdrop-filter: blur(16px); border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 1rem; box-shadow: 0 8px 32px rgba(0,0,0,0.06); overflow: hidden;">

        <div style="padding: 1rem 1.5rem; border-bottom: 1px solid rgba(91, 33, 182, 0.08); background: rgba(91, 33, 182, 0.04);">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #1a1a2e; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                <i class="ti ti-edit" style="color: #5b21b6;"></i>
                Edit {{ $member->full_name }}
                @if($memberIsOwner)
                    <span style="display: inline-block; padding: 0.15rem 0.6rem; border-radius: 9999px; font-size: 0.65rem; font-weight: 700; color: #065f46; background: rgba(6, 95, 70, 0.1);">
                        👑 OWNER
                    </span>
                @endif
            </h3>
        </div>

        @if($memberIsOwner && !$actorIsOwner)
            <div style="padding: 1rem 1.5rem; background: rgba(220, 38, 38, 0.05); border-bottom: 1px solid rgba(220, 38, 38, 0.1);">
                <p style="color: #b91c1c; font-size: 0.85rem; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                    <i class="ti ti-lock"></i>
                    This is the institution owner. Only the owner themselves can change this record.
                </p>
            </div>
        @endif

        <form method="POST" action="{{ route('institution.members.update', $member) }}" style="padding: 1.5rem;">
            @csrf
            @method('PUT')

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                <!-- FULL NAME -->
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Full Name</label>
                    <input type="text" name="full_name" value="{{ old('full_name', $member->full_name) }}" required
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem;">
                    @error('full_name')
                        <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL -->
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">
                        Email Address
                        @if($member->email_is_placeholder)
                            <span style="color: #9ca3af; font-weight: 400;">(none — placeholder in use)</span>
                        @endif
                    </label>
                    <input type="email" name="email" value="{{ old('email', $displayEmail) }}"
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem;"
                           placeholder="Leave blank if no real email">
                    <p style="color: #9ca3af; font-size: 0.7rem; margin-top: 0.35rem;">
                        Login uses institution code, not email.
                    </p>
                    @error('email')
                        <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CLASS / LEVEL -->
                <div id="edit_class_level_wrap">
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">
                        Class / Level
                    </label>
                    <input type="text" name="class_level" value="{{ old('class_level', $member->class_level) }}"
                           style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem;"
                           placeholder="e.g. Form 1, Year 2, Grade 5">
                    @error('class_level')
                        <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ROLE -->
                <div>
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Role</label>
                    <select name="role" id="edit_role" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;"
                            {{ $memberIsOwner && !$actorIsOwner ? 'disabled' : '' }}>
                        @forelse($assignableRoles as $role)
                            @php
                                $roleLabel = match($role) {
                                    'institution_admin' => 'Institution Admin',
                                    'librarian' => 'Librarian',
                                    'instructor' => 'Instructor',
                                    'user' => 'Member',
                                    default => ucfirst($role),
                                };
                            @endphp
                            <option value="{{ $role }}" {{ old('role', $currentRole) == $role ? 'selected' : '' }}>{{ $roleLabel }}</option>
                        @empty
                            <option value="{{ $currentRole }}" selected disabled>{{ ucfirst($currentRole) }} (locked)</option>
                        @endforelse
                    </select>
                    @error('role')
                        <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                    @if($memberIsOwner && !$actorIsOwner)
                        <p style="color: #9ca3af; font-size: 0.7rem; margin-top: 0.35rem;">
                            <i class="ti ti-lock"></i> Role locked — only the owner can change this.
                        </p>
                    @endif
                </div>

                <!-- POSITION (instructor only) -->
                <div id="edit_position_wrap" style="{{ $currentRole === 'instructor' ? '' : 'display: none;' }}">
                    <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">
                        Instructor Position
                    </label>
                    <select name="position" id="edit_position" style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem;">
                        <option value="">—</option>
                        <option value="teacher" {{ old('position', $member->position) == 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="lecturer" {{ old('position', $member->position) == 'lecturer' ? 'selected' : '' }}>Lecturer</option>
                        <option value="professor" {{ old('position', $member->position) == 'professor' ? 'selected' : '' }}>Professor</option>
                    </select>
                    @error('position')
                        <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- LOGIN IDENTITY (read-only info) -->
                @if($member->institution_code ?? $institution->institution_code)
                    <div style="background: rgba(16, 185, 129, 0.04); border: 1px solid rgba(16, 185, 129, 0.15); border-radius: 0.75rem; padding: 1rem;">
                        <p style="color: #065f46; font-size: 0.8rem; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
                            <i class="ti ti-key"></i>
                            <span>Login identity: <strong style="font-family: monospace;">{{ $member->loginIdentity() }}</strong></span>
                        </p>
                    </div>
                @endif

                {{-- PASSWORD RESET --}}
                <div style="padding: 1rem; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 0.75rem;">
                    <div style="display: flex; align-items: center; justify-content: space-between; gap: 1rem; flex-wrap: wrap;">
                        <div>
                            <p style="font-weight: 600; color: #1e40af; font-size: 0.85rem; margin: 0; display: flex; align-items: center; gap: 0.4rem;">
                                <i class="ti ti-key"></i> Reset Password
                            </p>
                            <p style="color: #6b7280; font-size: 0.75rem; margin: 0.25rem 0 0 0;">
                                Generates a new temporary password. The member must change it on next login.
                            </p>
                        </div>
                        <button type="button" onclick="resetMemberPassword()"
                                style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.6rem 1.25rem; background: white; color: #2563eb; border: 1px solid #bfdbfe; border-radius: 0.5rem; font-weight: 600; font-size: 0.8rem; cursor: pointer;">
                            <i class="ti ti-refresh"></i> Reset Password
                        </button>
                    </div>

                    <form id="resetPasswordForm" method="POST" action="{{ route('institution.members.reset-password', $member) }}" style="display: none;">
                        @csrf
                    </form>
                </div>

                <div style="display: flex; gap: 1rem; padding-top: 0.5rem; border-top: 1px solid #e2e0db;">
                    <button type="submit" style="flex: 1; padding: 0.8rem 2rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; cursor: pointer;">
                        <i class="ti ti-device-floppy"></i> Save Changes
                    </button>
                    <a href="{{ route('institution.members.index') }}" style="padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; font-size: 0.95rem; text-decoration: none;">
                        Cancel
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    input:focus, select:focus {
        border-color: #db570a !important;
        box-shadow: 0 0 0 3px rgba(219, 87, 10, 0.1) !important;
        background: white !important;
    }
    button[type="submit"]:hover {
        background: #c44a08 !important;
        transform: translateY(-1px);
    }
    @media (max-width: 768px) {
        div[style*="display: flex; gap: 1rem;"] { flex-direction: column !important; }
        button[type="submit"], a[style*="Cancel"] {
            width: 100% !important;
            text-align: center !important;
        }
    }
</style>

<script>
    const editRole = document.getElementById('edit_role');
    const editPosWrap = document.getElementById('edit_position_wrap');
    const editClassWrap = document.getElementById('edit_class_level_wrap');

    function toggleEditVisibility() {
        if (!editRole) return;

        if (editPosWrap) {
            editPosWrap.style.display = editRole.value === 'instructor' ? 'block' : 'none';
        }

        if (editClassWrap) {
            const hideClass = ['institution_admin', 'librarian'].includes(editRole.value);
            editClassWrap.style.display = hideClass ? 'none' : 'block';
        }
    }

    if (editRole) {
        editRole.addEventListener('change', toggleEditVisibility);
        toggleEditVisibility();
    }

    function resetMemberPassword() {
        if (!confirm('Reset password for {{ addslashes($member->full_name) }}?\n\nThis will generate a new temporary password. The member must change it on their next login.')) {
            return;
        }
        document.getElementById('resetPasswordForm').submit();
    }
</script>

@endsection