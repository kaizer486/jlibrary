<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Payment;
use App\Models\Certificate;
use App\Models\Transaction;
use App\Models\BookshopBook;
use App\Traits\HasXpRewards;
use App\Models\QuizAttempt;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens;
use App\Notifications\CustomResetPasswordNotification;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasRoles, HasXpRewards, SoftDeletes;

    protected $table = 'users';

    protected $fillable = [
        'full_name',
        'email',
        'notify_new_books',
        'email_is_placeholder',
        'must_change_password',
        'password',
        'google_id',
        'role',
        'wallet_balance',
        'avatar',
        'bio',
        'cover_photo',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'github_url',
        'instagram_url',
        'website_url',
        'location',
        'occupation',
        'birth_date',
        'referral_code',
        'referred_by',
        'referral_earnings',
        'institution_id',
        'position',
        'programme_id',
        'year_of_study',
        'class_level',
        'current_semester',
        'reg_number',
        'is_institution_admin',
        'subscription_tier',
        'subscription_expires_at',
        'reminder_30_sent_at',
        'reminder_15_sent_at',
        'reminder_7_sent_at',
        'reminder_3_sent_at',
        'reminder_1_sent_at',
        'reminder_expired_sent_at',
        'author_approved_at',
        'bookseller_approved_at',
        'author_approved_by',
        'bookseller_approved_by',
        'coins',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'wallet_balance' => 'float',
        'birth_date' => 'date',
        'referral_earnings' => 'decimal:2',
        'subscription_expires_at' => 'datetime',
        'reminder_30_sent_at' => 'datetime',
        'reminder_15_sent_at' => 'datetime',
        'reminder_7_sent_at' => 'datetime',
        'reminder_3_sent_at' => 'datetime',
        'reminder_1_sent_at' => 'datetime',
        'reminder_expired_sent_at' => 'datetime',
        'deleted_at' => 'datetime',
        'author_approved_at' => 'datetime',
        'bookseller_approved_at' => 'datetime',
        'is_institution_admin' => 'boolean',
                'email_is_placeholder' => 'boolean',
        'must_change_password' => 'boolean',
        'notify_new_books' => 'boolean',
    ];

    // ==========================================
    // API TOKEN METHODS
    // ==========================================

    public function createApiToken(string $name = 'mobile_app', array $abilities = ['*']): array
    {
        $token = $this->createToken($name, $abilities);
        return [
            'access_token' => $token->plainTextToken,
            'token_type' => 'Bearer',
            'expires_at' => null,
        ];
    }

    public function revokeAllTokens(): void
    {
        $this->tokens()->delete();
    }

    // ==========================================
    // APPLICATIONS / MARKETPLACE
    // ==========================================

    public function applications()
    {
        return $this->hasMany(Application::class);
    }

    public function sellerOrders()
    {
        return $this->hasMany(MarketplaceOrder::class, 'seller_id');
    }

    public function buyerOrders()
    {
        return $this->hasMany(MarketplaceOrder::class, 'buyer_id');
    }

    public function getTotalMarketplaceEarningsAttribute()
    {
        return $this->sellerOrders()->where('status', 'completed')->sum('seller_earnings');
    }

    public function getPendingMarketplaceOrdersAttribute()
    {
        return $this->sellerOrders()->where('status', 'pending')->count();
    }

    public function getTotalSalesAttribute()
    {
        return $this->sellerOrders()->where('status', 'completed')->count();
    }

    public function articleResearch()
    {
        return $this->hasMany(\App\Models\ArticleResearch::class);
    }

    // ==========================================
    // INSTITUTION MEMBERSHIP HELPERS
    // ==========================================

    public function addToInstitution($institutionId, $role = 'member')
    {
        $this->institutions()->syncWithoutDetaching([
            $institutionId => [
                'role' => $role,
                'status' => 'active',
                'joined_at' => now(),
            ]
        ]);

        $this->institution_id = $institutionId;

        if ($role === 'admin' || $role === 'institution_admin') {
            $this->is_institution_admin = true;
        }

        $this->save();

        // Ensure the institution has an owner: if none exists, this admin becomes the owner.
        if (in_array($role, ['admin', 'institution_admin'], true)) {
            $hasOwner = DB::table('institution_members')
                ->where('institution_id', $institutionId)
                ->where('is_owner', true)
                ->exists();

            if (!$hasOwner) {
                DB::table('institution_members')
                    ->where('institution_id', $institutionId)
                    ->where('user_id', $this->id)
                    ->update(['is_owner' => true]);
            }
        }

        return $this;
    }

    public function removeFromInstitution($institutionId)
    {
        $this->institutions()->detach($institutionId);

        if ($this->institution_id == $institutionId) {
            $this->institution_id = null;
            $this->is_institution_admin = false;
            $this->save();
        }

        return $this;
    }

    // ==========================================
    // ROLE CHECKS
    // ==========================================

    public function isSuperAdmin(): bool
    {
        return $this->hasRole('super_admin') || $this->role === 'super_admin';
    }

    public function isMediaTeam(): bool
    {
        return $this->hasRole('media_team');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin') || $this->role === 'admin';
    }

    public function isUser(): bool
    {
        return $this->hasRole('user') || $this->role === 'user';
    }

       public function isInstitutionAdmin(): bool
    {
        if ($this->hasRole('institution_admin') || $this->role === 'institution_admin' || $this->is_institution_admin === true) {
            return true;
        }

        // Pivot check for multi-institution users
        return DB::table('institution_members')
            ->where('user_id', $this->id)
            ->whereIn('role', ['institution_admin', 'admin'])
            ->exists();
    }

    public function isLibrarian(): bool
    {
        return $this->hasRole('librarian');
    }

    public function isInstructor(): bool
    {
        return $this->hasRole('instructor');
    }

    public function isAuthor(): bool
    {
        return $this->hasRole('author');
    }

    public function isBookseller(): bool
    {
        return $this->hasRole('bookseller');
    }

    public function isPublisher(): bool
    {
        return $this->hasRole('publisher');
    }

    public static function getRoleForInstitutionType(string $type): string
    {
        return match($type) {
            'school' => 'school_admin',
            'college' => 'college_admin',
            'university' => 'university_admin',
            'library' => 'library_admin',
            'bookstore' => 'bookstore_admin',
            'publisher' => 'publisher_admin',
            'research_center' => 'researcher',
            default => 'institution_admin',
        };
    }

    public function getRoleLabel(): string
    {
        $role = $this->getRoleNames()->first() ?? 'user';

        return match($role) {
            'super_admin' => '👑 Super Admin',
            'media_team' => ' Media Team',
            'admin' => '🛡️ Admin',
            'institution_admin' => 'Institution Admin',
            'school_admin' => 'School Admin',
            'college_admin' => 'College Admin',
            'university_admin' => ' University Admin',
            'library_admin' => 'Library Admin',
            'bookstore_admin' => '📖 Bookstore Admin',
            'publisher_admin' => '📰 Publisher Admin',
            'researcher' => 'Researcher',
            'librarian' => 'Librarian',
            'instructor' => 'Instructor',
            'author' => 'Author',
            'bookseller' => 'Bookseller',
            default => '👤 Member',
        };
    }

        /**
     * Find a user by institution-code / first-name / last-name identity.
     * Returns null if the institution doesn't exist or no user matches.
     */
