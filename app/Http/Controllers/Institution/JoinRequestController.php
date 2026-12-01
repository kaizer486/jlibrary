<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\JoinRequest;
use Illuminate\Http\Request;
use App\Helpers\NotificationHelper;

class JoinRequestController extends Controller
{
    public function index(Request $request)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $query = JoinRequest::where('institution_id', $institution->id)
            ->with(['user' => function ($q) {
                $q->withTrashed();
            }]);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('full_name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $requests = $query->latest()->paginate(15)->appends($request->query());

        $stats = [
            'pending'  => JoinRequest::where('institution_id', $institution->id)->where('status', 'pending')->count(),
            'approved' => JoinRequest::where('institution_id', $institution->id)->where('status', 'approved')->count(),
            'rejected' => JoinRequest::where('institution_id', $institution->id)->where('status', 'rejected')->count(),
            'total'    => JoinRequest::where('institution_id', $institution->id)->count(),
        ];

        return view('institution.join-requests.index', compact('requests', 'stats', 'institution'));
    }

    public function show($id)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $joinRequest = JoinRequest::where('institution_id', $institution->id)
            ->with('user')
            ->findOrFail($id);

        return view('institution.join-requests.show', compact('institution', 'joinRequest'));
    }

    /**
     * Approve a join request — FIXED to add user to BOTH pivot and legacy field.
     */
    public function approve($id)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $joinRequest = JoinRequest::where('institution_id', $institution->id)
            ->findOrFail($id);

        if ($joinRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        // Check institution capacity before approving
        if (!$institution->canAddUser()) {
            return redirect()->back()->with('error', 'This institution has reached its maximum member limit.');
        }

        $joinRequest->update([
            'status'      => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        $user = $joinRequest->user;
        if (!$user) {
            return redirect()->back()->with('error', 'The user for this request no longer exists.');
        }

        // ============================================
        // THE FIX: use addToInstitution() to create
        // BOTH the pivot row AND update institution_id
        // ============================================
        $user->addToInstitution($institution->id, 'member');

        // Verify email if not yet verified
        if (is_null($user->email_verified_at)) {
            $user->email_verified_at = now();
            $user->save();
        }

        // Notify the user
        NotificationHelper::send(
            $user->id,
            'join_request_approved',
            '🎉 Welcome to ' . $institution->name,
            "Your request to join {$institution->name} has been approved!",
            ['institution_id' => $institution->id, 'type' => 'join_request_approved']
        );

        return redirect()->route('institution.join-requests.index')
            ->with('success', 'Join request approved! User has been added to the institution.');
    }

    public function reject(Request $request, $id)
    {
        $institution = auth()->user()->institution;

        if (!$institution) {
            abort(403, 'You do not belong to any institution.');
        }

        $joinRequest = JoinRequest::where('institution_id', $institution->id)
            ->findOrFail($id);

        if ($joinRequest->status !== 'pending') {
            return redirect()->back()->with('error', 'This request has already been processed.');
        }

        $data = [
            'status'      => 'rejected',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ];

        if ($request->filled('rejection_reason')) {
            $data['rejection_reason'] = $request->rejection_reason;
        }

        $joinRequest->update($data);

        // Notify the user
        $user = $joinRequest->user;
        if ($user) {
            NotificationHelper::send(
                $user->id,
                'join_request_rejected',
                '❌ Request to join ' . $institution->name . ' was rejected',
                $request->filled('rejection_reason')
                    ? "Reason: {$request->rejection_reason}"
                    : "Your request to join {$institution->name} was rejected.",
                ['institution_id' => $institution->id, 'type' => 'join_request_rejected']
            );
        }

        return redirect()->route('institution.join-requests.index')
            ->with('success', 'Join request rejected.');
    }
}