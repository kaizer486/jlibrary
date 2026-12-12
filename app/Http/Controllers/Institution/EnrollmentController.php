<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use App\Services\InstitutionEnrollmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    public function __construct(private InstitutionEnrollmentService $enrollment) {}

    public function index()
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', \App\Models\User::class);

        $recentBatches = \App\Models\InstitutionEnrollmentBatch::where('institution_id', $institution->id)
            ->with('uploader')
            ->latest()
            ->limit(10)
            ->get();

        return view('institution.enrollment.index', compact('institution', 'recentBatches'));
    }

    public function create(string $role)
    {
        abort_unless(in_array($role, ['instructor', 'user'], true), 404);

        $institution = $this->getAuthInstitution();
        $this->authorize('create', \App\Models\User::class);

        $roleLabel = $role === 'instructor' ? 'Instructor' : 'Student';

        return view('institution.enrollment.create', compact('institution', 'role', 'roleLabel'));
    }

    public function preview(Request $request, string $role)
    {
        abort_unless(in_array($role, ['instructor', 'user'], true), 404);

        $institution = $this->getAuthInstitution();
        $this->authorize('create', \App\Models\User::class);

        $request->validate([
            'csv' => 'required|file|mimes:csv,txt|max:5120',
            'position' => 'nullable|in:teacher,lecturer,professor',
        ]);

        $rows = $this->parseCsv($request->file('csv')->getRealPath());

        if (empty($rows)) {
            return back()->with('error', 'The CSV is empty or malformed. Expected columns: full_name, email');
        }

        session([
            'enrollment_pending' => [
                'role' => $role,
                'position' => $request->position,
                'filename' => $request->file('csv')->getClientOriginalName(),
                'rows' => $rows,
            ],
        ]);

        return view('institution.enrollment.preview', compact('institution', 'role', 'rows'));
    }

    public function commit(Request $request, string $role)
    {
        abort_unless(in_array($role, ['instructor', 'user'], true), 404);

        $institution = $this->getAuthInstitution();
        $this->authorize('create', \App\Models\User::class);

        $pending = session('enrollment_pending');

        if (!$pending || $pending['role'] !== $role) {
            return redirect()->route('institution.enrollment.create', $role)
                ->with('error', 'No pending enrollment found. Please re-upload the CSV.');
        }

        $batch = $this->enrollment->bulkEnroll(
            $institution,
            auth()->user(),
            $pending['rows'],
            $role,
            $pending['position'] ?? null,
            $pending['filename'] ?? null
        );

        session()->forget('enrollment_pending');

        return redirect()->route('institution.enrollment.result', $batch->id);
    }

    public function result(int $batchId)
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', \App\Models\User::class);
        $batch = \App\Models\InstitutionEnrollmentBatch::where('institution_id', $institution->id)
            ->with(['rows.user', 'uploader'])
            ->findOrFail($batchId);

        return view('institution.enrollment.result', compact('institution', 'batch'));
    }

   public function template(string $role)
{
    abort_unless(in_array($role, ['instructor', 'user'], true), 404);

    $institution = $this->getAuthInstitution();
    $this->authorize('create', \App\Models\User::class);

    $usesRegNumbers = in_array($institution->type, ['university', 'college'], true);

    $filename = $role === 'instructor'
        ? 'instructors-template.csv'
        : ($usesRegNumbers ? 'students-template-regnumber.csv' : 'students-template-name.csv');

    return response()->streamDownload(function () use ($role, $usesRegNumbers) {
        $handle = fopen('php://output', 'w');

        if ($role === 'instructor') {
            fputcsv($handle, ['full_name', 'email', 'position']);
            fputcsv($handle, ['John Smith', 'john@example.com', 'lecturer']);
            fputcsv($handle, ['Mary Jones', '', 'teacher']);
        } elseif ($usesRegNumbers) {
            // University/college template — reg number column
            fputcsv($handle, ['full_name', 'email', 'reg_number', 'class_level']);
            fputcsv($handle, ['Jane Doe', 'jane@example.com', '2024/1547', 'Year 1']);
            fputcsv($handle, ['Baraka Samwel', '', '2024/1548', 'Year 1']);
            fputcsv($handle, ['Amina Hassan', '', '2024/1549', 'Year 2']);
            fputcsv($handle, ['full_name', 'email', 'reg_number', 'programme_code', 'current_semester', 'class_level']);
            fputcsv($handle, ['Josiah Nashon', 'josiah@example.com', '2024/1547', 'BSC-CS', 'I', 'Year 1']);

        } else {
            // School/library/bookstore template — name-based
            fputcsv($handle, ['full_name', 'email', 'class_level']);
            fputcsv($handle, ['Jane Doe', 'jane@example.com', 'Form 1']);
            fputcsv($handle, ['Baraka Samwel', '', 'Form 2']);
            fputcsv($handle, ['full_name', 'email', 'current_semester', 'class_level']);
            fputcsv($handle, ['josiah nashon', 'josiah@example.com', 'I', 'Form 1']);
        }

        fclose($handle);
    }, $filename, ['Content-Type' => 'text/csv']);
}
private function parseCsv(string $path): array
{
    $handle = fopen($path, 'r');
    if (!$handle) {
        return [];
    }

    $header = fgetcsv($handle);
    if (!$header) {
        fclose($handle);
        return [];
    }

    $header = array_map(fn ($h) => strtolower(trim($h)), $header);

    $nameIdx     = array_search('full_name', $header);
    $emailIdx    = array_search('email', $header);
    $classIdx    = array_search('class_level', $header);
    $positionIdx = array_search('position', $header);
    $regIdx      = array_search('reg_number', $header);
    $programmeIdx = array_search('programme_code', $header);
$semesterIdx  = array_search('current_semester', $header);

    if ($nameIdx === false) {
        fclose($handle);
        return [];
    }

    $rows = [];
    while (($data = fgetcsv($handle)) !== false) {
        if (count($data) === 1 && trim($data[0]) === '') continue;

        $rows[] = [
            'full_name'   => trim($data[$nameIdx] ?? ''),
            'email'       => $emailIdx !== false ? (trim($data[$emailIdx] ?? '') ?: null) : null,
            'class_level' => $classIdx !== false ? (trim($data[$classIdx] ?? '') ?: null) : null,
            'position'    => $positionIdx !== false ? (trim($data[$positionIdx] ?? '') ?: null) : null,
            'reg_number'  => $regIdx !== false ? (trim($data[$regIdx] ?? '') ?: null) : null,
            'programme_code'   => $programmeIdx !== false ? (trim($data[$programmeIdx] ?? '') ?: null) : null,
'current_semester' => $semesterIdx !== false ? (trim($data[$semesterIdx] ?? '') ?: null) : null,
        ];
    }
    fclose($handle);

    return $rows;
}    

