@extends('layouts.librarian')

@section('title', 'Add New Member')
@section('page-title', 'Add New Member')

@section('content')

@php
    $actor = auth()->user();
    $isOwner = $actor->isInstitutionOwnerOf($institution->id);
    $isGrantedAdmin = $actor->isGrantedInstitutionAdminOf($institution->id);
    $usesRegNumbers = in_array($institution->type, ['university', 'college'], true);
@endphp

@if($errors->any())
    <div style="max-width: 42rem; margin: 0 auto 1rem auto; background: #fef2f2; border: 2px solid #fca5a5; border-radius: 0.75rem; padding: 1rem 1.25rem;">
        <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
            <i class="ti ti-alert-circle" style="color: #dc2626; font-size: 1.5rem; flex-shrink: 0;"></i>
            <div>
                <p style="font-weight: 700; color: #991b1b; margin: 0 0 0.35rem 0; font-size: 0.9rem;">Please fix the following:</p>
                <ul style="margin: 0; padding-left: 1.25rem; color: #991b1b; font-size: 0.85rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
@endif

<div class="max-w-2xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.members.index') }}" style="color: #5b21b6; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Members
        </a>
    </div>

    <div style="background: rgba(255,255,255,0.85); backdrop-filter: blur(16px); border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 1rem; box-shadow: 0 8px 32px rgba(0,0,0,0.06); overflow: hidden;">

        <div style="padding: 1rem 1.5rem; border-bottom: 1px solid rgba(91, 33, 182, 0.08); background: rgba(91, 33, 182, 0.04);">
            <h3 style="font-size: 1.125rem; font-weight: 700; color: #1a1a2e; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                <i class="ti ti-user-plus" style="color: #5b21b6;"></i>
                Add New Member to {{ $institution->name }}
            </h3>
            <p style="color: #6b7280; font-size: 0.8rem; margin: 0.35rem 0 0 0;">
                Institution code: <strong style="font-family: monospace; color: #5b21b6;">{{ $institution->institution_code }}</strong>
            </p>
        </div>

        <form method="POST" action="{{ route('institution.members.store') }}" style="padding: 1.5rem;">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                {{-- STEP 1: ROLE --}}
                <div style="background: white; border: 2px solid rgba(6, 95, 70, 0.2); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(6, 95, 70, 0.06); border-bottom: 1px solid rgba(6, 95, 70, 0.1);">
                        <span style="color: #1a1a2e; font-weight: 700; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-shield" style="color: #065f46;"></i> Step 1 — Choose the Role
                        </span>
                    </div>

                    <div style="padding: 1.25rem;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Role</label>
                        <select name="role" id="create_role" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;">
                            @forelse($assignableRoles as $role)
                                @php
                                    $roleLabel = match($role) {
                                        'institution_admin' => 'Institution Admin',
                                        'librarian' => 'Librarian',
                                        'instructor' => 'Instructor',
                                        'user' => 'Member (Student)',
                                        default => ucfirst($role),
                                    };
                                @endphp
                                <option value="{{ $role }}" {{ old('role', 'user') == $role ? 'selected' : '' }}>{{ $roleLabel }}</option>
                            @empty
                                <option value="" disabled>No assignable roles — contact your institution owner.</option>
                            @endforelse
                        </select>
                        @error('role')
                            <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror

                        @if(!$isOwner)
                            <p style="color: #9ca3af; font-size: 0.7rem; margin-top: 0.35rem;">
                                <i class="ti ti-lock"></i> Only the institution owner can grant Institution Admin.
                            </p>
                        @endif
                    </div>
                </div>

                {{-- STEP 2: BASIC INFO --}}
                <div style="background: white; border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(91, 33, 182, 0.04); border-bottom: 1px solid rgba(91, 33, 182, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-user" style="color: #5b21b6;"></i> Step 2 — Personal Information
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: flex; flex-direction: column; gap: 1rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Full Name</label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" required
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="e.g. Baraka Samwel">
                            @error('full_name')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">
                                Email Address <span style="color: #9ca3af; font-weight: 400;">(optional)</span>
                            </label>
                            <input type="email" name="email" value="{{ old('email') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem;"
                                   placeholder="Leave blank if no email">
                            <p style="color: #9ca3af; font-size: 0.7rem; margin-top: 0.35rem;">
                                If blank, a placeholder is generated.
                            </p>
                            @error('email')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- STEP 3a: STUDENT DETAILS (Reg Number OR Class/Level) --}}
                <div id="create_student_wrap" style="display: none; background: white; border: 1px solid rgba(219, 87, 10, 0.15); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(219, 87, 10, 0.04); border-bottom: 1px solid rgba(219, 87, 10, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-school" style="color: #db570a;"></i> Student Details
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: flex; flex-direction: column; gap: 1rem;">

                        {{-- Login type toggle --}}
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.5rem;">Login Type</label>
                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem;">
                                <label id="login_type_reg_label" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.7rem 1rem; background: #faf8f5; border: 1.5px solid #e2e0db; border-radius: 0.5rem; cursor: pointer; transition: all 0.2s;">
                                    <input type="radio" name="login_type" value="reg_number" id="login_type_reg" {{ old('login_type', $usesRegNumbers ? 'reg_number' : 'name') == 'reg_number' ? 'checked' : '' }} style="accent-color: #db570a;">
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.85rem; color: #1a1a2e;">Registration Number</div>
                                        <div style="font-size: 0.7rem; color: #6b7280;">Uses reg number for login</div>
                                    </div>
                                </label>
                                <label id="login_type_name_label" style="display: flex; align-items: center; gap: 0.5rem; padding: 0.7rem 1rem; background: #faf8f5; border: 1.5px solid #e2e0db; border-radius: 0.5rem; cursor: pointer; transition: all 0.2s;">
                                    <input type="radio" name="login_type" value="name" id="login_type_name" {{ old('login_type', $usesRegNumbers ? 'reg_number' : 'name') == 'name' ? 'checked' : '' }} style="accent-color: #db570a;">
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.85rem; color: #1a1a2e;">First Name + Last Name</div>
                                        <div style="font-size: 0.7rem; color: #6b7280;">Uses name for login</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        {{-- Reg Number field (shown when login_type = reg_number) --}}
                        <div id="create_reg_number_wrap" style="display: none;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">
                                Registration Number <span style="color: #dc2626;">*</span>
                            </label>
                            <input type="text" name="reg_number" id="create_reg_number" value="{{ old('reg_number') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem; font-family: monospace;"
                                   placeholder="e.g. 2024/1547">
                            <p style="color: #6b7280; font-size: 0.7rem; margin-top: 0.35rem;">
                                Login will be <code style="background: #f3f4f6; padding: 0.1rem 0.3rem; border-radius: 0.25rem;">{{ $institution->institution_code }}/<span id="reg_preview">2024/1547</span></code>
                            </p>
                            @error('reg_number')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Class/Level field (shown when login_type = name) --}}
                        <div id="create_class_level_wrap" style="display: none;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">
                                Class / Level <span style="color: #dc2626;">*</span>
                            </label>
                            <input type="text" name="class_level" id="create_class_level" value="{{ old('class_level') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; outline: none; font-size: 0.875rem;"
                                   placeholder="e.g. Form 1, Year 2, Grade 5">
                            <p style="color: #6b7280; font-size: 0.7rem; margin-top: 0.35rem;">
                                Login will be <code style="background: #f3f4f6; padding: 0.1rem 0.3rem; border-radius: 0.25rem;">{{ $institution->institution_code }}/firstname/lastname</code>
                            </p>
                            @error('class_level')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                {{-- STEP 3b: POSITION (instructors only) --}}
                <div id="create_position_wrap" style="display: none; background: white; border: 1px solid rgba(6, 95, 70, 0.15); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(6, 95, 70, 0.04); border-bottom: 1px solid rgba(6, 95, 70, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-briefcase" style="color: #065f46;"></i> Instructor Details
                        </span>
                    </div>

                    <div style="padding: 1.25rem;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Position</label>
                        <select name="position" id="create_position" style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;">
                            <option value="">—</option>
                            <option value="teacher" {{ old('position') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                            <option value="lecturer" {{ old('position') == 'lecturer' ? 'selected' : '' }}>Lecturer</option>
                            <option value="professor" {{ old('position') == 'professor' ? 'selected' : '' }}>Professor</option>
                        </select>
                        @error('position')
                            <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- INFO --}}
                <div style="background: rgba(91, 33, 182, 0.04); border: 1px solid rgba(91, 33, 182, 0.08); border-radius: 0.75rem; padding: 1rem;">
                    <p style="color: #6b7280; font-size: 0.875rem; margin: 0; display: flex; align-items: flex-start; gap: 0.5rem;">
                        <i class="ti ti-info-circle" style="color: #5b21b6; flex-shrink: 0; margin-top: 0.1rem;"></i>
                        <span>
                            A temporary password will be generated. If an email is provided, it will be emailed to them. Otherwise, you'll see the credentials on the next page — print or save them.
                        </span>
                    </p>
                </div>

                {{-- ACTIONS --}}
                <div style="display: flex; gap: 1rem; padding-top: 0.5rem; border-top: 1px solid #e2e0db;">
                    <button type="submit" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.8rem 2rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; transition: all 0.2s; cursor: pointer;">
                        <i class="ti ti-device-floppy"></i> Add Member
                    </button>
                    <a href="{{ route('institution.members.index') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; font-size: 0.95rem; transition: all 0.2s; text-decoration: none;">
                        Cancel
                    </a>
                </div>

            </div>
        </form>
    </div>

