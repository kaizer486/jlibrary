@extends('layouts.librarian')

@section('title', 'New Borrowing')
@section('page-title', 'New Borrowing')

@section('content')

<div class="max-w-3xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">

    <div class="mb-6">
        <a href="{{ route('institution.borrowings.index') }}" style="color: #5b21b6; transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.25rem; text-decoration: none; font-weight: 500;">
            <i class="ti ti-arrow-left"></i> Back to Borrowings
        </a>
    </div>

    <div style="background: rgba(255,255,255,0.85); backdrop-filter: blur(16px); -webkit-backdrop-filter: blur(16px); border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 1rem; box-shadow: 0 8px 32px rgba(0,0,0,0.06); overflow: hidden;">

        <!-- Header -->
        <div style="padding: 1rem 1.5rem; border-bottom: 1px solid rgba(91, 33, 182, 0.08); background: rgba(91, 33, 182, 0.04);">
            <h1 style="font-size: 1.125rem; font-weight: 700; color: #1a1a2e; display: flex; align-items: center; gap: 0.5rem; margin: 0;">
                <i class="ti ti-book-plus" style="color: #db570a;"></i> Borrow Book
            </h1>
            <p style="color: #6b7280; font-size: 0.875rem; margin: 0.25rem 0 0 1.75rem;">Borrow a book for a library member</p>
        </div>

        <form method="POST" action="{{ route('institution.borrowings.store') }}" style="padding: 1.5rem;" id="borrowForm">
            @csrf

            <div style="display: flex; flex-direction: column; gap: 1.25rem;">

                <!-- ========================================== -->
                <!-- BOOK SELECTION                             -->
                <!-- ========================================== -->
                <div style="background: white; border: 1px solid rgba(91, 33, 182, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(91, 33, 182, 0.04); border-bottom: 1px solid rgba(91, 33, 182, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-book" style="color: #5b21b6;"></i> Book Selection
                        </span>
                    </div>

                    <div style="padding: 1.25rem;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Book</label>
                        @if($book)
                            <input type="hidden" name="book_id" value="{{ $book->id }}">
                            <div style="background: rgba(91, 33, 182, 0.04); border: 1px solid rgba(91, 33, 182, 0.08); border-radius: 0.5rem; padding: 0.75rem 1rem;">
                                <p style="font-weight: 500; color: #1a1a2e; margin: 0;">{{ $book->title }}</p>
                                <p style="color: #6b7280; font-size: 0.75rem; margin: 0;">by {{ $book->author ?? 'Unknown' }}</p>
                            </div>
                        @else
                            {{-- Searchable book picker --}}
                            <div class="picker" data-picker="book">
                                <div class="picker-search">
                                    <i class="ti ti-search"></i>
                                    <input type="text" id="book-search" placeholder="Search by title or author..." autocomplete="off">
                                </div>
                                <div class="picker-list" id="book-list" role="listbox">
                                    @foreach($books as $bookItem)
                                        <button type="button" class="picker-item"
                                                data-value="{{ $bookItem->id }}"
                                                data-label="{{ $bookItem->title }} by {{ $bookItem->author ?? 'Unknown' }}">
                                            <span class="picker-item-main">
                                                <strong>{{ $bookItem->title }}</strong>
                                                <span>by {{ $bookItem->author ?? 'Unknown' }}</span>
                                            </span>
                                        </button>
                                    @endforeach
                                    <p class="picker-empty" id="book-empty" style="display:none;">No books match your search.</p>
                                </div>
                                <div class="picker-selected" id="book-selected" style="display:none;">
                                    <span class="picker-selected-text" id="book-selected-text"></span>
                                    <button type="button" class="picker-clear" onclick="clearBook()"><i class="ti ti-x"></i></button>
                                </div>
                                <input type="hidden" name="book_id" id="book_id" value="{{ old('book_id') }}">
                            </div>
                        @endif
                        @error('book_id')
                            <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- MEMBER SELECTION                           -->
                <!-- ========================================== -->
                <div style="background: white; border: 1px solid rgba(219, 87, 10, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(219, 87, 10, 0.04); border-bottom: 1px solid rgba(219, 87, 10, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-user" style="color: #db570a;"></i> Member Selection
                        </span>
                    </div>

                    <div style="padding: 1.25rem;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Member</label>

                        {{-- Searchable member picker --}}
                        <div class="picker" data-picker="member">
                            <div class="picker-search">
                                <i class="ti ti-search"></i>
                                <input type="text" id="member-search" placeholder="Search by name or email..." autocomplete="off">
                            </div>
                            <div class="picker-list" id="member-list" role="listbox">
                                @foreach($members as $member)
                                    <button type="button" class="picker-item"
                                            data-value="{{ $member->id }}"
                                            data-label="{{ $member->full_name }} ({{ $member->email }})">
                                        <span class="picker-item-main">
                                            <strong>{{ $member->full_name }}</strong>
                                            <span>{{ $member->email }}</span>
                                        </span>
                                    </button>
                                @endforeach
                                <p class="picker-empty" id="member-empty" style="display:none;">No members match your search.</p>
                            </div>
                            <div class="picker-selected" id="member-selected" style="display:none;">
                                <span class="picker-selected-text" id="member-selected-text"></span>
                                <button type="button" class="picker-clear" onclick="clearMember()"><i class="ti ti-x"></i></button>
                            </div>
                            <input type="hidden" name="user_id" id="user_id" value="{{ old('user_id') }}">
                        </div>

                        @error('user_id')
                            <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- DUE DATE                                   -->
                <!-- ========================================== -->
                <div style="background: white; border: 1px solid rgba(6, 95, 70, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(6, 95, 70, 0.04); border-bottom: 1px solid rgba(6, 95, 70, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-calendar" style="color: #065f46;"></i> Due Date
                        </span>
                    </div>

                    <div style="padding: 1.25rem;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Due Date</label>
                        <input type="date" name="due_date" value="{{ old('due_date', now()->addDays(14)->format('Y-m-d')) }}"
                               style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;"
                               required min="{{ now()->addDay()->format('Y-m-d') }}">
                        <p style="font-size: 0.7rem; color: #6b7280; margin-top: 0.25rem;">Default: 14 days from today</p>
                        @error('due_date')
                            <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- NOTES                                      -->
                <!-- ========================================== -->
                <div style="background: white; border: 1px solid rgba(124, 58, 237, 0.12); border-radius: 0.75rem; overflow: hidden;">
                    <div style="padding: 0.6rem 1.25rem; background: rgba(124, 58, 237, 0.04); border-bottom: 1px solid rgba(124, 58, 237, 0.08);">
                        <span style="color: #1a1a2e; font-weight: 600; font-size: 0.9rem; display: flex; align-items: center; gap: 0.4rem;">
                            <i class="ti ti-notes" style="color: #7c3aed;"></i> Notes
                        </span>
                    </div>

                    <div style="padding: 1.25rem;">
                        <label style="display: block; font-size: 0.85rem; font-weight: 600; color: #1a1a2e; margin-bottom: 0.4rem;">Notes</label>
                        <textarea name="notes" rows="3" style="width: 100%; padding: 0.7rem 1rem; background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; min-height: 80px; resize: vertical; font-family: inherit;" placeholder="Additional notes...">{{ old('notes') }}</textarea>
                        @error('notes')
                            <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- FORM ACTIONS                               -->
                <!-- ========================================== -->
                <div style="display: flex; gap: 1rem; padding-top: 0.5rem; border-top: 1px solid #e2e0db; margin-top: 0.5rem;">
                    <button type="submit" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.8rem 2rem; background: #db570a; color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.95rem; transition: all 0.2s; cursor: pointer;">
                        <i class="ti ti-device-floppy"></i> Borrow Book
                    </button>
                    <a href="{{ route('institution.borrowings.index') }}" style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.8rem 1.5rem; background: #faf8f5; color: #475569; border: 1px solid #e2e0db; border-radius: 0.5rem; font-weight: 500; font-size: 0.95rem; transition: all 0.2s; cursor: pointer; text-decoration: none;">
                        Cancel
                    </a>
                </div>

            </div>
        </form>
    </div>

