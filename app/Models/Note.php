<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Note extends Model
{
    protected $fillable = [
        'institution_id', 'instructor_id', 'publish_batch_id', 'title', 'description',
        'subject', 'academic_year', 'material_type', 'topic', 'references',
        'status', 'published_at', 'allow_downloads',
        'file_path', 'file_name', 'file_type', 'file_size', 'downloads',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'downloads' => 'integer',
        'allow_downloads' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }

    public function files(): HasMany
    {
        return $this->hasMany(NoteFile::class);
    }

    public function placements(): HasMany
    {
        return $this->hasMany(NotePlacement::class);
    }

    /**
     * The file to use for display in legacy single-file contexts.
     * Prefers note_files; falls back to the legacy notes columns.
     */
    public function primaryFile(): ?NoteFile
    {
        if ($this->relationLoaded('files')) {
            return $this->files->first();
        }

        $first = $this->files()->first();
        if ($first) return $first;

        if ($this->file_path) {
            return new NoteFile([
                'note_id'   => $this->id,
                'file_path' => $this->file_path,
                'file_name' => $this->file_name ?? basename($this->file_path),
                'file_type' => $this->file_type ?? 'file',
                'file_size' => $this->file_size ?? 0,
                'downloads' => $this->downloads ?? 0,
            ]);
        }

        return null;
    }

    public function programmes()
    {
        return $this->hasManyThrough(
            Programme::class,
            NotePlacement::class,
            'note_id', 'id', 'id', 'programme_id'
        );
    }

    public function subjects()
    {
        return $this->hasManyThrough(
            Subject::class,
            NotePlacement::class,
            'note_id', 'id', 'id', 'subject_id'
        );
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where(function ($q) {
                         $q->whereNull('published_at')
                           ->orWhere('published_at', '<=', now());
                     });
    }

    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    public function isPublished(): bool
    {
        return $this->status === 'published'
            && (!$this->published_at || $this->published_at->isPast());
    }

    public function getMaterialTypeLabelAttribute(): string
    {
        return match($this->material_type) {
            'lecture_notes'      => 'Lecture Notes',
            'reference'          => 'Reference Materials',
            'past_papers'        => 'Past Examination Papers',
            'assignments'        => 'Assignments',
            'practical_manuals'  => 'Practical Manuals',
            'tutorials'          => 'Tutorials',
            'revision'           => 'Revision Materials',
            'presentations'      => 'Presentations',
            'other'              => 'Other',
            default              => ucfirst(str_replace('_', ' ', $this->material_type)),
        };
    }

    // Legacy accessors — read from primaryFile() first, fall back to columns

    public function getFileSizeHumanAttribute(): string
    {
        $f = $this->primaryFile();
        return $f ? $f->file_size_human : '—';
    }

    public function getFileIconAttribute(): string
    {
        $f = $this->primaryFile();
        return $f ? $f->file_icon : 'ti-file';
    }

    public function getFileColorAttribute(): string
    {
        $f = $this->primaryFile();
        return $f ? $f->file_color : '#6b7280';
    }

        /**
     * Student-facing Notes feed.
     * Shows published notes matching the student's programme + year + semester.
     */
    public function myNotes(Request $request)
    {
        $user        = auth()->user();
        $institution = $user->institution;

        abort_unless($institution, 403, 'You do not belong to any institution.');

        // Enrollment check — must have academic info
        $hasInfo = $institution->usesProgrammeHierarchy()
            ? ($user->programme_id && $user->year_of_study && $user->current_semester)
            : !empty($user->class_level);

        $notes = collect();
        $grouped = collect();

        if ($hasInfo && $institution->usesProgrammeHierarchy()) {
            $notes = \App\Models\Note::query()
                ->where('institution_id', $institution->id)
                ->published()
                ->whereHas('placements', function ($q) use ($user) {
                    $q->where('programme_id', $user->programme_id)
                      ->where('year_of_study', $user->year_of_study)
                      ->where('semester', $user->current_semester);
                })
                ->with(['placements.subject', 'placements.programme', 'instructor', 'files'])
                ->orderByDesc('published_at')
                ->orderBy('topic')
                ->get();

            // Group by subject → topic
            $grouped = $notes->groupBy(function ($note) use ($user) {
                $placement = $note->placements->first(function ($p) use ($user) {
                    return $p->programme_id == $user->programme_id
                        && $p->year_of_study == $user->year_of_study
                        && $p->semester === $user->current_semester;
                });
                $subject = $placement?->subject;
                return $subject ? ($subject->code . ' — ' . $subject->name) : 'General';
            });
        }

        return view('institution.notes.my', compact(
            'institution', 'user', 'notes', 'grouped', 'hasInfo'
        ));
    }

    /**
     * Show a single note (student view).
     */
    public function showStudentNote(\App\Models\Note $note)
    {
        $user        = auth()->user();
        $institution = $user->institution;

        abort_unless($institution && $note->institution_id === $institution->id, 404);
        abort_unless($note->isPublished(), 404);

        // Must match the student's academic placement
        $matches = $note->placements->contains(function ($p) use ($user) {
            return $p->programme_id == $user->programme_id
                && $p->year_of_study == $user->year_of_study
                && $p->semester === $user->current_semester;
        });

        abort_unless($matches, 403, 'This note is not available for your academic group.');

        $note->load(['placements.subject', 'placements.programme', 'instructor', 'files']);

        return view('institution.notes.student-show', compact('note', 'institution'));
    }

    /**
     * Download a note file (student view).
     */
    public function downloadStudentFile(\App\Models\Note $note, int $fileId)
    {
        $user        = auth()->user();
        $institution = $user->institution;

        abort_unless($institution && $note->institution_id === $institution->id, 404);
        abort_unless($note->isPublished(), 404);

        $matches = $note->placements->contains(function ($p) use ($user) {
            return $p->programme_id == $user->programme_id
                && $p->year_of_study == $user->year_of_study
                && $p->semester === $user->current_semester;
        });
        abort_unless($matches, 403);

        $file = $note->files()->findOrFail($fileId);

        if (!\Illuminate\Support\Facades\Storage::disk('public')->exists($file->file_path)) {
            abort(404, 'File not found.');
        }

        $file->increment('downloads');

        return \Illuminate\Support\Facades\Storage::disk('public')->download(
            $file->file_path,
            $file->file_name
        );
    }
}