</div>

<style>
    a[style*="Back to Members"]:hover { color: #4c1d95 !important; }
    input:focus, select:focus {
        border-color: #db570a !important;
        box-shadow: 0 0 0 3px rgba(219, 87, 10, 0.1) !important;
        background: white !important;
    }
    input:hover, select:hover {
        border-color: #c5c0b8 !important;
        background: white !important;
    }
    button[type="submit"]:hover {
        background: #c44a08 !important;
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(219, 87, 10, 0.3);
    }
    a[style*="Cancel"]:hover {
        border-color: #db570a !important;
        background: white !important;
        color: #1a1a2e !important;
    }
    @media (max-width: 768px) {
        div[style*="padding: 1.25rem"] { padding: 1rem !important; }
        div[style*="display: flex; gap: 1rem; padding-top: 0.5rem;"] { flex-direction: column !important; }
        button[type="submit"], a[style*="Cancel"] {
            width: 100% !important;
            justify-content: center !important;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const roleSelect = document.getElementById('create_role');
        const studentWrap = document.getElementById('create_student_wrap');
        const posWrap = document.getElementById('create_position_wrap');
        const loginTypeReg = document.getElementById('login_type_reg');
        const loginTypeName = document.getElementById('login_type_name');
        const regWrap = document.getElementById('create_reg_number_wrap');
        const classWrap = document.getElementById('create_class_level_wrap');
        const regInput = document.getElementById('create_reg_number');
        const classInput = document.getElementById('create_class_level');
        const regPreview = document.getElementById('reg_preview');

        function updateLoginTypeVisual() {
            const regLabel = document.getElementById('login_type_reg_label');
            const nameLabel = document.getElementById('login_type_name_label');
            if (!regLabel || !nameLabel) return;

            if (loginTypeReg.checked) {
                regLabel.style.borderColor = '#db570a';
                regLabel.style.background = '#fff8f0';
                nameLabel.style.borderColor = '#e2e0db';
                nameLabel.style.background = '#faf8f5';
            } else {
                nameLabel.style.borderColor = '#db570a';
                nameLabel.style.background = '#fff8f0';
                regLabel.style.borderColor = '#e2e0db';
                regLabel.style.background = '#faf8f5';
            }
        }

        function toggleByLoginType() {
            const isReg = loginTypeReg && loginTypeReg.checked;

            if (regWrap) regWrap.style.display = isReg ? 'block' : 'none';
            if (classWrap) classWrap.style.display = isReg ? 'none' : 'block';

            // Never set required in the DOM — backend enforces which field is needed
            if (regInput) regInput.required = false;
            if (classInput) classInput.required = false;

            updateLoginTypeVisual();
        }

        function toggleByRole() {
            if (!roleSelect) return;

            const role = roleSelect.value;
            const isStudent = role === 'user';
            const isInstructor = role === 'instructor';

            if (studentWrap) studentWrap.style.display = isStudent ? 'block' : 'none';
            if (posWrap) posWrap.style.display = isInstructor ? 'block' : 'none';

            if (!isStudent) {
                if (regInput) regInput.value = '';
                if (classInput) classInput.value = '';
                if (regWrap) regWrap.style.display = 'none';
                if (classWrap) classWrap.style.display = 'none';
            } else {
                toggleByLoginType();
            }
        }

        if (regInput && regPreview) {
            regInput.addEventListener('input', function () {
                regPreview.textContent = this.value || '2024/1547';
            });
        }

        if (loginTypeReg) loginTypeReg.addEventListener('change', toggleByLoginType);
        if (loginTypeName) loginTypeName.addEventListener('change', toggleByLoginType);
        if (roleSelect) roleSelect.addEventListener('change', toggleByRole);

        toggleByRole();
    });
</script>
@endsection