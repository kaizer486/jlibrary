@extends('layouts.super-admin')

@section('title', 'Add Institution')

@section('content')
<style>
    :root {
        --warm-bg: #f8f8f7;
        --warm-card: #FFFDFA;
        --warm-border: #d5c3ae; /* Darker border for clear separation */
        --warm-text: #34271F;
        --warm-text-soft: #7a6b5e; /* Darker soft text for better readability */
        --warm-terra: #A94319;
        --warm-orange: #D9571B;
        --warm-green: #287443;
    }

    .page-wrap {
        max-width: 900px;
        margin: 0 auto;
        padding: 1rem 0 3rem;
    }

    .form-card {
        background: #ffffff;
        border-radius: 18px;
        border: 2px solid #e8d9c8;
        box-shadow: 0 8px 30px rgba(80, 50, 20, 0.08), 0 2px 8px rgba(80, 50, 20, 0.04); /* Stronger shadow */
        overflow: hidden;
    }

    .form-header {
        background: linear-gradient(135deg, #e94d10f6 0%, #dd5a13f1 70%, #d35b2cfd 100%);
        padding: 1.5rem 2rem;
        position: relative;
        border-bottom: 2px solid #c2410c; /* Clear separation for header */
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
    }
    .form-header::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 4px;
        background: linear-gradient(90deg, #FB923C, #FBBF24);
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 1rem;
        z-index: 1;
    }

    .header-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 0.6rem 1.2rem;
    
        border: 1.5px solid rgba(255, 255, 255, 0.4);
        border-radius: 10px;
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        text-decoration: none;
        transition: all 0.2s;
       
    }
    .header-back-btn:hover {
        background: rgba(255, 255, 255, 0.25);
        color: #ffffff;
    }
    .header-back-btn i { font-size: 1.1rem; }

    .header-title-group {
        display: flex;
        flex-direction: column;
    }

    .form-header h1 {
        color: #ffffff;
        font-size: 1.4rem;
        font-weight: 800;
        margin: 0 0 4px 0;
        display: flex;
        align-items: center;
        gap: 10px;
        font-family: 'Playfair Display', serif;
        text-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .form-header p {
        color: rgba(255, 255, 255, 0.85);
        font-size: 0.85rem;
        margin: 0;
        font-weight: 500;
    }

    @media (max-width: 640px) {
        .form-header { padding: 1.25rem 1.5rem; flex-direction: column; align-items: flex-start; }
        .header-left { flex-direction: column; align-items: flex-start; gap: 12px; width: 100%; }
        .header-back-btn { width: 100%; justify-content: center; }
    }

    .form-body { 
        padding: 2rem; 
        background: #FFFDFA; /* Slightly warm background inside the card */
    }

    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }
    @media (max-width: 640px) {
        .form-grid { grid-template-columns: 1fr; }
        .form-body { padding: 1.5rem; }
    }

    .form-group { display: flex; flex-direction: column; }
    .form-group.col-span-2 { grid-column: span 2; }
    @media (max-width: 640px) { .form-group.col-span-2 { grid-column: span 1; } }

    .form-label {
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--warm-text);
        margin-bottom: 8px;
    }
    .form-label span.req { color: #dc2626; }

    .form-input, .form-select, .form-textarea {
        width: 100%;
        padding: 0.7rem 1rem;
        border: 2px solid var(--warm-border); /* Stronger border */
        border-radius: 10px;
        font-size: 0.875rem;
        color: var(--warm-text);
        background: #ffffff;
        transition: all 0.2s;
        outline: none;
        box-shadow: inset 0 1px 2px rgba(0,0,0,0.02);
    }
    .form-input:focus, .form-select:focus, .form-textarea:focus {
        border-color: var(--warm-orange);
        box-shadow: 0 0 0 3px rgba(217, 87, 27, 0.15);
    }
    .form-textarea { resize: vertical; min-height: 80px; }

    .helper-text {
        font-size: 0.72rem;
        color: var(--warm-text-soft);
        margin-top: 6px;
    }
    .error-text {
        font-size: 0.72rem;
        color: #dc2626;
        margin-top: 6px;
        font-weight: 600;
    }

    /* Custom Search Owner Section */
    .owner-search-wrapper {
        background: #ffffff;
        border: 2px solid var(--warm-border);
        border-radius: 12px;
        padding: 1rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.03);
    }
    .owner-search-box {
        position: relative;
        margin-bottom: 0.75rem;
    }
    .owner-search-box i {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--warm-text-soft);
        font-size: 1.1rem;
    }
    .owner-search-box input {
        width: 100%;
        padding: 0.7rem 0.9rem 0.7rem 2.4rem;
        border: 2px solid var(--warm-border);
        border-radius: 8px;
        font-size: 0.85rem;
        outline: none;
        background: #F8F3EC;
    }
    .owner-search-box input:focus {
        border-color: var(--warm-orange);
        background: #ffffff;
    }
    .owner-list {
        max-height: 220px;
        overflow-y: auto;
        background: #ffffff;
        border: 2px solid var(--warm-border);
        border-radius: 8px;
    }
    .owner-item {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 14px;
        border-bottom: 1px solid var(--warm-border); /* Stronger internal separation */
        cursor: pointer;
        transition: background 0.15s;
    }
    .owner-item:last-child { border-bottom: none; }
    .owner-item:hover { background: #FFF7ED; }
    .owner-item.selected { background: #FFF7ED; border-left: 4px solid var(--warm-orange); }
    .owner-item input[type="radio"] { display: none; }
    
    .owner-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #F97316, #EA580C);
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 700;
        flex-shrink: 0;
    }
    .owner-info { flex: 1; min-width: 0; }
    .owner-name {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--warm-text);
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .owner-email {
        font-size: 0.72rem;
        color: var(--warm-text-soft);
        margin: 0;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .owner-check {
        width: 20px;
        height: 20px;
        border-radius: 50%;
        border: 2px solid var(--warm-border);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        background: #ffffff;
    }
    .owner-item.selected .owner-check {
        border-color: var(--warm-orange);
        background: var(--warm-orange);
    }
    .owner-item.selected .owner-check::after {
        content: '';
        width: 6px;
        height: 6px;
        background: #fff;
        border-radius: 50%;
    }
    .owner-empty {
        padding: 20px;
        text-align: center;
        color: var(--warm-text-soft);
        font-size: 0.85rem;
        font-weight: 500;
    }

    .form-footer {
        display: flex;
        gap: 12px;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--warm-border);
    }

    .btn-submit {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 0.85rem;
        background: linear-gradient(135deg, #F97316, #EA580C);
        color: #ffffff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
        cursor: pointer;
        transition: all 0.2s;
        box-shadow: 0 4px 14px rgba(234, 88, 12, 0.25);
    }
    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(234, 88, 12, 0.35);
    }

    .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.85rem 1.5rem;
        background: #ffffff;
        color: var(--warm-text-soft);
        border: 2px solid var(--warm-border);
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.9rem;
        text-decoration: none;
        transition: all 0.2s;
    }
    .btn-cancel:hover { 
        background: #F8F3EC; 
        color: var(--warm-text); 
    }
