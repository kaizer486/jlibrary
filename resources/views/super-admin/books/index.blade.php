@extends('layouts.super-admin')

@section('title', 'Manage Books')

@section('content')
<div class="max-w-7xl mx-auto">
    <!-- Header -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6 gap-4">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 flex items-center gap-2">
                <span class="bg-gradient-to-br from-purple-600 to-pink-600 p-2 rounded-xl shadow-lg shadow-purple-500/20">
                    <i class="ti ti-books text-white text-xl"></i>
                </span>
                Manage Books
            </h1>
            <p class="text-gray-500 text-sm mt-1">Manage all books in the library collection</p>
        </div>
        <a href="{{ route('super-admin.books.create') }}"
           class="bg-gradient-to-r from-purple-600 to-pink-600 text-white px-5 py-2.5 rounded-xl hover:shadow-lg transition flex items-center gap-2 self-start md:self-auto">
            <i class="ti ti-plus"></i> Add New Book
        </a>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-purple-500 hover:shadow-md transition">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Total Books</p>
            <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalBooks ?? 0 }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-green-500 hover:shadow-md transition">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">Approved</p>
            <p class="text-2xl font-bold text-green-600 mt-1">{{ $approvedBooks ?? 0 }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-yellow-500 hover:shadow-md transition">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">💰 Paid</p>
            <p class="text-2xl font-bold text-amber-600 mt-1">{{ $paidBooks ?? 0 }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-blue-500 hover:shadow-md transition">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">🆓 Free</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $freeBooks ?? 0 }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-yellow-600 hover:shadow-md transition">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">⭐ Featured</p>
            <p class="text-2xl font-bold text-yellow-600 mt-1">{{ $featuredBooks ?? 0 }}</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-4 border-l-4 border-orange-500 hover:shadow-md transition">
            <p class="text-xs text-gray-500 font-medium uppercase tracking-wider">🔥 Trending</p>
            <p class="text-2xl font-bold text-orange-600 mt-1">{{ $trendingBooks ?? 0 }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="bg-white rounded-xl shadow-sm p-4 mb-6">
        <form method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3 items-end">
            <div class="lg:col-span-2">
                <label class="block text-xs font-semibold text-gray-600 mb-1">Search</label>
                <div class="relative">
                    <i class="ti ti-search absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search title or author..."
                           class="w-full border border-gray-300 rounded-lg pl-9 pr-3 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Status</label>
                <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-purple-500">
                    <option value="all">All Status</option>
                    <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>Approved</option>
                    <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>Rejected</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Price Type</label>
                <select name="price_type" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-purple-500">
                    <option value="all">All Books</option>
                    <option value="free" {{ request('price_type') == 'free' ? 'selected' : '' }}>Free</option>
                    <option value="paid" {{ request('price_type') == 'paid' ? 'selected' : '' }}>Paid</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-gray-600 mb-1">Category</label>
                <select name="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm bg-white focus:ring-2 focus:ring-purple-500">
                    <option value="all">All Categories</option>
                    @foreach($categories ?? [] as $cat)
                        <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ Str::limit($cat, 30) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="flex-1 bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition text-sm flex items-center justify-center gap-1">
                    <i class="ti ti-search"></i> Filter
                </button>
                <a href="{{ route('super-admin.books.index') }}" class="bg-gray-200 text-gray-700 px-3 py-2 rounded-lg hover:bg-gray-300 transition text-sm flex items-center justify-center" title="Clear filters">
                    <i class="ti ti-x"></i>
                </a>
            </div>
        </form>
    </div>

    <!-- Books Table -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Bulk actions bar -->
        <div id="bulk-bar" class="hidden bg-purple-50 border-b border-purple-200 px-4 py-3 flex items-center justify-between">
            <div class="flex items-center gap-2 text-sm text-purple-800">
                <i class="ti ti-checks"></i>
                <span><strong id="bulk-count">0</strong> book(s) selected</span>
            </div>
            <div class="flex items-center gap-2">
                <select id="bulk-action" class="border border-purple-300 rounded-lg px-3 py-1.5 text-sm bg-white">
                    <option value="">Choose action...</option>
                    <option value="approve">✅ Approve</option>
                    <option value="reject">❌ Reject</option>
                    <option value="feature">⭐ Feature</option>
                    <option value="unfeature">☆ Unfeature</option>
                    <option value="delete">🗑️ Delete</option>
                </select>
                <button type="button" onclick="runBulkAction()"
                        class="bg-purple-600 text-white px-4 py-1.5 rounded-lg hover:bg-purple-700 text-sm font-medium">
                    Apply
                </button>
                <button type="button" onclick="clearBulkSelection()"
                        class="text-purple-700 hover:underline text-sm">
                    Cancel
                </button>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[900px]">
                <thead class="bg-gray-50 border-b">
                    <tr>
                        <th class="px-4 py-3 text-left w-10">
                            <input type="checkbox" id="select-all" onchange="toggleSelectAll(this)"
                                   class="w-4 h-4 text-purple-600 rounded border-gray-300">
                        </th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Book</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Category</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Price</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Subscription</th>
                        <th class="px-4 py-3 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">Status</th>
                        <th class="px-4 py-3 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($books as $book)
                        @php
                            $hasSubscription = (float) ($book->subscription_price ?? 0) > 0;
                        @endphp
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-4 py-3">
                                <input type="checkbox" class="book-checkbox w-4 h-4 text-purple-600 rounded border-gray-300"
                                       value="{{ $book->id }}" onchange="updateBulkBar()">
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($book->cover_image)
                                        <img src="{{ url('media/' . $book->cover_image) }}" alt="{{ $book->title }}"
                                             class="w-10 h-14 object-cover rounded shadow-sm">
                                    @else
                                        <div class="w-10 h-14 bg-gray-200 rounded flex items-center justify-center">
                                            <i class="ti ti-book text-gray-400"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-medium text-gray-800 text-sm truncate max-w-[220px]">{{ $book->title }}</p>
                                        <p class="text-xs text-gray-500 truncate max-w-[220px]">
                                            by {{ $book->author ?? 'N/A' }}
                                        </p>
                                        <p class="text-[10px] text-gray-400 mt-0.5">ID: #{{ $book->id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                @if($book->category)
                                    <span class="inline-block bg-purple-50 text-purple-700 text-xs px-2 py-0.5 rounded-full">
                                        {{ Str::limit($book->category, 22) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">—</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($book->is_paid)
                                    <span class="text-amber-600 font-semibold">TSh {{ number_format($book->price, 0) }}</span>
                                @else
                                    <span class="text-green-600 font-semibold">FREE</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($hasSubscription)
                                    <div class="flex flex-col">
                                        <span class="text-purple-700 font-semibold text-sm">
                                            TSh {{ number_format($book->subscription_price, 0) }}<span class="text-xs font-normal text-gray-500">/mo</span>
                                        </span>
                                        <span class="text-[10px] text-gray-500">
                                            Uploader gets {{ number_format($book->subscription_commission_percent ?? 0, 0) }}%
                                        </span>
                                    </div>
                                @else
                                    <span class="text-gray-400 text-xs">— not subscribable</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap items-center gap-1">
                                    @if($book->status === 'approved')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Approved
                                        </span>
                                    @elseif($book->status === 'pending')
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-yellow-500"></span> Pending
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Rejected
                                        </span>
                                    @endif

                                    @if($book->is_featured)
                                        <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-yellow-50 text-yellow-700 border border-yellow-200">
                                            ⭐ Featured
                                        </span>
                                    @endif
                                    @if($book->is_trending)
                                        <span class="inline-flex items-center gap-0.5 px-1.5 py-0.5 rounded-full text-[10px] font-medium bg-orange-50 text-orange-700 border border-orange-200">
                                            🔥 Trending
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-1">
                                    <a href="{{ route('super-admin.books.show', $book) }}"
                                       class="p-1.5 rounded-lg text-blue-600 hover:bg-blue-50 transition" title="View">
                                        <i class="ti ti-eye"></i>
                                    </a>
                                    <a href="{{ route('super-admin.books.edit', $book) }}"
                                       class="p-1.5 rounded-lg text-purple-600 hover:bg-purple-50 transition" title="Edit">
                                        <i class="ti ti-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('super-admin.books.toggle-status', $book) }}" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="p-1.5 rounded-lg transition {{ $book->status === 'approved' ? 'text-red-600 hover:bg-red-50' : 'text-green-600 hover:bg-green-50' }}"
                                                title="{{ $book->status === 'approved' ? 'Reject' : 'Approve' }}">
                                            <i class="ti ti-{{ $book->status === 'approved' ? 'ban' : 'check' }}"></i>
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('super-admin.books.destroy', $book) }}" class="inline"
                                          onsubmit="return confirm('Delete {{ addslashes($book->title) }} permanently?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-1.5 rounded-lg text-red-600 hover:bg-red-50 transition" title="Delete">
                                            <i class="ti ti-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-16 text-center">
                                <div class="w-20 h-20 mx-auto mb-4 bg-gradient-to-br from-purple-100 to-pink-100 rounded-full flex items-center justify-center">
                                    <i class="ti ti-books text-4xl text-purple-400"></i>
                                </div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-1">No books found</h3>
                                <p class="text-sm text-gray-500 mb-4">
                                    @if(request()->hasAny(['search', 'status', 'price_type', 'category']) && (request('search') || (request('status') && request('status') !== 'all') || (request('price_type') && request('price_type') !== 'all') || (request('category') && request('category') !== 'all')))
                                        No books match your filters. Try clearing them.
                                    @else
                                        Add your first book to start building the library.
                                    @endif
                                </p>
                                <a href="{{ route('super-admin.books.create') }}"
                                   class="inline-flex items-center gap-2 bg-gradient-to-r from-purple-600 to-pink-600 text-white px-5 py-2.5 rounded-xl hover:shadow-lg transition">
                                    <i class="ti ti-plus"></i> Add First Book
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
            <div class="px-4 py-3 border-t bg-gray-50">
                {{ $books->withQueryString()->links() }}
            </div>
        @endif
    </div>
</div>

<script>
    // ==========================================
    // BULK SELECTION
    // ==========================================
    function toggleSelectAll(master) {
        document.querySelectorAll('.book-checkbox').forEach(cb => cb.checked = master.checked);
        updateBulkBar();
    }

    function updateBulkBar() {
        const checked = document.querySelectorAll('.book-checkbox:checked');
        const bar = document.getElementById('bulk-bar');
        const countEl = document.getElementById('bulk-count');
        const master = document.getElementById('select-all');

        if (checked.length > 0) {
            bar.classList.remove('hidden');
            countEl.textContent = checked.length;
        } else {
            bar.classList.add('hidden');
        }

        // Update master checkbox state
        const all = document.querySelectorAll('.book-checkbox');
        master.checked = all.length > 0 && checked.length === all.length;
        master.indeterminate = checked.length > 0 && checked.length < all.length;
    }

    function clearBulkSelection() {
        document.querySelectorAll('.book-checkbox').forEach(cb => cb.checked = false);
        document.getElementById('select-all').checked = false;
        document.getElementById('select-all').indeterminate = false;
        updateBulkBar();
    }

    function runBulkAction() {
        const action = document.getElementById('bulk-action').value;
        const ids = Array.from(document.querySelectorAll('.book-checkbox:checked')).map(cb => cb.value);

        if (!action) {
            alert('Please choose an action first.');
            return;
        }
        if (ids.length === 0) {
            alert('No books selected.');
            return;
        }

        const confirmMessages = {
            'delete': `Delete ${ids.length} selected book(s) permanently? This cannot be undone.`,
            'approve': `Approve ${ids.length} selected book(s)?`,
            'reject': `Reject ${ids.length} selected book(s)?`,
            'feature': `Mark ${ids.length} selected book(s) as featured?`,
            'unfeature': `Remove featured mark from ${ids.length} selected book(s)?`,
        };
        if (!confirm(confirmMessages[action] || `Apply "${action}" to ${ids.length} book(s)?`)) return;

        fetch('{{ route('super-admin.books.bulk-action') }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json',
            },
            body: JSON.stringify({ action: action, ids: ids })
        })
        .then(async res => {
            const text = await res.text();
            try { return JSON.parse(text); }
            catch (e) { throw new Error('Server error: ' + text.substring(0, 200)); }
        })
        .then(data => {
            if (data.success) {
                alert(data.message || 'Action completed.');
                window.location.reload();
            } else {
                alert(data.message || 'Something went wrong.');
            }
        })
        .catch(err => {
            alert('Error: ' + err.message);
        });
    }
</script>
@endsection