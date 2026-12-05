<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Arr;

class SubscriptionPlan extends Model
{
    public const PERIOD_LABELS = [
        'monthly'     => 'Monthly',
        'quarterly'   => 'Quarterly (3 months)',
        'semi_annual' => 'Semi-Annual (6 months)',
        'annual'      => 'Annual (12 months)',
    ];

    protected $fillable = [
        'name',
        'slug',
        'description',
        'monthly_price',
        'quarterly_price',
        'semi_annual_price',
        'annual_price',
        'max_users',
        'max_books',
        'features',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'monthly_price'     => 'decimal:2',
        'quarterly_price'   => 'decimal:2',
        'semi_annual_price' => 'decimal:2',
        'annual_price'      => 'decimal:2',
        'max_users'         => 'integer',
        'max_books'         => 'integer',
        'features'          => 'array',
        'is_active'         => 'boolean',
        'sort_order'        => 'integer',
    ];

    /**
     * The limit columns (max_users / max_books, null = unlimited) are the source of truth.
     * For plans that use the keyed "features" JSON, keep the limits inside it in step with
     * the columns on every save, so the two can never disagree.
     */
    protected static function booted(): void
    {
        static::saving(function (SubscriptionPlan $plan) {
            $features = $plan->features;

            if (!is_array($features) || Arr::isList($features)) {
                return; // plain bullet-list shape: nothing to sync
            }

            if ($plan->max_books === null) {
                unset($features['max_books']);
            } else {
                $features['max_books'] = (int) $plan->max_books;
            }

            if ($plan->max_users === null) {
                $features['unlimited_users'] = true;
            } else {
                unset($features['unlimited_users']);
            }

            $plan->features = $features;
        });
    }

    // ==========================================
    // RELATIONSHIPS / SCOPES
    // ==========================================

    /**
     * Subscriptions store the plan slug in the "plan" column.
     */
    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class, 'plan', 'slug');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // ==========================================
    // PRICING
    // ==========================================

    public function getPriceForPeriod(string $period): float
    {
        $monthly = (float) $this->monthly_price;

        return (float) match ($period) {
            'quarterly'   => $this->quarterly_price   ?? $monthly * 3,
            'semi_annual' => $this->semi_annual_price ?? $monthly * 6,
            'annual'      => $this->annual_price      ?? $monthly * 12,
            default       => $monthly,
        };
    }

    /**
     * Real discount (in %) compared with paying monthly, computed from the
     * stored prices so labels can never disagree with the amount charged.
     */
    public function discountPercent(string $period): int
    {
        $months = Subscription::PERIOD_MONTHS[$period] ?? 1;
        $full   = (float) $this->monthly_price * $months;

        if ($months === 1 || $full <= 0) {
            return 0;
        }

        return max(0, (int) round((1 - $this->getPriceForPeriod($period) / $full) * 100));
    }

    public function getPeriodLabel(string $period): string
    {
        return self::PERIOD_LABELS[$period] ?? 'Monthly';
    }

    // ==========================================
    // LIMITS / FEATURES
    // ==========================================

    public function isUnlimitedUsers(): bool
    {
        return is_null($this->max_users);
    }

    public function isUnlimitedBooks(): bool
    {
        return is_null($this->max_books);
    }

    /**
     * Features as a plain list of display strings. Accepts both shapes that
     * exist in the wild: ["Up to 50 members", ...] and ["analytics" => true, ...].
     *
     * @return string[]
     */
    public function featureList(): array
    {
        $features = $this->features;

        if (!is_array($features) || $features === []) {
            return [];
        }

        if (Arr::isList($features)) {
            return array_values(array_filter(array_map('strval', $features)));
        }

        $labels = [
            'analytics'       => '📊 Analytics',
            'download_pdf'    => '📥 Download PDF',
            'multi_user'      => '👥 Multi-user access',
            'unlimited_users' => '♾️ Unlimited users',
            'ai_assistant'    => '🤖 AI assistant',
        ];

        $out = [];
        foreach ($features as $key => $value) {
            if ($value === true && isset($labels[$key])) {
                $out[] = $labels[$key];
            }
        }

        return $out;
    }
}
