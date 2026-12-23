<?php

namespace App\Services;

use App\Models\Book;

class BookPageRenderer
{
    /** Where rendered pages live (private, not web-reachable) */
    private function cacheDir(int $bookId): string
    {
        $dir = storage_path("app/private/book-pages/{$bookId}");
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
        }
        return $dir;
    }

    private function sourcePdf(Book $book): ?string
    {
        if (!$book->file_path) return null;

        // storage/app/public/<file_path>  (where the app stores it)
        $a = storage_path('app/public/' . $book->file_path);
        if (is_file($a)) return $a;

        // fallback: public/media/<file_path>
        $b = public_path('media/' . $book->file_path);
        if (is_file($b)) return $b;

        return null;
    }

    /**
     * Ensure the book is rendered and return the number of pages.
     * Cached in storage/app/private/book-pages/{id}/.
     */
    public function ensureRendered(Book $book): int
    {
        $dir = $this->cacheDir($book->id);
        $countFile = $dir . '/page-count.txt';

        if (is_file($countFile)) {
            $n = (int) trim((string) @file_get_contents($countFile));
            if ($n > 0) return $n;
        }

        $pdf = $this->sourcePdf($book);
        if (!$pdf) return 0;

        // Render with Ghostscript: 150 DPI, JPEG, one file per page
        $pattern = $dir . '/page-%03d.jpg';

        $cmd = sprintf(
            'gs -dSAFER -dBATCH -dNOPAUSE -sDEVICE=jpeg -r150 -dJPEGQ=85 -sOutputFile=%s %s 2>&1',
            escapeshellarg($pattern),
            escapeshellarg($pdf)
        );

        @exec($cmd, $out, $ret);

        $files = glob($dir . '/page-*.jpg') ?: [];
        $n = count($files);

        if ($n > 0) {
            @file_put_contents($countFile, (string) $n);
        }

        return $n;
    }

    /**
     * Return the page image path (rendered) or null.
     */
    public function pagePath(Book $book, int $page): ?string
    {
        $dir = $this->cacheDir($book->id);
        $file = $dir . '/page-' . str_pad((string) $page, 3, '0', STR_PAD_LEFT) . '.jpg';
        return is_file($file) ? $file : null;
    }

    public function totalPages(Book $book): int
    {
        $countFile = $this->cacheDir($book->id) . '/page-count.txt';
        if (is_file($countFile)) {
            return (int) trim((string) @file_get_contents($countFile));
        }
        return 0;
    }
}