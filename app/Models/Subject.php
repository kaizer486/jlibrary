<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Subject extends Model
{
    protected $fillable = [
        'institution_id', 'programme_id', 'name', 'code',
        'year_of_study', 'semester', 'credits', 'description', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'year_of_study' => 'integer',
        'credits' => 'integer',
    ];

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function programme(): BelongsTo
    {
        return $this->belongsTo(Programme::class);
    }

    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'subject_instructor')->withTimestamps();
    }

    public function notePlacements(): HasMany
    {
        return $this->hasMany(NotePlacement::class);
    }
}