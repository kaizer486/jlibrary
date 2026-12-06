<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Note extends Model
{
    protected $fillable = [
        'institution_id', 'instructor_id', 'title', 'description',
        'subject', 'file_path', 'file_name', 'file_type', 'file_size', 'downloads',
    ];

    protected $casts = [
        'file_size' => 'integer',
        'downloads' => 'integer',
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