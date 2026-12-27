<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use App\Models\Notification;

class InstitutionController extends Controller
{
    public function index(Request $request)
    {
        $query = Institution::query();

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('institution_code', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('city', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->status && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->type && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $institutions = $query->withCount('users')->latest()->paginate(15);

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
            $institution->subscriptions()->update(['status' => 'cancelled']);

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
        'institution_code' => 'required|string|min:3|max:10|regex:/^[A-Za-z0-9]+$/|unique:institutions,institution_code',
        'email' => 'required|email|unique:institutions',
        'owner_id' => 'required|exists:users,id',
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'city' => 'nullable|string',
        'region' => 'nullable|string',
        'type' => 'required|in:school,college,university,library,bookstore',
        'website' => 'nullable|url',
        'status' => 'required|in:pending,approved,suspended,inactive',
        'subscription_tier' => 'required|in:basic,premium,enterprise',
        'max_users' => 'nullable|integer|min:1',
        'max_books' => 'nullable|integer|min:1',
    ]);

    $institution = Institution::create([
        'name' => $request->name,
        'slug' => Str::slug($request->name) . '-' . uniqid(),
        'institution_code' => strtoupper($request->institution_code),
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

    $institution->createWallet();

    // Attach the designated owner. Since owner_id is required, this always runs.
    $owner = User::find($request->owner_id);

    if ($owner) {
        // Ensure they have the correct role
        $owner->update([
            'role' => 'institution_admin',
            'is_institution_admin' => true,
        ]);

        // Create pivot + set as owner
        $owner->addToInstitution($institution->id, 'institution_admin');
        $institution->ensureOwner($owner);

        // Sync Spatie role
        $owner->syncRoles(['institution_admin']);
    }

    // Generate temp password + force change
    $tempPassword = \App\Services\TempPasswordService::generate(8);
    $owner->password = \Illuminate\Support\Facades\Hash::make($tempPassword);
    $owner->must_change_password = true;
    $owner->save();

    $emailSent = false;
    $emailError = null;

    try {
        \Illuminate\Support\Facades\Mail::to($owner->email)
            ->send(new \App\Mail\InstitutionAccessMail($owner, $institution, 'owner_assigned', $tempPassword));
        $emailSent = true;
    } catch (\Throwable $e) {
        $emailError = $e->getMessage();
        \Illuminate\Support\Facades\Log::error('Institution owner email failed', [
            'institution_id' => $institution->id,
            'owner_id' => $owner->id ?? null,
            'error' => $emailError,
        ]);
    }

    // Flash popup data — SA sees it on the next page load
    if ($owner) {
        $nameParts = $owner->loginNameParts();
        $loginFormat = $institution->institution_code . '/' . ($nameParts['first'] ?? '') . '/' . ($nameParts['last'] ?? '');

        session()->flash('institution_admin_promotion', [
            'user_id' => $owner->id,
            'user_name' => $owner->full_name,
            'user_email' => $owner->email,
            'institution_name' => $institution->name,
            'institution_code' => $institution->institution_code,
            'login_format' => $loginFormat,
            'temporary_password' => $tempPassword,
            'email_sent' => $emailSent,
            'email_error' => $emailError,
        ]);
    }

    return redirect()->route('super-admin.institutions.index')
        ->with('success', 'Institution created successfully!');
}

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
        'name' => [
            'required', 'string', 'max:255',
            Rule::unique('institutions', 'name')->ignore($institution->id),
        ],
        'institution_code' => [
            'required', 'string', 'min:3', 'max:10', 'regex:/^[A-Za-z0-9]+$/',
            Rule::unique('institutions', 'institution_code')->ignore($institution->id),
        ],
        'book_code_prefix' => [
            'nullable', 'string', 'min:2', 'max:16', 'regex:/^[A-Za-z0-9]+$/',
        ],
        'email' => [
            'required', 'email',
            Rule::unique('institutions', 'email')->ignore($institution->id),
        ],
        'phone' => 'nullable|string|max:20',
        'address' => 'nullable|string',
        'city' => 'nullable|string',
        'region' => 'nullable|string',
        'type' => 'required|in:school,college,university,library,bookstore',
        'website' => 'nullable|url',
        'status' => 'required|in:pending,approved,suspended,inactive',
        'subscription_tier' => 'required|in:basic,premium,enterprise',
        'max_users' => 'nullable|integer|min:1',
        'max_books' => 'nullable|integer|min:1',
    ]);

    $data = [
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
        'book_code_prefix' => $request->filled('book_code_prefix')
            ? strtoupper(trim($request->book_code_prefix))
            : null,
    ];

