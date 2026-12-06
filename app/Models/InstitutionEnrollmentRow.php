<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstitutionEnrollmentRow extends Model
{
    protected $fillable = [
        'batch_id', 'email', 'full_name', 'status', 'reason', 'temp_password', 'user_id',
    ];

    public function batch(): BelongsTo
    {
        return $this->belongsTo(InstitutionEnrollmentBatch::class, 'batch_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}