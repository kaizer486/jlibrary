<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionBook extends Model
{
    protected $table = 'subscription_books';

    protected $fillable = [
        'subscription_id',
        'book_id',
        'pin',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }
}