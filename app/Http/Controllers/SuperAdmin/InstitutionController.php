<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\Notification;

class InstitutionController extends Controller
{
    public function index(Request $request)
    {
        $query = Institution::query();
        
        // Search
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }
        
        // Filter by status
        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }
        
        // Filter by type
        if ($request->type && $request->type !== 'all') {
            $query->where('type', $request->type);
        }
        
        $institutions = $query->withCount('users')->latest()->paginate(15);
        
        // Stats
        $totalInstitutions = Institution::count();
        $pendingInstitutions = Institution::where('status', 'pending')->count();
        $approvedInstitutions = Institution::where('status', 'approved')->count();
        $suspendedInstitutions = Institution::where('status', 'suspended')->count();
        
        return view('super-admin.institutions.index', compact(
            'institutions', 'totalInstitutions', 'pendingInstitutions', 
            'approvedInstitutions', 'suspendedInstitutions'
        ));
    }
    
    public function create()
    {
        return view('super-admin.institutions.create');
    }
    
/**
 * Activate subscription for institution (Super Admin override)
 */
public function activateSubscription(Request $request, Institution $institution)
{
    $request->validate([
        'plan' => 'required|in:basic,premium,enterprise',
        'period' => 'required|in:monthly,quarterly,semi_annual,annual',
        'payment_method' => 'required|in:mpesa,tigopesa,halopesa,pesapal,bank',
        'amount_paid' => 'required|numeric|min:0',
    ]);
    
    $amount = $this->calculateAmount($request->plan, $request->period);
    $endDate = $this->calculateExpiry(now(), $request->period);
    
    DB::transaction(function () use ($institution, $request, $amount, $endDate) {
        // Cancel existing subscriptions
        $institution->subscriptions()->update(['status' => 'cancelled']);
        
        // Create new subscription
        $subscription = Subscription::create([
            'subscribable_type' => Institution::class,
            'subscribable_id' => $institution->id,
            'institution_id' => $institution->id,
            'plan' => $request->plan,
            'amount' => $request->amount_paid,
            'status' => 'active',
            'payment_status' => 'paid',
            'payment_method' => $request->payment_method,
            'starts_at' => now(),
            'ends_at' => $endDate,
            'auto_renew' => false,
            'transaction_reference' => 'ADMIN-' . Str::random(12),
        ]);
        
        // Update institution
        $institution->update([
            'subscription_tier' => $request->plan,
            'subscription_expires_at' => $endDate,
            'subscription_status' => 'active',
            'subscription_price_paid' => $request->amount_paid,
            'subscription_payment_method' => $request->payment_method,
        ]);
    });
    
    return redirect()->route('super-admin.institutions.show', $institution)
        ->with('success', 'Subscription activated successfully!');
}

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:institutions',
            'email' => 'required|email|unique:institutions',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'region' => 'nullable|string',
            'type' => 'required|in:school,college,university,library,bookstore,publisher,research_center,other',
            'website' => 'nullable|url',
            'status' => 'required|in:pending,approved,suspended,inactive',
            'subscription_tier' => 'required|in:basic,premium,enterprise',
            'max_users' => 'nullable|integer|min:1',
            'max_books' => 'nullable|integer|min:1',
        ]);
        
        $institution = Institution::create([
            'name' => $request->name,
            'slug' => Str::slug($request->name) . '-' . uniqid(),
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'region' => $request->region,
            'type' => $request->type,
            'website' => $request->website,
            'status' => $request->status,
            'subscription_tier' => $request->subscription_tier,
            'max_users' => $request->max_users ?? 100,
            'max_books' => $request->max_books ?? 1000,
            'approved_by' => auth()->id(),
            'approved_at' => $request->status === 'approved' ? now() : null,
        ]);
        
              // Create wallet for institution
        $institution->createWallet();

        // ⬇️ NEW BLOCK — Option A: form-supplied owner
        if ($request->filled('owner_id')) {
            $owner = User::find($request->owner_id);
            if ($owner) {
                $owner->addToInstitution($institution->id, 'admin');
                $institution->ensureOwner($owner);
            }
        }
        // ⬇️ NEW BLOCK — Option B: super admin becomes owner (uncomment if this is what you want)
        // elseif (auth()->user()) {
        //     auth()->user()->addToInstitution($institution->id, 'admin');
        //     $institution->ensureOwner(auth()->user());
        // }

        return redirect()->route('super-admin.institutions.index')->with('success', 'Institution created successfully!');}
    
    public function show(Institution $institution)
    {
        $institution->load(['users', 'books', 'approvedBy']);
        $institution->loadCount(['users', 'books']);
        
        return view('super-admin.institutions.show', compact('institution'));
    }
    
    public function edit(Institution $institution)
    {
        return view('super-admin.institutions.edit', compact('institution'));
    }
    
    public function update(Request $request, Institution $institution)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:institutions,name,' . $institution->id,
            'email' => 'required|email|unique:institutions,email,' . $institution->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'city' => 'nullable|string',
            'region' => 'nullable|string',
            'type' => 'required|in:school,college,university,library,bookstore,publisher,research_center,other',
            'website' => 'nullable|url',
            'status' => 'required|in:pending,approved,suspended,inactive',
            'subscription_tier' => 'required|in:basic,premium,enterprise',
            'max_users' => 'nullable|integer|min:1',
            'max_books' => 'nullable|integer|min:1',
        ]);
        
        $institution->update([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'address' => $request->address,
            'city' => $request->city,
            'region' => $request->region,
            'type' => $request->type,
            'website' => $request->website,
            'status' => $request->status,
            'subscription_tier' => $request->subscription_tier,
            'max_users' => $request->max_users ?? 100,
            'max_books' => $request->max_books ?? 1000,
            'approved_by' => $request->status === 'approved' ? auth()->id() : $institution->approved_by,
            'approved_at' => $request->status === 'approved' ? now() : $institution->approved_at,
        ]);
        
        return redirect()->route('super-admin.institutions.index')->with('success', 'Institution updated successfully!');
    }
    
 public function destroy(Institution $institution)
{
    $institutionId   = $institution->id;
    $institutionName = $institution->name;

    // -------------------------------------------------------------
    // PRE-FLIGHT CHECKS  (Q1 = A: block if real money is involved)
    // -------------------------------------------------------------
    $pendingWithdrawals = $institution->withdrawalRequests()
        ->where('status', 'pending')
        ->count();

    if ($pendingWithdrawals > 0) {
        return redirect()->back()->with(
            'error',
            "Cannot delete \"{$institutionName}\": {$pendingWithdrawals} pending withdrawal request(s). Resolve them first."
        );
    }

    // Financial records with NOT NULL institution_id — block if any exist
    $blockers = [
        'payment_transactions' => DB::table('payment_transactions')->where('institution_id', $institutionId)->count(),
        'library_payments'     => DB::table('library_payments')->where('institution_id', $institutionId)->count(),
        'bookshop_orders'      => DB::table('bookshop_orders')->where('institution_id', $institutionId)->count(),
    ];

    $blocking = array_filter($blockers, fn($c) => $c > 0);

    if (!empty($blocking)) {
        $list = collect($blocking)
            ->map(fn($c, $t) => "{$t}: {$c}")
            ->implode(', ');

        return redirect()->back()->with(
            'error',
            "Cannot delete \"{$institutionName}\": financial records exist ({$list}). Refund / archive / resolve them first."
        );
    }

    // -------------------------------------------------------------
    // SNAPSHOT before deleting — needed for notifications & logging
    // -------------------------------------------------------------
    $bookIds = $institution->books()->pluck('id')->toArray();

    $affectedUserIds = collect()
        // (a) members of the institution
        ->merge(
            \App\Models\User::where('institution_id', $institutionId)->pluck('id')
        )
        // (c) users with pending orders on these books
        ->merge(
            !empty($bookIds)
                ? DB::table('orders')
                    ->whereIn('book_id', $bookIds)
                    ->where('status', 'pending')
                    ->pluck('user_id')
                : collect()
        )
        // (d) users with active borrowings / borrow_requests on these books
        ->merge(
            !empty($bookIds)
                ? DB::table('borrowings')
                    ->whereIn('book_id', $bookIds)
                    ->pluck('user_id')
                : collect()
        )
        ->merge(
            !empty($bookIds)
                ? DB::table('borrow_requests')
                    ->whereIn('book_id', $bookIds)
                    ->pluck('user_id')
                : collect()
        )
        ->filter()
        ->unique()
        ->values();

    // -------------------------------------------------------------
    // TRANSACTION
    // -------------------------------------------------------------
    try {
        $deletedCounts = [];

        DB::transaction(function () use (
            $institution, $institutionId, $institutionName,
            $bookIds, $affectedUserIds, &$deletedCounts
        ) {
            // 1. Cancel pending orders on the institution's books
            if (!empty($bookIds)) {
                $deletedCounts['orders_cancelled'] = DB::table('orders')
                    ->whereIn('book_id', $bookIds)
                    ->whereIn('status', ['pending', 'processing'])
                    ->update([
                        'status'         => 'cancelled',
                        'institution_id' => null,
                        'notes'          => DB::raw("CONCAT(COALESCE(notes,''), ' | Institution deleted: {$institutionName}')"),
                        'updated_at'     => now(),
                    ]);

                // Detach remaining orders (history stays, no longer tied to institution)
                DB::table('orders')
                    ->where('institution_id', $institutionId)
                    ->update(['institution_id' => null, 'updated_at' => now()]);

                // 2. Delete bookshop listings for these books (part of "wherever stored")
                $deletedCounts['bookshop_books'] = DB::table('bookshop_books')
                    ->where('institution_id', $institutionId)
                    ->delete();

                // 3. Delete borrowings & borrow_requests on these books
                $deletedCounts['borrowings'] = DB::table('borrowings')
                    ->whereIn('book_id', $bookIds)
                    ->delete();

                $deletedCounts['borrow_requests'] = DB::table('borrow_requests')
                    ->whereIn('book_id', $bookIds)
                    ->delete();
            }

            // 4. Detach nullable references (keep rows, just unlink institution)
            DB::table('payments')->where('institution_id', $institutionId)
                ->update(['institution_id' => null, 'updated_at' => now()]);
            DB::table('marketplace_listings')->where('institution_id', $institutionId)
                ->update(['institution_id' => null, 'updated_at' => now()]);
            DB::table('quizzes')->where('institution_id', $institutionId)
                ->update(['institution_id' => null, 'updated_at' => now()]);
            DB::table('quotes')->where('institution_id', $institutionId)
                ->update(['institution_id' => null, 'updated_at' => now()]);
            DB::table('certificates')->where('institution_id', $institutionId)
                ->update(['institution_id' => null, 'updated_at' => now()]);

            // 5. Delete institution's books
            $deletedCounts['books'] = $institution->books()->delete();

            // 6. Delete other direct children
            $deletedCounts['shelves']                 = $institution->shelves()->delete();
            $deletedCounts['institution_members']     = DB::table('institution_members')->where('institution_id', $institutionId)->delete();
            $deletedCounts['join_requests']           = DB::table('join_requests')->where('institution_id', $institutionId)->delete();
            $deletedCounts['role_change_requests']    = DB::table('role_change_requests')->where('institution_id', $institutionId)->delete();
            $deletedCounts['library_locations']       = DB::table('library_locations')->where('institution_id', $institutionId)->delete();
            $deletedCounts['subscriptions']           = $institution->subscriptions()->delete();
            $deletedCounts['withdrawal_requests']     = $institution->withdrawalRequests()->delete();

            // 7. Wallet (delete row, and any related transaction rows via institution_id)
            $deletedCounts['institution_wallets']     = DB::table('institution_wallets')->where('institution_id', $institutionId)->delete();

            // 8. Detach users — they survive as normal platform users
            $detachedUsers = \App\Models\User::where('institution_id', $institutionId)
                ->update([
                    'institution_id'        => null,
                    'is_institution_admin'  => false,
                    'updated_at'            => now(),
                ]);
            $deletedCounts['users_detached'] = $detachedUsers;

            // 9. Notifications — before force-delete so we can reference name
            if ($affectedUserIds->isNotEmpty()) {
                $now  = now();
                $rows = $affectedUserIds->map(fn($uid) => [
                    'user_id'    => $uid,
                    'type'       => 'institution_deleted',
                    'title'      => 'Institution Removed',
                    'message'    => "The institution \"{$institutionName}\" has been removed from the platform. Books and pending orders related to it are no longer available. Your account is unaffected — you can join another institution anytime.",
                    'link'       => route('discover.institutions'),
                    'data'       => json_encode([
                        'institution_id'   => $institutionId,
                        'institution_name' => $institutionName,
                    ]),
                    'is_read'    => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ])->toArray();

                // Chunk to avoid huge single insert
                foreach (array_chunk($rows, 500) as $chunk) {
                    DB::table('notifications')->insert($chunk);
                }
                $deletedCounts['notifications_sent'] = count($rows);
            }

            // 10. Finally — permanent delete of institution
            $institution->forceDelete();
        });

        // Audit log
        Log::warning('Super admin permanently deleted institution', [
            'admin_id'         => auth()->id(),
            'institution_id'   => $institutionId,
            'institution_name' => $institutionName,
            'counts'           => $deletedCounts,
            'at'               => now()->toIso8601String(),
        ]);

        return redirect()
            ->route('super-admin.institutions.index')
            ->with(
                'success',
                "Institution \"{$institutionName}\" deleted. " .
                "{$deletedCounts['users_detached']} user(s) detached and notified. " .
                "{$deletedCounts['books']} book(s) removed. " .
                "(" . ($deletedCounts['orders_cancelled'] ?? 0) . " order(s) cancelled.)"
            );

    } catch (\Throwable $e) {
        Log::error('Failed to delete institution', [
            'institution_id' => $institutionId,
            'error'          => $e->getMessage(),
            'trace'          => $e->getTraceAsString(),
        ]);

        return redirect()->back()
            ->with('error', 'Deletion failed: ' . $e->getMessage());
    }
}
    
    public function approve(Institution $institution)
    {
        $institution->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
        
        return redirect()->back()->with('success', 'Institution approved successfully!');
    }
    
    public function suspend(Institution $institution)
    {
        $institution->update([
            'status' => 'suspended',
        ]);
        
        return redirect()->back()->with('success', 'Institution suspended successfully!');
    }
    
    public function reject(Institution $institution)
    {
        $institution->update([
            'status' => 'rejected',
        ]);
        
        return redirect()->back()->with('success', 'Institution rejected.');
    }
}