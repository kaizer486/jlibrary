<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ArticleResearch extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'articles_research';

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'abstract',
        'category',
        'file_path',
        'cover_image',
        'total_pages',
        'publication_year',
        'co_authors',
        'institution_affiliation',
        'doi',
        'keywords',
        'views_count',
        'downloads',
        'status',
        'admin_notes',  
    'rejected_at', 
    ];

    protected $casts = [
        'total_pages'      => 'integer',
        'publication_year' => 'integer',
        'views_count'      => 'integer',
        'downloads'        => 'integer',
        'created_at'       => 'datetime',
        'updated_at'       => 'datetime',
        'deleted_at'       => 'datetime',
        'rejected_at'      => 'datetime',
    ];

    // ==========================================
    // RELATIONSHIPS
    // ==========================================

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Alias so `$article->author` reads naturally in views
    public function getAuthorAttribute()
    {
        return $this->user?->full_name ?? $this->user?->name ?? 'Anonymous';
    }

    // ==========================================
    // SCOPES
    // ==========================================

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeSearch($query, $search)
    {
        if (empty($search)) {
            return $query;
        }

        return $query->where(function ($q) use ($search) {
            $q->where('title', 'LIKE', "%{$search}%")
              ->orWhere('description', 'LIKE', "%{$search}%")
              ->orWhere('abstract', 'LIKE', "%{$search}%")
              ->orWhere('co_authors', 'LIKE', "%{$search}%")
              ->orWhere('keywords', 'LIKE', "%{$search}%");
        });
    }

    public function scopeByCategory($query, $category)
    {
        if (empty($category)) {
            return $query;
        }
        return $query->where('category', $category);
    }

    // ==========================================
    // HELPERS
    // ==========================================

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function hasCover(): bool
    {
        return !empty($this->cover_image);
    }

    public function hasPdf(): bool
    {
        return !empty($this->file_path);
    }

    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_image ? url('media/' . $this->cover_image) : null;
    }

    public function getFileUrlAttribute(): ?string
    {
        return $this->file_path ? url('media/' . $this->file_path) : null;
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function incrementDownloads(): void
    {
        $this->increment('downloads');
    }

    // ==========================================
    // SLUG — auto-generated on create
    // ==========================================

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = static::generateUniqueSlug($article->title);
            }
        });
    }

    public static function generateUniqueSlug(string $title): string
    {
        $slug = Str::slug($title);

        if (empty($slug)) {
            $slug = 'article-' . Str::random(6);
        }

        $original = $slug;
        $count = 1;

        // withTrashed() because DB unique constraint applies to soft-deleted rows too
        while (static::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count;
            $count++;
        }

        return $slug;
    }
}