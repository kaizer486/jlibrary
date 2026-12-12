<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Note extends Model
{
      protected $fillable = [
        'institution_id', 'instructor_id', 'title', 'description',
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

    /**
     * Human-readable file size.
     */
    public function getFileSizeHumanAttribute(): string
    {
        $bytes = $this->file_size;
        if ($bytes < 1024) return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 2) . ' MB';
    }

    /**
     * Icon name (Tabler) based on file type.
     */
    public function getFileIconAttribute(): string
    {
        return match ($this->file_type) {
            'pdf' => 'ti-file-type-pdf',
            'doc', 'docx' => 'ti-file-type-doc',
            'ppt', 'pptx' => 'ti-file-type-ppt',
            'xls', 'xlsx' => 'ti-file-type-xls',
            default => 'ti-file',
        };
    }

    public function placements(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\NotePlacement::class);
    }

    public function programmes()
    {
        return $this->hasManyThrough(
            \App\Models\Programme::class,
            \App\Models\NotePlacement::class,
            'note_id', 'id', 'id', 'programme_id'
        );
    }

    public function subjects()
    {
        return $this->hasManyThrough(
            \App\Models\Subject::class,
            \App\Models\NotePlacement::class,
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

    /**
     * Icon color class.
     */
    public function getFileColorAttribute(): string
    {
        return match ($this->file_type) {
            'pdf' => '#dc2626',
            'doc', 'docx' => '#2563eb',
            'ppt', 'pptx' => '#ea580c',
            'xls', 'xlsx' => '#059669',
            default => '#6b7280',
        };
    }
}