public static function findByInstitutionLogin(string $code, string $firstName, ?string $lastName = null): ?User
{
    $institution = \App\Models\Institution::where('institution_code', $code)->first();

    if (!$institution) {
        return null;
    }

    // If lastName is null, the caller passed a single "second part" — could be reg number
    // (e.g. "SJUT/2024/1547" → lastName is "2024/1547" as one string, or firstName is "2024" and lastName is "1547")
    // We handle both by checking:
    //   1. reg_number match against the combined remainder
    //   2. name match against firstName + lastName

    if ($lastName === null) {
        // Single remaining part — try reg_number match first, then name
        $singleValue = trim($firstName);

        $byReg = self::where('institution_id', $institution->id)
            ->where('reg_number', $singleValue)
            ->first();

        if ($byReg) {
            return $byReg;
        }

        // Fall back to name match on the single part (won't usually match, but safe)
        return self::where('institution_id', $institution->id)
            ->whereRaw('LOWER(TRIM(full_name)) = ?', [strtolower($singleValue)])
            ->first();
    }

    // Two remaining parts — could be reg number (e.g. "2024/1547") or name (first + last)
    $firstName = trim($firstName);
    $lastName = trim($lastName);

    // Try reg_number match against "firstName/lastName" (the full reg number if it has a slash)
    $possibleReg = $firstName . '/' . $lastName;
    $byReg = self::where('institution_id', $institution->id)
        ->where('reg_number', $possibleReg)
        ->first();

    if ($byReg) {
        return $byReg;
    }

    // Fall back to name match
    $fullName = $firstName . ' ' . $lastName;

    return self::where('institution_id', $institution->id)
        ->whereRaw('LOWER(TRIM(full_name)) = ?', [strtolower($fullName)])
        ->first();
}

        /**
     * Split a full name into first + last for login identity construction.
     * Returns ['first' => 'baraka', 'last' => 'samwel'].
     */
    public function loginNameParts(): array
    {
        $parts = preg_split('/\s+/', trim($this->full_name));

        if (count($parts) === 1) {
            return ['first' => strtolower($parts[0]), 'last' => ''];
        }

        $first = strtolower(array_shift($parts));
        $last  = strtolower(implode('', $parts));

        return ['first' => $first, 'last' => $last];
    }

    /**
     * Human-readable login identity, e.g. "S0979/baraka/samwel".
     */
  public function loginIdentity(): ?string
{
    $institution = $this->institution;

    if (!$institution || !$institution->institution_code) {
        return null;
    }

    // Reg-number-based login: CODE/REGNUMBER
    if (!empty($this->reg_number)) {
        return $institution->institution_code . '/' . trim($this->reg_number, '/');
    }

    // Name-based login: CODE/firstname/lastname
    $parts = $this->loginNameParts();
    return $institution->institution_code . '/' . $parts['first'] . '/' . $parts['last'];
}

    public function getRoleBadgeClass(): string
    {
        $role = $this->getRoleNames()->first() ?? 'user';

        return match($role) {
            'super_admin' => 'bg-red-100 text-red-700',
            'media_team' => 'bg-purple-100 text-purple-700',
            'admin' => 'bg-purple-100 text-purple-700',
            'institution_admin' => 'bg-blue-100 text-blue-700',
            'school_admin' => 'bg-green-100 text-green-700',
            'college_admin' => 'bg-cyan-100 text-cyan-700',
            'university_admin' => 'bg-indigo-100 text-indigo-700',
            'library_admin' => 'bg-sky-100 text-sky-700',
            'bookstore_admin' => 'bg-amber-100 text-amber-700',
            'publisher_admin' => 'bg-fuchsia-100 text-fuchsia-700',
            'researcher' => 'bg-teal-100 text-teal-700',
            'librarian' => 'bg-blue-100 text-blue-700',
            'instructor' => 'bg-green-100 text-green-700',
            'author' => 'bg-purple-100 text-purple-700',
            'bookseller' => 'bg-orange-100 text-orange-700',
            default => 'bg-gray-100 text-gray-700',
        };
    }

    public function isSchoolAdmin(): bool { return $this->hasRole('school_admin'); }
    public function isCollegeAdmin(): bool { return $this->hasRole('college_admin'); }
    public function isUniversityAdmin(): bool { return $this->hasRole('university_admin'); }
    public function isLibraryAdmin(): bool { return $this->hasRole('library_admin'); }
    public function isBookstoreAdmin(): bool { return $this->hasRole('bookstore_admin'); }
    public function isPublisherAdmin(): bool { return $this->hasRole('publisher_admin'); }
    public function isResearcher(): bool { return $this->hasRole('researcher'); }

    public function isAnyInstitutionAdmin(): bool
    {
        return $this->isInstitutionAdmin();
    }

    public function getInstitutionTypeFromRole(): ?string
    {
        $role = $this->getRoleNames()->first();

        return match($role) {
            'school_admin' => 'school',
            'college_admin' => 'college',
            'university_admin' => 'university',
            'library_admin' => 'library',
            'bookstore_admin' => 'bookstore',
            'publisher_admin' => 'publisher',
            'researcher' => 'research_center',
            default => null,
        };
    }

    // ==========================================
    // INSTITUTION RELATIONSHIPS
    // ==========================================

    public function referrals()
    {
        return $this->hasMany(Referral::class, 'referrer_id');
    }

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function institution(): BelongsTo
    {
        return $this->belongsTo(Institution::class);
    }
    public function enrollmentRow(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(\App\Models\InstitutionEnrollmentRow::class, 'user_id')
            ->latestOfMany();
    }

    public function institutions()
    {
        return $this->belongsToMany(Institution::class, 'institution_members')
            ->withPivot('role', 'status', 'joined_at', 'is_owner')
            ->withTimestamps();
    }

    public function roleInInstitution($institutionId)
    {
        $member = $this->institutions()->where('institution_id', $institutionId)->first();
        return $member ? $member->pivot->role : null;
    }

    public function hasInstitutions(): bool
    {
        return $this->institutions()->count() > 0;
    }

    public function isAdminOfAnyInstitution(): bool
    {
        return $this->institutions()->wherePivot('role', 'admin')->exists();
    }

    public function isMemberOf($institutionId): bool
    {
        return $this->institutions()->where('institution_id', $institutionId)->exists();
    }

    public function getInstitutionIdsAttribute()
    {
        return $this->institutions()->pluck('institution_id')->toArray();
    }

    public function currentInstitution()
    {
        return $this->institutions()->first();
    }

    public function getInstitutionCountAttribute()
    {
        return $this->institutions()->count();
    }

    public function hasInstitution(): bool
    {
        return !is_null($this->institution_id);
    }

        public function uploadedNotes()
    {
        return $this->hasMany(\App\Models\Note::class, 'instructor_id');
    }

        public function teachingSubjects()
    {
        return $this->belongsToMany(\App\Models\Subject::class, 'subject_instructor')
            ->withTimestamps();
    }

        public function programme(): BelongsTo
    {
        return $this->belongsTo(\App\Models\Programme::class);
    }

    // ==========================================
    // OWNER CHECKS  (NEW)
    // ==========================================

    /**
     * Is this user the owner (founder) of the given institution?
     */
    public function isInstitutionOwnerOf($institutionId): bool
    {
        if (!$institutionId) {
            return false;
        }

        return DB::table('institution_members')
            ->where('institution_id', $institutionId)
            ->where('user_id', $this->id)
            ->where('is_owner', true)
            ->exists();
    }

        /**
     * Set the user's role inside a specific institution (pivot + Spatie).
     */
    public function setRoleInInstitution($institutionId, string $role): void
    {
        DB::table('institution_members')
            ->where('institution_id', $institutionId)
            ->where('user_id', $this->id)
            ->update(['role' => $role, 'updated_at' => now()]);

        // Only sync Spatie if this is the user's primary institution
        if ((int) $this->institution_id === (int) $institutionId) {
            $this->syncRoles([$role]);
            $this->role = $role;
            $this->is_institution_admin = in_array($role, ['institution_admin'], true);
            $this->save();
        }
    }

    /**
     * Is this user the owner of ANY institution?
     */
    public function isAnyInstitutionOwner(): bool
    {
        return DB::table('institution_members')
            ->where('user_id', $this->id)
            ->where('is_owner', true)
            ->exists();
    }

    /**
     * Get the institution row where this user is the owner, if any.
     */
    public function ownedInstitution()
    {
        $pivot = DB::table('institution_members')
            ->where('user_id', $this->id)
            ->where('is_owner', true)
            ->first();

        return $pivot ? Institution::find($pivot->institution_id) : null;
    }

    // ==========================================
    // INSTITUTION MANAGEMENT PERMISSIONS  (REWRITTEN)
    // ==========================================

   /**
     * Roles the actor is allowed to assign at all.
     * (Not target-aware — this is the "menu" of what they can choose from.)
     */
    public function assignableRoles(): array
    {
        if ($this->isSuperAdmin()) {
            return ['admin', 'institution_admin']; // platform-level only
        }

        if (!$this->institution_id) {
            return [];
        }

        if ($this->isInstitutionOwnerOf($this->institution_id)) {
            return ['institution_admin', 'librarian', 'instructor', 'user'];
        }

        if ($this->isGrantedInstitutionAdminOf($this->institution_id)) {
            return ['librarian', 'instructor', 'user'];
        }

        return [];
    }

  /**
     * Is this user a granted institution admin (not the founder) of the given institution?
     */
    public function isGrantedInstitutionAdminOf($institutionId): bool
    {
        if (!$institutionId) {
            return false;
        }

        return DB::table('institution_members')
            ->where('institution_id', $institutionId)
            ->where('user_id', $this->id)
            ->where('is_owner', false)
            ->whereIn('role', ['institution_admin', 'admin'])
            ->exists();
    }
