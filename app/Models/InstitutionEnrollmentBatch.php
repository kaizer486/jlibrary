<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InstitutionEnrollmentBatch extends Model
{
    protected $fillable = [
        'institution_id', 'uploaded_by', 'role', 'position',
        'original_filename', 'total_rows', 'created_count',
        'skipped_count', 'failed_count',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function rows(): HasMany
    {
        return $this->hasMany(InstitutionEnrollmentRow::class, 'batch_id');
    }
}