<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * One row per payment ATTEMPT.
 *
 *  - invoice_number         = our unique reference, sent to PesaPal as the merchant reference
 *  - transaction_reference  = PesaPal OrderTrackingId (set when the order is submitted)
 *  - notes                  = JSON snapshot of what was bought: {"plan":"basic","period":"monthly"}
 */
class SubscriptionPayment extends Model
{
    protected $table = 'subscription_payments';

    protected $fillable = [
        'subscription_id',
        'invoice_number',
        'amount',
        'currency',
        'status',
        'billing_period_start',
        'billing_period_end',
        'paid_at',
        'payment_method',
        'transaction_reference',
        'notes',
    ];

    protected $casts = [
        'amount'               => 'decimal:2',
        'billing_period_start' => 'date',
        'billing_period_end'   => 'date',
        'paid_at'              => 'datetime',
    ];

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    /**
     * Unique, PesaPal-safe (max 50 chars) reference.
     */
    public static function generateInvoiceNumber(): string
    {
        do {
            $number = 'INV-' . date('ymd') . '-' . Str::upper(Str::random(8));
        } while (static::where('invoice_number', $number)->exists());

        return $number;
    }

    /**
     * Decoded notes (legacy rows with plain-text notes return []).
     */
    public function meta(): array
    {
        $decoded = json_decode((string) $this->notes, true);

        return is_array($decoded) ? $decoded : [];
    }

    public function isPaid(): bool
    {
        return $this->status === 'paid';
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function markAsPaid(?string $reference = null): void
    {
        $this->status = 'paid';
        $this->paid_at = Carbon::now();
        $this->transaction_reference = $reference ?? $this->transaction_reference;
        $this->save();
    }
}
