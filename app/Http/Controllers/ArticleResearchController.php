<?php

namespace App\Http\Controllers;

use App\Models\ArticleResearch;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ArticleResearchController extends Controller
{
    /**
     * Public listing — all published articles & research.
     */
    public function index(Request $request)
    {
        $query = ArticleResearch::published()->with('user');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('category')) {
            $query->byCategory($request->category);
        }

        $articles = $query->latest()->paginate(15)->appends($request->query());

        // Category list — same as books
        $categories = [
            'Computer Science & Information Technology',
            'Artificial Intelligence & Data Science',
            'Engineering & Technology',
            'Mathematics & Statistics',
            'Physical Sciences',
            'Biological Sciences',
            'Health & Medical Sciences',
            'Public Health',
            'Agriculture & Veterinary Sciences',
            'Environmental & Earth Sciences',
            'Business & Management',
            'Economics & Finance',
            'Accounting',
            'Marketing',
            'Entrepreneurship',
            'Law',
            'Education',
            'Social Sciences',
            'Psychology',
            'Political Science & Public Administration',
            'Humanities',
            'Philosophy',
            'Languages & Linguistics',
            'Literature',
            'History & Archaeology',
            'Geography & Tourism',
            'Religion & Theology',
            'Arts, Design & Music',
            'Architecture & Urban Planning',
            'Research & Academic Publications',
            'Journals & Conference Proceedings',
            'Theses & Dissertations',
            'Government Publications',
            'Policies, Acts & Regulations',
            'Reports & White Papers',
            'Reference Books',
            'Open Educational Resources (OER)',
        ];

        return view('articles.index', compact('articles', 'categories'));
    }

    /**
     * Show the upload form.
     */
    public function create()
    {
        $categories = $this->categoryList();
        return view('articles.create', compact('categories'));
    }

    /**
     * Store a new article/research paper.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'                    => 'required|string|max:255',
            'description'              => 'nullable|string|max:5000',
            'abstract'                 => 'nullable|string|max:10000',
            'category'                 => 'nullable|string|max:255',
            'publication_year'         => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
            'co_authors'               => 'nullable|string|max:1000',
            'institution_affiliation'  => 'nullable|string|max:255',
            'doi'                      => 'nullable|string|max:255',
            'keywords'                 => 'nullable|string|max:500',
            'total_pages'              => 'required|integer|min:1|max:10000',
            'file'                     => 'required|file|mimes:pdf|max:51200', // 50MB
            'cover_image'              => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120', // 5MB
        ]);

        // Save PDF
        $pdfPath = $request->file('file')->store('articles/pdfs', 'public');

        // Save cover (optional)
        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('articles/covers', 'public');
        }

        ArticleResearch::create([
            'user_id'                 => auth()->id(),
            'title'                   => $validated['title'],
            'description'             => $validated['description'] ?? null,
            'abstract'                => $validated['abstract'] ?? null,
            'category'                => $validated['category'] ?? null,
            'publication_year'        => $validated['publication_year'] ?? null,
            'co_authors'              => $validated['co_authors'] ?? null,
            'institution_affiliation' => $validated['institution_affiliation'] ?? null,
            'doi'                     => $validated['doi'] ?? null,
            'keywords'                => $validated['keywords'] ?? null,
            'total_pages'             => $validated['total_pages'],
            'file_path'               => $pdfPath,
            'cover_image'             => $coverPath,
            'status'                  => 'published', // auto-publish per requirement
        ]);

        return redirect()
            ->route('articles.my')
            ->with('success', '✅ Your article has been published and is now visible on the Global Library.');
    }

    /**
 * Show the edit form for an article (owner only).
 */
public function edit(ArticleResearch $article)
{
    if ($article->user_id !== auth()->id()) {
        abort(403, 'You can only edit your own articles.');
    }

    $categories = $this->categoryList();

    return view('articles.edit', compact('article', 'categories'));
}

/**
 * Update an existing article (owner only).
 */
