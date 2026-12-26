<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class Subscription extends Model
{
    /**
     * Billing period => number of months. Single source of truth.
     */
    public const PERIOD_MONTHS = [
        'monthly'     => 1,
        'quarterly'   => 3,
        'semi_annual' => 6,
        'annual'      => 12,
    ];

    protected $table = 'subscriptions';

    protected $fillable = [
        'subscribable_type',
        'subscribable_id',
        'institution_id',
        'plan',
        'amount',
        'status',
        'starts_at',
        'ends_at',
        'cancelled_at',
        'auto_renew',
        'payment_method',
        'payment_status',
        'transaction_reference',
        'mpesa_request_id',
        'mpesa_checkout_request_id',
        'mpesa_response_code',
        'mpesa_response_description',
        'billing_period',
    ];

    protected $casts = [
        'starts_at'    => 'datetime',
        'ends_at'      => 'datetime',
        'cancelled_at' => 'datetime',
        'amount'       => 'decimal:2',
        'auto_renew'   => 'boolean',
    ];

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function subscribable(): MorphTo
    {
        return $this->morphTo();
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SubscriptionPayment::class);
    }

    /**
     * The plan definition this subscription was bought on (matched by slug).
     */
    public function subscriptionPlan(): BelongsTo
    {
        return $this->belongsTo(SubscriptionPlan::class, 'plan', 'slug');
    }

    // ==========================================
    // STATUS CHECKS
    // ==========================================

    public function isActive(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        return !$this->ends_at || $this->ends_at->isFuture();
    }

    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isExpired(): bool
    {
        if ($this->status === 'expired') {
            return true;
        }

        // Only an "active" row whose end date has passed counts as expired.
        // (Cancelled / pending rows keep their own status.)
        return $this->status === 'active' && $this->ends_at && $this->ends_at->isPast();
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Whole days left (rounded up), 0 when expired. Always an int,
     * independent of the installed Carbon version.
     */
    public function daysRemaining(): int
    {
        if (!$this->ends_at) {
            return 0;
        }

        $seconds = $this->ends_at->getTimestamp() - time();

        return $seconds <= 0 ? 0 : (int) ceil($seconds / 86400);
    }

    public function shouldWarnExpiration(): bool
    {
        $daysLeft = $this->daysRemaining();

        return $daysLeft > 0 && $daysLeft <= 7;
    }

    public function getExpirationWarningLevel(): string
    {
        $daysLeft = $this->daysRemaining();

        if ($daysLeft <= 0) return 'none';
        if ($daysLeft <= 1) return 'critical';
        if ($daysLeft <= 3) return 'urgent';
        if ($daysLeft <= 7) return 'warning';

        return 'none';
    }

    public function getPlanLabel(): string
    {
        return match ($this->plan) {
            'basic'      => '📘 Basic',
            'premium'    => '📚 Premium',
            'enterprise' => '🏢 Enterprise',
            'free'       => '🆓 Free',
            default      => '📘 ' . ucfirst((string) $this->plan),
        };
    }

    // ==========================================
    // ACTIONS
    // ==========================================

    /**
     * Calculate an expiry date from now (no month overflow: Jan 31 + 1 month = Feb 28).
     */
    public static function calculateExpiry(string $period): Carbon
    {
        return Carbon::now()->addMonthsNoOverflow(self::PERIOD_MONTHS[$period] ?? 1);
    }

    /**
 * Expiry calculation for the per-book subscription cart.
 * Supports: weekly (7 days), monthly (30 days), yearly (365 days).
 * Falls back to monthly if unknown.
 */
public static function calculateExpiryForPeriod(string $period): \Illuminate\Support\Carbon
{
    return match ($period) {
        'weekly'  => \Illuminate\Support\Carbon::now()->addDays(7),
        'monthly' => \Illuminate\Support\Carbon::now()->addDays(30),
        'yearly'  => \Illuminate\Support\Carbon::now()->addDays(365),
        default   => \Illuminate\Support\Carbon::now()->addDays(30),
    };
}

public function books()
{
    return $this->hasMany(\App\Models\SubscriptionBook::class, 'subscription_id');
}

    /**
     * Activate (used by admins and by the payment flow).
     */
    public function activate(): self
    {
        return $this->applyActivation($this->transaction_reference);
    }

    public function markPaymentSuccess(string $transactionRef): self
    {
        return $this->applyActivation($transactionRef);
    }

protected function applyActivation(?string $reference): self
{
    $this->payment_status = 'paid';
    if ($reference) {
        $this->transaction_reference = $reference;
    }
    $this->status       = 'active';
    $this->starts_at    = Carbon::now();

    // Per-book cart uses weekly/monthly/yearly; plan subs use
    // monthly/quarterly/semi_annual/annual. calculateExpiryForPeriod()
    // handles weekly/monthly/yearly explicitly; fall back to
    // calculateExpiry() for the plan periods.
    $period = $this->billing_period ?? 'monthly';
    $this->ends_at = in_array($period, ['weekly', 'monthly', 'yearly'], true)
        ? self::calculateExpiryForPeriod($period)
        : self::calculateExpiry($period);

    $this->cancelled_at = null;
    $this->save();

    $this->refreshOwner();

    return $this;
}

    /**
     * Add one more billing period on top of the current end date
     * (e.g. a second payment for the same subscription arrives).
     */
   public function extendBy(string $period): self
{
    $base = ($this->ends_at && $this->ends_at->isFuture()) ? $this->ends_at->copy() : Carbon::now();

    if (in_array($period, ['weekly', 'monthly', 'yearly'], true)) {
        $days = ['weekly' => 7, 'monthly' => 30, 'yearly' => 365][$period];
        $this->ends_at = $base->addDays($days);
    } else {
        $this->ends_at = $base->addMonthsNoOverflow(self::PERIOD_MONTHS[$period] ?? 1);
    }

    $this->status = 'active';
    $this->payment_status = 'paid';
    $this->save();

    $this->refreshOwner();

    return $this;
}
    public function cancel(): self
    {
        $wasActive = $this->status === 'active';

        $this->status       = 'cancelled';
        $this->cancelled_at = Carbon::now();
        $this->auto_renew   = false;
        $this->save();

        // Cancelling a pending/failed row must not touch the institution.
        if ($wasActive) {
            $this->refreshOwner();
        }

        return $this;
    }

    public function expire(): self
    {
        $this->status = 'expired';
        $this->save();

        $this->refreshOwner();

        return $this;
    }

    public function markPaymentPending(string $reference, string $method = 'pesapal'): self
    {
        $this->status = 'pending';
        $this->payment_status = 'pending';
        $this->payment_method = $method;
        $this->transaction_reference = $reference;
        $this->save();

        return $this;
    }

    public function markPaymentFailed(string $reason): self
    {
        $this->payment_status = 'failed';
        $this->mpesa_response_description = $reason; // legacy column, still shown by the status page
        $this->status = 'cancelled';
        $this->save();

        return $this;
    }

    // ==========================================
    // OWNER SYNC (the ONLY place that writes tier/expiry to institution / users)
    // ==========================================

    /**
     * Re-compute the owner's tier / expiry / status from the subscriptions table.
     * If another live subscription exists it wins, otherwise the owner drops to "free".
     */
    public function refreshOwner(): void
    {
        $owner = $this->institution ?: $this->subscribable;

        if (!$owner) {
            return;
        }

        $query = static::query()->active()->orderByDesc('ends_at');

        if ($owner instanceof Institution) {
            $query->forInstitution($owner->id);
        } else {
            $query->where('subscribable_type', get_class($owner))
                  ->where('subscribable_id', $owner->id);
        }

        $current = $query->first();

        $tier    = $current?->plan ?? 'free';
        $expires = $current?->ends_at;
        $status  = $current ? 'active' : ($this->status === 'expired' ? 'expired' : 'cancelled');

        if ($owner instanceof Institution) {
            $attributes = [
                'subscription_tier'       => $tier,
                'subscription_expires_at' => $expires,
            ];

            if (self::columnExists('institutions', 'subscription_status')) {
                $attributes['subscription_status'] = $status;
            }

            $owner->forceFill($attributes)->save();

            if (self::columnExists('users', 'subscription_tier')) {
                try {
                    $owner->users()->update([
                        'subscription_tier'       => $tier,
                        'subscription_expires_at' => $expires,
                    ]);
                } catch (\Throwable $e) {
                    Log::warning('Could not sync member subscription tier: ' . $e->getMessage());
                }
            }

            return;
        }

        if ($owner instanceof User && self::columnExists('users', 'subscription_tier')) {
            $owner->forceFill([
                'subscription_tier'       => $tier,
                'subscription_expires_at' => $expires,
            ])->save();
        }
    }

    protected static function columnExists(string $table, string $column): bool
    {
        static $cache = [];

        return $cache["$table.$column"] ??= Schema::hasColumn($table, $column);
    }

    // ==========================================
    // SCOPES
    // ==========================================

    /**
     * Rows that belong to an institution, whether they were written with
     * institution_id or with the polymorphic subscribable_* columns.
     */
    public function scopeForInstitution($query, int $institutionId)
    {
        return $query->where(function ($q) use ($institutionId) {
            $q->where('institution_id', $institutionId)
              ->orWhere(function ($m) use ($institutionId) {
                  $m->where('subscribable_type', Institution::class)
                    ->where('subscribable_id', $institutionId);
              });
        });
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active')
            ->where(function ($q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>', Carbon::now());
            });
    }

    public function scopeExpired($query)
    {
        // Grouped so it can safely be combined with other where() clauses.
        return $query->where(function ($q) {
            $q->where('status', 'expired')
              ->orWhere(function ($m) {
                  $m->where('status', 'active')->where('ends_at', '<=', Carbon::now());
              });
        });
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }
}
