@extends('layouts.library')

@section('title', 'Request to Borrow')

@section('content')

<div class="max-w-3xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">
    
    <!-- Back link -->
    <div class="mb-6">
        <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}" 
           class="back-pill">
            <i class="ti ti-arrow-left"></i> Back to Book
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div style="background: #F0F7F4; border-left: 4px solid #2E6B5C; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1rem; color: #065f46; display: flex; align-items: flex-start; gap: 0.75rem;">
            <i class="ti ti-check-circle" style="font-size: 1.25rem; margin-top: 0.1rem; color: #2E6B5C;"></i>
            <div>
                <p style="font-weight: 600; margin: 0;">Success!</p>
                <p style="font-size: 0.875rem; color: #4a7c6a; margin: 0;">{{ session('success') }}</p>
            </div>
        </div>
    @endif

    @if(session('error'))
        <div style="background: #FDF0F0; border-left: 4px solid #dc2626; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1rem; color: #dc2626; display: flex; align-items: flex-start; gap: 0.75rem;">
            <i class="ti ti-alert-circle" style="font-size: 1.25rem; margin-top: 0.1rem;"></i>
            <div>
                <p style="font-weight: 600; margin: 0;">Error!</p>
                <p style="font-size: 0.875rem; color: #c05a5a; margin: 0;">{{ session('error') }}</p>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div style="background: #FFF7ED; border-left: 4px solid #D97706; border-radius: 0.5rem; padding: 1rem; margin-bottom: 1rem; color: #B45309; display: flex; align-items: flex-start; gap: 0.75rem;">
            <i class="ti ti-alert-triangle" style="font-size: 1.25rem; margin-top: 0.1rem;"></i>
            <div>
                <p style="font-weight: 600; margin: 0;">Please fix the following errors:</p>
                <ul style="font-size: 0.875rem; margin: 0.25rem 0 0 0; padding-left: 1.25rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    <!-- MAIN FORM CARD -->
    <div style="background: #FFFDFA; border: 2px solid #C9B09A; border-radius: 1rem; box-shadow: 0 10px 40px rgba(122, 97, 81, 0.08); overflow: hidden;">
        
        <!-- Header -->
        <div style="padding: 1.25rem 1.5rem; background: linear-gradient(120deg, #A94319, #D9571B); color: #fff;">
            <h1 style="font-size: 1.15rem; font-weight: 800; display: flex; align-items: center; gap: 0.5rem; margin: 0; color: #fff;">
                <i class="ti ti-book-plus"></i> Request to Borrow
            </h1>
            <p style="font-size: 0.85rem; margin: 0.25rem 0 0 0; color: rgba(255,255,255,0.85);">Fill in the details to request this book</p>
        </div>

        <div style="padding: 1.5rem;">
            
            <!-- BOOK PREVIEW — soft cream block, no border -->
            <div style="background: #F8F3EC; border-radius: 0.75rem; padding: 1rem; margin-bottom: 1.75rem; display: flex; align-items: center; gap: 1rem;">
                <div style="width: 4rem; height: 5rem; background: #F5EEE5; border-radius: 0.5rem; overflow: hidden; flex-shrink: 0; box-shadow: 0 2px 6px rgba(122, 97, 81, 0.15);">
                    @if($book->cover_image)
                        <img src="{{ url('media/' . $book->cover_image) }}" alt="{{ $book->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center;">
                            <i class="ti ti-book" style="font-size: 1.5rem; color: #B77B55;"></i>
                        </div>
                    @endif
                </div>
                <div>
                    <h3 style="color: #34271F; font-weight: 700; margin: 0; font-size: 1rem;">{{ $book->title }}</h3>
                    <p style="color: #806553; font-size: 0.85rem; margin: 0.15rem 0 0;">by {{ $book->author ?? 'Unknown' }}</p>
                    @if($book->shelf_number)
                        <p style="font-size: 0.72rem; color: #A89783; margin-top: 0.35rem;">
                            <i class="ti ti-map-pin"></i> {{ $book->shelf_number }}
                        </p>
                    @endif
                </div>
            </div>

            <form method="POST" action="{{ route('borrow.request.store') }}" id="borrowForm">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <input type="hidden" name="institution_id" value="{{ $institution->id }}">

                <div style="display: flex; flex-direction: column; gap: 1.75rem;">
                    
                    <!-- USER INFO — section header pill, no card border -->
                    <div>
                        <div class="section-header">
                            <span class="section-icon"><i class="ti ti-user"></i></span>
                            <span class="section-label">Your Information</span>
                        </div>
                        <div style="display: flex; flex-direction: column; gap: 1rem;">
                            <div>
                                <label class="form-label">Your Name</label>
                                <input type="text" value="{{ auth()->user()->full_name ?? auth()->user()->name }}" 
                                       class="form-input form-input-disabled" disabled>
                            </div>
                            <div>
                                <label class="form-label">Email Address</label>
                                <input type="text" value="{{ auth()->user()->email }}" 
                                       class="form-input form-input-disabled" disabled>
                            </div>
                        </div>
                    </div>

                    <!-- DURATION — section header pill -->
                    <div>
                        <div class="section-header">
                            <span class="section-icon"><i class="ti ti-calendar"></i></span>
                            <span class="section-label">Borrow Duration</span>
                        </div>
                        <div>
                            <label class="form-label">How long do you need this book?</label>
                            <select name="duration_days" class="form-input" required>
                                <option value="7" {{ old('duration_days') == 7 ? 'selected' : '' }}>7 days</option>
                                <option value="14" {{ old('duration_days') == 14 || !old('duration_days') ? 'selected' : '' }}>14 days (Standard)</option>
                                <option value="21" {{ old('duration_days') == 21 ? 'selected' : '' }}>21 days</option>
                                <option value="30" {{ old('duration_days') == 30 ? 'selected' : '' }}>30 days</option>
                            </select>
                            <p style="font-size: 0.7rem; color: #927D6D; margin-top: 0.4rem;">
                                <i class="ti ti-info-circle"></i> Standard duration is 14 days
                            </p>
                            @error('duration_days') 
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> 
                            @enderror
                        </div>
                    </div>

                    <!-- REASON — section header pill -->
                    <div>
                        <div class="section-header">
                            <span class="section-icon"><i class="ti ti-edit"></i></span>
                            <span class="section-label">Reason / Notes</span>
                        </div>
                        <div>
                            <label class="form-label">Why do you need this book?</label>
                            <textarea name="reason" rows="4" class="form-input" style="min-height: 100px; resize: vertical; font-family: inherit;" 
                                      placeholder="e.g., Research for a project, class assignment, personal reading..." required>{{ old('reason') }}</textarea>
                            @error('reason') 
                                <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> 
                            @enderror
                        </div>
                    </div>

                    <!-- TERMS — this one keeps a warm border as the consent step -->
                    <div style="background: #FFF7ED; border: 1.5px solid #D9A47D; border-radius: 0.75rem; padding: 1rem 1.25rem; display: flex; align-items: flex-start; gap: 0.85rem;">
                        <input type="checkbox" name="terms" id="terms" required
                               {{ old('terms') ? 'checked' : '' }}
                               style="margin-top: 0.15rem; width: 1.15rem; height: 1.15rem; accent-color: #A94319; cursor: pointer; flex-shrink: 0;">
                        <label for="terms" style="color: #5c4332; font-size: 0.85rem; cursor: pointer; line-height: 1.55;">
                            I agree to return the book by the due date and take care of it. I understand that late returns may result in penalties.
                        </label>
                    </div>
                    @error('terms') 
                        <p style="color: #dc2626; font-size: 0.75rem; margin-top: 0.25rem;">{{ $message }}</p> 
                    @enderror

                    <!-- FORM ACTIONS -->
                    <div style="display: flex; gap: 0.85rem; padding-top: 1rem; border-top: 1px solid #EDE5D9;">
                        <button type="submit" style="flex: 1; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.85rem 2rem; background: linear-gradient(120deg, #A94319, #D9571B); color: white; border: 1.5px solid #A94319; border-radius: 0.6rem; font-weight: 700; font-size: 0.95rem; transition: all 0.2s; cursor: pointer; box-shadow: 0 4px 14px rgba(169, 67, 25, 0.3);" id="submitBtn">
                            <i class="ti ti-send"></i> <span id="submitText">Submit Borrow Request</span>
                        </button>
                        <a href="{{ route('institution.public.show', [$institution->id, $book->id]) }}" 
                           style="display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; padding: 0.85rem 1.5rem; background: #FFFDFA; color: #655348; border: 1.5px solid #C9B09A; border-radius: 0.6rem; font-weight: 600; font-size: 0.95rem; transition: all 0.2s; text-decoration: none;">
                            Cancel
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>
</div>

