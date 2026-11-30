<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ArticleResearch;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleResearchController extends Controller
{
    /**
     * List all articles & research across the platform.
     */
    public function index(Request $request)
    {
        $query = ArticleResearch::with('user');

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'LIKE', "%{$search}%")
                  ->orWhere('description', 'LIKE', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('full_name', 'LIKE', "%{$search}%")
                         ->orWhere('name', 'LIKE', "%{$search}%")
                         ->orWhere('email', 'LIKE', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        $articles = $query->latest()->paginate(20)->appends($request->query());

        $stats = [
            'total'     => ArticleResearch::count(),
            'published' => ArticleResearch::where('status', 'published')->count(),
            'pending'   => ArticleResearch::where('status', 'pending')->count(),
            'rejected'  => ArticleResearch::where('status', 'rejected')->count(),
        ];

        $categories = ArticleResearch::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->sort();

        return view('super-admin.articles.index', compact('articles', 'stats', 'categories'));
    }

    /**
     * Show a single article in the admin panel.
     */
    public function show(ArticleResearch $article)
    {
        $article->load('user');

        return view('super-admin.articles.show', compact('article'));
    }

    /**
     * Toggle published/rejected status + notify author.
     */
    public function toggleStatus(Request $request, ArticleResearch $article)
    {
        $request->validate([
            'status'      => 'required|in:published,pending,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $article->status;

        $article->update([
            'status'      => $request->status,
            'admin_notes' => $request->status === 'rejected' ? ($request->admin_notes ?? null) : null,
            'rejected_at' => $request->status === 'rejected' ? now() : null,
        ]);

        // Notify the author when action is a rejection/unpublish
        if ($request->status === 'rejected' && $oldStatus !== 'rejected') {
            Notification::create([
                'user_id' => $article->user_id,
                'type'    => 'article_rejected',
                'title'   => 'Your article was unpublished',
                'message' => "Your article '{$article->title}' was unpublished by the admin."
                           . ($request->admin_notes ? " Reason: {$request->admin_notes}" : ''),
                'link'    => route('articles.my'),
                'is_read' => false,
            ]);
        }

        // Notify when re-published (nice to have — feels like a win)
        if ($request->status === 'published' && $oldStatus === 'rejected') {
            Notification::create([
                'user_id' => $article->user_id,
                'type'    => 'article_republished',
                'title'   => 'Your article was republished',
                'message' => "Good news — your article '{$article->title}' is live again.",
                'link'    => route('articles.show', $article),
                'is_read' => false,
            ]);
        }

        $label = [
            'published' => 'republished',
            'pending'   => 'moved to pending',
            'rejected'  => 'unpublished (rejected)',
        ][$request->status];

        return back()->with('success', "Article '{$article->title}' has been {$label}.");
    }

    /**
     * Delete an article permanently (including its files) + notify author.
     */
    public function destroy(ArticleResearch $article)
    {
        $title = $article->title;
        $authorId = $article->user_id;

        // Delete files
        if ($article->file_path && Storage::disk('public')->exists($article->file_path)) {
            Storage::disk('public')->delete($article->file_path);
        }
        if ($article->cover_image && Storage::disk('public')->exists($article->cover_image)) {
            Storage::disk('public')->delete($article->cover_image);
        }

        $article->delete();

        // Notify the author
        Notification::create([
            'user_id' => $authorId,
            'type'    => 'article_deleted',
            'title'   => 'Your article was removed by admin',
            'message' => "Your article '{$title}' was permanently deleted by the admin. If this was unexpected, please contact support.",
            'link'    => route('articles.my'),
            'is_read' => false,
        ]);

        return redirect()
            ->route('super-admin.articles.index')
            ->with('success', "Article '{$title}' deleted permanently.");
    }
}