/**
     * Is this user an institution admin of any kind for the given institution?
     */
    public function isInstitutionAdminOf($institutionId): bool
    {
        if (!$institutionId) {
            return false;
        }

        return $this->isInstitutionOwnerOf($institutionId)
            || $this->isGrantedInstitutionAdminOf($institutionId);
    }

    /**
     * Can the actor manage the target user?
     */
    public function canManageUser(User $target, $institutionId = null): bool
    {
        if ($this->id === $target->id) {
            return false;
        }

        if ($this->isSuperAdmin() || $this->isAdmin()) {
            return false; // platform admins use their own routes
        }

        $institutionId = $institutionId ?: $this->institution_id;

        if (!$institutionId) {
            return false;
        }

        // Both must be in the institution
        if (!$target->isMemberOf($institutionId)) {
            return false;
        }

        // Owner can manage anyone
        if ($this->isInstitutionOwnerOf($institutionId)) {
            return true;
        }

        // Granted admin cannot touch other admins or the owner
        if ($this->isGrantedInstitutionAdminOf($institutionId)) {
            return !$target->isInstitutionAdminOf($institutionId);
        }

        return false;
    }

 /**
     * Can the actor remove the target from the institution?
     */
    public function canDeleteUser(User $target, $institutionId = null): bool
    {
        if ($this->id === $target->id) {
            return false;
        }

        if ($this->isSuperAdmin() || $this->isAdmin()) {
            return false;
        }

        $institutionId = $institutionId ?: $this->institution_id;

        if (!$institutionId) {
            return false;
        }

        if (!$target->isMemberOf($institutionId)) {
            return false;
        }

        // Never remove the founder
        if ($target->isInstitutionOwnerOf($institutionId)) {
            return false;
        }

        if ($this->isInstitutionOwnerOf($institutionId)) {
            return true;
        }

        if ($this->isGrantedInstitutionAdminOf($institutionId)) {
            return !$target->isInstitutionAdminOf($institutionId);
        }

        return false;
    }


    /**
     * Can the current user change the target's role at all?
     */
    public function canChangeRole(User $target): bool
    {
        return $this->canManageUser($target);
    }

    /**
     * Can the current user assign the given role to the target?
     *
     * @param  User|null  $target  Null for "creating a new member" context
     * @param  string     $role    librarian|instructor|institution_admin|user
     */
   public function canAssignRole(?User $target, string $role): bool
    {
        if (!in_array($role, ['institution_admin', 'librarian', 'instructor', 'user'], true)) {
            return false;
        }

        if (!$this->institution_id) {
            return false;
        }

        $institutionId = $this->institution_id;

        // If target exists, must be in the same institution
        if ($target && !$target->isMemberOf($institutionId)) {
            return false;
        }

        // Founder can assign anything (except demoting themselves — handled in controller)
        if ($this->isInstitutionOwnerOf($institutionId)) {
            return true;
        }

        // Granted admin can only assign librarian/instructor/user,
        // and cannot touch other admins or the owner.
        if ($this->isGrantedInstitutionAdminOf($institutionId)) {
            if ($role === 'institution_admin') {
                return false;
            }

            if ($target && $target->isInstitutionAdminOf($institutionId)) {
                return false;
            }

            return true;
        }

        return false;
    }

     /**
     * Can the actor remove institution_admin status from the target?
     */
    public function canRemoveInstitutionAdmin(User $target, $institutionId = null): bool
    {
        $institutionId = $institutionId ?: $this->institution_id;

        if (!$institutionId) {
            return false;
        }

        if ($this->id === $target->id) {
            return false;
        }

        if (!$target->isGrantedInstitutionAdminOf($institutionId)) {
            return false;
        }

        return $this->isInstitutionOwnerOf($institutionId);
    }

    // ==========================================
    // SUBSCRIPTION, BOOKS, TRANSACTIONS, ETC.  (unchanged from original)
    // ==========================================

    public function sendPasswordResetNotification($token)
    {
        $this->notify(new CustomResetPasswordNotification($token));
    }

    public function activeSubscription()
    {
        return $this->morphOne(Subscription::class, 'subscribable')
            ->where('status', 'active')
            ->where(function($query) {
                $query->whereNull('ends_at')
                      ->orWhere('ends_at', '>', now());
            })
            ->latest();
    }

    public function latestSubscription()
    {
        return $this->morphOne(Subscription::class, 'subscribable')->latest();
    }

    public function subscriptionHistory()
    {
        return $this->morphMany(Subscription::class, 'subscribable')
            ->orderBy('created_at', 'desc');
    }

    public function getTodayDownloadCount(): int
    {
        return DownloadLog::where('user_id', $this->id)
            ->whereBetween('downloaded_at', [now()->startOfDay(), now()->endOfDay()])
            ->count();
    }

    public function getRemainingDownloadsToday(): int
    {
        return max(0, 5 - $this->getTodayDownloadCount());
    }

    public function getDownloadLimitProgress(): int
    {
        $count = $this->getTodayDownloadCount();
        return min(100, round(($count / 5) * 100));
    }

    public function isCloseToDownloadLimit(): bool
    {
        return $this->getTodayDownloadCount() >= 4;
    }

    public function getDownloadLimitStatus(): array
    {
        $used = $this->getTodayDownloadCount();
        $remaining = $this->getRemainingDownloadsToday();
        $limit = 5;
        $progress = $this->getDownloadLimitProgress();

        $status = 'available';
        $message = "You have {$remaining} download(s) remaining today";
        $color = 'green';

        if ($remaining <= 0) {
            $status = 'exhausted';
            $message = 'Daily download limit reached (5/5). Please try again tomorrow.';
            $color = 'red';
        } elseif ($remaining <= 1) {
            $status = 'warning';
            $message = "⚠️ You have only {$remaining} download(s) remaining today!";
            $color = 'orange';
        }

        return compact('used', 'remaining', 'limit', 'progress', 'status', 'message', 'color');
    }

    public function hasActiveSubscription(): bool
    {
        if ($this->subscription_tier && $this->subscription_expires_at) {
            return $this->subscription_expires_at > now();
        }

        if ($this->subscriptions()
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->exists()) {
            return true;
        }

        if ($this->institution && $this->institution->hasActiveSubscription()) {
            return true;
        }

        return false;
    }

    public function getSubscriptionDaysLeft(): int
    {
        if ($this->subscription_expires_at) {
            if ($this->subscription_expires_at->isPast()) {
                return 0;
            }
            return max(0, now()->diffInDays($this->subscription_expires_at, false));
        }

        $subscription = $this->subscriptions()
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest()
            ->first();

        if ($subscription && $subscription->ends_at) {
            if ($subscription->ends_at->isPast()) {
                return 0;
            }
            return max(0, now()->diffInDays($subscription->ends_at, false));
        }

        if ($this->institution) {
            return $this->institution->getSubscriptionDaysLeft();
        }

        return 0;
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function authorOrderItems()
    {
        return $this->hasManyThrough(
            OrderItem::class,
            Book::class,
            'uploaded_by',
            'book_id',
            'id',
            'id'
        );
    }

    public function authorOrders()
    {
        $bookIds = $this->books()->pluck('id');
        return Order::whereHas('items', function($query) use ($bookIds) {
            $query->whereIn('book_id', $bookIds);
        });
    }

    public function royalties()
    {
        return $this->hasMany(Royalty::class, 'author_id');
    }

    public function withdrawalRequests()
    {
        return $this->hasMany(WithdrawalRequest::class, 'user_id');
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class, 'subscribable_id')
            ->where('subscribable_type', User::class);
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
        if (!$this->hasActiveSubscription()) {
            return ' No Active Subscription';
        }

        $daysLeft = $this->getSubscriptionDaysLeft();

        if ($daysLeft <= 0) return '🔴 Expired';
        if ($daysLeft <= 7) return "🔴 Expires in {$daysLeft} days";
        if ($daysLeft <= 30) return "🟡 Expires in {$daysLeft} days";
        if ($daysLeft <= 60) return "🟠 Expires in {$daysLeft} days";
        return "✅ Active ({$daysLeft} days left)";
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

        $subscription = $this->subscriptions()
            ->where('status', 'active')
            ->where('ends_at', '>', now())
            ->latest()
            ->first();

        if ($subscription) {
            return $subscription->getPlanLabel();
        }

        if ($this->institution && $this->institution->hasActiveSubscription()) {
            return $this->institution->getPlanLabel();
        }

        return '🆓 Free';
    }

    public function canAccessPremium(): bool
    {
        return $this->hasActiveSubscription() &&
               in_array($this->activeSubscription?->plan, ['premium', 'pro']);
    }

    public function canAccessPro(): bool
    {
        return $this->hasActiveSubscription() &&
               $this->activeSubscription?->plan === 'pro';
    }

    public function books()
    {
        return $this->belongsToMany(Book::class, 'user_books')
            ->withPivot('progress_percent', 'current_page', 'status', 'purchased_at')
            ->withTimestamps();
    }

    public function purchasedBooks()
    {
        return $this->belongsToMany(Book::class, 'payments', 'user_id', 'payable_id')
            ->where('payable_type', Book::class)
            ->where('status', 'completed');
    }

    public function hasPurchasedBook($bookId, $payableType = null): bool
    {
        $query = $this->payments()
            ->where('payable_id', $bookId)
            ->where('status', 'completed');

        if ($payableType) {
            $query->where('payable_type', $payableType);
        } else {
            $query->whereIn('payable_type', [Book::class, BookshopBook::class]);
        }

        return $query->exists();
    }

    public function purchaseBookWithWallet($book, $paymentMethod = 'wallet')
    {
        if ($this->hasPurchasedBook($book->id)) {
            return ['success' => false, 'message' => 'You already own this book.'];
        }

        if (!$book->is_paid) {
            $this->books()->syncWithoutDetaching([$book->id => ['purchased_at' => now()]]);
            return ['success' => true, 'message' => 'Free book added to your library!'];
        }

        if ($this->wallet_balance < $book->price) {
            return [
                'success' => false,
                'message' => 'Insufficient wallet balance',
                'shortfall' => $book->price - $this->wallet_balance
            ];
        }

        $oldBalance = $this->wallet_balance;
        $newBalance = $oldBalance - $book->price;
        $this->wallet_balance = $newBalance;
        $this->save();

        $payment = Payment::create([
            'user_id' => $this->id,
            'payable_type' => Book::class,
            'payable_id' => $book->id,
            'amount' => $book->price,
            'status' => 'completed',
            'payment_method' => $paymentMethod,
            'transaction_id' => 'PUR_' . time() . '_' . $this->id . '_' . $book->id,
        ]);

        $this->books()->syncWithoutDetaching([
            $book->id => [
                'purchased_at' => now(),
                'status' => 'want_to_read'
            ]
        ]);

        Transaction::create([
            'user_id' => $this->id,
            'type' => 'debit',
            'amount' => $book->price,
            'balance_after' => $newBalance,
            'description' => 'Purchase: ' . $book->title,
            'reference' => $payment->transaction_id,
            'status' => 'completed',
            'method' => $paymentMethod,
            'payable_type' => Book::class,
            'payable_id' => $book->id,
        ]);

        return [
            'success' => true,
            'message' => 'Book purchased successfully!',
            'new_balance' => $newBalance
        ];
    }

    public function getPurchasedBooks()
    {
        return $this->belongsToMany(Book::class, 'user_books')
            ->wherePivotNotNull('purchased_at')
            ->withPivot('progress_percent', 'current_page', 'status', 'purchased_at');
    }

    public function helpfulReviews()
    {
        return $this->belongsToMany(Review::class, 'review_helpful', 'user_id', 'review_id')
            ->withTimestamps();
    }

    public function groups()
    {
        return $this->belongsToMany(Group::class, 'group_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    public function messages()
    {
        return $this->hasMany(GroupMessage::class);
    }

    public function payments()
    {
        return $this->hasMany(\App\Models\Payment::class);
    }

    public function transactions()
    {
        return $this->hasMany(\App\Models\Transaction::class);
    }

    public function deposits()
    {
        return $this->transactions()->where('type', 'credit')->where('status', 'completed');
    }

    public function purchases()
    {
        return $this->transactions()->where('type', 'debit')->where('status', 'completed');
    }

    public function pendingWithdrawals()
    {
        return $this->transactions()
            ->where('type', 'debit')
            ->where('method', 'withdrawal')
            ->where('status', 'pending');
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function marketplaceListings()
    {
        return $this->hasMany(MarketplaceListing::class, 'seller_id');
    }

    public function canSellOnMarketplace(): bool
    {
        return $this->hasRole('author') || $this->hasRole('bookseller');
    }

    public function isApprovedAuthor(): bool
    {
        return $this->hasRole('author') && $this->author_approved_at !== null;
    }

    public function isApprovedBookseller(): bool
    {
        return $this->hasRole('bookseller') && $this->bookseller_approved_at !== null;
    }

    public function getSellerType(): ?string
    {
        $isAuthor = $this->isApprovedAuthor();
        $isBookseller = $this->isApprovedBookseller();

        if ($isAuthor && $isBookseller) return 'Author & Bookseller';
        if ($isAuthor) return 'Author';
        if ($isBookseller) return 'Bookseller';
        return null;
    }

    public function hasPendingApplication($type = null): bool
    {
        $query = $this->applications()->where('status', 'pending');
        if ($type) $query->where('type', $type);
        return $query->exists();
    }

    public function getSellerRoles(): array
    {
        $roles = [];
        if ($this->isApprovedAuthor()) $roles[] = 'author';
        if ($this->isApprovedBookseller()) $roles[] = 'bookseller';
        return $roles;
    }

    public function getSellerStats(): array
    {
        $listings = $this->marketplaceListings();

        return [
            'total_listings' => $listings->count(),
            'pending_listings' => $listings->where('status', 'pending')->count(),
            'approved_listings' => $listings->where('status', 'approved')->count(),
            'total_sales' => $this->marketplaceOrders()->count(),
            'total_earnings' => $this->marketplaceOrders()->sum('seller_earnings'),
            'pending_orders' => $this->marketplaceOrders()->where('status', 'pending')->count(),
        ];
    }

    public function marketplaceOrders()
    {
        return $this->hasMany(MarketplaceOrder::class, 'seller_id');
    }

    public function marketplacePurchases()
    {
        return $this->hasMany(MarketplaceOrder::class, 'buyer_id');
    }

    public function getTotalSellerEarningsAttribute(): float
    {
        return $this->marketplaceOrders()->where('status', 'completed')->sum('seller_earnings');
    }

    public function getPendingSellerOrdersAttribute(): int
    {
        return $this->marketplaceOrders()->where('status', 'pending')->count();
    }

    public function aiChats()
    {
        return $this->hasMany(AiChat::class);
    }

    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    public function bookmarks()
    {
        return $this->hasMany(Bookmark::class);
    }

    public function getCombinedScoreAttribute()
    {
        $certificateScore = $this->certificates()->count() * 10;
        $quizAvg = $this->quizAttempts()->avg('percentage') ?? 0;
        $streakScore = $this->streak_days;
        $booksRead = $this->books()->wherePivot('status', 'completed')->count() * 5;

        return round($certificateScore + $quizAvg + $streakScore + $booksRead);
    }

    public function updateStreak()
    {
        $lastActive = $this->last_active_at;

        if (!$lastActive) {
            $this->streak_days = 1;
        } else {
            $daysDiff = now()->diffInDays($lastActive);

            if ($daysDiff == 1) {
                $this->streak_days++;
            } elseif ($daysDiff > 1) {
                $this->streak_days = 1;
            }
        }

        $this->last_active_at = now();
        $this->save();
        $this->updateLevel();
    }

    public function updateLevel()
    {
        $newLevel = 1;

        if ($this->xp_points >= 1000) $newLevel = 5;
        elseif ($this->xp_points >= 600) $newLevel = 4;
        elseif ($this->xp_points >= 300) $newLevel = 3;
        elseif ($this->xp_points >= 100) $newLevel = 2;

        if ($this->level != $newLevel) {
            $this->level = $newLevel;
            $this->save();
        }
    }

    public function addXp($points)
    {
        $this->xp_points += $points;
        $this->save();
        $this->updateLevel();

        return $this->xp_points;
    }

    public function getLevelProgressAttribute()
    {
        $levelThresholds = [0, 100, 300, 600, 1000];
        $currentLevel = $this->level;

        $currentMin = $levelThresholds[$currentLevel - 1] ?? 0;
        $currentMax = $levelThresholds[$currentLevel] ?? 1000;

        $xpInLevel = $this->xp_points - $currentMin;
        $xpNeeded = $currentMax - $currentMin;

        if ($xpNeeded <= 0) return 100;

        return min(100, round(($xpInLevel / $xpNeeded) * 100));
    }

    public function getNextLevelXpNeededAttribute()
    {
        $levelThresholds = [0, 100, 300, 600, 1000];

        if ($this->level >= 5) {
            $nextLevelXp = 1000 + (($this->level - 4) * 500);
            return $nextLevelXp - $this->xp_points;
        }

        return $levelThresholds[$this->level] - $this->xp_points;
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function ratingForBook($bookId)
    {
        return $this->ratings()->where('book_id', $bookId)->value('rating');
    }

    public function hasRatedBook($bookId)
    {
        return $this->ratings()->where('book_id', $bookId)->exists();
    }

    public function hasReviewedBook($bookId)
    {
        return $this->reviews()->where('book_id', $bookId)->exists();
    }

    public function getReviewForBook($bookId)
    {
        return $this->reviews()->where('book_id', $bookId)->first();
    }

    public function getWalletBalanceAttribute($value)
    {
        return floatval($value ?? 0);
    }

    public function incrementWallet($amount)
    {
        $current = floatval($this->getAttribute('wallet_balance') ?? 0);
        $newBalance = $current + floatval($amount);

        $this->update(['wallet_balance' => $newBalance]);

        return $this->fresh()->wallet_balance;
    }

    public function decrementWallet($amount)
    {
        $current = floatval($this->getAttribute('wallet_balance') ?? 0);

        if ($current >= floatval($amount)) {
            $newBalance = $current - floatval($amount);
            $this->update(['wallet_balance' => $newBalance]);
            return true;
        }

        return false;
    }

    public function getAvatarUrlAttribute()
    {
        if ($this->avatar) {
            return Storage::url($this->avatar);
        }

        $name = urlencode($this->full_name);
        return "https://ui-avatars.com/api/?background=6366f1&color=fff&name={$name}";
    }

    public function getCoverPhotoUrlAttribute()
    {
        return $this->cover_photo ? Storage::url($this->cover_photo) : null;
    }

    public function getSocialLinksAttribute(): array
    {
        return [
            'facebook' => $this->facebook_url,
            'twitter' => $this->twitter_url,
            'linkedin' => $this->linkedin_url,
            'github' => $this->github_url,
            'instagram' => $this->instagram_url,
            'website' => $this->website_url,
        ];
    }

    public function getJoinedDateAttribute()
    {
        return $this->created_at->format('F Y');
    }

    public function getTotalBooksReadAttribute()
    {
        return $this->books()->wherePivot('status', 'completed')->count();
    }

    public function hasReachedDailyDownloadLimit(): bool
    {
        $todayCount = DownloadLog::where('user_id', $this->id)
            ->whereDate('downloaded_at', today())
            ->count();
        return $todayCount >= 5;
    }

    public function remainingDownloadsToday(): int
    {
        $todayCount = DownloadLog::where('user_id', $this->id)
            ->whereDate('downloaded_at', today())
            ->count();

        return max(0, 5 - $todayCount);
    }

    public function logDownload($book): void
    {
        DownloadLog::create([
            'user_id' => $this->id,
            'book_id' => $book->id,
            'downloaded_at' => now(),
        ]);
    }

    public function getTotalQuizzesTakenAttribute()
    {
        return $this->quizAttempts()->count();
    }

    public function getTotalQuizzesPassedAttribute()
    {
        return $this->quizAttempts()->where('passed', true)->count();
    }

    public function getAverageQuizScoreAttribute()
    {
        return round($this->quizAttempts()->avg('percentage') ?? 0, 1);
    }

    public function getTotalCertificatesAttribute()
    {
        return $this->certificates()->count();
    }

    public function getFullNameAttribute($value)
    {
        return ucwords($value);
    }

    public function referredBy()
    {
        return $this->belongsTo(User::class, 'referred_by');
    }

    public function referredUsers()
    {
        return $this->hasMany(User::class, 'referred_by');
    }

    public static function generateReferralCode()
    {
        do {
            $code = strtoupper(substr(md5(uniqid()), 0, 8));
        } while (User::where('referral_code', $code)->exists());

        return $code;
    }

    public function getReferralLinkAttribute()
    {
        return url('/register?ref=' . $this->referral_code);
    }

    public function getTotalReferralsAttribute()
    {
        return $this->referrals()->count();
    }

    public function getCompletedReferralsAttribute()
    {
        return $this->referrals()->where('status', 'completed')->count();
    }

    public function getPendingReferralsAttribute()
    {
        return $this->referrals()->where('status', 'pending')->count();
    }

    public function getReferralEarningsAttribute($value)
    {
        return floatval($value ?? 0);
    }

    // ==========================================
    // ACADEMIC CONTEXT HELPERS
    // ==========================================

  
    /**
     * Extract year-of-study from class_level string.
     * e.g. "Year 2" → 2, "Form 1" → 1, "2" → 2
     * Returns null if cannot be parsed.
     */
    public function yearOfStudy(): ?int
    {
        if (!$this->class_level) {
            return null;
        }

        if (preg_match('/(\d+)/', (string) $this->class_level, $matches)) {
            return (int) $matches[1];
        }

        return null;
    }

    /**
     * Can this user see a note placed in the given academic context?
     * Admins, librarians, and instructors see everything published.
     * Students only see their programme + current or lower years + matching semester.
     */
    public function canSeePlacement(\App\Models\NotePlacement $placement): bool
    {
        if (!$this->hasRole('user') && !$this->isUser()) {
            return true;
        }

        if ($this->programme_id && $placement->programme_id && (int) $this->programme_id !== (int) $placement->programme_id) {
            return false;
        }

        if ($this->current_semester && $placement->semester !== $this->current_semester) {
            return false;
        }

        $myYear = $this->yearOfStudy();
        if ($myYear !== null && (int) $placement->year_of_study > $myYear) {
            return false;
        }

        return true;
    }
}   // ← the class closing brace stays exactly here