public function update(Request $request, ArticleResearch $article)
{
    if ($article->user_id !== auth()->id()) {
        abort(403, 'You can only edit your own articles.');
    }

    $validated = $request->validate([
        'title'            => 'required|string|max:255',
        'description'      => 'nullable|string|max:5000',
        'category'         => 'nullable|string|max:255',
        'publication_year' => 'nullable|integer|min:1900|max:' . (date('Y') + 1),
        'total_pages'      => 'required|integer|min:1|max:10000',
        'file'             => 'nullable|file|mimes:pdf|max:51200',
        'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
    ]);

    $data = [
        'title'            => $validated['title'],
        'description'      => $validated['description'] ?? null,
        'category'         => $validated['category'] ?? null,
        'publication_year' => $validated['publication_year'] ?? null,
        'total_pages'      => $validated['total_pages'],
    ];

    // Replace PDF if new file uploaded
    if ($request->hasFile('file')) {
        if ($article->file_path && Storage::disk('public')->exists($article->file_path)) {
            Storage::disk('public')->delete($article->file_path);
        }
        $data['file_path'] = $request->file('file')->store('articles/pdfs', 'public');
    }

    // Replace cover if new one uploaded
    if ($request->hasFile('cover_image')) {
        if ($article->cover_image && Storage::disk('public')->exists($article->cover_image)) {
            Storage::disk('public')->delete($article->cover_image);
        }
        $data['cover_image'] = $request->file('cover_image')->store('articles/covers', 'public');
    }

    $article->update($data);

    return redirect()
        ->route('articles.show', $article)
        ->with('success', '✅ Article updated successfully.');
}

    /**
     * Article detail page.
     */
    public function show(ArticleResearch $article)
    {
        // Only published articles are publicly visible
        if ($article->status !== 'published' && auth()->id() !== $article->user_id) {
            abort(404);
        }

        $article->incrementViews();

        $related = ArticleResearch::published()
            ->where('id', '!=', $article->id)
            ->when($article->category, fn($q) => $q->where('category', $article->category))
            ->latest()
            ->limit(4)
            ->get();

        return view('articles.show', compact('article', 'related'));
    }

    /**
     * Download the article PDF (free for everyone).
     */
    public function download(ArticleResearch $article)
    {
        if ($article->status !== 'published') {
            abort(404);
        }

        if (!$article->file_path || !Storage::disk('public')->exists($article->file_path)) {
            abort(404, 'File not found.');
        }

        $article->incrementDownloads();

        $filename = Str::slug($article->title) . '.pdf';
        return Storage::disk('public')->download($article->file_path, $filename);
    }

    /**
     * "My published articles" for the current user.
     */
    public function my()
    {
        $articles = ArticleResearch::where('user_id', auth()->id())
            ->latest()
            ->paginate(15);

        return view('articles.my', compact('articles'));
    }

    /**
     * Delete one of the user's own articles.
     */
    public function destroy(ArticleResearch $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }

        // Remove files
        if ($article->file_path && Storage::disk('public')->exists($article->file_path)) {
            Storage::disk('public')->delete($article->file_path);
        }
        if ($article->cover_image && Storage::disk('public')->exists($article->cover_image)) {
            Storage::disk('public')->delete($article->cover_image);
        }

        $article->delete();

        return back()->with('success', 'Article deleted.');
    }

    /**
     * Category list — reused by create form.
     */
    private function categoryList(): array
    {
        return [
            'Computer Science & Information Technology',
            'Artificial Intelligence & Data Science',
            'Engineering & Technology',
            'Mathematics & Statistics',
            'Physical Sciences',
            'Biological Sciences',
            'Health & Medical Sciences',
            'Public Health',
            'Agriculture & Veterinary Sciences',
            'Environmental & Earth Sciences',
            'Business & Management',
            'Economics & Finance',
            'Accounting',
            'Marketing',
            'Entrepreneurship',
            'Law',
            'Education',
            'Social Sciences',
            'Psychology',
            'Political Science & Public Administration',
            'Humanities',
            'Philosophy',
            'Languages & Linguistics',
            'Literature',
            'History & Archaeology',
            'Geography & Tourism',
            'Religion & Theology',
            'Arts, Design & Music',
            'Architecture & Urban Planning',
            'Research & Academic Publications',
            'Journals & Conference Proceedings',
            'Theses & Dissertations',
            'Government Publications',
            'Policies, Acts & Regulations',
            'Reports & White Papers',
            'Reference Books',
            'Open Educational Resources (OER)',
        ];
    }
}