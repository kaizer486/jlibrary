@extends('layouts.librarian')

@section('title', 'Shelf Management')
@section('page-title', 'Shelf Management')

@section('content')

<div class="max-w-7xl mx-auto" style="background: #fff8f0; padding: 1.5rem; border-radius: 1.5rem;">
    
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
        <div>
            <p style="color: #6b7280; font-size: 0.875rem; margin: 0;">Organize your library shelves</p>
        </div>
        <a href="{{ route('institution.shelves.create') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; background: linear-gradient(135deg, #F97316, #EA580C); color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; transition: all 0.2s; text-decoration: none; cursor: pointer; box-shadow: 0 3px 10px rgba(234, 88, 12, 0.25);">
            <i class="ti ti-plus"></i> Add Shelf
        </a>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div style="background: white; border: 1px solid #f0e5dc; border-radius: 12px; padding: 1.25rem; border-left: 4px solid #7c3aed; box-shadow: 0 2px 8px rgba(80, 50, 20, 0.04);">
            <p style="font-size: 1.5rem; font-weight: 700; color: #1a1a2e; margin: 0;">{{ $stats['total'] ?? 0 }}</p>
            <p style="font-size: 0.75rem; color: #6b7280; margin: 0.25rem 0 0 0;">Total Shelves</p>
        </div>
        <div style="background: white; border: 1px solid #f0e5dc; border-radius: 12px; padding: 1.25rem; border-left: 4px solid #065f46; box-shadow: 0 2px 8px rgba(80, 50, 20, 0.04);">
            <p style="font-size: 1.5rem; font-weight: 700; color: #065f46; margin: 0;">{{ $stats['active'] ?? 0 }}</p>
            <p style="font-size: 0.75rem; color: #6b7280; margin: 0.25rem 0 0 0;">Active</p>
        </div>
        <div style="background: white; border: 1px solid #f0e5dc; border-radius: 12px; padding: 1.25rem; border-left: 4px solid #d97706; box-shadow: 0 2px 8px rgba(80, 50, 20, 0.04);">
            <p style="font-size: 1.5rem; font-weight: 700; color: #d97706; margin: 0;">{{ $stats['full'] ?? 0 }}</p>
            <p style="font-size: 0.75rem; color: #6b7280; margin: 0.25rem 0 0 0;">Full</p>
        </div>
        <div style="background: white; border: 1px solid #f0e5dc; border-radius: 12px; padding: 1.25rem; border-left: 4px solid #dc2626; box-shadow: 0 2px 8px rgba(80, 50, 20, 0.04);">
            <p style="font-size: 1.5rem; font-weight: 700; color: #dc2626; margin: 0;">{{ $stats['inactive'] ?? 0 }}</p>
            <p style="font-size: 0.75rem; color: #6b7280; margin: 0.25rem 0 0 0;">Inactive</p>
        </div>
    </div>

    <!-- Search -->
    <div style="background: white; border: 1px solid #f0e5dc; border-radius: 12px; padding: 1rem; margin-bottom: 1.5rem; box-shadow: 0 2px 8px rgba(80, 50, 20, 0.04);">
        <form method="GET" class="flex flex-wrap gap-3">
            <div class="flex-1 min-w-[200px]">
                <input type="text" name="search" placeholder="Search by name, code, or category..." 
                       value="{{ request('search') }}"
                       style="width: 100%; padding: 0.6rem 1rem; background: #faf8f5; border: 1px solid #e5e7eb; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem;">
            </div>
            <select name="status" style="padding: 0.6rem 2.5rem 0.6rem 1rem; background: #faf8f5; border: 1px solid #e5e7eb; border-radius: 0.5rem; color: #1a1a2e; transition: all 0.2s; outline: none; font-size: 0.875rem; appearance: none; background-image: url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 12 12'%3E%3Cpath fill='%236b7280' d='M6 8L1 3h10z'/%3E%3C/svg%3E\"); background-repeat: no-repeat; background-position: right 1rem center; cursor: pointer; min-width: 150px;">
                <option value="">All Status</option>
                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                <option value="full" {{ request('status') == 'full' ? 'selected' : '' }}>Full</option>
                <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
            </select>
            <button type="submit" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; background: linear-gradient(135deg, #F97316, #EA580C); color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; transition: all 0.2s; cursor: pointer; box-shadow: 0 3px 10px rgba(234, 88, 12, 0.25);">
                <i class="ti ti-search"></i> Filter
            </button>
            <a href="{{ route('institution.shelves.index') }}" style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.6rem 1.25rem; background: #faf8f5; color: #475569; border: 1px solid #e5e7eb; border-radius: 0.5rem; font-weight: 500; font-size: 0.875rem; transition: all 0.2s; text-decoration: none; cursor: pointer;">
                <i class="ti ti-x"></i> Clear
            </a>
        </form>
    </div>

  <!-- Shelves Grid -->
@if($shelves->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
       @foreach($shelves as $shelf)
    @php
        $bookCount = $shelf->books()->count();
        $percentage = $shelf->capacity > 0 ? min(100, round(($bookCount / $shelf->capacity) * 100)) : 0;
        $visibleBooks = min($bookCount, 10);
        $overflow = max(0, $bookCount - 10);
    @endphp
    
    <div style="background: #ffffff; border: 2px solid #c9b09a; border-radius: 12px; overflow: hidden; transition: all 0.2s ease; box-shadow: 0 2px 6px rgba(80, 50, 20, 0.08);"
         onmouseover="this.style.boxShadow='0 8px 20px rgba(234, 88, 12, 0.15)'; this.style.borderColor='#EA580C';"
         onmouseout="this.style.boxShadow='0 2px 6px rgba(80, 50, 20, 0.08)'; this.style.borderColor='#c9b09a';">
        
        <div style="padding: 1rem;">
            <!-- Header -->
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <h3 style="font-weight: 700; color: #1a1a2e; font-size: 1rem; margin: 0;">{{ $shelf->name }}</h3>
                    <p style="font-size: 0.75rem; color: #6b7280; margin: 0.1rem 0 0 0;">
                        Code: <span style="font-family: monospace; font-weight: 700; color: #EA580C;">{{ $shelf->code }}</span>
                    </p>
                </div>
                {!! $shelf->status_badge !!}
            </div>
            
            @if($shelf->category)
                <p style="font-size: 0.75rem; color: #EA580C; margin-top: 0.35rem; font-weight: 600;">
                    <i class="ti ti-tag"></i> {{ $shelf->category }}
                </p>
            @endif
            
            <!-- Location chips -->
            @if($shelf->floor || $shelf->section)
                <div style="display: flex; flex-wrap: wrap; gap: 0.25rem; margin-top: 0.4rem;">
                    @if($shelf->floor)
                        <span style="font-size: 0.65rem; background: #FFF7ED; color: #C2410C; padding: 0.1rem 0.5rem; border-radius: 9999px; border: 1px solid #fed7aa; font-weight: 600;">{{ $shelf->floor }}</span>
                    @endif
                    @if($shelf->section)
                        <span style="font-size: 0.65rem; background: #FFF7ED; color: #C2410C; padding: 0.1rem 0.5rem; border-radius: 9999px; border: 1px solid #fed7aa; font-weight: 600;">{{ $shelf->section }}</span>
                    @endif
                </div>
            @endif
            
            <!-- Mini bookshelf (dots only) -->
            <div style="margin-top: 0.65rem; background: #FFF7ED; border: 1.5px dashed #e8c9a8; border-radius: 8px; padding: 0.65rem 0.75rem;">
                <div style="display: flex; align-items: center; gap: 5px; min-height: 20px; flex-wrap: wrap;">
                    @if($bookCount > 0)
                        @for($i = 0; $i < $visibleBooks; $i++)
                            @php
                                $colors = ['#F97316', '#8B5CF6', '#10B981', '#3B82F6', '#F59E0B', '#EC4899'];
                                $dotColor = $colors[$i % 6];
                            @endphp
                            <span style="display: inline-block; width: 9px; height: 9px; border-radius: 50%; background: {{ $dotColor }};"></span>
                        @endfor
                        @if($overflow > 0)
                            <span style="font-size: 0.65rem; color: #6b7280; font-weight: 700;">+{{ $overflow }}</span>
                        @endif
                    @else
                        <span style="color: #b8a898; font-size: 0.7rem; font-style: italic;">Empty shelf</span>
                    @endif
                </div>
                
                <!-- Count + capacity bar -->
                <div style="display: flex; align-items: center; justify-content: space-between; margin-top: 0.5rem; font-size: 0.7rem;">
                    <span style="color: #6b7280; font-weight: 600;">
                        <i class="ti ti-books" style="color: #EA580C;"></i> {{ $bookCount }} {{ Str::plural('book', $bookCount) }}
                    </span>
                    <span style="color: #6b7280; font-weight: 600;">
                        <i class="ti ti-users" style="color: #8B5CF6;"></i> {{ $shelf->current_count }}/{{ $shelf->capacity }}
                    </span>
                </div>
                
                <div style="margin-top: 0.4rem; width: 100%; background: #e8d9c8; border-radius: 9999px; height: 5px; overflow: hidden;">
                    <div style="height: 5px; border-radius: 9999px; transition: width 0.5s; background: 
                        @if($percentage >= 90) linear-gradient(90deg, #EF4444, #DC2626);
                        @elseif($percentage >= 70) linear-gradient(90deg, #F59E0B, #D97706);
                        @else linear-gradient(90deg, #10B981, #059669); @endif;
                        width: {{ $percentage }}%;"></div>
                </div>
                <p style="font-size: 0.6rem; color: #9a8a7a; margin-top: 0.2rem; text-align: right; font-weight: 600;">{{ $percentage }}%</p>
            </div>
            
            @if($shelf->description)
                <p style="font-size: 0.75rem; color: #6b7280; margin-top: 0.5rem; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; line-height: 1.4;">{{ $shelf->description }}</p>
            @endif
            
            <!-- Actions -->
            <div style="display: flex; gap: 0.75rem; margin-top: 0.75rem; padding-top: 0.65rem; border-top: 1.5px solid #e8d9c8; align-items: center;">
                <a href="{{ route('institution.shelves.show', $shelf) }}" style="color: #EA580C; font-size: 0.75rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;">
                    <i class="ti ti-eye"></i> View
                </a>
                <a href="{{ route('institution.shelves.edit', $shelf) }}" style="color: #7C3AED; font-size: 0.75rem; font-weight: 600; text-decoration: none; display: inline-flex; align-items: center; gap: 0.25rem;">
                    <i class="ti ti-edit"></i> Edit
                </a>
                <form method="POST" action="{{ route('institution.shelves.destroy', $shelf) }}" 
                      onsubmit="return confirm('Delete this shelf?')" style="display: inline; margin-left: auto;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="color: #DC2626; font-size: 0.75rem; font-weight: 600; background: none; border: none; cursor: pointer; padding: 0; display: inline-flex; align-items: center; gap: 0.25rem;">
                        <i class="ti ti-trash"></i> Delete
                    </button>
                </form>
            </div>
        </div>
    </div>
@endforeach
    </div>
    <div style="margin-top: 1.5rem;">{{ $shelves->links() }}</div>
@else
    <div style="background: white; border: 2px dashed #e8d9c8; border-radius: 12px; padding: 3rem; text-align: center; box-shadow: 0 2px 8px rgba(80, 50, 20, 0.04);">
        <i class="ti ti-books" style="font-size: 3.5rem; color: #f0dcc6; display: block; margin-bottom: 1rem;"></i>
        <h3 style="font-size: 1.25rem; font-weight: 600; color: #6b7280; margin-bottom: 0.5rem;">No Shelves Found</h3>
        <p style="color: #9ca3af;">Start organizing your library by creating shelves.</p>
        <a href="{{ route('institution.shelves.create') }}" style="display: inline-block; margin-top: 1rem; padding: 0.6rem 1.25rem; background: linear-gradient(135deg, #F97316, #EA580C); color: white; border: none; border-radius: 0.5rem; font-weight: 600; font-size: 0.875rem; transition: all 0.2s; text-decoration: none; cursor: pointer;">
            <i class="ti ti-plus"></i> Create First Shelf
        </a>
    </div>
@endif
</div>

<style>
    a[style*="Add Shelf"]:hover {
        background: #c44a08 !important;
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(219, 87, 10, 0.35) !important;
    }
    
    input:focus, 
    select:focus {
        border-color: #EA580C !important;
        box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12) !important;
        background: white !important;
    }
    
    input:hover, 
    select:hover {
        border-color: #fed7aa !important;
        background: white !important;
    }
    
    button[type="submit"]:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 12px rgba(219, 87, 10, 0.3);
    }
    
    a[style*="Clear"]:hover {
        border-color: #EA580C !important;
        background: white !important;
        color: #EA580C !important;
    }
    
    /* Action link hovers */
    a[href*="show"]:hover {
        color: #C2410C !important;
    }
    
    a[href*="edit"]:hover {
        color: #5B21B6 !important;
    }
    
    button[style*="color: #DC2626"]:hover {
        color: #B91C1C !important;
    }
    
    /* Pagination */
    .pagination {
        display: flex;
        gap: 0.25rem;
        justify-content: center;
    }
    
    .pagination span,
    .pagination a {
        padding: 0.4rem 0.8rem;
        border-radius: 0.4rem;
        border: 1px solid #f0e5dc;
        background: white;
        color: #1a1a2e;
        text-decoration: none;
        transition: all 0.2s;
        font-size: 0.875rem;
    }
    
    .pagination a:hover {
        border-color: #EA580C;
        background: #FFF7ED;
    }
    
    .pagination .active span {
        background: linear-gradient(135deg, #F97316, #EA580C);
        border-color: #EA580C;
        color: white;
    }
    
    @media (max-width: 768px) {
        .grid-cols-4 {
            grid-template-columns: 1fr 1fr !important;
        }
        
        .grid-cols-3 {
            grid-template-columns: 1fr !important;
        }
        
        form[method="GET"] {
            flex-direction: column !important;
        }
        
        form[method="GET"] > div,
        form[method="GET"] select,
        form[method="GET"] button,
        form[method="GET"] a {
            width: 100% !important;
            min-width: unset !important;
        }
    }
</style>

@endsection