<?php

namespace App\Http\Controllers\Author;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BookController extends Controller
{
    protected $categories = [
        'Computer Science & Information Technology' => [
            'Programming Languages', 'Web Development', 'Cybersecurity', 'Networking',
            'Database Management', 'Software Engineering', 'Operating Systems', 'Cloud Computing'
        ],
        'Artificial Intelligence & Data Science' => [
            'Machine Learning', 'Deep Learning', 'Natural Language Processing',
            'Computer Vision', 'Data Analytics', 'Big Data', 'Robotics'
        ],
        'Engineering & Technology' => [
            'Mechanical Engineering', 'Electrical Engineering', 'Civil Engineering',
            'Chemical Engineering', 'Aerospace Engineering', 'Biomedical Engineering'
        ],
        'Mathematics & Statistics' => [
            'Algebra', 'Calculus', 'Geometry', 'Probability', 'Statistics',
            'Applied Mathematics', 'Pure Mathematics'
        ],
        'Physical Sciences' => [
            'Physics', 'Chemistry', 'Astronomy', 'Materials Science',
            'Geophysics', 'Thermodynamics'
        ],
        'Biological Sciences' => [
            'Biology', 'Genetics', 'Microbiology', 'Biochemistry',
            'Ecology', 'Evolution', 'Botany', 'Zoology'
        ],
        'Health & Medical Sciences' => [
            'Medicine', 'Nursing', 'Pharmacy', 'Dentistry',
            'Physiotherapy', 'Medical Research', 'Anatomy', 'Pharmacology'
        ],
        'Public Health' => [
            'Epidemiology', 'Health Policy', 'Nutrition', 'Global Health',
            'Environmental Health', 'Health Promotion'
        ],
        'Agriculture & Veterinary Sciences' => [
            'Agronomy', 'Animal Science', 'Veterinary Medicine', 'Horticulture',
            'Soil Science', 'Agricultural Economics'
        ],
        'Environmental & Earth Sciences' => [
            'Ecology', 'Geology', 'Meteorology', 'Oceanography',
            'Conservation', 'Climate Change', 'Sustainable Development'
        ],
        'Business & Management' => [
            'Management', 'Organizational Behavior', 'Strategic Management',
            'Human Resources', 'Operations Management'
        ],
        'Economics & Finance' => [
            'Microeconomics', 'Macroeconomics', 'International Economics',
            'Investments', 'Corporate Finance', 'Financial Markets'
        ],
        'Accounting' => [
            'Financial Accounting', 'Management Accounting', 'Auditing',
            'Taxation', 'Accounting Information Systems'
        ],
        'Marketing' => [
            'Digital Marketing', 'Consumer Behavior', 'Brand Management',
            'Advertising', 'Market Research'
        ],
        'Entrepreneurship' => [
            'Startups', 'Business Planning', 'Venture Capital', 'Innovation',
            'Small Business Management'
        ],
        'Law' => [
            'Constitutional Law', 'Criminal Law', 'Civil Law', 'Corporate Law',
            'International Law', 'Human Rights Law'
        ],
        'Education' => [
            'Teaching Methods', 'Educational Psychology', 'Curriculum Design',
            'Higher Education', 'Early Childhood Education'
        ],
        'Social Sciences' => [
            'Sociology', 'Anthropology', 'Social Work', 'Cultural Studies',
            'Demography', 'Gender Studies'
        ],
        'Psychology' => [
            'Clinical Psychology', 'Cognitive Psychology', 'Developmental Psychology',
            'Social Psychology', 'Neuropsychology'
        ],
        'Political Science & Public Administration' => [
            'Political Theory', 'International Relations', 'Public Policy',
            'Public Administration', 'Comparative Politics'
        ],
        'Humanities' => [
            'History', 'Philosophy', 'Linguistics', 'Literature',
            'Cultural Studies', 'Art History'
        ],
        'Philosophy' => [
            'Ethics', 'Metaphysics', 'Epistemology', 'Logic',
            'Political Philosophy', 'Aesthetics'
        ],
        'Languages & Linguistics' => [
            'English', 'French', 'Swahili', 'Arabic',
            'Language Acquisition', 'Translation Studies'
        ],
        'Literature' => [
            'Classical Literature', 'Modern Literature', 'World Literature',
            'Poetry', 'Drama', 'Literary Criticism'
        ],
        'History & Archaeology' => [
            'World History', 'African History', 'Ancient History',
            'Archaeology', 'Historical Research'
        ],
        'Geography & Tourism' => [
            'Human Geography', 'Physical Geography', 'Tourism Management',
            'Cartography', 'Urban Planning'
        ],
        'Religion & Theology' => [
            'Religious Studies', 'Theology', 'Comparative Religion',
            'Biblical Studies', 'Islamic Studies'
        ],
        'Arts, Design & Music' => [
            'Fine Arts', 'Graphic Design', 'Music Theory', 'Performing Arts',
            'Fashion Design', 'Digital Arts'
        ],
        'Architecture & Urban Planning' => [
            'Architectural Design', 'Urban Design', 'Landscape Architecture',
            'Housing Policy', 'Sustainable Cities'
        ],
        'Children\'s Books' => [
            'Picture Books', 'Early Readers', 'Chapter Books', 'Young Adult Fiction',
            'Children\'s Non-Fiction'
        ],
        'Fiction' => [
            'Literary Fiction', 'Science Fiction', 'Fantasy', 'Mystery',
            'Romance', 'Historical Fiction', 'Horror'
        ],
        'Non-Fiction' => [
            'True Stories', 'Expository Writing', 'Memoirs', 'Creative Non-Fiction'
        ],
        'Biographies & Memoirs' => [
            'Autobiography', 'Biography', 'Memoir', 'Oral History'
        ],
        'Self-Help & Personal Development' => [
            'Personal Growth', 'Mindfulness', 'Productivity', 'Motivation',
            'Life Skills', 'Wellness'
        ],
        'Leadership' => [
            'Leadership Theory', 'Organizational Leadership', 'Team Building',
            'Executive Management', 'Ethical Leadership'
        ],
        'Research & Academic Publications' => [
            'Research Methods', 'Academic Writing', 'Peer Review', 'Research Ethics'
        ],
        'Journals & Conference Proceedings' => [
            'Academic Journals', 'Conference Papers', 'Proceedings', 'Special Issues'
        ],
        'Theses & Dissertations' => [
            'PhD Theses', 'Masters Dissertations', 'Undergraduate Theses', 'Research Projects'
        ],
        'Government Publications' => [
            'Government Reports', 'White Papers', 'Policy Documents', 'Legislation'
        ],
        'Policies, Acts & Regulations' => [
            'National Policies', 'International Agreements', 'Regulatory Frameworks'
        ],
        'Reports & White Papers' => [
            'Technical Reports', 'Business Reports', 'White Papers', 'Policy Briefs'
        ],
        'Reference Books' => [
            'Encyclopedias', 'Dictionaries', 'Handbooks', 'Yearbooks', 'Almanacs'
        ],
        'Open Educational Resources (OER)' => [
            'Open Textbooks', 'OER Collections', 'Open Courseware', 'OER Repositories'
        ],
        'Newspapers & Magazines' => [
            'Daily Newspapers', 'Weekly Magazines', 'Special Interest Publications'
        ],
        'Encyclopedias & Dictionaries' => [
            'General Encyclopedias', 'Subject Encyclopedias', 'Dictionaries', 'Thesauruses'
        ]
    ];

