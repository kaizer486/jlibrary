<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\InstitutionCreationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class InstitutionRequestController extends Controller
{
    /**
     * Display a listing of institution creation requests.
     */
    public function index(Request $request)
{
    $query = InstitutionCreationRequest::with(['user'])->whereHas('user');

    // Filter by status
    if ($request->filled('status') && $request->status !== 'all') {
        $query->where('status', $request->status);
    }

    // Search by name or user email
    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhereHas('user', function($q2) use ($search) {
                  $q2->where('email', 'LIKE', "%{$search}%")
                     ->orWhere('full_name', 'LIKE', "%{$search}%");
              });
        });
    }

    $requests = $query->latest()->paginate(15)->appends($request->query());

    $stats = [
        'total' => InstitutionCreationRequest::whereHas('user')->count(),
        'pending' => InstitutionCreationRequest::whereHas('user')->where('status', 'pending')->count(),
        'approved' => InstitutionCreationRequest::whereHas('user')->where('status', 'approved')->count(),
        'rejected' => InstitutionCreationRequest::whereHas('user')->where('status', 'rejected')->count(),
    ];

    return view('super-admin.institution-requests.index', compact('requests', 'stats'));
}

    /**
     * Display a specific institution creation request.
     */
    public function show($id)
    {
        $request = InstitutionCreationRequest::with(['user'])->findOrFail($id);

        return view('super-admin.institution-requests.show', compact('request'));
    }

 
   /**
 * Approve an institution creation request.
 */
public function approve(Request $request, $id)
{
    $creationRequest = InstitutionCreationRequest::with(['user'])->findOrFail($id);

    if ($creationRequest->status !== 'pending') {
        return redirect()->back()->with('error', 'This request has already been processed.');
    }

    if (!$creationRequest->user) {
        return redirect()->back()->with('error', 'User not found for this request.');
    }

    if (empty($creationRequest->institution_code)) {
        return redirect()->back()->with('error', 'This request has no institution code. Ask the user to resubmit.');
    }

    if (Institution::where('institution_code', strtoupper($creationRequest->institution_code))->exists()) {
        return redirect()->back()->with('error', "The code '{$creationRequest->institution_code}' is already in use. Ask the user to resubmit with a different code.");
    }

    $requester = $creationRequest->user;

    if (empty($creationRequest->email)) {
        $creationRequest->email = $requester->email;
        $creationRequest->save();
    }

    // Capture $institution from the closure
    $institution = null;

    DB::transaction(function () use ($creationRequest, $requester, &$institution) {
        $institution = Institution::create([
            'name' => $creationRequest->name,
            'institution_code' => strtoupper($creationRequest->institution_code),
            'slug' => \Str::slug($creationRequest->name) . '-' . uniqid(),
            'email' => $creationRequest->email,
            'phone' => $creationRequest->phone,
            'city' => $creationRequest->city,
            'region' => $creationRequest->region,
            'address' => $creationRequest->address,
            'type' => $creationRequest->type,
            'website' => $creationRequest->website,
            'max_users' => $creationRequest->max_users ?? 100,
            'max_books' => $creationRequest->max_books ?? 1000,
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        $institution->createWallet();

        $requester->update([
            'role' => 'institution_admin',
            'is_institution_admin' => true,
            'institution_id' => $institution->id,
        ]);

        $requester->institutions()->syncWithoutDetaching([
            $institution->id => [
                'role' => 'institution_admin',
                'status' => 'active',
                'joined_at' => now(),
                'is_owner' => true,
            ],
        ]);

        DB::table('institution_members')
            ->where('user_id', $requester->id)
            ->where('institution_id', $institution->id)
            ->update(['is_owner' => true, 'role' => 'institution_admin']);

        $requester->syncRoles(['institution_admin']);

        $creationRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);
    });

    // Outside the transaction — temp password + email + popup
    if ($institution) {
        $tempPassword = \App\Services\TempPasswordService::generate(8);
        $requester->password = \Illuminate\Support\Facades\Hash::make($tempPassword);
        $requester->must_change_password = true;
        $requester->save();

        $emailSent = false;
        $emailError = null;

        try {
            \Illuminate\Support\Facades\Mail::to($requester->email)
                ->send(new \App\Mail\InstitutionAccessMail($requester, $institution, 'request_approved', $tempPassword));
            $emailSent = true;
        } catch (\Throwable $e) {
            $emailError = $e->getMessage();
            \Illuminate\Support\Facades\Log::error('Institution approval email failed', [
                'institution_id' => $institution->id,
                'requester_id' => $requester->id,
                'error' => $emailError,
            ]);
        }

        // Flash popup data
        $nameParts = $requester->loginNameParts();
        $loginFormat = $institution->institution_code . '/' . ($nameParts['first'] ?? '') . '/' . ($nameParts['last'] ?? '');

        session()->flash('institution_admin_promotion', [
            'user_id' => $requester->id,
            'user_name' => $requester->full_name,
            'user_email' => $requester->email,
            'institution_name' => $institution->name,
            'institution_code' => $institution->institution_code,
            'login_format' => $loginFormat,
            'temporary_password' => $tempPassword,
            'email_sent' => $emailSent,
            'email_error' => $emailError,
        ]);
    }

    return redirect()->route('super-admin.institution-requests.index')
        ->with('success', "Institution '{$creationRequest->name}' has been created. {$requester->full_name} is now the institution owner.");
}   
    /**
     * Reject an institution creation request.
     */
    public function reject(Request $request, $id)
    {
        $creationRequest = InstitutionCreationRequest::findOrFail($id);

        if ($creationRequest->status !== 'pending') {
            return redirect()->back()
                ->with('error', 'This request has already been processed.');
        }

        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        // Delete document if exists
        if ($creationRequest->document_path) {
            Storage::disk('public')->delete($creationRequest->document_path);
        }

        $creationRequest->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'approved_by' => auth()->id(),
            'approved_at' => now(),
        ]);

        return redirect()->route('super-admin.institution-requests.index')
            ->with('success', 'Institution creation request has been rejected.');
    }

    /**
     * Download supporting document.
     */
    public function download($id)
    {
        $creationRequest = InstitutionCreationRequest::findOrFail($id);

        if (!$creationRequest->document_path) {
            abort(404, 'No document found.');
        }

        $path = storage_path('app/public/' . $creationRequest->document_path);

        if (!file_exists($path)) {
            abort(404, 'Document not found.');
        }

        return response()->download($path);
    }

/**
 * Delete an institution creation request.
 * - Blocks deletion of "approved" requests (institution already exists).
 * - Deletes the uploaded document (if any) from storage.
 * - Soft-deletes the row (model uses SoftDeletes).
 */
public function destroy($id)
{
    $request = \App\Models\InstitutionCreationRequest::findOrFail($id);

    if (!empty($request->document_path)) {
        $disk = \Illuminate\Support\Facades\Storage::disk('public');
        if ($disk->exists($request->document_path)) {
            $disk->delete($request->document_path);
        }
    }

    $name = $request->name;
    $request->delete(); // soft delete

    return redirect()
        ->route('super-admin.institution-requests.index')
        ->with('success', "Request \"{$name}\" deleted successfully.");
}
}