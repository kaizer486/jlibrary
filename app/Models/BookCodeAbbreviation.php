<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookCodeAbbreviation extends Model
{
    protected $table = 'book_code_abbreviations';

    protected $fillable = ['category', 'abbreviation', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    /**
     * Get the abbreviation for a given category slug.
     * Returns null if not found (caller should fall back to 'GEN').
     */
    public static function getAbbreviationFor(?string $category): ?string
    {
        if (!$category) return null;

        $abbr = static::where('category', $category)
            ->where('is_active', true)
            ->value('abbreviation');

        return $abbr ? strtoupper($abbr) : null;
    }

    /**
     * Full map: category_slug => abbreviation (uppercase).
     */
    public static function map(): array
    {
        return static::where('is_active', true)
            ->pluck('abbreviation', 'category')
            ->map(fn ($v) => strtoupper($v))
            ->toArray();
    }
}