    if (!$institution->isCodeLocked()) {
        $data['institution_code'] = strtoupper($request->institution_code);
    }

    $institution->update($data);

    return redirect()->route('super-admin.institutions.index')
        ->with('success', 'Institution updated successfully!');
}
    public function destroy(Institution $institution)
    {
        $institutionId   = $institution->id;
        $institutionName = $institution->name;

        $pendingWithdrawals = $institution->withdrawalRequests()
            ->where('status', 'pending')
            ->count();

        if ($pendingWithdrawals > 0) {
            return redirect()->back()->with(
                'error',
                "Cannot delete \"{$institutionName}\": {$pendingWithdrawals} pending withdrawal request(s). Resolve them first."
            );
        }

        $blockers = [
            'payment_transactions' => DB::table('payment_transactions')->where('institution_id', $institutionId)->count(),
            'library_payments'     => DB::table('library_payments')->where('institution_id', $institutionId)->count(),
            'bookshop_orders'      => DB::table('bookshop_orders')->where('institution_id', $institutionId)->count(),
        ];

        $blocking = array_filter($blockers, fn ($c) => $c > 0);

        if (!empty($blocking)) {
            $list = collect($blocking)
                ->map(fn ($c, $t) => "{$t}: {$c}")
                ->implode(', ');

            return redirect()->back()->with(
                'error',
                "Cannot delete \"{$institutionName}\": financial records exist ({$list}). Refund / archive / resolve them first."
            );
        }

        $bookIds = $institution->books()->pluck('id')->toArray();

        $affectedUserIds = collect()
            ->merge(
                \App\Models\User::where('institution_id', $institutionId)->pluck('id')
            )
            ->merge(
                !empty($bookIds)
                    ? DB::table('orders')
                        ->whereIn('book_id', $bookIds)
                        ->where('status', 'pending')
                        ->pluck('user_id')
                    : collect()
            )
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

        try {
            $deletedCounts = [];

            DB::transaction(function () use (
                $institution, $institutionId, $institutionName,
                $bookIds, $affectedUserIds, &$deletedCounts
            ) {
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

                    DB::table('orders')
                        ->where('institution_id', $institutionId)
                        ->update(['institution_id' => null, 'updated_at' => now()]);

                    $deletedCounts['bookshop_books'] = DB::table('bookshop_books')
                        ->where('institution_id', $institutionId)
                        ->delete();

                    $deletedCounts['borrowings'] = DB::table('borrowings')
                        ->whereIn('book_id', $bookIds)
                        ->delete();

                    $deletedCounts['borrow_requests'] = DB::table('borrow_requests')
                        ->whereIn('book_id', $bookIds)
                        ->delete();
                }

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

                $deletedCounts['books'] = $institution->books()->delete();

                $deletedCounts['shelves']                 = $institution->shelves()->delete();
                $deletedCounts['institution_members']     = DB::table('institution_members')->where('institution_id', $institutionId)->delete();
                $deletedCounts['join_requests']           = DB::table('join_requests')->where('institution_id', $institutionId)->delete();
                $deletedCounts['role_change_requests']    = DB::table('role_change_requests')->where('institution_id', $institutionId)->delete();
                $deletedCounts['library_locations']       = DB::table('library_locations')->where('institution_id', $institutionId)->delete();
                $deletedCounts['subscriptions']           = $institution->subscriptions()->delete();
                $deletedCounts['withdrawal_requests']     = $institution->withdrawalRequests()->delete();

                $deletedCounts['institution_wallets']     = DB::table('institution_wallets')->where('institution_id', $institutionId)->delete();

                $detachedUsers = \App\Models\User::where('institution_id', $institutionId)
                    ->update([
                        'institution_id'        => null,
                        'is_institution_admin'  => false,
                        'updated_at'            => now(),
                    ]);
                $deletedCounts['users_detached'] = $detachedUsers;

                if ($affectedUserIds->isNotEmpty()) {
                    $now  = now();
                    $rows = $affectedUserIds->map(fn ($uid) => [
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

                    foreach (array_chunk($rows, 500) as $chunk) {
                        DB::table('notifications')->insert($chunk);
                    }
                    $deletedCounts['notifications_sent'] = count($rows);
                }

                $institution->forceDelete();
            });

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
        $institution->update(['status' => 'suspended']);

        return redirect()->back()->with('success', 'Institution suspended successfully!');
    }

    public function reject(Institution $institution)
    {
        $institution->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Institution rejected.');
    }
}