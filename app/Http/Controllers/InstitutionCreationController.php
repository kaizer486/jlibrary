<?php

namespace App\Http\Controllers;

use App\Models\InstitutionCreationRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class InstitutionCreationController extends Controller
{
    /**
     * Show the request creation form.
     */
    public function create()
    {
        // Check if user already has a pending request
        $pendingRequest = InstitutionCreationRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->first();

        if ($pendingRequest) {
            return redirect()->route('institution.my-requests')
                ->with('info', 'You already have a pending institution creation request.');
        }

        return view('institution.requests.create');
    }

    /**
     * Store a new institution creation request.
     */
   public function store(Request $request)
{
    // Check if user already has a pending request
    $pendingRequest = InstitutionCreationRequest::where('user_id', auth()->id())
        ->where('status', 'pending')
        ->first();

    if ($pendingRequest) {
        return redirect()->route('institution.my-requests')
            ->with('error', 'You already have a pending request.');
    }

    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'institution_code' => 'required|string|min:3|max:10|regex:/^[A-Za-z0-9]+$/|unique:institutions,institution_code',
        'type' => 'required|string|in:school,college,university,library,bookstore',
        'email' => 'required|email|max:255',
        'phone' => 'required|string|max:50',
        'city' => 'required|string|max:255',
        'region' => 'required|string|max:255',
        'address' => 'required|string|max:500',
        'description' => 'required|string|min:20|max:1000',
        'website' => 'nullable|url|max:255',
        'motivation' => 'required|string|min:20|max:1000',
        'document' => 'required|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:10240',
        'max_users' => 'nullable|integer|min:1',
        'max_books' => 'nullable|integer|min:1',
    ], [
        'name.required' => 'Please enter the institution name.',
        'institution_code.required' => 'Please enter a permanent institution code.',
        'institution_code.min' => 'Institution code must be at least 3 characters.',
        'institution_code.max' => 'Institution code must be no more than 10 characters.',
        'institution_code.regex' => 'Institution code can only contain letters and numbers.',
        'institution_code.unique' => 'This institution code is already in use. Please choose a different one.',
        'type.required' => 'Please select the institution type.',
        'type.in' => 'Please select a valid institution type.',
        'email.required' => 'Please enter the contact email.',
        'email.email' => 'Please enter a valid email address.',
        'phone.required' => 'Please enter the phone number.',
        'city.required' => 'Please enter the city.',
        'region.required' => 'Please enter the region or state.',
        'address.required' => 'Please enter the address.',
        'description.required' => 'Please describe your institution.',
        'description.min' => 'Description must be at least 20 characters.',
        'motivation.required' => 'Please explain your motivation.',
        'motivation.min' => 'Motivation must be at least 20 characters.',
        'document.required' => 'Please upload a supporting document.',
        'document.mimes' => 'Document must be PDF, Word, or image file.',
        'document.max' => 'Document size must not exceed 10MB.',
        'max_users.integer' => 'Max users must be a whole number.',
        'max_books.integer' => 'Max books must be a whole number.',
    ]);

    // Handle document upload
    $documentPath = null;
    if ($request->hasFile('document')) {
        $documentPath = $request->file('document')->store('institution-requests/documents', 'public');
    }

    $creationRequest = InstitutionCreationRequest::create([
        'user_id' => auth()->id(),
        'name' => $validated['name'],
        'institution_code' => strtoupper($validated['institution_code']),
        'type' => $validated['type'],
        'email' => $validated['email'],
        'phone' => $validated['phone'],
        'city' => $validated['city'],
        'region' => $validated['region'],
        'address' => $validated['address'],
        'description' => $validated['description'],
        'website' => $validated['website'] ?? null,
        'motivation' => $validated['motivation'],
        'max_users' => $validated['max_users'] ?? null,
        'max_books' => $validated['max_books'] ?? null,
        'document_path' => $documentPath,
        'status' => 'pending',
    ]);

    return redirect()->route('institution.my-requests')
        ->with('success', 'Your institution creation request has been submitted successfully! Please wait for approval.');
}
    /**
     * Display user's requests.
     */
    public function myRequests()
    {
        $requests = InstitutionCreationRequest::where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('institution.requests.my-requests', compact('requests'));
    }

    /**
     * Display a specific request.
     */
    public function show($id)
    {
        $request = InstitutionCreationRequest::where('user_id', auth()->id())
            ->findOrFail($id);

        return view('institution.requests.show', compact('request'));
    }

    /**
     * Cancel a pending request.
     */
    public function cancel($id)
    {
        $request = InstitutionCreationRequest::where('user_id', auth()->id())
            ->where('status', 'pending')
            ->findOrFail($id);

        // Delete document if exists
        if ($request->document_path) {
            Storage::disk('public')->delete($request->document_path);
        }

        $request->delete();

        return redirect()->route('institution.my-requests')
            ->with('success', 'Your request has been cancelled.');
    }
}