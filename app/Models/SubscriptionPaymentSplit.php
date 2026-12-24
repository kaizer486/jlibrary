<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SubscriptionPaymentSplit extends Model
{
    protected $table = 'subscription_payment_splits';

    protected $fillable = [
        'subscription_payment_id',
        'subscription_id',
        'book_id',
        'uploader_id',
        'book_amount',
        'uploader_commission_percent',
        'platform_commission_percent',
        'uploader_amount',
        'platform_amount',
        'remainder_amount',
        'uploader_credited_at',
    ];

    protected $casts = [
        'book_amount' => 'decimal:2',
        'uploader_commission_percent' => 'decimal:2',
        'platform_commission_percent' => 'decimal:2',
        'uploader_amount' => 'decimal:2',
        'platform_amount' => 'decimal:2',
        'remainder_amount' => 'decimal:2',
        'uploader_credited_at' => 'datetime',
    ];

    public function payment(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPayment::class, 'subscription_payment_id');
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }
}