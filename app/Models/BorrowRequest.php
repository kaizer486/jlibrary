<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BorrowRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'book_id',
        'user_id',
        'institution_id',
        'duration_days',
        'reason',
        'status',
        'requested_at',
        'approved_at',
        'rejected_at',
        'cancelled_at',
        'extended_at',
        'extension_reason',
        'admin_notes',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'cancelled_at' => 'datetime',
        'extended_at' => 'datetime',
    ];

    // Relationships
    public function book()
    {
        return $this->belongsTo(Book::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }

    public function scopeCancelled($query)
    {
        return $query->where('status', 'cancelled');
    }

    // Helpers
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isCancelled(): bool
    {
        return $this->status === 'cancelled';
    }

    /**
     * Premium warm-theme status badge (matches institution/borrowings design).
     */
    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'pending' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold" style="background:#F5E9DD;color:#A94319;border:1px solid #E8DCCE;"><i class="ti ti-clock" style="font-size:0.7rem;"></i> Pending</span>',
            'approved' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold" style="background:#E3F1E5;color:#287443;border:1px solid #B9DCC0;"><i class="ti ti-circle-check" style="font-size:0.7rem;"></i> Approved</span>',
            'rejected' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold" style="background:#FBE5E5;color:#A94319;border:1px solid #F2C2C2;"><i class="ti ti-circle-x" style="font-size:0.7rem;"></i> Rejected</span>',
            'cancelled' => '<span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-semibold" style="background:#F5EEE5;color:#927D6D;border:1px solid #EAE0D3;"><i class="ti ti-ban" style="font-size:0.7rem;"></i> Cancelled</span>',
        ];
        return $badges[$this->status] ?? $badges['pending'];
    }

    /**
     * Is the linked book currently borrowed by someone else?
     */
    public function isBookBorrowedByOther(): bool
    {
        if (!$this->book) return false;
        return $this->book->activeBorrowings()
            ->where('user_id', '!=', $this->user_id)
            ->exists();
    }

    /**
     * Reader's active borrowing (if this request is approved and book is out).
     */
    public function activeBorrowing()
    {
        return Borrowing::where('book_id', $this->book_id)
            ->where('user_id', $this->user_id)
            ->where('status', 'borrowed')
            ->first();
    }
}