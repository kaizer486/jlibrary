<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class InstitutionMemberController extends Controller
{
    public function index(Institution $institution)
    {
        $members = User::where('institution_id', $institution->id)->latest()->paginate(15);
        return view('admin.institutions.members', compact('institution', 'members'));
    }
    
    public function create(Institution $institution)
    {
        return view('admin.institutions.members-create', compact('institution'));
    }
    
    public function store(Request $request, Institution $institution)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:institution_admin,librarian,user',
        ]);
        
        $password = Str::random(10);
        
        $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'password' => Hash::make($password),
            'role' => $request->role,
            'institution_id' => $institution->id,
            'is_institution_admin' => $request->role === 'institution_admin',
            'wallet_balance' => 0,
            'referral_code' => User::generateReferralCode(),
        ]);
        
        return redirect()->route('admin.institutions.members', $institution)
            ->with('success', "Member added! Temporary password: {$password}");
    }
    public function destroy(Institution $institution, User $member)
{
    if ($member->institution_id !== $institution->id) {
        abort(403);
    }

    // Prevent removing the only admin
    if ($member->is_institution_admin || $member->hasRole('institution_admin')) {
        $adminCount = User::where('institution_id', $institution->id)
            ->where(function ($q) {
                $q->where('is_institution_admin', true)
                  ->orWhereHas('roles', fn($rq) => $rq->whereIn('name', ['institution_admin', 'university_admin']));
            })
            ->count();

        if ($adminCount <= 1) {
            return redirect()->back()->with('error', 'Cannot remove the only institution admin.');
        }
    }

    $name = $member->full_name;

    // Detach from institution, do NOT delete the account
    $member->institutions()->detach($institution->id);

    if ($member->institution_id == $institution->id) {
        $member->institution_id = null;
        $member->save();
    }

    if ($member->institutions()->count() === 0) {
        $member->update(['is_institution_admin' => false, 'role' => 'user']);
        $member->syncRoles(['user']);
    } else {
        $member->removeRole('institution_admin');
        $member->removeRole('librarian');
    }

    return redirect()->route('admin.institutions.members', $institution)
        ->with('success', "{$name} removed from this institution. Their account remains active.");
}
}