</style>

<div class="page-wrap">
    <div class="form-card">
        
        {{-- UPDATED HEADER --}}
        <div class="form-header">
            <div class="header-left">
                {{-- Back Button --}}
                <a href="{{ route('super-admin.institutions.index') }}" class="header-back-btn">
                    <i class="ti ti-arrow-left"></i> 
                    <span>Back to Institutions</span>
                </a>

                {{-- Title & Description --}}
                <div class="header-title-group">
                    <h1><i class="ti ti-building-plus"></i> Add New Institution</h1>
                    <p>Register a new institution on the platform</p>
                </div>
            </div>
        </div>

        <form method="POST" action="{{ route('super-admin.institutions.store') }}" class="form-body">
            @csrf

            <div class="form-grid">
                {{-- Name --}}
                <div class="form-group">
                    <label class="form-label">Institution Name <span class="req">*</span></label>
                    <input type="text" name="name" value="{{ old('name') }}" required class="form-input">
                    @error('name') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                {{-- Code --}}
                <div class="form-group">
                    <label class="form-label">Institution Code <span class="req">*</span></label>
                    <input type="text" name="institution_code" value="{{ old('institution_code') }}" required
                           maxlength="10" pattern="[A-Za-z0-9]{3,10}" placeholder="e.g. SJUT or S0979"
                           style="text-transform: uppercase;" class="form-input">
                    <p class="helper-text">3–10 letters/numbers. Students use this to log in.</p>
                    @error('institution_code') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                {{-- Owner Search Section (Full Width) --}}
                <div class="form-group col-span-2">
                    <label class="form-label">Institution Owner <span class="req">*</span></label>
                    
                    <div class="owner-search-wrapper">
                        <div class="owner-search-box">
                            <i class="ti ti-search"></i>
                            <input type="text" id="ownerSearch" placeholder="Type to search by name or email..." autocomplete="off">
                        </div>
                        
                        <div class="owner-list" id="ownerList">
                            @foreach(\App\Models\User::whereNull('deleted_at')->orderBy('full_name')->get() as $u)
                                <label class="owner-item {{ old('owner_id') == $u->id ? 'selected' : '' }}" data-search="{{ strtolower($u->full_name . ' ' . $u->email) }}">
                                    <input type="radio" name="owner_id" value="{{ $u->id }}" {{ old('owner_id') == $u->id ? 'checked' : '' }}>
                                    <div class="owner-avatar">{{ strtoupper(substr($u->full_name, 0, 1)) }}</div>
                                    <div class="owner-info">
                                        <p class="owner-name">{{ $u->full_name }}</p>
                                        <p class="owner-email">{{ $u->email }}</p>
                                    </div>
                                    <div class="owner-check"></div>
                                </label>
                            @endforeach
                            
                            <div class="owner-empty" id="ownerEmpty" style="display:none;">
                                No users match your search.
                            </div>
                        </div>
                    </div>
                    
                    <p class="helper-text" style="margin-top:8px;">
                        This user becomes the institution's founder/owner. They can add other admins, enroll members, and manage everything.
                    </p>
                    @error('owner_id') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                {{-- Type --}}
                <div class="form-group">
                    <label class="form-label">Institution Type <span class="req">*</span></label>
                    <select name="type" required class="form-select">
                        <option value="">Select Type</option>
                        <option value="school" {{ old('type') == 'school' ? 'selected' : '' }}>🏫 School</option>
                        <option value="college" {{ old('type') == 'college' ? 'selected' : '' }}>🎓 College</option>
                        <option value="university" {{ old('type') == 'university' ? 'selected' : '' }}>🏛️ University</option>
                        <option value="library" {{ old('type') == 'library' ? 'selected' : '' }}>📚 Library</option>
                        <option value="bookstore" {{ old('type') == 'bookstore' ? 'selected' : '' }}>📖 Bookstore</option>
                    </select>
                    @error('type') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                {{-- Email --}}
                <div class="form-group">
                    <label class="form-label">Email Address <span class="req">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" required class="form-input">
                    @error('email') <p class="error-text">{{ $message }}</p> @enderror
                </div>

                {{-- Phone --}}
                <div class="form-group">
                    <label class="form-label">Phone Number</label>
                    <input type="text" name="phone" value="{{ old('phone') }}" class="form-input">
                </div>

                {{-- City --}}
                <div class="form-group">
                    <label class="form-label">City</label>
                    <input type="text" name="city" value="{{ old('city') }}" class="form-input">
                </div>

                {{-- Region --}}
                <div class="form-group">
                    <label class="form-label">Region</label>
                    <input type="text" name="region" value="{{ old('region') }}" class="form-input">
                </div>

                {{-- Address --}}
                <div class="form-group col-span-2">
                    <label class="form-label">Address</label>
                    <textarea name="address" rows="2" class="form-textarea">{{ old('address') }}</textarea>
                </div>

                {{-- Website --}}
                <div class="form-group">
                    <label class="form-label">Website</label>
                    <input type="url" name="website" value="{{ old('website') }}" placeholder="https://example.com" class="form-input">
                </div>

                {{-- Status --}}
                <div class="form-group">
                    <label class="form-label">Status <span class="req">*</span></label>
                    <select name="status" required class="form-select">
                        <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="approved" {{ old('status') == 'approved' ? 'selected' : '' }}>✅ Approved</option>
                        <option value="suspended" {{ old('status') == 'suspended' ? 'selected' : '' }}>⚠️ Suspended</option>
                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>❌ Inactive</option>
                    </select>
                </div>

                {{-- Subscription --}}
                <div class="form-group">
                    <label class="form-label">Subscription Plan <span class="req">*</span></label>
                    <select name="subscription_tier" required class="form-select">
                        <option value="basic" {{ old('subscription_tier') == 'basic' ? 'selected' : '' }}>📘 Basic</option>
                        <option value="premium" {{ old('subscription_tier') == 'premium' ? 'selected' : '' }}>📚 Premium</option>
                        <option value="enterprise" {{ old('subscription_tier') == 'enterprise' ? 'selected' : '' }}>🏢 Enterprise</option>
                    </select>
                </div>

                {{-- Max Users --}}
                <div class="form-group">
                    <label class="form-label">Max Users</label>
                    <input type="number" name="max_users" value="{{ old('max_users', 100) }}" class="form-input">
                </div>

                {{-- Max Books --}}
                <div class="form-group">
                    <label class="form-label">Max Books</label>
                    <input type="number" name="max_books" value="{{ old('max_books', 1000) }}" class="form-input">
                </div>
            </div>

            <div class="form-footer">
                <button type="submit" class="btn-submit">
                    <i class="ti ti-building"></i> Create Institution
                </button>
                <a href="{{ route('super-admin.institutions.index') }}" class="btn-cancel">
                    Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('ownerSearch');
        const ownerItems = document.querySelectorAll('.owner-item');
        const ownerEmpty = document.getElementById('ownerEmpty');

        // Search filter
        searchInput.addEventListener('input', function () {
            const query = this.value.toLowerCase().trim();
            let visibleCount = 0;

            ownerItems.forEach(item => {
                const searchData = item.getAttribute('data-search');
                if (searchData.includes(query)) {
                    item.style.display = 'flex';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });

            if (visibleCount === 0) {
                ownerEmpty.style.display = 'block';
            } else {
                ownerEmpty.style.display = 'none';
            }
        });

        // Selection visual state
        ownerItems.forEach(item => {
            const radio = item.querySelector('input[type="radio"]');
            
            item.addEventListener('click', function (e) {
                if (e.target.tagName !== 'INPUT') {
                    radio.checked = true;
                }
                ownerItems.forEach(i => i.classList.remove('selected'));
                this.classList.add('selected');
            });
        });
    });
</script>
@endsection