</div>

<style>
    /* ========================================== */
    /* CLEAN FORM STYLES                          */
    /* ========================================== */

    a[style*="Back to Borrowings"]:hover { color: #4c1d95 !important; }

    input:focus, textarea:focus, select:focus {
        border-color: #db570a !important;
        box-shadow: 0 0 0 3px rgba(219, 87, 10, 0.1) !important;
        background: white !important;
    }
    input:hover, textarea:hover, select:hover {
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
    div[style*="background: white; border: 1px solid"] { transition: all 0.2s ease; }
    div[style*="background: white; border: 1px solid"]:hover { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04); }

    input[type="date"] { cursor: pointer; }
    input[type="date"]::-webkit-calendar-picker-indicator { cursor: pointer; opacity: 0.6; }
    input[type="date"]::-webkit-calendar-picker-indicator:hover { opacity: 1; }

    /* ========================================== */
    /* SEARCHABLE PICKER                          */
    /* ========================================== */
    .picker { position: relative; }

    .picker-search {
        display: flex; align-items: center; gap: 0.5rem;
        padding: 0.6rem 0.9rem;
        background: #faf8f5; border: 1px solid #e2e0db; border-radius: 0.5rem;
        transition: all 0.2s;
    }
    .picker-search:focus-within {
        border-color: #db570a;
        box-shadow: 0 0 0 3px rgba(219, 87, 10, 0.1);
        background: white;
    }
    .picker-search i { color: #9ca3af; font-size: 0.95rem; }
    .picker-search input {
        flex: 1; border: 0; background: transparent; outline: none;
        font-size: 0.875rem; color: #1a1a2e; padding: 0;
    }
    .picker-search input::placeholder { color: #9ca3af; }

    .picker-list {
        margin-top: 0.4rem;
        max-height: 240px; overflow-y: auto;
        background: white; border: 1px solid #e2e0db; border-radius: 0.5rem;
        box-shadow: 0 4px 14px rgba(0,0,0,0.06);
    }

    .picker-item {
        display: block; width: 100%; text-align: left;
        padding: 0.6rem 0.9rem;
        background: transparent; border: 0;
        border-bottom: 1px solid #f0ede8;
        cursor: pointer; transition: background 0.15s;
        font-family: inherit;
    }
    .picker-item:last-of-type { border-bottom: 0; }
    .picker-item:hover { background: #faf8f5; }
    .picker-item.active { background: rgba(219, 87, 10, 0.08); }

    .picker-item-main { display: flex; flex-direction: column; gap: 0.15rem; }
    .picker-item-main strong { font-size: 0.85rem; color: #1a1a2e; font-weight: 600; }
    .picker-item-main span { font-size: 0.72rem; color: #6b7280; }

    .picker-empty {
        padding: 0.75rem 0.9rem; margin: 0;
        font-size: 0.8rem; color: #9ca3af; text-align: center;
    }

    .picker-selected {
        margin-top: 0.5rem;
        display: flex; align-items: center; justify-content: space-between; gap: 0.5rem;
        padding: 0.6rem 0.9rem;
        background: rgba(219, 87, 10, 0.08);
        border: 1px solid rgba(219, 87, 10, 0.2);
        border-radius: 0.5rem;
        font-size: 0.85rem; color: #1a1a2e;
    }
    .picker-selected-text { font-weight: 600; }
    .picker-clear {
        display: inline-flex; align-items: center; justify-content: center;
        width: 1.5rem; height: 1.5rem;
        background: white; border: 1px solid rgba(219, 87, 10, 0.25);
        border-radius: 50%; color: #b45309; cursor: pointer; transition: all 0.15s;
    }
    .picker-clear:hover { background: #fee2e2; color: #dc2626; border-color: #fca5a5; }

    @media (max-width: 768px) {
        div[style*="padding: 1.25rem"] { padding: 1rem !important; }
        div[style*="display: flex; gap: 1rem; padding-top: 0.5rem;"] { flex-direction: column !important; }
        button[type="submit"], a[style*="Cancel"] {
            width: 100% !important; justify-content: center !important;
        }
    }
</style>

@push('scripts')
<script>
(function () {
    // ---------------- BOOK PICKER ----------------
    const bookSearch = document.getElementById('book-search');
    const bookList   = document.getElementById('book-list');
    const bookEmpty  = document.getElementById('book-empty');
    const bookHidden = document.getElementById('book_id');
    const bookSelectedBox   = document.getElementById('book-selected');
    const bookSelectedText  = document.getElementById('book-selected-text');

    if (bookSearch && bookList) {
        const items = Array.from(bookList.querySelectorAll('.picker-item'));

        bookSearch.addEventListener('input', () => {
            const q = bookSearch.value.trim().toLowerCase();
            let shown = 0;
            items.forEach(item => {
                const label = item.dataset.label.toLowerCase();
                const match = !q || label.includes(q);
                item.style.display = match ? '' : 'none';
                if (match) shown++;
            });
            bookEmpty.style.display = shown === 0 ? 'block' : 'none';
        });

        items.forEach(item => {
            item.addEventListener('click', () => {
                items.forEach(i => i.classList.remove('active'));
                item.classList.add('active');
                bookHidden.value = item.dataset.value;
                bookSelectedText.textContent = item.dataset.label;
                bookSelectedBox.style.display = 'flex';
            });
        });

        window.clearBook = function () {
            bookHidden.value = '';
            bookSelectedBox.style.display = 'none';
            items.forEach(i => i.classList.remove('active'));
            bookSearch.value = '';
            bookSearch.dispatchEvent(new Event('input'));
        };

        // Restore old value on validation failure
        if (bookHidden.value) {
            const found = items.find(i => i.dataset.value === bookHidden.value);
            if (found) found.click();
        }
    }

    // ---------------- MEMBER PICKER ----------------
    const memberSearch = document.getElementById('member-search');
    const memberList   = document.getElementById('member-list');
    const memberEmpty  = document.getElementById('member-empty');
    const memberHidden = document.getElementById('user_id');
    const memberSelectedBox  = document.getElementById('member-selected');
    const memberSelectedText = document.getElementById('member-selected-text');

    if (memberSearch && memberList) {
        const items = Array.from(memberList.querySelectorAll('.picker-item'));

        memberSearch.addEventListener('input', () => {
            const q = memberSearch.value.trim().toLowerCase();
            let shown = 0;
            items.forEach(item => {
                const label = item.dataset.label.toLowerCase();
                const match = !q || label.includes(q);
                item.style.display = match ? '' : 'none';
                if (match) shown++;
            });
            memberEmpty.style.display = shown === 0 ? 'block' : 'none';
        });

        items.forEach(item => {
            item.addEventListener('click', () => {
                items.forEach(i => i.classList.remove('active'));
                item.classList.add('active');
                memberHidden.value = item.dataset.value;
                memberSelectedText.textContent = item.dataset.label;
                memberSelectedBox.style.display = 'flex';
            });
        });

        window.clearMember = function () {
            memberHidden.value = '';
            memberSelectedBox.style.display = 'none';
            items.forEach(i => i.classList.remove('active'));
            memberSearch.value = '';
            memberSearch.dispatchEvent(new Event('input'));
        };

        // Restore old value on validation failure
        if (memberHidden.value) {
            const found = items.find(i => i.dataset.value === memberHidden.value);
            if (found) found.click();
        }
    }

    // ---------------- SUBMIT GUARD ----------------
    const form = document.getElementById('borrowForm');
    if (form) {
        form.addEventListener('submit', function (e) {
            if (!bookHidden || !bookHidden.value) {
                e.preventDefault();
                alert('Please select a book.');
                return;
            }
            if (!memberHidden || !memberHidden.value) {
                e.preventDefault();
                alert('Please select a member.');
                return;
            }
        });
    }
})();
</script>
@endpush

@endsection