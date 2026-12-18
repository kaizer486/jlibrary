@extends('layouts.instructor')

@section('title', 'Upload Learning Material')

@section('content')

<div class="max-w-5xl mx-auto py-6" style="padding: 0 1rem;">

    {{-- BREADCRUMB --}}
    <div style="display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; color: #6b7280; margin-bottom: 1rem;">
        <a href="{{ route('instructor.dashboard') }}" style="color: #6b7280; text-decoration: none;">Dashboard</a>
        <i class="ti ti-chevron-right" style="font-size: 0.7rem;"></i>
        <a href="{{ route('instructor.notes.index') }}" style="color: #6b7280; text-decoration: none;">My Notes</a>
        <i class="ti ti-chevron-right" style="font-size: 0.7rem;"></i>
        <span style="color: #111827; font-weight: 600;">New Upload</span>
    </div>

    {{-- HEADER --}}
    <div class="mb-6">
        <h1 style="font-size: 1.5rem; font-weight: 800; color: #111827; margin: 0; display: flex; align-items: center; gap: 0.5rem;">
            <i class="ti ti-cloud-upload" style="color: #0891b2;"></i>
            Upload Learning Material
        </h1>
        <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 0;">
            Create one or more <strong>Academic Groups</strong>. Each group has its own Academic Info, Material Details and Files.
            Click <strong>Publish All</strong> when done.
        </p>
    </div>

    @if($errors->any())
        <div style="background: #fef2f2; border: 1px solid #fca5a5; border-radius: 12px; padding: 1rem 1.25rem; margin-bottom: 1.5rem;">
            <p style="font-weight: 700; color: #991b1b; margin: 0 0 0.35rem 0;">Please fix the following:</p>
            <ul style="margin: 0; padding-left: 1.25rem; color: #991b1b; font-size: 0.85rem;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- hidden cross-group settings --}}
    <input type="hidden" id="status-input" name="status" value="published" form="main-form">
    <input type="hidden" id="published-at-input" name="published_at" form="main-form" value="">

    <form id="main-form" method="POST" action="{{ route('instructor.notes.store') }}" enctype="multipart/form-data">
        @csrf
        <div id="groups-container"></div>

        {{-- ADD GROUP + PUBLISH ALL --}}
        <div style="display: flex; flex-direction: column; gap: 1rem; padding: 1.5rem 0;">
            <button type="button" id="add-group-btn"
                    style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.85rem 1.5rem; background: white; border: 2px dashed #0891b2; color: #0891b2; border-radius: 10px; font-weight: 700; font-size: 0.9rem; cursor: pointer;">
                <i class="ti ti-plus"></i> Add Another Academic Group
            </button>

            <div style="display: flex; flex-direction: column; gap: 0.75rem; padding: 1.25rem; background: #ffffff; border: 1px solid #e5e7eb; border-radius: 12px;">
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Publication Status</label>
                        <div style="display: flex; gap: 0.5rem;">
                            <label style="flex: 1; display: flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.75rem; background: #f9fafb; border: 1.5px solid #d1d5db; border-radius: 8px; cursor: pointer;">
                                <input type="radio" name="status_radio" value="draft" style="accent-color: #0891b2;">
                                <span style="font-size: 0.8rem; font-weight: 600; color: #374151;"><i class="ti ti-file"></i> Draft</span>
                            </label>
                            <label style="flex: 1; display: flex; align-items: center; gap: 0.4rem; padding: 0.5rem 0.75rem; background: #f9fafb; border: 1.5px solid #d1d5db; border-radius: 8px; cursor: pointer;">
                                <input type="radio" name="status_radio" value="published" checked style="accent-color: #0891b2;">
                                <span style="font-size: 0.8rem; font-weight: 600; color: #374151;"><i class="ti ti-eye"></i> Publish</span>
                            </label>
                        </div>
                    </div>
                    <div>
                        <label style="display: block; font-size: 0.75rem; font-weight: 600; color: #374151; margin-bottom: 0.35rem;">Publish Date <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                        <input type="datetime-local" id="publish-date-input"
                               style="width: 100%; padding: 0.55rem 0.85rem; background: #f9fafb; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                    </div>
                </div>

                <div style="display: flex; gap: 0.75rem; justify-content: flex-end;">
                    <a href="{{ route('instructor.notes.index') }}"
                       style="padding: 0.7rem 1.5rem; background: white; border: 1px solid #d1d5db; color: #374151; border-radius: 8px; font-weight: 600; font-size: 0.875rem; text-decoration: none; display: inline-flex; align-items: center;">
                        Cancel
                    </a>
                    <button type="submit" id="publish-all-btn"
                            style="padding: 0.7rem 2rem; background: #0891b2; color: white; border: none; border-radius: 8px; font-weight: 700; font-size: 0.9rem; cursor: pointer; display: inline-flex; align-items: center; gap: 0.4rem;">
                        <i class="ti ti-cloud-upload"></i>
                        <span id="publish-all-label">Publish All</span>
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>

