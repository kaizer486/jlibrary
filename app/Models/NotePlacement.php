<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NotePlacement extends Model
{
    protected $fillable = [
        'note_id', 'programme_id', 'subject_id', 'year_of_study', 'semester',
    ];

    protected $casts = [
        'year_of_study' => 'integer',
    ];

    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function getYearLabelAttribute(): string
    {
        return 'Year ' . $this->year_of_study;
    }

    public function getSemesterLabelAttribute(): string
    {
        return 'Semester ' . $this->semester;
    }
}