private function getAuthInstitution(): Institution
    {
        $institution = auth()->user()->institution;
        abort_unless($institution, 403, 'You do not belong to any institution.');
        return $institution;
    }
    /**
     * Print a slip for a specific bulk-enrollment batch.
     */
       public function printBatch(int $batchId)
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', \App\Models\User::class);

        $batch = \App\Models\InstitutionEnrollmentBatch::where('institution_id', $institution->id)
            ->with(['rows.user', 'uploader'])
            ->findOrFail($batchId);

        // Only rows that were actually created, and only those with passwords still stored
        $rows = $batch->rows
            ->where('status', 'created')
            ->values()
            ->map(function ($row) {
                // Attach password to the row object for the view
                $row->display_password = $row->temp_password;
                return $row;
            });

        return view('institution.enrollment.print-slip', [
            'institution' => $institution,
            'title' => 'Enrollment Slip — Batch #' . $batch->id,
            'subtitle' => ($batch->role === 'instructor' ? 'Instructors' : 'Students')
                . ' · Uploaded ' . $batch->created_at->format('M d, Y H:i')
                . ' by ' . ($batch->uploader->full_name ?? 'Unknown'),
            'rows' => $rows,
            'passwordSource' => null,
        ]);
    }

    /**
     * Print a slip for one single-enrollment member (from the credentials banner).
     * The temp password is passed in session flash, NOT stored in DB.
     */
    public function printSingle(Request $request)
    {
        $institution = $this->getAuthInstitution();
        $this->authorize('create', \App\Models\User::class);

        $userId = (int) $request->query('user');
        $tempPassword = $request->query('password'); // passed via signed URL — see controller below

        $user = \App\Models\User::where('institution_id', $institution->id)->findOrFail($userId);

        return view('institution.enrollment.print-slip', [
            'institution' => $institution,
            'title' => 'Enrollment Slip — ' . $user->full_name,
            'subtitle' => 'Single enrollment · ' . now()->format('M d, Y H:i'),
            'rows' => collect([(object) [
                'user' => $user,
                'full_name' => $user->full_name,
                'status' => 'created',
            ]]),
            'passwordSource' => $tempPassword,
        ]);
    }

}