{{-- Template: this HTML gets cloned for each Academic Group --}}
<template id="group-template">
    <div class="group-card" style="background: white; border: 1px solid #e5e7eb; border-radius: 12px; margin-bottom: 1.5rem; overflow: hidden;">
        <div style="padding: 0.85rem 1.25rem; background: #f9fafb; border-bottom: 1px solid #e5e7eb; display: flex; align-items: center; justify-content: space-between;">
            <div style="display: flex; align-items: center; gap: 0.5rem;">
                <span style="width: 26px; height: 26px; background: #0891b2; color: white; border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.75rem;" class="group-number">1</span>
                <h2 style="font-size: 0.95rem; font-weight: 700; color: #111827; margin: 0;">Academic Group</h2>
            </div>
            <button type="button" class="remove-group-btn"
                    style="color: #dc2626; background: none; border: none; cursor: pointer; font-size: 0.75rem; display: inline-flex; align-items: center; gap: 0.2rem;">
                <i class="ti ti-trash"></i> Remove
            </button>
        </div>

        {{-- SECTION 1 — Academic Info --}}
        <div style="padding: 1.25rem;">
            <h3 style="font-size: 0.7rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.75rem 0;">
                1. Academic Information
            </h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr 1fr 1fr; gap: 0.75rem;">
                @if($institution->usesProgrammeHierarchy() && $programmes->count() > 0)
                    <div>
                        <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Programme <span style="color: #dc2626;">*</span></label>
                        <select class="field-programme" style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.8rem;">
                            <option value="">— Select —</option>
                            @foreach($programmes as $p)
                                <option value="{{ $p->id }}">{{ $p->code }}</option>
                            @endforeach
                        </select>
                    </div>
                @endif
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Year <span style="color: #dc2626;">*</span></label>
                    <select class="field-year" style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.8rem;">
                        <option value="">— Select —</option>
                        @for($i=1; $i<=10; $i++)
                            <option value="{{ $i }}">Year {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Semester <span style="color: #dc2626;">*</span></label>
                    <select class="field-semester" style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.8rem;">
                        <option value="">— Select —</option>
                        <option value="I">Semester I</option>
                        <option value="II">Semester II</option>
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Module <span style="color: #dc2626;">*</span></label>
                    <select class="field-subject" disabled style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.8rem;">
                        <option value="">Select Programme + Year + Sem first</option>
                    </select>
                    <p class="subject-hint" style="color: #9ca3af; font-size: 0.65rem; margin: 0.2rem 0 0 0;"></p>
                </div>
            </div>
        </div>

        {{-- SECTION 2 — Material Details --}}
        <div style="padding: 0 1.25rem 1.25rem 1.25rem;">
            <h3 style="font-size: 0.7rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.75rem 0;">
                2. Material Details
            </h3>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem;">
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Title <span style="color: #dc2626;">*</span></label>
                    <input type="text" class="field-title" maxlength="255" required
                           placeholder="e.g. Anatomy — Chapter 3"
                           style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Topic / Chapter</label>
                    <input type="text" class="field-topic" maxlength="255"
                           placeholder="e.g. Cells and tissues"
                           style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Material Type <span style="color: #dc2626;">*</span></label>
                    <select class="field-material-type" style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.8rem;">
                        @foreach($materialTypes as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Academic Year <span style="color: #dc2626;">*</span></label>
                    <input type="text" class="field-academic-year" maxlength="20" required
                           value="{{ $academicYearSuggestions[1] ?? '' }}"
                           style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem;">
                </div>
                <div>
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Allow Downloads</label>
                    <label style="display: flex; align-items: center; gap: 0.4rem; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; cursor: pointer;">
                        <input type="checkbox" class="field-allow-downloads" checked style="accent-color: #0891b2;">
                        <span style="font-size: 0.8rem; color: #374151;">Yes</span>
                    </label>
                </div>
                <div style="grid-column: 1 / -1;">
                    <label style="display: block; font-size: 0.7rem; font-weight: 600; color: #374151; margin-bottom: 0.25rem;">Description <span style="color: #9ca3af; font-weight: 400;">(optional)</span></label>
                    <textarea class="field-description" rows="2" maxlength="2000"
                              style="width: 100%; padding: 0.55rem 0.7rem; background: white; border: 1px solid #d1d5db; border-radius: 8px; font-size: 0.85rem; resize: vertical;"></textarea>
                </div>
            </div>
        </div>

        {{-- SECTION 3 — Files --}}
        <div style="padding: 0 1.25rem 1.25rem 1.25rem;">
            <h3 style="font-size: 0.7rem; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.75rem 0;">
                3. Upload Files
            </h3>

            <div class="drop-zone" style="border: 2px dashed #cbd5e1; border-radius: 10px; padding: 2rem 1rem; text-align: center; cursor: pointer; transition: all 0.2s; background: #f9fafb;">
                <input type="file" class="file-input" multiple style="display: none;"
                       accept=".pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx">
                <div class="drop-content">
                    <i class="ti ti-cloud-upload" style="font-size: 2rem; color: #9ca3af; display: block; margin-bottom: 0.5rem;"></i>
                    <p style="font-weight: 600; color: #374151; font-size: 0.9rem; margin: 0 0 0.25rem 0;">
                        Drag and drop files here
                    </p>
                    <p style="color: #6b7280; font-size: 0.75rem; margin: 0 0 0.6rem 0;">or</p>
                    <span style="display: inline-block; padding: 0.45rem 1.1rem; background: #0891b2; color: white; border-radius: 8px; font-weight: 600; font-size: 0.75rem;">
                        Browse Files
                    </span>
                    <p style="color: #9ca3af; font-size: 0.65rem; margin: 0.6rem 0 0 0;">
                        PDF, DOC, DOCX, PPT, PPTX, XLS, XLSX · Max 100 MB each
                    </p>
                </div>
            </div>

            <div class="files-list" style="margin-top: 0.75rem; display: flex; flex-direction: column; gap: 0.4rem;"></div>
        </div>
    </div>
</template>
<script>
// ────────────────────────────────────────────────────────────
// DATA from controller
// ────────────────────────────────────────────────────────────
const subjectsData = @json($subjectsData);
const usesProgrammeHierarchy = {{ $institution->usesProgrammeHierarchy() ? 'true' : 'false' }};

// ────────────────────────────────────────────────────────────
// GROUP MANAGEMENT
// ────────────────────────────────────────────────────────────
const container = document.getElementById('groups-container');
const template  = document.getElementById('group-template');
let groupIndex  = 0;

function addGroup() {
    const clone = template.content.cloneNode(true);
    const card  = clone.querySelector('.group-card');
    card.dataset.groupIndex = groupIndex;
    container.appendChild(clone);
    attachGroupHandlers(container.lastElementChild);
    renumberGroups();
    groupIndex++;
}

function attachGroupHandlers(card) {
    // Remove
    card.querySelector('.remove-group-btn').addEventListener('click', () => {
        if (container.querySelectorAll('.group-card').length === 1) {
            alert('At least one group is required.');
            return;
        }
        card.remove();
        renumberGroups();
    });

    // Cascade selectors
    const progSel = card.querySelector('.field-programme');
    const yearSel = card.querySelector('.field-year');
    const semSel  = card.querySelector('.field-semester');
    const subSel  = card.querySelector('.field-subject');
    const hint    = card.querySelector('.subject-hint');

    function filterSubjects() {
        const progId = progSel ? progSel.value : null;
        const year   = yearSel.value;
        const sem    = semSel.value;

        if (!year || !sem || (usesProgrammeHierarchy && progSel && !progId)) {
            subSel.innerHTML = '<option value="">Select Programme + Year + Sem first</option>';
            subSel.disabled = true;
            hint.textContent = '';
            return;
        }

        const matches = subjectsData.filter(s =>
            String(s.year_of_study) === String(year) &&
            s.semester === sem &&
            (!usesProgrammeHierarchy || (progSel && String(s.programme_id) === String(progId)))
        );

        if (matches.length === 0) {
            subSel.innerHTML = '<option value="">No modules for this combination</option>';
            subSel.disabled = true;
            hint.textContent = 'You are not assigned any module in this group.';
            hint.style.color = '#dc2626';
            return;
        }

        subSel.innerHTML = '<option value="">Select Module</option>' +
            matches.map(s => `<option value="${s.id}">${s.code} — ${s.name}</option>`).join('');
        subSel.disabled = false;
        hint.textContent = `${matches.length} module(s) available`;
        hint.style.color = '#6b7280';
    }

    if (progSel) progSel.addEventListener('change', filterSubjects);
    yearSel.addEventListener('change', filterSubjects);
    semSel.addEventListener('change', filterSubjects);

    // File upload
    const dropZone = card.querySelector('.drop-zone');
    const fileInput = card.querySelector('.file-input');
    const filesList = card.querySelector('.files-list');
    const dropContent = card.querySelector('.drop-content');

    const MAX_SIZE = 100 * 1024 * 1024;
    const ALLOWED  = ['pdf','doc','docx','ppt','pptx','xls','xlsx'];

    card.uploadedFiles = []; // {id, name, type, size_human, icon, color, status}

    dropZone.addEventListener('click', (e) => {
        if (e.target.closest('.remove-file-btn')) return;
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
        handleFiles(e.dataTransfer.files);
    });
    fileInput.addEventListener('change', () => {
        handleFiles(fileInput.files);
        fileInput.value = '';
    });

    function handleFiles(files) {
        for (const f of files) {
            const ext = f.name.split('.').pop().toLowerCase();
            if (!ALLOWED.includes(ext)) {
                alert(`"${f.name}": file type not allowed.`);
                continue;
            }
            if (f.size > MAX_SIZE) {
                alert(`"${f.name}": exceeds 100 MB.`);
                continue;
            }
            uploadOne(f);
        }
    }

    function uploadOne(file) {
        const row = document.createElement('div');
        row.className = 'file-row';
        row.style.cssText = 'display:flex;align-items:center;gap:0.6rem;padding:0.6rem 0.75rem;background:#f9fafb;border:1px solid #e5e7eb;border-radius:8px;';
        row.innerHTML = `
            <div style="width:32px;height:32px;border-radius:6px;background:#ecfeff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="ti ti-loader-2" style="color:#0891b2;animation:spin 1s linear infinite;"></i>
            </div>
            <div style="flex:1;min-width:0;">
                <p style="font-weight:600;color:#111827;font-size:0.8rem;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">${escapeHtml(file.name)}</p>
                <div style="height:3px;background:#e5e7eb;border-radius:2px;overflow:hidden;margin-top:0.3rem;">
                    <div class="progress-bar" style="height:100%;width:0%;background:#0891b2;transition:width 0.2s;"></div>
                </div>
                <p class="status-text" style="color:#6b7280;font-size:0.65rem;margin:0.2rem 0 0 0;">Uploading…</p>
            </div>
            <button type="button" class="remove-file-btn" style="color:#dc2626;background:none;border:none;cursor:pointer;display:none;">
                <i class="ti ti-x"></i>
            </button>
        `;
        filesList.appendChild(row);

        const fd = new FormData();
        fd.append('file', file);

        const xhr = new XMLHttpRequest();
        xhr.open('POST', '{{ route('instructor.notes.upload-file') }}');
        xhr.setRequestHeader('X-CSRF-TOKEN', document.querySelector('meta[name="csrf-token"]').content);
        xhr.setRequestHeader('Accept', 'application/json');

        xhr.upload.onprogress = (e) => {
            if (e.lengthComputable) {
                const pct = Math.round((e.loaded / e.total) * 100);
                row.querySelector('.progress-bar').style.width = pct + '%';
                row.querySelector('.status-text').textContent = `Uploading… ${pct}%`;
            }
        };

        xhr.onload = () => {
            const btn = row.querySelector('.remove-file-btn');
            const bar = row.querySelector('.progress-bar');
            const status = row.querySelector('.status-text');

            if (xhr.status >= 200 && xhr.status < 300) {
                let data;
                try { data = JSON.parse(xhr.responseText); } catch { data = { success: false, message: 'Bad response' }; }

                if (data.success) {
                    card.uploadedFiles.push({
                        id: data.file_id,
                        name: data.file_name,
                        type: data.file_type,
                        size_human: data.size_human,
                        icon: data.icon,
                        color: data.color,
                    });
                    row.querySelector('i').className = 'ti ' + data.icon;
                    row.querySelector('i').style.animation = 'none';
                    row.querySelector('i').style.color = data.color;
                    bar.style.width = '100%';
                    bar.style.background = '#10b981';
                    status.textContent = data.size_human + ' · Ready';
                    status.style.color = '#059669';
                    btn.style.display = 'inline-flex';
                    btn.onclick = () => {
                        card.uploadedFiles = card.uploadedFiles.filter(x => x.id !== data.file_id);
                        row.remove();
                    };
                    return;
                }
                status.textContent = data.message || 'Upload failed';
            } else {
                status.textContent = 'Upload failed — click to retry';
            }
            status.style.color = '#dc2626';
            bar.style.background = '#dc2626';
            btn.style.display = 'inline-flex';
            btn.innerHTML = '<i class="ti ti-refresh"></i>';
            btn.onclick = () => { row.remove(); uploadOne(file); };
        };

        xhr.onerror = () => {
            row.querySelector('.status-text').textContent = 'Network error — click retry';
            row.querySelector('.status-text').style.color = '#dc2626';
            row.querySelector('.progress-bar').style.background = '#dc2626';
            const btn = row.querySelector('.remove-file-btn');
            btn.style.display = 'inline-flex';
            btn.innerHTML = '<i class="ti ti-refresh"></i>';
            btn.onclick = () => { row.remove(); uploadOne(file); };
        };

        xhr.send(fd);
    }
}

function renumberGroups() {
    const cards = container.querySelectorAll('.group-card');
    cards.forEach((c, i) => c.querySelector('.group-number').textContent = i + 1);
}

function escapeHtml(s) {
    const d = document.createElement('div'); d.textContent = s; return d.innerHTML;
}

// initial add
document.getElementById('add-group-btn').addEventListener('click', addGroup);
addGroup();

// ────────────────────────────────────────────────────────────
// SUBMIT — pack groups into hidden inputs + disable button
// ────────────────────────────────────────────────────────────
document.getElementById('main-form').addEventListener('submit', function (e) {
    // Mirror the status radios + published_at into the hidden inputs
    const status = document.querySelector('input[name="status_radio"]:checked').value;
    document.getElementById('status-input').value = status;
    document.getElementById('published-at-input').value = document.getElementById('publish-date-input').value;

    const cards = container.querySelectorAll('.group-card');
    let ok = true;
    let totalFiles = 0;

    cards.forEach((card, i) => {
        const prog = card.querySelector('.field-programme')?.value || '';
        const year = card.querySelector('.field-year').value;
        const sem  = card.querySelector('.field-semester').value;
        const subj = card.querySelector('.field-subject').value;
        const title = card.querySelector('.field-title').value.trim();
        const matType = card.querySelector('.field-material-type').value;
        const acadYear = card.querySelector('.field-academic-year').value.trim();

        if (!year || !sem || !subj || !title || !matType || !acadYear) { ok = false; return; }
        if (!card.uploadedFiles || card.uploadedFiles.length === 0) { ok = false; return; }

        totalFiles += card.uploadedFiles.length;

        // Build hidden inputs
        appendHidden(card, `groups[${i}][title]`, title);
        appendHidden(card, `groups[${i}][topic]`, card.querySelector('.field-topic').value.trim());
        appendHidden(card, `groups[${i}][description]`, card.querySelector('.field-description').value.trim());
        appendHidden(card, `groups[${i}][academic_year]`, acadYear);
        appendHidden(card, `groups[${i}][material_type]`, matType);
        appendHidden(card, `groups[${i}][allow_downloads]`, card.querySelector('.field-allow-downloads').checked ? '1' : '0');
        appendHidden(card, `groups[${i}][placements][0][programme_id]`, prog);
        appendHidden(card, `groups[${i}][placements][0][subject_id]`, subj);
        appendHidden(card, `groups[${i}][placements][0][year_of_study]`, year);
        appendHidden(card, `groups[${i}][placements][0][semester]`, sem);
        card.uploadedFiles.forEach((f, j) => {
            appendHidden(card, `groups[${i}][file_ids][${j}]`, f.id);
        });
    });

    if (!ok) {
        e.preventDefault();
        alert('Please make sure every group has: Module, Title, Material Type, Academic Year, and at least one uploaded file.');
        return;
    }
    if (totalFiles === 0) {
        e.preventDefault();
        alert('Upload at least one file before publishing.');
        return;
    }

    const btn = document.getElementById('publish-all-btn');
    btn.disabled = true;
    btn.style.opacity = '0.7';
    document.getElementById('publish-all-label').textContent = 'Publishing…';
    btn.querySelector('i').className = 'ti ti-loader-2';
    btn.querySelector('i').style.animation = 'spin 1s linear infinite';
});

function appendHidden(parent, name, value) {
    const inp = document.createElement('input');
    inp.type = 'hidden';
    inp.name = name;
    inp.value = value;
    parent.appendChild(inp);
}

// spin keyframes
const st = document.createElement('style');
st.textContent = '@keyframes spin { to { transform: rotate(360deg); } }';
document.head.appendChild(st);

// update Publish All label based on status radio
document.querySelectorAll('input[name="status_radio"]').forEach(r => {
    r.addEventListener('change', () => {
        document.getElementById('publish-all-label').textContent =
            document.querySelector('input[name="status_radio"]:checked').value === 'draft'
                ? 'Save All as Draft'
                : 'Publish All';
    });
});
</script>

@endsection