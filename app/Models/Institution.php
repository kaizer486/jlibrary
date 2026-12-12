<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Institution extends Model
{
    use SoftDeletes;

    protected $table = 'institutions';

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($institution) {
            if (empty($institution->slug)) {
                $slug = Str::slug($institution->name);

                $originalSlug = $slug;
                $counter = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }

                $institution->slug = $slug;
            }
        });

        static::updating(function ($institution) {
            if ($institution->isDirty('name') && empty($institution->slug)) {
                $slug = Str::slug($institution->name);

                $originalSlug = $slug;
                $counter = 1;
                while (static::where('slug', $slug)->where('id', '!=', $institution->id)->exists()) {
                    $slug = $originalSlug . '-' . $counter;
                    $counter++;
                }

                $institution->slug = $slug;
            }
        });

                // Permanently lock institution_code once a student has logged in with it.
        static::updating(function ($institution) {
            if ($institution->isDirty('institution_code') && $institution->getOriginal('institution_code')) {
                $hasLoggedInStudent = \App\Models\User::where('institution_id', $institution->id)
                    ->whereNotNull('last_active_at')
                    ->whereHas('roles', fn ($q) => $q->where('name', 'user'))
                    ->exists();

                if ($hasLoggedInStudent) {
                    throw new \RuntimeException(
                        'Institution code cannot be changed — a student has already logged in with it.'
                    );
                }
            }
        });
    }

    protected $fillable = [
        'name', 'slug', 'institution_code','email', 'phone', 'address', 'city', 'region',
        'postal_code', 'country', 'logo', 'website', 'type', 'status',
        'subscription_tier', 'subscription_status', 'subscription_expires_at', 'max_users',
        'max_books', 'settings', 'metadata', 'approved_by', 'approved_at',
        'is_featured', 'is_verified', 'views_count', 'institution_id',
        'reminder_30_sent_at',
        'reminder_15_sent_at',
        'reminder_7_sent_at',
        'reminder_3_sent_at',
        'reminder_1_sent_at',
        'reminder_expired_sent_at',
    ];

    protected $casts = [
        'settings' => 'array',
        'metadata' => 'array',
        'subscription_expires_at' => 'datetime',
        'approved_at' => 'datetime',
        'is_featured' => 'boolean',
        'is_verified' => 'boolean',
        'views_count' => 'integer',
        'reminder_30_sent_at' => 'datetime',
        'reminder_15_sent_at' => 'datetime',
        'reminder_7_sent_at' => 'datetime',
        'reminder_3_sent_at' => 'datetime',
        'reminder_1_sent_at' => 'datetime',
        'reminder_expired_sent_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    protected $appends = [
        'logo_url', 'type_label', 'status_label', 'subscription_label',
        'total_users', 'total_books',
    ];

    protected ?array $subscriptionStateCache = null;

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function wallet()
    {
        return $this->hasOne(InstitutionWallet::class);
    }

    public function programmes()
    {
        return $this->hasMany(\App\Models\Programme::class);
    }

    public function subjects()
    {
        return $this->hasMany(\App\Models\Subject::class);
    }

        public function usesProgrammeHierarchy(): bool
    {
        return in_array($this->type, ['university', 'college'], true);
    }

    public function createWallet()
    {
        if ($this->wallet) {
            return $this->wallet;
        }

        return $this->wallet()->create([
            'balance' => 0,
            'total_deposited' => 0,
            'total_withdrawn' => 0,
        ]);
    }

    public function withdrawalRequests()
    {
        return $this->hasMany(WithdrawalRequest::class);
    }

    public function subscriptions(): MorphMany
    {
        return $this->morphMany(Subscription::class, 'subscribable');
    }

    public function activeSubscription()
    {
        return $this->hasOne(Subscription::class, 'subscribable_id')
            ->where('subscribable_type', Institution::class)
            ->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('ends_at')
                      ->orWhere('ends_at', '>', now());
            })
            ->latest();
    }

    public function subscriptionHistory()
    {
        return $this->morphMany(Subscription::class, 'subscribable')
            ->orderBy('created_at', 'desc');
    }

    public function latestSubscription()
    {
        return $this->morphOne(Subscription::class, 'subscribable')->latest();
    }

    public function books()
    {
        try {
            return $this->hasMany(Book::class);
        } catch (\Exception $e) {
            return $this->hasMany(Book::class)->whereRaw('1=0');
        }
    }

        public function notes()
    {
        return $this->hasMany(\App\Models\Note::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function shelves()
    {
        return $this->hasMany(Shelf::class);
    }


      public function admins()
    {
        return $this->users()->wherePivotIn('role', ['institution_admin', 'admin']);
    }

    public function librarians()
    {
        return $this->users()->where('role', 'librarian');
    }

    // ==========================================
    // OWNER RELATIONSHIP (NEW)
    // ==========================================

    /**
     * Get the owner (founder) user of this institution.
     */
    public function owner(): ?User
    {
        $pivot = DB::table('institution_members')
            ->where('institution_id', $this->id)
            ->where('is_owner', true)
            ->first();

        return $pivot ? User::find($pivot->user_id) : null;
    }

    /**
     * Get the owner pivot row, if any.
     */
    public function ownerPivot()
    {
        return DB::table('institution_members')
            ->where('institution_id', $this->id)
            ->where('is_owner', true)
            ->first();
    }

    /**
     * Set a user as the owner of this institution (clears previous owner).
     * Admin-only operation — enforce authorization in the caller.
     */
   public function setOwner(User $user): void
    {
        DB::transaction(function () use ($user) {
            DB::table('institution_members')
                ->where('institution_id', $this->id)
                ->update(['is_owner' => false, 'updated_at' => now()]);

            DB::table('institution_members')
                ->where('institution_id', $this->id)
                ->where('user_id', $user->id)
                ->update([
                    'is_owner' => true,
                    'role' => 'institution_admin',
                    'updated_at' => now(),
                ]);
        });

        $user->is_institution_admin = true;
        if ((int) $user->institution_id === (int) $this->id) {
            $user->role = 'institution_admin';
            $user->syncRoles(['institution_admin']);
        }
        $user->save();
    }


    /**
     * Ensure the institution has an owner. Used at creation time.
     * If a user is provided, they become owner. Otherwise, first admin becomes owner.
     */
    public function ensureOwner(?User $preferredOwner = null): void
    {
        if ($this->ownerPivot()) {
            return;
        }

        $target = $preferredOwner;

        if (!$target) {
            $firstAdminPivot = DB::table('institution_members')
                ->where('institution_id', $this->id)
                ->whereIn('role', ['institution_admin', 'admin'])
                ->orderBy('id')
                ->first();

            if ($firstAdminPivot) {
                $target = User::find($firstAdminPivot->user_id);
            }
        }

        if ($target && $target->isMemberOf($this->id)) {
            $this->setOwner($target);
        }
    }

    // ==========================================
    // SUBSCRIPTION STATE
    // ==========================================

    public function getSubscriptionState(): array
    {
        if ($this->subscriptionStateCache !== null) {
            return $this->subscriptionStateCache;
        }

        $active = Subscription::forInstitution($this->id)
            ->active()
            ->orderByDesc('ends_at')
            ->first();

        if ($active) {
            return $this->subscriptionStateCache = [
                'state' => 'active',
                'days'  => $active->ends_at ? $active->daysRemaining() : null,
                'plan'  => $active->plan,
            ];
        }

        $legacy = $this->subscription_tier
            && $this->subscription_tier !== 'free'
            && $this->subscription_expires_at;

        if ($legacy && $this->subscription_expires_at->isFuture()) {
            return $this->subscriptionStateCache = [
                'state' => 'active',
                'days'  => (int) ceil(($this->subscription_expires_at->getTimestamp() - time()) / 86400),
                'plan'  => $this->subscription_tier,
            ];
        }

        $pending = Subscription::forInstitution($this->id)
            ->where('status', 'pending')
            ->whereHas('payments', fn ($q) => $q
                ->where('status', 'pending')
                ->whereNotNull('transaction_reference')
                ->where('created_at', '>=', now()->subDay()))
            ->exists();

        if ($pending) {
            return $this->subscriptionStateCache = ['state' => 'pending', 'days' => 0, 'plan' => null];
        }

        $expired = ($legacy && $this->subscription_expires_at->isPast())
            || Subscription::forInstitution($this->id)->expired()->exists();

        if ($expired) {
            return $this->subscriptionStateCache = ['state' => 'expired', 'days' => 0, 'plan' => null];
        }

        return $this->subscriptionStateCache = ['state' => 'none', 'days' => 0, 'plan' => null];
    }

    public function forgetSubscriptionState(): void
    {
        $this->subscriptionStateCache = null;
    }

    // ==========================================
    // SUBSCRIPTION METHODS
    // ==========================================

    public function hasActiveSubscription(): bool
    {
        return $this->getSubscriptionState()['state'] === 'active';
    }

    public function getSubscriptionDaysLeft(): int
    {
        $state = $this->getSubscriptionState();
        return $state['state'] === 'active' ? (int) ($state['days'] ?? 0) : 0;
    }

    public function getPlanLabel(): string
    {
        if ($this->subscription_tier) {
            return match($this->subscription_tier) {
                'basic' => '📘 Basic',
                'premium' => '📚 Premium',
                'enterprise' => '🏢 Enterprise',
                'free' => '🆓 Free',
                default => '📘 ' . ucfirst($this->subscription_tier),
            };
        }

        $subscription = $this->activeSubscription;

        if ($subscription) {
            return match($subscription->plan) {
                'basic' => '📘 Basic',
                'premium' => '📚 Premium',
                'enterprise' => '🏢 Enterprise',
                'free' => '🆓 Free',
                default => '📘 ' . ucfirst($subscription->plan),
            };
        }

        return '🆓 Free';
    }

    public function getSubscriptionStatusColor(): string
    {
        $daysLeft = $this->getSubscriptionDaysLeft();

        if ($daysLeft <= 0) return 'red';
        if ($daysLeft <= 7) return 'red';
        if ($daysLeft <= 30) return 'yellow';
        if ($daysLeft <= 60) return 'orange';
        return 'green';
    }

    public function getSubscriptionStatusLabel(): string
    {
        $state = $this->getSubscriptionState()['state'];

        if ($state === 'expired') return '🔴 Expired';
        if ($state === 'pending') return '⏳ Payment pending';
        if ($state === 'none') return '⚠️ No Active Subscription';

        $daysLeft = $this->getSubscriptionDaysLeft();

        if ($daysLeft <= 0) return '🔴 Expired';
        if ($daysLeft <= 7) return "🔴 Expires in {$daysLeft} days";
        if ($daysLeft <= 30) return "🟡 Expires in {$daysLeft} days";
        if ($daysLeft <= 60) return "🟠 Expires in {$daysLeft} days";
        return "✅ Active ({$daysLeft} days left)";
    }

    public function isSubscriptionActive(): bool
    {
        return $this->hasActiveSubscription();
    }

    public function getDaysLeft(): int
    {
        return $this->getSubscriptionDaysLeft();
    }

    public function getSubscriptionProgress(): int
    {
        $subscription = $this->activeSubscription;

        if ($subscription && $subscription->starts_at && $subscription->ends_at) {
            return $this->percentBetween(
                $subscription->starts_at->getTimestamp(),
                $subscription->ends_at->getTimestamp()
            );
        }

        if ($this->subscription_expires_at) {
            $start = ($this->created_at ?? now()->subDays(30))->getTimestamp();
            return $this->percentBetween($start, $this->subscription_expires_at->getTimestamp());
        }

        return 0;
    }

    private function percentBetween(int $start, int $end): int
    {
        if ($end <= $start) return 0;
        return (int) min(100, max(0, round((time() - $start) / ($end - $start) * 100)));
    }

    public function getActiveSubscription()
    {
        return $this->activeSubscription;
    }

    public function getSubscriptionHistory()
    {
        return $this->subscriptions()->orderBy('created_at', 'desc')->get();
    }

    public function canAddUser(): bool
    {
        if (!$this->max_users) return true;
        return $this->users()->count() < $this->max_users;
    }

    public function getAvailableUserSlots(): int
    {
        if (!$this->max_users) return PHP_INT_MAX;
        return max(0, $this->max_users - $this->users()->count());
    }

    public function canAddBook(): bool
    {
        if (!$this->max_books) return true;
        return $this->books()->count() < $this->max_books;
    }

    public function getAvailableBookSlots(): int
    {
        if (!$this->max_books) return PHP_INT_MAX;
        return max(0, $this->max_books - $this->books()->count());
    }

    public function getCachedTotalUsers()
    {
        return Cache::remember("institution_{$this->id}_users_count", 3600, function () {
            return $this->users()->count();
        });
    }

    public function getCachedTotalBooks()
    {
        return Cache::remember("institution_{$this->id}_books_count", 3600, function () {
            return $this->books()->count();
        });
    }

    public function clearCache(): void
    {
        Cache::forget("institution_{$this->id}_users_count");
        Cache::forget("institution_{$this->id}_books_count");
        Cache::forget("institution_{$this->id}_stats");
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    // ==========================================
    // STATUS METHODS
    // ==========================================

    public function isApproved(): bool { return $this->status === 'approved'; }
    public function isPending(): bool { return $this->status === 'pending'; }
    public function isSuspended(): bool { return $this->status === 'suspended'; }
    public function isActive(): bool { return $this->isApproved() && !$this->isSuspended(); }
    public function isFeatured(): bool { return $this->is_featured ?? false; }
    public function isVerified(): bool { return $this->is_verified ?? false; }

    // ==========================================
    // JOIN METHOD CHECKS
    // ==========================================

    public function requiresApproval(): bool
    {
        return in_array($this->type, ['school', 'college', 'university']);
    }

    public function allowsFreeJoin(): bool
    {
        return !$this->requiresApproval();
    }

    public function getJoinTypeLabelAttribute(): string
    {
        return $this->requiresApproval() ? '🛡️ Requires Approval' : '✅ Instant Join';
    }

    public function getJoinButtonTextAttribute(): string
    {
        return $this->requiresApproval() ? 'Request to Join' : 'Join Now (Free)';
    }

    public function getJoinButtonColorAttribute(): string
    {
        return $this->requiresApproval()
            ? 'bg-gradient-to-r from-purple-600 to-pink-600'
            : 'bg-gradient-to-r from-emerald-600 to-emerald-500';
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopeApproved($query) { return $query->where('status', 'approved'); }
    public function scopePending($query) { return $query->where('status', 'pending'); }
    public function scopeSuspended($query) { return $query->where('status', 'suspended'); }
    public function scopeActive($query) { return $query->where('status', 'approved'); }
    public function scopeFeatured($query) { return $query->where('is_featured', true); }
    public function scopeVerified($query) { return $query->where('is_verified', true); }

    public function scopeSearch($query, $search)
    {
        if (empty($search)) return $query;

        return $query->where(function($q) use ($search) {
            $q->where('name', 'LIKE', "%{$search}%")
              ->orWhere('email', 'LIKE', "%{$search}%")
              ->orWhere('city', 'LIKE', "%{$search}%")
              ->orWhere('region', 'LIKE', "%{$search}%");
        });
    }

    public function scopeOfType($query, $type)
    {
        return $type ? $query->where('type', $type) : $query;
    }

    public function scopeOfStatus($query, $status)
    {
        return $status ? $query->where('status', $status) : $query;
    }

    public function scopeSortBy($query, $sort)
    {
        switch ($sort) {
            case 'newest': return $query->latest();
            case 'oldest': return $query->oldest();
            case 'name_asc': return $query->orderBy('name');
            case 'name_desc': return $query->orderBy('name', 'desc');
            case 'most_members': return $query->withCount('users')->orderBy('users_count', 'desc');
            case 'most_books': return $query->withCount('books')->orderBy('books_count', 'desc');
            default: return $query->latest();
        }
    }

    // ==========================================
    // ACCESSORS
    // ==========================================

    public function getLogoUrlAttribute()
    {
        return $this->logo ? Storage::url($this->logo) : null;
    }

    public function getTypeLabelAttribute(): string
    {
        return match($this->type) {
            'school' => '🏫 School',
            'college' => '🎓 College',
            'university' => '🏛️ University',
            'library' => '📚 Library',
            'bookstore' => '📖 Bookstore',
            'publisher' => '📰 Publisher',
            'research_center' => '🔬 Research Center',
            default => '🏢 Other'
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match($this->status) {
            'approved' => '✅ Approved',
            'pending' => '⏳ Pending',
            'suspended' => '⚠️ Suspended',
            'inactive' => '❌ Inactive',
            default => '❓ Unknown'
        };
    }

    public function getSubscriptionLabelAttribute(): string
    {
        return $this->getPlanLabel();
    }

    public function getTotalUsersAttribute()
    {
        return $this->users()->count();
    }

    public function getTotalBooksAttribute()
    {
        return $this->books()->count();
    }

    // ==========================================
    // STATS
    // ==========================================

    public function getStats(): array
    {
        return [
            'total_members' => $this->users()->count(),
            'total_books' => $this->books()->count(),
            'total_admins' => $this->admins()->count(),
            'total_librarians' => $this->librarians()->count(),
            'wallet_balance' => $this->wallet?->balance ?? 0,
            'pending_withdrawals' => $this->withdrawalRequests()->where('status', 'pending')->sum('amount'),
            'pending_join_requests' => \App\Models\JoinRequest::where('institution_id', $this->id)->where('status', 'pending')->count(),
            'subscription_active' => $this->hasActiveSubscription(),
            'subscription_days_left' => $this->getSubscriptionDaysLeft(),
            'subscription_plan' => $this->getPlanLabel(),
            'subscription_progress' => $this->getSubscriptionProgress(),
        ];
    }
        /**
     * Is the institution_code locked (student has logged in)?
     */
    public function isCodeLocked(): bool
    {
        return \App\Models\User::where('institution_id', $this->id)
            ->whereNotNull('last_active_at')
            ->whereHas('roles', fn ($q) => $q->where('name', 'user'))
            ->exists();
    }

    /**
     * Format for display: "S0979 - St. Mary's School"
     */
    public function getDisplayCodeAttribute(): string
    {
        return $this->institution_code
            ? $this->institution_code . ' — ' . $this->name
            : $this->name;
    }
}