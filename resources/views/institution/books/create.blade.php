@extends('layouts.librarian')

@section('title', 'Add New Book')
@section('page-title', 'Add New Book')

@section('content')

<div class="max-w-4xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.books.index') }}" style="color: #5b21b6; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Books
        </a>
    </div>

    <div class="rounded-2xl overflow-hidden" style="background: rgba(255,255,255,0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 2px solid rgba(91, 33, 182, 0.12); box-shadow: 0 8px 32px rgba(0,0,0,0.06);">

        <!-- Header -->
        <div style="padding: 1.25rem 1.5rem; border-bottom: 2px solid rgba(91, 33, 182, 0.08); background: rgba(91, 33, 182, 0.04);">
            <h1 style="font-size: 1.25rem; font-weight: 700; color: #1a1a2e; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                <i class="ti ti-book-plus" style="color: #db570a;"></i> Add New Book
            </h1>
            <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 1.75rem;">
                @if($isBookstore)
                    Add a new book to your bookstore inventory
                @else
                    Add a new book to your institution library
                @endif
            </p>
        </div>

        <form method="POST" action="{{ route('institution.books.store') }}" enctype="multipart/form-data" style="padding: 1.5rem;" id="addBookForm">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                <!-- 1. BASIC INFORMATION -->
                <div style="background: white; border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(91, 33, 182, 0.04); border-bottom: 1px solid rgba(91, 33, 182, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-info-circle" style="color: #5b21b6;"></i> Basic Information
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Title</label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;"
                                   placeholder="Enter book title">
                            @error('title')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Author</label>
                            <input type="text" name="author" value="{{ old('author') }}" required
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;"
                                   placeholder="Enter author name">
                            @error('author')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 2. DESCRIPTION -->
                <div style="background: white; border: 1px solid rgba(219, 87, 10, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(219, 87, 10, 0.04); border-bottom: 1px solid rgba(219, 87, 10, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-file-description" style="color: #db570a;"></i> Description
                        </span>
                    </div>

                    <div style="padding: 1.25rem;">
                        <textarea name="description" rows="4" style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; min-height: 100px; resize: vertical; font-family: inherit;" placeholder="Enter book description">{{ old('description') }}</textarea>
                        @error('description')
                            <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- 3. CATEGORY & STATUS -->
                <div style="background: white; border: 1px solid rgba(6, 95, 70, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(6, 95, 70, 0.04); border-bottom: 1px solid rgba(6, 95, 70, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-tags" style="color: #065f46;"></i> Category & Status
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Category</label>
                            <select name="category" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;">
                                <option value="">Select Category</option>
                                <optgroup label="Technology & Computing">
                                    <option value="computer_science" {{ old('category') == 'computer_science' ? 'selected' : '' }}>Computer Science & Information Technology</option>
                                    <option value="artificial_intelligence" {{ old('category') == 'artificial_intelligence' ? 'selected' : '' }}>Artificial Intelligence & Data Science</option>
                                    <option value="engineering" {{ old('category') == 'engineering' ? 'selected' : '' }}>Engineering & Technology</option>
                                </optgroup>
                                <optgroup label="Sciences">
                                    <option value="mathematics" {{ old('category') == 'mathematics' ? 'selected' : '' }}>Mathematics & Statistics</option>
                                    <option value="physical_sciences" {{ old('category') == 'physical_sciences' ? 'selected' : '' }}>Physical Sciences</option>
                                    <option value="biological_sciences" {{ old('category') == 'biological_sciences' ? 'selected' : '' }}>Biological Sciences</option>
                                    <option value="health_sciences" {{ old('category') == 'health_sciences' ? 'selected' : '' }}>Health & Medical Sciences</option>
                                    <option value="public_health" {{ old('category') == 'public_health' ? 'selected' : '' }}>Public Health</option>
                                    <option value="agriculture" {{ old('category') == 'agriculture' ? 'selected' : '' }}>Agriculture & Veterinary Sciences</option>
                                    <option value="environmental_sciences" {{ old('category') == 'environmental_sciences' ? 'selected' : '' }}>Environmental & Earth Sciences</option>
                                </optgroup>
                                <optgroup label="Business & Economics">
                                    <option value="business" {{ old('category') == 'business' ? 'selected' : '' }}>Business & Management</option>
                                    <option value="economics" {{ old('category') == 'economics' ? 'selected' : '' }}>Economics & Finance</option>
                                    <option value="accounting" {{ old('category') == 'accounting' ? 'selected' : '' }}>Accounting</option>
                                    <option value="marketing" {{ old('category') == 'marketing' ? 'selected' : '' }}>Marketing</option>
                                    <option value="entrepreneurship" {{ old('category') == 'entrepreneurship' ? 'selected' : '' }}>Entrepreneurship</option>
                                </optgroup>
                                <optgroup label="Law & Education">
                                    <option value="law" {{ old('category') == 'law' ? 'selected' : '' }}>Law</option>
                                    <option value="education" {{ old('category') == 'education' ? 'selected' : '' }}>Education</option>
                                </optgroup>
                                <optgroup label="Social Sciences">
                                    <option value="social_sciences" {{ old('category') == 'social_sciences' ? 'selected' : '' }}>Social Sciences</option>
                                    <option value="psychology" {{ old('category') == 'psychology' ? 'selected' : '' }}>Psychology</option>
                                    <option value="political_science" {{ old('category') == 'political_science' ? 'selected' : '' }}>Political Science & Public Administration</option>
                                </optgroup>
                                <optgroup label="Humanities">
                                    <option value="philosophy" {{ old('category') == 'philosophy' ? 'selected' : '' }}>Philosophy</option>
                                    <option value="languages" {{ old('category') == 'languages' ? 'selected' : '' }}>Languages & Linguistics</option>
                                    <option value="literature" {{ old('category') == 'literature' ? 'selected' : '' }}>Literature</option>
                                    <option value="history" {{ old('category') == 'history' ? 'selected' : '' }}>History & Archaeology</option>
                                    <option value="geography" {{ old('category') == 'geography' ? 'selected' : '' }}>Geography & Tourism</option>
                                    <option value="religion" {{ old('category') == 'religion' ? 'selected' : '' }}>Religion & Theology</option>
                                </optgroup>
                                <optgroup label="Arts & Design">
                                    <option value="arts" {{ old('category') == 'arts' ? 'selected' : '' }}>Arts, Design & Music</option>
                                    <option value="architecture" {{ old('category') == 'architecture' ? 'selected' : '' }}>Architecture & Urban Planning</option>
                                </optgroup>
                                <optgroup label="Literature & General">
                                    <option value="children" {{ old('category') == 'children' ? 'selected' : '' }}>Children's Books</option>
                                    <option value="fiction" {{ old('category') == 'fiction' ? 'selected' : '' }}>Fiction</option>
                                    <option value="non_fiction" {{ old('category') == 'non_fiction' ? 'selected' : '' }}>Non-Fiction</option>
                                    <option value="biographies" {{ old('category') == 'biographies' ? 'selected' : '' }}>Biographies & Memoirs</option>
                                    <option value="self_help" {{ old('category') == 'self_help' ? 'selected' : '' }}>Self-Help & Personal Development</option>
                                    <option value="leadership" {{ old('category') == 'leadership' ? 'selected' : '' }}>Leadership</option>
                                </optgroup>
                                <optgroup label="Academic & Research">
                                    <option value="research" {{ old('category') == 'research' ? 'selected' : '' }}>Research & Academic Publications</option>
                                    <option value="journals" {{ old('category') == 'journals' ? 'selected' : '' }}>Journals & Conference Proceedings</option>
                                    <option value="theses" {{ old('category') == 'theses' ? 'selected' : '' }}>Theses & Dissertations</option>
                                    <option value="government" {{ old('category') == 'government' ? 'selected' : '' }}>Government Publications</option>
                                    <option value="policies" {{ old('category') == 'policies' ? 'selected' : '' }}>Policies, Acts & Regulations</option>
                                    <option value="reports" {{ old('category') == 'reports' ? 'selected' : '' }}>Reports & White Papers</option>
                                </optgroup>
                                <optgroup label="Reference & More">
                                    <option value="reference" {{ old('category') == 'reference' ? 'selected' : '' }}>Reference Books</option>
                                    <option value="oer" {{ old('category') == 'oer' ? 'selected' : '' }}>Open Educational Resources</option>
                                    <option value="newspapers" {{ old('category') == 'newspapers' ? 'selected' : '' }}>Newspapers & Magazines</option>
                                    <option value="encyclopedias" {{ old('category') == 'encyclopedias' ? 'selected' : '' }}>Encyclopedias & Dictionaries</option>
                                </optgroup>
                            </select>
                            @error('category')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Status</label>
                            @if($isBookstore)
                                <select name="status" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;">
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                                    <option value="out_of_stock" {{ old('status') == 'out_of_stock' ? 'selected' : '' }}>Out of Stock</option>
                                </select>
                            @else
                                <select name="status" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;">
                                    <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                                    <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                                    <option value="rejected" {{ old('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                                </select>
                            @endif
                            @error('status')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 4. SHELF LOCATION -->
                <div style="background: white; border: 1px solid rgba(37, 99, 235, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(37, 99, 235, 0.04); border-bottom: 1px solid rgba(37, 99, 235, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-map-pin" style="color: #2563eb;"></i> Shelf Location
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Shelf</label>
                            <select name="shelf_number" id="shelf-number" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;">
                                <option value="">Select Shelf</option>
                                @foreach($shelves ?? [] as $shelf)
                                    <option value="{{ $shelf->code }}"
                                            data-name="{{ $shelf->name }}"
                                            data-floor="{{ $shelf->floor ?? '' }}"
                                            data-section="{{ $shelf->section ?? '' }}"
                                            {{ old('shelf_number') == $shelf->code ? 'selected' : '' }}>
                                        {{ $shelf->code }} - {{ $shelf->name }} ({{ $shelf->current_count }}/{{ $shelf->capacity }})
                                    </option>
                                @endforeach
                            </select>
                            @error('shelf_number')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Shelf Name</label>
                            <input type="text" name="shelf_name" id="shelf-name" value="{{ old('shelf_name') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="e.g., History Section">
                            @error('shelf_name')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Floor</label>
                            <input type="text" name="floor" id="shelf-floor" value="{{ old('floor') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="e.g., Ground, 1st, 2nd">
                            @error('floor')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Section</label>
                            <input type="text" name="section" id="shelf-section" value="{{ old('section') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="e.g., Fiction, Non-Fiction">
                            @error('section')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 5. LIBRARY CATALOG INFO -->
                @if(!$isBookstore)
                <div style="background: white; border: 1px solid rgba(219, 87, 10, 0.15); border-radius: 0.75rem; overflow: hidden; position: relative;">
                    <div style="padding: 0.6rem 1.25rem; background: linear-gradient(90deg, rgba(219, 87, 10, 0.08), rgba(219, 87, 10, 0.03)); border-bottom: 1px solid rgba(219, 87, 10, 0.1); display: flex; align-items: center; justify-content: space-between;">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-book" style="color: #db570a;"></i> Library Catalog Info
                        </span>
                        <i class="ti ti-books" style="color: rgba(219, 87, 10, 0.15); font-size: 1.5rem; position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);"></i>
                    </div>

                    <div style="padding: 1.25rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">

                        {{-- BOOK CODES REPEATER (full width) --}}
                        <div style="grid-column: 1 / -1;">
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">
                                Book Numbers / Codes <span style="color: #dc2626;">*</span>
                            </label>
                            <p style="font-size: 0.75rem; color: #6b7280; margin: 0 0 0.6rem;">
                                Enter one code per physical copy. Each code becomes its own book record with the same details.
                                Use the auto-generate button or add rows manually.
                            </p>

                           {{-- Multiple copies helper (collapsible) --}}
<div style="margin-bottom: 0.75rem;">
    <button type="button" onclick="toggleMultiCopy()"
            id="multi-copy-toggle"
            style="display: inline-flex; align-items: center; gap: 0.4rem; padding: 0.4rem 0.8rem; background: #f8f5ff; color: #5b21b6; border: 1px solid #e9d5ff; border-radius: 0.5rem; cursor: pointer; font-size: 0.78rem; font-weight: 600;">
        <i class="ti ti-plus"></i> Add multiple copies (same book, different codes)
    </button>

    <div id="multi-copy-panel" style="display: none; margin-top: 0.6rem; padding: 0.75rem; background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 0.5rem;">
        <div style="display: flex; gap: 0.5rem; align-items: flex-end; flex-wrap: wrap;">
            <div>
                <label style="display: block; font-size: 0.72rem; font-weight: 600; color: #6b7280; margin-bottom: 0.25rem;">
                    Number of copies
                </label>
                <input type="number" id="auto-gen-count" min="2" max="500" value="2"
                       style="width: 100px; padding: 0.55rem 0.75rem; background: white; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
            </div>
            <button type="button" onclick="autoGenerateCodes()"
                    style="padding: 0.6rem 1rem; background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; border-radius: 0.5rem; cursor: pointer; font-size: 0.8rem; font-weight: 600;">
                <i class="ti ti-wand"></i> Auto-generate codes
            </button>
            <button type="button" onclick="addMultipleManualRows()"
                    style="padding: 0.6rem 1rem; background: #f0fdf4; color: #15803d; border: 1px solid #bbf7d0; border-radius: 0.5rem; cursor: pointer; font-size: 0.8rem; font-weight: 600;">
                <i class="ti ti-plus"></i> Add blank rows
            </button>
        </div>
        <p style="font-size: 0.72rem; color: #9ca3af; margin: 0.5rem 0 0;">
            Each generated row is editable before you submit. Leave the panel and add rows manually any time.
        </p>
    </div>
</div>

                            <div id="book-codes-list" style="display: flex; flex-direction: column; gap: 0.4rem;">
                                @php
                                    $oldCodes = old('book_codes', ['']);
                                    if (!is_array($oldCodes) || empty($oldCodes)) $oldCodes = [''];
                                @endphp

                                @foreach($oldCodes as $i => $code)
                                    <div class="book-code-row" style="display: flex; gap: 0.4rem; align-items: center;">
                                        <input type="text" name="book_codes[]" value="{{ $code }}"
                                               placeholder="e.g., LIB-{{ auth()->user()->institution_id }}-{{ str_pad($i + 1, 4, '0', STR_PAD_LEFT) }}"
                                               style="flex: 1; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
                                        <button type="button" onclick="removeCodeRow(this)"
                                                style="padding: 0.5rem 0.75rem; background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; border-radius: 0.5rem; cursor: pointer; font-size: 0.8rem;">
                                            <i class="ti ti-x"></i>
                                        </button>
                                    </div>
                                @endforeach
                            </div>

                            <button type="button" onclick="addCodeRow()"
                                    style="margin-top: 0.5rem; padding: 0.5rem 1rem; background: #eef2ff; color: #4338ca; border: 1px solid #c7d2fe; border-radius: 0.5rem; cursor: pointer; font-size: 0.8rem; font-weight: 600;">
                                <i class="ti ti-plus"></i> Add another copy
                            </button>

                            @error('book_codes')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                            @error('book_codes.*')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Other catalog fields --}}
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Copies (per record)</label>
                            <input type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="1000"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;">
                            <p style="font-size: 0.7rem; color: #6b7280; margin-top: 0.25rem;">
                                Normally 1 per code. Leave at 1 for standard use.
                            </p>
                            @error('quantity')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Total Pages</label>
                            <input type="number" name="total_pages" value="{{ old('total_pages') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="Enter total pages">
                            @error('total_pages')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Published Date</label>
                            <input type="date" name="published_date" value="{{ old('published_date') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;">
                            @error('published_date')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                @endif

                <!-- 6. FILES -->
                <div style="background: white; border: 1px solid rgba(124, 58, 237, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(124, 58, 237, 0.04); border-bottom: 1px solid rgba(124, 58, 237, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-file" style="color: #7c3aed;"></i> Files
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: flex; flex-direction: column; gap: 1.25rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Cover Image</label>
                            <input type="file" name="cover_image" accept="image/*"
                                   style="width: 100%; padding: 0.7rem; background: #faf8f5; border: 1px dashed #d6d2cb; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; cursor: pointer;">
                            <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">Max 2MB. Allowed: JPG, PNG, JPEG. Shared by all copies.</p>
                            @error('cover_image')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        @if(!$isBookstore)
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">PDF File</label>
                            <input type="file" name="file" accept=".pdf"
                                   style="width: 100%; padding: 0.7rem; background: #faf8f5; border: 1px dashed #d6d2cb; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; cursor: pointer;">
                            <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">Max 10MB. Allowed: PDF. Shared by all copies.</p>
                            @error('file')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                        @endif
                    </div>
                </div>

                <!-- 7. PRICING & STOCK (Bookstore only) -->
                @if($isBookstore)
                <div style="background: white; border: 1px solid rgba(219, 87, 10, 0.15); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(219, 87, 10, 0.06); border-bottom: 1px solid rgba(219, 87, 10, 0.1);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-coin" style="color: #db570a;"></i> Pricing & Stock
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Price (TSh)</label>
                            <input type="number" name="price" step="0.01" value="{{ old('price') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="0.00">
                            @error('price')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Stock Quantity</label>
                            <input type="number" name="stock_quantity" value="{{ old('stock_quantity', 0) }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="0">
                            @error('stock_quantity')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Subscription pricing (bookstore only) -->
                <div class="mt-5 p-4 bg-purple-50 border border-purple-200 rounded-xl">
                    <h3 class="font-semibold text-gray-800 mb-3 flex items-center gap-2">
                        <i class="ti ti-refresh-dollar text-purple-600"></i>
                        Subscription Pricing
                    </h3>

                    <div class="grid md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Monthly Subscription Price (TSh)
                            </label>
                            <input type="number" name="subscription_price" step="0.01" min="0"
                                   value="{{ old('subscription_price', 0) }}"
                                   class="w-full px-4 py-2.5 border border-purple-300 rounded-xl">
                            <p class="text-xs text-gray-500 mt-1">Base for 30 days. Weekly = 7/30. Yearly = 11× (one month free).</p>
                            @error('subscription_price') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Your Commission % <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="number" name="subscription_commission_percent" step="0.01" min="0"
                                       max="{{ app(\App\Services\SubscriptionCommissionService::class)->maxUploaderPercent() }}"
                                       value="{{ old('subscription_commission_percent', 0) }}"
                                       required
                                       class="w-full px-4 py-2.5 border border-purple-300 rounded-xl pr-10">
                                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400">%</span>
                            </div>
                            <p class="text-xs text-gray-500 mt-1">
                                Your share of each subscription payment. Maximum: {{ app(\App\Services\SubscriptionCommissionService::class)->maxUploaderPercent() }}% (platform takes {{ app(\App\Services\SubscriptionCommissionService::class)->platformPercent() }}%).
                            </p>
                            @error('subscription_commission_percent') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                <!-- 8. BOOKSTORE SETTINGS -->
                <div style="background: white; border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(91, 33, 182, 0.04); border-bottom: 1px solid rgba(91, 33, 182, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-shopping-cart" style="color: #5b21b6;"></i> Bookstore Settings
                        </span>
                    </div>

                    <div style="padding: 1.25rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem;">
                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Book Type</label>
                            <select name="book_type" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;">
                                <option value="softcopy" {{ old('book_type') == 'softcopy' ? 'selected' : '' }}>Softcopy Only</option>
                                <option value="hardcopy" {{ old('book_type') == 'hardcopy' ? 'selected' : '' }}>Hardcopy Only</option>
                                <option value="both" {{ old('book_type') == 'both' ? 'selected' : '' }}>Both (Softcopy + Hardcopy)</option>
                            </select>
                            @error('book_type')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Softcopy Price (TSh)</label>
                            <input type="number" name="softcopy_price" step="0.01" value="{{ old('softcopy_price') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="0.00">
                            @error('softcopy_price')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Hardcopy Price (TSh)</label>
                            <input type="number" name="hardcopy_price" step="0.01" value="{{ old('hardcopy_price') }}"
                                   style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;" placeholder="0.00">
                            @error('hardcopy_price')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Hardcopy Available</label>
                            <select name="hardcopy_available" style="width: 100%; padding: 0.7rem 2.5rem 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer;">
                                <option value="1" {{ old('hardcopy_available', 1) == 1 ? 'selected' : '' }}>Yes</option>
                                <option value="0" {{ old('hardcopy_available', 1) == 0 ? 'selected' : '' }}>No</option>
                            </select>
                            <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.25rem;">Is the hardcopy version available for purchase?</p>
                            @error('hardcopy_available')
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>
                @endif

                {{-- Copyright confirmation --}}
                <div class="mt-5 p-4 bg-amber-50 border border-amber-200 rounded-xl">
                    <label class="flex items-start gap-3 cursor-pointer">
                        <input type="checkbox" name="rights_confirmed" value="1"
                               {{ old('rights_confirmed') ? 'checked' : '' }}
                               class="mt-1 w-4 h-4 text-amber-600 rounded focus:ring-amber-500">
                        <span class="text-sm text-gray-700">
                            <strong>I confirm that I own the rights to this book</strong>, or I have the legal permission from the copyright holder to distribute it through JLIBRARY. I understand that uploading a book without proper rights may result in account suspension and legal action.
                        </span>
                    </label>
                    @error('rights_confirmed')
                        <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <!-- 9. FORM ACTIONS -->
                <div style="display: flex; gap: 1rem; padding-top: 0.5rem;">
                    <button type="submit" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.8rem 2rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; transition: all 0.2s; cursor: pointer;">
                        <i class="ti ti-device-floppy"></i>
                        @if($isBookstore)
                            Add to Inventory
                        @else
                            Save Book(s)
                        @endif
                    </button>
                    <a href="{{ route('institution.books.index') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; font-size: 0.95rem; transition: all 0.2s; cursor: pointer; text-decoration: none;">
                        Cancel
                    </a>
                </div>

            </div>
        </form>
    </div>

</div>

<style>
    a[style*="Back to Books"]:hover { color: #4c1d95 !important; }

    input:focus, textarea:focus, select:focus {
        border-color: #db570a !important;
        box-shadow: 0 0 0 3px rgba(219, 87, 10, 0.1) !important;
        background: white !important;
    }
    input:hover, textarea:hover, select:hover {
        border-color: #c5c0b8 !important;
        background: white !important;
    }
    input[type="file"]:hover { border-color: #5b21b6 !important; background: white !important; }
    input[type="file"]::-webkit-file-upload-button {
        padding: 0.4rem 1.25rem; border: none; border-radius: 0.4rem;
        background: #e8e4de; color: #1a1a2e; font-weight: 500; cursor: pointer;
        transition: all 0.2s; margin-right: 0.75rem;
    }
    input[type="file"]::-webkit-file-upload-button:hover { background: #d6d2cb; }
    button[type="submit"]:hover {
        background: #c44a08 !important; transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(219, 87, 10, 0.3);
    }
    a[style*="Cancel"]:hover {
        border-color: #db570a !important; background: white !important;
        color: #1a1a2e !important;
    }
    div[style*="background: white; border: 1px solid"] { transition: all 0.2s ease; }
    div[style*="background: white; border: 1px solid"]:hover { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04); }

    select optgroup { font-weight: 700; color: #1a1a2e; background: white; }
    select option { padding: 0.3rem 0.5rem; color: #334155; }

    @media (max-width: 768px) {
        div[style*="grid-template-columns: 1fr 1fr"] { grid-template-columns: 1fr !important; }
        div[style*="padding: 1.25rem"] { padding: 1rem !important; }
        div[style*="display: flex; gap: 1rem; padding-top: 0.5rem;"] { flex-direction: column !important; }
        button[type="submit"], a[style*="Cancel"] { width: 100% !important; justify-content: center !important; }
    }
</style>

@push('scripts')
<script>

    function toggleMultiCopy() {
    const panel = document.getElementById('multi-copy-panel');
    if (!panel) return;
    panel.style.display = panel.style.display === 'none' ? 'block' : 'none';
}

function addMultipleManualRows() {
    const countInput = document.getElementById('auto-gen-count');
    const count = Math.max(2, Math.min(500, parseInt(countInput?.value, 10) || 2));
    for (let i = 0; i < count; i++) addCodeRow();
}

// ==========================================
// SHELF AUTO-FILL
// ==========================================
document.addEventListener('DOMContentLoaded', function () {
    const shelfSelect  = document.getElementById('shelf-number');
    const shelfName    = document.getElementById('shelf-name');
    const shelfFloor   = document.getElementById('shelf-floor');
    const shelfSection = document.getElementById('shelf-section');

    if (shelfSelect) {
        function applyShelf() {
            const opt = shelfSelect.options[shelfSelect.selectedIndex];
            if (!opt || !opt.value) return;

            if (shelfName)    shelfName.value    = opt.dataset.name || '';
            if (shelfFloor)   shelfFloor.value   = opt.dataset.floor || '';
            if (shelfSection) shelfSection.value = opt.dataset.section || '';
        }

        shelfSelect.addEventListener('change', applyShelf);
        applyShelf();
    }
});

// ==========================================
// BOOK CODES REPEATER
// ==========================================
function addCodeRow() {
    const list = document.getElementById('book-codes-list');
    const row = document.createElement('div');
    row.className = 'book-code-row';
    row.style.cssText = 'display: flex; gap: 0.4rem; align-items: center;';

    const idx = list.querySelectorAll('.book-code-row').length + 1;
    const padded = String(idx).padStart(4, '0');
    const instId = {{ (int) (auth()->user()->institution_id ?? 0) }};

    row.innerHTML = `
        <input type="text" name="book_codes[]" value=""
               placeholder="e.g., LIB-${instId}-${padded}"
               style="flex: 1; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
        <button type="button" onclick="removeCodeRow(this)"
                style="padding: 0.5rem 0.75rem; background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; border-radius: 0.5rem; cursor: pointer; font-size: 0.8rem;">
            <i class="ti ti-x"></i>
        </button>
    `;
    list.appendChild(row);
    row.querySelector('input').focus();
}

function removeCodeRow(btn) {
    const rows = document.querySelectorAll('#book-codes-list .book-code-row');
    if (rows.length <= 1) return;
    btn.closest('.book-code-row').remove();
}

// ==========================================
// AUTO-GENERATE CODES
// ==========================================
function autoGenerateCodes() {
    const countInput = document.getElementById('auto-gen-count');
    const list = document.getElementById('book-codes-list');
    if (!countInput || !list) return;

    const count = Math.max(1, Math.min(500, parseInt(countInput.value, 10) || 1));
    const instId = {{ (int) (auth()->user()->institution_id ?? 0) }};
    const prefix = `LIB-${instId}-`;

    // Find the highest number already typed, so we start above it
    let maxExisting = 0;
    const pattern = new RegExp('^' + prefix.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '(\\d+)$');
    list.querySelectorAll('input[name="book_codes[]"]').forEach(inp => {
        const m = inp.value.trim().match(pattern);
        if (m) {
            const n = parseInt(m[1], 10);
            if (n > maxExisting) maxExisting = n;
        }
    });

    const start = maxExisting + 1;

    list.innerHTML = '';

    for (let i = 0; i < count; i++) {
        const code = prefix + String(start + i).padStart(4, '0');
        const row = document.createElement('div');
        row.className = 'book-code-row';
        row.style.cssText = 'display: flex; gap: 0.4rem; align-items: center;';
        row.innerHTML = `
            <input type="text" name="book_codes[]" value="${code}"
                   style="flex: 1; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; font-size: 0.875rem;">
            <button type="button" onclick="removeCodeRow(this)"
                    style="padding: 0.5rem 0.75rem; background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5; border-radius: 0.5rem; cursor: pointer; font-size: 0.8rem;">
                <i class="ti ti-x"></i>
            </button>
        `;
        list.appendChild(row);
    }
}
</script>
@endpush

@endsection