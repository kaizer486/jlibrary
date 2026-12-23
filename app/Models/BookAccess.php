<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;


class BookAccess extends Model
{
    protected $table = 'book_access';

    protected $fillable = [
        'user_id',
        'book_id',
        'pin',
        'payment_id',
        'subscription_id',
        'type',
        'failed_attempts',
        'locked_until',
        'expires_at',
        'current_device_token',
    ];

    protected $casts = [
        'locked_until' => 'datetime',
        'expires_at'   => 'datetime',
        'subscription_id' => 'integer',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(Payment::class);
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null && $this->locked_until->isFuture();
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }

    public function isValid(): bool
    {
        return !$this->isLocked() && !$this->isExpired();
    }
    
    public function subscription(): \Illuminate\Database\Eloquent\Relations\BelongsTo
{
    return $this->belongsTo(Subscription::class);
}
}