<style>
    /* ========================================== */
    /* PREMIUM FORM STYLES — AIRY & CLEAN         */
    /* ========================================== */

    /* Section header — small pill above each section */
    .section-header {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        margin-bottom: 0.85rem;
    }
    .section-icon {
        width: 2.1rem;
        height: 2.1rem;
        border-radius: 0.55rem;
        background: #F5EEE5;
        color: #A94319;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }
    .section-label {
        font-size: 0.95rem;
        font-weight: 700;
        color: #34271F;
        letter-spacing: -0.01em;
    }

    /* Form labels */
    .form-label {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #5c4332;
        margin-bottom: 0.4rem;
    }

    /* Form inputs — deep border, generous padding */
    .form-input {
        width: 100%;
        padding: 0.75rem 1rem;
        background: #FFFDFA;
        border: 1.5px solid #C9B09A;
        border-radius: 0.55rem;
        color: #34271F;
        font-size: 0.875rem;
        transition: all 0.2s ease;
        outline: none;
        font-family: inherit;
    }
    .form-input:hover {
        border-color: #A94319;
        background: #FFFDFA;
    }
    .form-input:focus {
        border-color: #A94319;
        box-shadow: 0 0 0 3px rgba(169, 67, 25, 0.12);
        background: #FFFDFA;
    }
    .form-input::placeholder {
        color: #B8A896;
    }

    /* Disabled inputs — muted but visible */
    .form-input-disabled {
        background: #F8F3EC;
        border-color: #D9C7B5;
        opacity: 0.9;
        cursor: not-allowed;
    }

    /* Back pill */
    .back-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 1rem;
        background: #FFFDFA;
        border: 1.5px solid #C9B09A;
        border-radius: 0.55rem;
        color: #A94319;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s ease;
    }
    .back-pill:hover {
        border-color: #A94319;
        background: #F5E9DD;
    }

    /* Submit button hover */
    #submitBtn:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(169, 67, 25, 0.4) !important;
    }

    /* Cancel button hover */
    a[href*="show"]:hover {
        border-color: #A94319 !important;
        color: #A94319 !important;
        background: #F5E9DD !important;
    }

    /* Responsive */
    @media (max-width: 768px) {
        div[style*="padding: 1.5rem"] {
            padding: 1rem !important;
        }
        div[style*="display: flex; gap: 0.85rem; padding-top: 1rem;"] {
            flex-direction: column !important;
        }
        #submitBtn, a[href*="show"] {
            width: 100% !important;
            justify-content: center !important;
        }
    }
</style>

<script>
document.getElementById('borrowForm').addEventListener('submit', function() {
    const btn = document.getElementById('submitBtn');
    const text = document.getElementById('submitText');
    btn.disabled = true;
    text.textContent = 'Submitting...';
    btn.style.opacity = '0.7';
});
</script>

@endsection