<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionEnrollmentRow extends Model
{
    protected $fillable = [
        'batch_id', 'email', 'full_name', 'status', 'reason', 'temp_password', 'user_id',
        'programme_id', 'year_of_study', 'semester', 'class_level',
    ];

    protected $casts = [
        'year_of_study' => 'integer',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(InstitutionEnrollmentBatch::class, 'batch_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function hasAcademicInfo(): bool
    {
        if ($this->class_level) return true;
        return $this->programme_id && $this->year_of_study && $this->semester;
    }

    public function getAcademicSummaryAttribute(): string
    {
        if ($this->class_level) return $this->class_level;
        $parts = [];
        if ($this->programme) $parts[] = $this->programme->code;
        if ($this->year_of_study) $parts[] = 'Year ' . $this->year_of_study;
        if ($this->semester) $parts[] = 'Sem ' . $this->semester;
        return $parts ? implode(' · ', $parts) : '';
    }
}