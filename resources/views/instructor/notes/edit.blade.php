@extends('layouts.instructor')

@section('title', 'Edit Learning Material')

@section('content')

<div class="max-w-5xl mx-auto py-6" style="padding: 0 1rem;">

    {{-- ─── BREADCRUMB ─── --}}
    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; color: #6b7280; margin-bottom: 1rem;">
        <a href="{{ route('instructor.dashboard') }}" style="color: #6b7280; text-decoration: none;">Dashboard</a>
        <i class="ti ti-chevron-right" style="font-size: 0.7rem;"></i>
        <a href="{{ route('instructor.notes.index') }}" style="color: #6b7280; text-decoration: none;">My Notes</a>
        <i class="ti ti-chevron-right" style="font-size: 0.7rem;"></i>
        <span style="color: #111827; font-weight: 600;">Edit</span>
    </div>

    {{-- ─── PAGE HEADER ─── --}}
    <div class="mb-6">
        <h1 style="font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
            <i class="ti ti-edit" style="color: #0891b2;"></i>
            Edit Learning Material
        </h1>
        <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
            Update the academic groups, metadata, or file for this note.
        </p>
    </div>

    @if($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fca5a5; border-radius: 12px; padding: 1rem 1.25rem; margin-bottom: 1.5rem;">
            <div style="display: flex; align-items: flex-start; gap: 0.5rem;">
                <i class="ti ti-alert-circle" style="color: #dc2626; font-size: 1.25rem; flex-shrink: 0;"></i>
                <div>
                    <p style="font-weight: 700; color: #991b1b; margin: 0 0 0.35rem 0;">Please fix the following:</p>
                    <ul style="margin: 0; padding-left: 1.25rem; color: #991b1b; font-size: 0.85rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <form method="POST" action="{{ route('instructor.notes.update', $note) }}" enctype="multipart/form-data" id="edit-form">
        @csrf
        @method('PUT')

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- SECTION 1 — ACADEMIC INFORMATION                                --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 1.5rem; overflow: hidden;">
            <div style="padding: 1rem 1.5rem; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="width: 28px; height: 28px; background: #0891b2; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">1</span>
                    <h2 style="font-size: 1rem; font-weight: 700; color: #111827; margin: 0;">Academic Information</h2>
                </div>
            </div>

            <div style="padding: 1.5rem;">
                <div id="placements-container">
                    @foreach($note->placements as $index => $placement)
                        <div class="placement-row" data-index="{{ $index }}" style="background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; position: relative;">
                            <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
                                <span style="font-size: 0.7rem; font-weight: 700; color: #0891b2; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Academic Group #<span class="placement-number">{{ $index + 1 }}</span>
                                </span>
                                <button type="button" class="remove-placement" style="color: #dc2626; background: none; border: none; cursor: pointer; font-size: 0.75rem; display: {{ $note->placements->count() > 1 ? 'inline-flex' : 'none' }}; align-items: center; gap: 0.2rem;">
                                    <i class="ti ti-trash"></i> Remove
                                </button>
                            </div>

                            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
                                @if($institution->usesProgrammeHierarchy() && $programmes->count() > 0)
                                    <div>
                                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Programme <span style="color: #dc2626;">*</span></label>
                                        <select name="placements[{{ $index }}][programme_id]" class="placement-programme" required
                                                style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                                            <option value="">Select Programme</option>
                                            @foreach($programmes as $p)
                                                <option value="{{ $p->id }}" {{ $placement->programme_id == $p->id ? 'selected' : '' }}>{{ $p->name }} ({{ $p->code }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                @endif

                                <div>
                                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Year of Study <span style="color: #dc2626;">*</span></label>
                                    <select name="placements[{{ $index }}][year_of_study]" class="placement-year" required
                                            style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                                        <option value="">Select Year</option>
                                        @for($i = 1; $i <= 10; $i++)
                                            <option value="{{ $i }}" {{ $placement->year_of_study == $i ? 'selected' : '' }}>Year {{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>

                                <div>
                                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Semester <span style="color: #dc2626;">*</span></label>
                                    <select name="placements[{{ $index }}][semester]" class="placement-semester" required
                                            style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                                        <option value="">Select Semester</option>
                                        <option value="I" {{ $placement->semester == 'I' ? 'selected' : '' }}>Semester I</option>
                                        <option value="II" {{ $placement->semester == 'II' ? 'selected' : '' }}>Semester II</option>
                                    </select>
                                </div>

                                <div style="grid-column: 1 / -1;">
                                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Subject / Module <span style="color: #dc2626;">*</span></label>
                                    <select name="placements[{{ $index }}][subject_id]" class="placement-subject" required
                                            style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                                        <option value="">Select Subject</option>
                                    </select>
                                    <p class="subject-hint" style="color: #9ca3af; font-size: 0.7rem; margin: 0.25rem 0 0 0;"></p>
                                    <input type="hidden" class="placement-current-subject" value="{{ $placement->subject_id }}">
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <button type="button" id="add-placement-btn"
                        style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.55rem 1rem; background: white; border: 1.5px dashed #0891b2; color: #0891b2; border-radius: 8px; font-weight: 600; font-size: 0.8rem; cursor: pointer; transition: all 0.15s;">
                    <i class="ti ti-plus"></i> Add Another Academic Group
                </button>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- SECTION 2 — MATERIAL DETAILS                                    --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 1.5rem; overflow: hidden;">
            <div style="padding: 1rem 1.5rem; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="width: 28px; height: 28px; background: #0891b2; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">2</span>
                    <h2 style="font-size: 1rem; font-weight: 700; color: #111827; margin: 0;">Material Details</h2>
                </div>
            </div>

            <div style="padding: 1.5rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Title <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $note->title) }}" required maxlength="255"
                           style="width: 100%; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; outline: none;">
                    @error('title') <p style="color: #dc2626; font-size: 0.7rem; margin-top: 0.2rem;">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Topic / Chapter</label>
                    <input type="text" name="topic" value="{{ old('topic', $note->topic) }}" maxlength="255"
                           style="width: 100%; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; outline: none;">
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Material Type <span style="color: #dc2626;">*</span></label>
                    <select name="material_type" required
                            style="width: 100%; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; outline: none;">
                        @foreach($materialTypes as $value => $label)
                            <option value="{{ $value }}" {{ old('material_type', $note->material_type) == $value ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Academic Year <span style="color: #dc2626;">*</span></label>
                    <input type="text" name="academic_year" value="{{ old('academic_year', $note->academic_year) }}" required list="academic-year-list"
                           style="width: 100%; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; outline: none;">
                    <datalist id="academic-year-list">
                        @foreach($academicYearSuggestions as $y)
                            <option value="{{ $y }}">
                        @endforeach
                    </datalist>
                </div>

                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Allow Downloads</label>
                    <label style="display: flex; align-items: center; gap: 0.5rem; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer;">
                        <input type="hidden" name="allow_downloads" value="0">
                        <input type="checkbox" name="allow_downloads" value="1" {{ old('allow_downloads', $note->allow_downloads) ? 'checked' : '' }}
                               style="accent-color: #0891b2; width: 1rem; height: 1rem;">
                        <span style="font-size: 0.875rem; color: #374151;">Yes, allow students to download</span>
                    </label>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Description</label>
                    <textarea name="description" rows="3" maxlength="2000"
                              style="width: 100%; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; outline: none; resize: vertical;">{{ old('description', $note->description) }}</textarea>
                </div>

                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Recommended References <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                    <textarea name="references" rows="2" maxlength="2000"
                              style="width: 100%; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; outline: none; resize: vertical;">{{ old('references', $note->references) }}</textarea>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- SECTION 3 — FILE (REPLACE)                                      --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 1.5rem; overflow: hidden;">
            <div style="padding: 1rem 1.5rem; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="width: 28px; height: 28px; background: #0891b2; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">3</span>
                    <h2 style="font-size: 1rem; font-weight: 700; color: #111827; margin: 0;">File</h2>
                </div>
                <p style="color: #6b7280; font-size: 0.8rem; margin: 0.25rem 0 0 2.5rem;">Leave empty to keep the current file. Upload a new file to replace it.</p>
            </div>

            <div style="padding: 1.5rem;">
                {{-- Current file --}}
                <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.9rem; background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 8px; margin-bottom: 1rem;">
                    <div style="width: 40px; height: 40px; background: {{ $note->file_color }}15; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                        <i class="ti {{ $note->file_icon }}" style="font-size: 1.25rem; color: {{ $note->file_color }};"></i>
                    </div>
                    <div style="flex: 1; min-width: 0;">
                        <p style="font-weight: 600; color: #111827; font-size: 0.85rem; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            {{ $note->file_name }}
                        </p>
                        <p style="color: #6b7280; font-size: 0.7rem; margin: 0;">
                            Current file · {{ $note->file_size_human }}
                        </p>
                    </div>
                </div>

                {{-- Upload new file --}}
                <div id="drop-zone" style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 1.5rem 1rem; text-align: center; cursor: pointer; transition: all 0.2s; background: #f9fafb;">
                    <input type="file" name="file" id="file-input"
                           accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx"
                           style="display: none;">

                    <div id="drop-zone-content">
                        <i class="ti ti-replace" style="font-size: 2rem; color: #9ca3af; display: block; margin-bottom: 0.4rem;"></i>
                        <p style="font-weight: 600; color: #374151; font-size: 0.85rem; margin: 0 0 0.2rem 0;">
                            Drag and drop a new file to replace
                        </p>
                        <p style="color: #6b7280; font-size: 0.75rem; margin: 0 0 0.5rem 0;">or</p>
                        <span style="display: inline-block; padding: 0.45rem 1.1rem; background: #0891b2; color: white; border-radius: 8px; font-weight: 600; font-size: 0.75rem;">
                            Browse Files
                        </span>
                    </div>

                    <div id="file-preview" style="display: none; text-align: left;">
                        <div style="display: flex; align-items: center; gap: 0.75rem; padding: 0.75rem; background: white; border: 1px solid #e5e7eb; border-radius: 8px;">
                            <div id="file-icon-box" style="width: 2.5rem; height: 2.5rem; background: #ecfeff; border-radius: 8px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                                <i class="ti ti-file" style="font-size: 1.25rem; color: #0891b2;"></i>
                            </div>
                            <div style="flex: 1; min-width: 0;">
                                <p id="file-name" style="font-weight: 600; color: #111827; font-size: 0.85rem; margin: 0; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"></p>
                                <p id="file-meta" style="color: #6b7280; font-size: 0.7rem; margin: 0;"></p>
                            </div>
                            <button type="button" id="remove-file" style="color: #dc2626; background: none; border: none; cursor: pointer; padding: 0.25rem;">
                                <i class="ti ti-x" style="font-size: 1rem;"></i>
                            </button>
                        </div>
                    </div>
                </div>
                @error('file') <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.5rem;">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- SECTION 4 — PUBLISHING                                          --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div style="background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 1.5rem; overflow: hidden;">
            <div style="padding: 1rem 1.5rem; background: #f9fafb; border-bottom: 1px solid #e5e7eb;">
                <div style="display: flex; align-items: center; gap: 0.5rem;">
                    <span style="width: 28px; height: 28px; background: #0891b2; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem;">4</span>
                    <h2 style="font-size: 1rem; font-weight: 700; color: #111827; margin: 0;">Publishing</h2>
                </div>
            </div>

            <div style="padding: 1.5rem;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem;">
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Publication Status</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <label style="flex: 1; display: flex; align-items: center; gap: 0.5rem; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1.5px solid #d1d5db; border-radius: 8px; cursor: pointer;">
                                <input type="radio" name="status" value="draft" {{ old('status', $note->status) == 'draft' ? 'checked' : '' }} style="accent-color: #0891b2;">
                                <span style="font-size: 0.85rem; font-weight: 600; color: #374151;">
                                    <i class="ti ti-file" style="color: #6b7280;"></i> Draft
                                </span>
                            </label>
                            <label style="flex: 1; display: flex; align-items: center; gap: 0.5rem; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1.5px solid #d1d5db; border-radius: 8px; cursor: pointer;">
                                <input type="radio" name="status" value="published" {{ old('status', $note->status) == 'published' ? 'checked' : '' }} style="accent-color: #0891b2;">
                                <span style="font-size: 0.85rem; font-weight: 600; color: #374151;">
                                    <i class="ti ti-eye" style="color: #10b981;"></i> Publish
                                </span>
                            </label>
                        </div>
                    </div>

                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Publish Date <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', $note->published_at?->format('Y-m-d\TH:i')) }}"
                               style="width: 100%; padding: 0.65rem 0.9rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.875rem; outline: none;">
                    </div>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════════ --}}
        {{-- ACTIONS                                                         --}}
        {{-- ═══════════════════════════════════════════════════════════════ --}}
        <div style="display: flex; gap: 0.75rem; justify-content: flex-end; padding: 1rem 0;">
            <a href="{{ route('instructor.notes.index') }}"
               style="padding: 0.7rem 1.5rem; background: white; border: 1px solid #d1d5db; color: #374151; border-radius: 8px; font-weight: 600; font-size: 0.875rem; text-decoration: none; display: inline-flex; align-items: center; gap: 0.4rem;">
                Cancel
            </a>
            <button type="submit" id="submit-btn"
                    style="padding: 0.7rem 1.75rem; background: #0891b2; color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 0.875rem; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem;">
                <i class="ti ti-device-floppy" id="submit-icon"></i>
                <span id="submit-label">Save Changes</span>
            </button>
        </div>

    </form>
</div>

<script>
// ────────────────────────────────────────────────────────────
// SUBJECTS DATA — passed from controller
// ────────────────────────────────────────────────────────────
const subjectsData = @json($subjectsData);

const usesProgrammeHierarchy = {{ $institution->usesProgrammeHierarchy() ? 'true' : 'false' }};
let placementCount = {{ $note->placements->count() }};

// ────────────────────────────────────────────────────────────
// CASCADE LOGIC
// ────────────────────────────────────────────────────────────
function attachPlacementHandlers(row) {
    const progSelect = row.querySelector('.placement-programme');
    const yearSelect = row.querySelector('.placement-year');
    const semSelect = row.querySelector('.placement-semester');
    const subjSelect = row.querySelector('.placement-subject');
    const hint = row.querySelector('.subject-hint');
    const currentSubjectInput = row.querySelector('.placement-current-subject');
    const currentSubjectId = currentSubjectInput ? currentSubjectInput.value : null;

    function filterSubjects(preserveSelection = false) {
        const progId = progSelect ? progSelect.value : null;
        const year = yearSelect.value;
        const semester = semSelect.value;

        if (!year || !semester || (usesProgrammeHierarchy && !progId)) {
            subjSelect.innerHTML = '<option value="">Select programme and year first...</option>';
            subjSelect.disabled = true;
            hint.textContent = '';
            return;
        }

        const matches = subjectsData.filter(s =>
            String(s.year_of_study) === String(year) &&
            s.semester === semester &&
            (!usesProgrammeHierarchy || String(s.programme_id) === String(progId))
        );

        if (matches.length === 0) {
            subjSelect.innerHTML = '<option value="">No subjects found for this combination</option>';
            subjSelect.disabled = true;
            hint.textContent = 'You are not assigned any subjects in this group.';
            hint.style.color = '#dc2626';
            return;
        }

        const currentValue = preserveSelection ? currentSubjectId : subjSelect.value;
        subjSelect.innerHTML = '<option value="">Select Subject</option>' +
            matches.map(s => `<option value="${s.id}" ${String(s.id) === String(currentValue) ? 'selected' : ''}>${s.code} — ${s.name}</option>`).join('');
        subjSelect.disabled = false;
        hint.textContent = `${matches.length} subject(s) available`;
        hint.style.color = '#6b7280';
    }

    if (progSelect) progSelect.addEventListener('change', () => filterSubjects(false));
    yearSelect.addEventListener('change', () => filterSubjects(false));
    semSelect.addEventListener('change', () => filterSubjects(false));

    // Initial run — preserve the current subject if it's valid
    filterSubjects(true);

    // Remove button
    const removeBtn = row.querySelector('.remove-placement');
    if (removeBtn) {
        removeBtn.addEventListener('click', function () {
            row.remove();
            renumberPlacements();
        });
    }
}

function renumberPlacements() {
    const rows = document.querySelectorAll('.placement-row');
    rows.forEach((row, i) => {
        row.querySelector('.placement-number').textContent = i + 1;
    });
    placementCount = rows.length;

    const removeBtns = document.querySelectorAll('.remove-placement');
    removeBtns.forEach(btn => btn.style.display = rows.length > 1 ? 'inline-flex' : 'none');
}

// Initialize all existing rows
document.querySelectorAll('.placement-row').forEach(row => attachPlacementHandlers(row));

// ────────────────────────────────────────────────────────────
// ADD PLACEMENT
// ────────────────────────────────────────────────────────────
document.getElementById('add-placement-btn').addEventListener('click', function () {
    const container = document.getElementById('placements-container');
    const index = placementCount;

    const newRow = document.createElement('div');
    newRow.className = 'placement-row';
    newRow.dataset.index = index;
    newRow.style.cssText = 'background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; position: relative;';
    newRow.innerHTML = `
        <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 0.75rem;">
            <span style="font-size: 0.7rem; font-weight: 700; color: #0891b2; text-transform: uppercase; letter-spacing: 0.05em;">
                Academic Group #<span class="placement-number">${index + 1}</span>
            </span>
            <button type="button" class="remove-placement" style="color: #dc2626; background: none; border: none; cursor: pointer; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 0.2rem;">
                <i class="ti ti-trash"></i> Remove
            </button>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; margin-bottom: 0.75rem;">
            ${usesProgrammeHierarchy ? `
                <div>
                    <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Programme <span style="color: #dc2626;">*</span></label>
                    <select name="placements[${index}][programme_id]" class="placement-programme" required style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                        <option value="">Select Programme</option>
                        ${@json($programmes->map(fn($p) => ['id' => $p->id, 'label' => $p->name . ' (' . $p->code . ')'])).map(p => `<option value="${p.id}">${p.label}</option>`).join('')}
                    </select>
                </div>
            ` : ''}
            <div>
                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Year of Study <span style="color: #dc2626;">*</span></label>
                <select name="placements[${index}][year_of_study]" class="placement-year" required style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                    <option value="">Select Year</option>
                    ${Array.from({length: 10}, (_, i) => `<option value="${i+1}">Year ${i+1}</option>`).join('')}
                </select>
            </div>
            <div>
                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Semester <span style="color: #dc2626;">*</span></label>
                <select name="placements[${index}][semester]" class="placement-semester" required style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                    <option value="">Select Semester</option>
                    <option value="I">Semester I</option>
                    <option value="II">Semester II</option>
                </select>
            </div>
            <div style="grid-column: 1 / -1;">
                <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Subject / Module <span style="color: #dc2626;">*</span></label>
                <select name="placements[${index}][subject_id]" class="placement-subject" required disabled style="width: 100%; padding: 0.55rem 0.75rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                    <option value="">Select programme and year first...</option>
                </select>
                <p class="subject-hint" style="color: #9ca3af; font-size: 0.7rem; margin: 0.25rem 0 0 0;"></p>
            </div>
        </div>
    `;

    container.appendChild(newRow);
    attachPlacementHandlers(newRow);
    renumberPlacements();
});

// ────────────────────────────────────────────────────────────
// FILE UPLOAD (replace)
// ────────────────────────────────────────────────────────────
const dropZone = document.getElementById('drop-zone');
const fileInput = document.getElementById('file-input');
const filePreview = document.getElementById('file-preview');
const dropContent = document.getElementById('drop-zone-content');
const fileNameEl = document.getElementById('file-name');
const fileMetaEl = document.getElementById('file-meta');
const removeFileBtn = document.getElementById('remove-file');

const MAX_SIZE = 100 * 1024 * 1024;
const ALLOWED = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'xls', 'xlsx'];

function formatSize(bytes) {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
    return (bytes / 1048576).toFixed(2) + ' MB';
}

function showFile(file) {
    if (!file) return;
    const ext = file.name.split('.').pop().toLowerCase();
    if (!ALLOWED.includes(ext)) {
        alert('File type not allowed. Use: ' + ALLOWED.join(', ').toUpperCase());
        return;
    }
    if (file.size > MAX_SIZE) {
        alert('File too large. Maximum 100 MB.');
        return;
    }
    fileNameEl.textContent = file.name;
    fileMetaEl.textContent = ext.toUpperCase() + ' · ' + formatSize(file.size);
    dropContent.style.display = 'none';
    filePreview.style.display = 'block';
}

dropZone.addEventListener('click', (e) => {
    if (e.target === removeFileBtn || removeFileBtn.contains(e.target)) return;
    if (filePreview.style.display === 'block') return;
    fileInput.click();
});
dropZone.addEventListener('dragover', (e) => {
    e.preventDefault();
    dropZone.style.borderColor = '#0891b2';
    dropZone.style.background = '#ecfeff';
});
dropZone.addEventListener('dragleave', () => {
    dropZone.style.borderColor = '#cbd5e1';
    dropZone.style.background = '#f9fafb';
});
dropZone.addEventListener('drop', (e) => {
    e.preventDefault();
    dropZone.style.borderColor = '#cbd5e1';
    dropZone.style.background = '#f9fafb';
    if (e.dataTransfer.files.length) {
        fileInput.files = e.dataTransfer.files;
        showFile(e.dataTransfer.files[0]);
    }
});
fileInput.addEventListener('change', () => {
    if (fileInput.files.length) showFile(fileInput.files[0]);
});
removeFileBtn.addEventListener('click', (e) => {
    e.stopPropagation();
    fileInput.value = '';
    filePreview.style.display = 'none';
    dropContent.style.display = 'block';
});

// ────────────────────────────────────────────────────────────
// SUBMIT — disable button to prevent double-submit
// ────────────────────────────────────────────────────────────
document.getElementById('edit-form').addEventListener('submit', function () {
    const btn = document.getElementById('submit-btn');
    btn.disabled = true;
    btn.style.opacity = '0.7';
    document.getElementById('submit-icon').className = 'ti ti-loader-2';
    document.getElementById('submit-label').textContent = 'Saving...';
});
</script>

@endsection