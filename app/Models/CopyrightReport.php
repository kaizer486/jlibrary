<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CopyrightReport extends Model
{
    protected $table = 'copyright_reports';

    public const REASONS = [
        'copyrighted_content'    => 'This book is copyrighted by me or someone I represent and was uploaded without permission.',
        'plagiarism'             => 'This book contains plagiarized content.',
        'unauthorized_upload'    => 'This book was uploaded without the author\'s or publisher\'s permission.',
        'impersonation'          => 'This book impersonates another author or work.',
        'other'                  => 'Other (explain below)',
    ];

    protected $fillable = [
        'book_id',
        'reporter_id',
        'reporter_email',
        'reason',
        'details',
        'status',
        'resolved_by',
        'resolved_at',
        'admin_notes',
    ];

    protected $casts = [
        'resolved_at' => 'datetime',
    ];

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    public function resolver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'resolved_by');
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function getReasonLabelAttribute(): string
    {
        return self::REASONS[$this->reason] ?? ucfirst(str_replace('_', ' ', $this->reason));
    }
}