    public function index()
    {
        $books = Book::where('uploaded_by', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        $hasAnyHardcopy     = $books->contains(fn ($b) => $b->offersHardcopy());
        $hasAnySubscription = $books->contains(fn ($b) => (float) ($b->subscription_price ?? 0) > 0);

        return view('author.books.index', compact('books', 'hasAnyHardcopy', 'hasAnySubscription'));
    }

    public function create()
    {
        $categories = $this->categories;
        $institutions = Institution::where('status', 'approved')->get();

        return view('author.books.create', compact('categories', 'institutions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'description' => 'nullable|string',
            'institution_id' => 'nullable|exists:institutions,id',
            'book_file' => 'nullable|file|mimes:pdf|max:20480|required_if:book_type,softcopy,both',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'total_pages' => 'nullable|integer|min:0',
            'category' => 'nullable|string|max:255',
            'sub_category' => 'nullable|string|max:255',
            'is_featured' => 'boolean',
            'is_trending' => 'boolean',
            'published_date' => 'nullable|date',
            'rights_confirmed' => ['accepted'],

            'book_type'       => 'required|in:softcopy,hardcopy,both',
            'softcopy_price'  => 'nullable|numeric|min:0|required_if:book_type,softcopy,both',
            'hardcopy_price'  => 'nullable|numeric|min:0|required_if:book_type,hardcopy,both',
            'stock_quantity'  => 'nullable|integer|min:0|required_if:book_type,hardcopy,both',

            'subscription_price' => ['nullable', 'numeric', 'min:0'],
            'weekly_price'       => ['nullable', 'numeric', 'min:0'],
            'monthly_price'      => ['nullable', 'numeric', 'min:0'],
            'yearly_price'       => ['nullable', 'numeric', 'min:0'],
            'book_code'          => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-_\/]*$/'],
        ], [
            'book_code.regex' => 'Book Number can only contain letters, numbers, dashes, underscores, and slashes.',
            'book_code.max'   => 'Book Number cannot be longer than 30 characters.',
        ]);

        $bookPath = null;
        if ($request->hasFile('book_file')) {
            $bookPath = $request->file('book_file')->store('books', 'public');
        }

        $coverPath = null;
        if ($request->hasFile('cover_image')) {
            $coverPath = $request->file('cover_image')->store('book-covers', 'public');
        }

        $bookType  = $validated['book_type'];
        $softPrice = $request->filled('softcopy_price') ? (float) $request->softcopy_price : null;
        $hardPrice = $request->filled('hardcopy_price') ? (float) $request->hardcopy_price : null;
        $stock     = $request->filled('stock_quantity') ? (int) $request->stock_quantity : 0;

        $hasSoft     = in_array($bookType, ['softcopy', 'both'], true) && $softPrice !== null && $softPrice > 0;
        $hasHard     = in_array($bookType, ['hardcopy', 'both'], true) && $hardPrice !== null && $hardPrice > 0;
        $isPaid      = $hasSoft || $hasHard;
        $legacyPrice = $softPrice ?? $hardPrice ?? 0;

        // ── Book code: manual if given, else auto-generate ──
        $institutionId = $validated['institution_id'] ?? null;
        $categoryName  = $validated['category'] ?? null;

        $rawCode = trim((string) ($validated['book_code'] ?? ''));
        if ($rawCode === '') {
            $bookCode = $this->generateBookCode($institutionId, $categoryName);
        } else {
            $bookCode = $rawCode;
        }

        Book::create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'description' => $validated['description'] ?? null,
            'file_path' => $bookPath,
            'cover_image' => $coverPath,
            'total_pages' => $validated['total_pages'] ?? 0,
            'uploaded_by' => auth()->id(),
            'institution_id' => $institutionId,
            'status' => 'approved',
            'category' => $validated['category'] ?? null,
            'sub_category' => $validated['sub_category'] ?? null,
            'is_featured' => $request->is_featured ?? false,
            'is_trending' => $request->is_trending ?? false,
            'published_date' => $validated['published_date'] ?? null,
            'book_code' => $bookCode,

            'book_type'          => $bookType,
            'softcopy_price'     => $softPrice,
            'hardcopy_price'     => $hardPrice,
            'hardcopy_available' => $hasHard,
            'stock_quantity'     => $hasHard ? $stock : 0,

            'is_paid' => $isPaid,
            'price'   => $legacyPrice,

            'rights_confirmed'    => true,
            'rights_confirmed_at' => now(),

            'subscription_price' => $validated['subscription_price'] ?? 0,
            'weekly_price'       => $validated['weekly_price'] ?? null,
            'monthly_price'      => $validated['monthly_price'] ?? null,
            'yearly_price'       => $validated['yearly_price'] ?? null,
            'subscription_commission_percent' => 0,
        ]);

        return redirect()->route('author.books.index')->with('success', 'Book uploaded successfully and is now live!');
    }

    public function show(Book $book)
    {
        if ($book->uploaded_by !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        return view('author.books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        if ($book->uploaded_by !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        $categories = $this->categories;
        $institutions = Institution::where('status', 'approved')->get();

        return view('author.books.edit', compact('book', 'categories', 'institutions'));
    }

    public function update(Request $request, Book $book)
{
    if ($book->uploaded_by !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'author' => 'required|string|max:255',
        'description' => 'nullable|string',
        'institution_id' => 'nullable|exists:institutions,id',
        'book_file' => 'nullable|file|mimes:pdf|max:20480|required_if:book_type,softcopy,both',
        'cover_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        'total_pages' => 'nullable|integer|min:0',
        'category' => 'nullable|string|max:255',
        'sub_category' => 'nullable|string|max:255',
        'is_featured' => 'boolean',
        'is_trending' => 'boolean',
        'published_date' => 'nullable|date',
        'rights_confirmed' => ['nullable', 'boolean'],

        'book_type'       => 'required|in:softcopy,hardcopy,both',
        'softcopy_price'  => 'nullable|numeric|min:0|required_if:book_type,softcopy,both',
        'hardcopy_price'  => 'nullable|numeric|min:0|required_if:book_type,hardcopy,both',
        'stock_quantity'  => 'nullable|integer|min:0|required_if:book_type,hardcopy,both',

        'subscription_price' => ['nullable', 'numeric', 'min:0'],
        'weekly_price'       => ['nullable', 'numeric', 'min:0'],
        'monthly_price'      => ['nullable', 'numeric', 'min:0'],
        'yearly_price'       => ['nullable', 'numeric', 'min:0'],
        'book_code'          => ['nullable', 'string', 'max:30', 'regex:/^[A-Za-z0-9\-_\/]*$/'],
    ], [
        'book_code.regex' => 'Book Number can only contain letters, numbers, dashes, underscores, and slashes.',
        'book_code.max'   => 'Book Number cannot be longer than 30 characters.',
    ]);

    $bookType  = $validated['book_type'];
    $softPrice = $request->filled('softcopy_price') ? (float) $request->softcopy_price : null;
    $hardPrice = $request->filled('hardcopy_price') ? (float) $request->hardcopy_price : null;
    $stock     = $request->filled('stock_quantity') ? (int) $request->stock_quantity : 0;

    $hasSoft     = in_array($bookType, ['softcopy', 'both'], true) && $softPrice !== null && $softPrice > 0;
    $hasHard     = in_array($bookType, ['hardcopy', 'both'], true) && $hardPrice !== null && $hardPrice > 0;
    $isPaid      = $hasSoft || $hasHard;
    $legacyPrice = $softPrice ?? $hardPrice ?? 0;

    // ── Preserve fields the edit view does NOT submit ──
    //   (they get validated as nullable but the form has no inputs for them)
    $category       = array_key_exists('category', $validated)       ? $validated['category']       : $book->category;
    $subCategory    = array_key_exists('sub_category', $validated)   ? $validated['sub_category']   : $book->sub_category;
    $institutionId  = array_key_exists('institution_id', $validated) ? $validated['institution_id'] : $book->institution_id;
    $isFeatured     = array_key_exists('is_featured', $validated)    ? (bool) $validated['is_featured'] : $book->is_featured;
    $isTrending     = array_key_exists('is_trending', $validated)    ? (bool) $validated['is_trending'] : $book->is_trending;
    $publishedDate  = array_key_exists('published_date', $validated) ? $validated['published_date'] : $book->published_date;

    // ── Book code: blank → keep existing; typed → save as-is. Never auto-generate on edit. ──
    $newBookCode = $book->book_code;
    if (array_key_exists('book_code', $validated)) {
        $rawCode = trim((string) ($validated['book_code'] ?? ''));
        if ($rawCode !== '') {
            $newBookCode = $rawCode;
        }
        // If blank → $newBookCode stays whatever it already was (including null).
    }

    $book->update([
        'title' => $validated['title'],
        'author' => $validated['author'],
        'description' => $validated['description'] ?? null,
        'total_pages' => array_key_exists('total_pages', $validated) ? ($validated['total_pages'] ?? 0) : $book->total_pages,
        'institution_id' => $institutionId,
        'category' => $category,
        'sub_category' => $subCategory,
        'is_featured' => $isFeatured,
        'is_trending' => $isTrending,
        'published_date' => $publishedDate,
        'book_code' => $newBookCode,

        'book_type'          => $bookType,
        'softcopy_price'     => $softPrice,
        'hardcopy_price'     => $hardPrice,
        'hardcopy_available' => $hasHard,
        'stock_quantity'     => $hasHard ? $stock : 0,

        'is_paid' => $isPaid,
        'price'   => $legacyPrice,

        'subscription_price' => array_key_exists('subscription_price', $validated) ? ($validated['subscription_price'] ?? 0) : $book->subscription_price,
        'weekly_price'       => array_key_exists('weekly_price', $validated)       ? ($validated['weekly_price'] ?? null)    : $book->weekly_price,
        'monthly_price'      => array_key_exists('monthly_price', $validated)      ? ($validated['monthly_price'] ?? null)   : $book->monthly_price,
        'yearly_price'       => array_key_exists('yearly_price', $validated)       ? ($validated['yearly_price'] ?? null)    : $book->yearly_price,
        'subscription_commission_percent' => 0,
    ]);

    if ($request->has('rights_confirmed')) {
        $book->rights_confirmed    = (bool) $request->rights_confirmed;
        $book->rights_confirmed_at = now();
        $book->save();
    }

    if ($request->hasFile('cover_image')) {
        if ($book->cover_image) Storage::disk('public')->delete($book->cover_image);
        $book->cover_image = $request->file('cover_image')->store('book-covers', 'public');
        $book->save();
    }

    if ($request->hasFile('book_file')) {
        if ($book->file_path) Storage::disk('public')->delete($book->file_path);
        $book->file_path = $request->file('book_file')->store('books', 'public');
        $book->save();
    }

    return redirect()->route('author.books.index')->with('success', 'Book updated successfully!');
}
    public function destroy(Book $book)
    {
        if ($book->uploaded_by !== auth()->id()) {
            abort(403, 'Unauthorized action.');
        }

        if ($book->file_path && Storage::disk('public')->exists($book->file_path)) {
            Storage::disk('public')->delete($book->file_path);
        }

        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        $book->delete();

        return redirect()->route('author.books.index')->with('success', 'Book deleted successfully!');
    }

    // ==========================================
    // BOOK CODE GENERATION (abbreviation + institution prefix + gap-fill)
    // ==========================================

    /**
     * Resolve a category NAME (e.g. "Biological Sciences") OR a slug
     * (e.g. "biological_sciences") → the slug used in book_code_abbreviations.
     */
    private function resolveCategorySlug(?string $category): ?string
    {
        if (!$category) return null;

        // If it's already a valid slug (exists in the abbreviation table), return it.
        if (\App\Models\BookCodeAbbreviation::where('category', $category)->exists()) {
            return $category;
        }

        // Otherwise, try to map from the display name → slug.
        $nameToSlug = [
            'Computer Science & Information Technology' => 'computer_science',
            'Artificial Intelligence & Data Science'    => 'artificial_intelligence',
            'Engineering & Technology'                  => 'engineering',
            'Mathematics & Statistics'                  => 'mathematics',
            'Physical Sciences'                         => 'physical_sciences',
            'Biological Sciences'                       => 'biological_sciences',
            'Health & Medical Sciences'                 => 'health_sciences',
            'Public Health'                             => 'public_health',
            'Agriculture & Veterinary Sciences'         => 'agriculture',
            'Environmental & Earth Sciences'            => 'environmental_sciences',
            'Business & Management'                     => 'business',
            'Economics & Finance'                       => 'economics',
            'Accounting'                                => 'accounting',
            'Marketing'                                 => 'marketing',
            'Entrepreneurship'                          => 'entrepreneurship',
            'Law'                                       => 'law',
            'Education'                                 => 'education',
            'Social Sciences'                           => 'social_sciences',
            'Psychology'                                => 'psychology',
            'Political Science & Public Administration' => 'political_science',
            'Humanities'                                => 'humanities',
            'Philosophy'                                => 'philosophy',
            'Languages & Linguistics'                   => 'languages',
            'Literature'                                => 'literature',
            'History & Archaeology'                     => 'history',
            'Geography & Tourism'                       => 'geography',
            'Religion & Theology'                       => 'religion',
            'Arts, Design & Music'                      => 'arts',
            'Architecture & Urban Planning'             => 'architecture',
            "Children's Books"                          => 'children',
            'Fiction'                                   => 'fiction',
            'Non-Fiction'                               => 'non_fiction',
            'Biographies & Memoirs'                     => 'biographies',
            'Self-Help & Personal Development'          => 'self_help',
            'Leadership'                                => 'leadership',
            'Research & Academic Publications'          => 'research',
            'Journals & Conference Proceedings'         => 'journals',
            'Theses & Dissertations'                    => 'theses',
            'Government Publications'                   => 'government',
            'Policies, Acts & Regulations'              => 'policies',
            'Reports & White Papers'                    => 'reports',
            'Reference Books'                           => 'reference',
            'Open Educational Resources (OER)'          => 'oer',
            'Newspapers & Magazines'                    => 'newspapers',
            'Encyclopedias & Dictionaries'              => 'encyclopedias',
        ];

        return $nameToSlug[$category] ?? null;
    }

    private function buildBookCodePrefix(?int $institutionId, ?string $category): string
    {
        if ($institutionId === null) {
            $instPrefix = 'GLOBAL';
        } else {
            $inst = Institution::find($institutionId);
            $instPrefix = strtoupper(
                $inst?->book_code_prefix
                ?: $inst?->institution_code
                ?: ('I' . $institutionId)
            );
        }

        $slug = $this->resolveCategorySlug($category);
        $abbr = strtoupper(
            $slug ? (\App\Models\BookCodeAbbreviation::getAbbreviationFor($slug) ?? 'GEN') : 'GEN'
        );

        return "{$abbr}-{$instPrefix}-";
    }

    private function generateBookCode(?int $institutionId, ?string $category = null, array $extraUsed = []): string
    {
        $prefix = $this->buildBookCodePrefix($institutionId, $category);

        $liveCodes = Book::where('institution_id', $institutionId)
            ->where('book_code', 'LIKE', $prefix . '%')
            ->pluck('book_code');

        $usedNumbers = [];
        foreach ($liveCodes as $code) {
            $num = (int) str_replace($prefix, '', $code);
            if ($num > 0) $usedNumbers[$num] = true;
        }

        foreach ($extraUsed as $code) {
            if (is_string($code) && str_starts_with($code, $prefix)) {
                $num = (int) str_replace($prefix, '', $code);
                if ($num > 0) $usedNumbers[$num] = true;
            }
        }

        $next = 1;
        while (isset($usedNumbers[$next])) {
            $next++;
        }

        $safety = 0;
        while ($this->bookCodeExists($prefix . str_pad($next, 4, '0', STR_PAD_LEFT), $institutionId) && $safety < 1000) {
            $next++;
            $safety++;
            while (isset($usedNumbers[$next])) {
                $next++;
            }
        }

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }

    private function bookCodeExists(string $code, ?int $institutionId, ?int $excludeId = null): bool
    {
        $query = Book::where('institution_id', $institutionId)
            ->where('book_code', $code);

        if ($excludeId) $query->where('id', '!=', $excludeId);

        return $query->exists();
    }
}