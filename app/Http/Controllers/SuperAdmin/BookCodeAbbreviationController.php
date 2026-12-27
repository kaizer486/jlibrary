<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\BookCodeAbbreviation;
use Illuminate\Http\Request;

class BookCodeAbbreviationController extends Controller
{
    /**
     * Full display name + slug for each category (matches the create/edit forms).
     */
    private function categoryLabels(): array
    {
        return [
            'computer_science'        => 'Computer Science & Information Technology',
            'artificial_intelligence' => 'Artificial Intelligence & Data Science',
            'engineering'             => 'Engineering & Technology',
            'mathematics'             => 'Mathematics & Statistics',
            'physical_sciences'       => 'Physical Sciences',
            'biological_sciences'     => 'Biological Sciences',
            'health_sciences'         => 'Health & Medical Sciences',
            'public_health'           => 'Public Health',
            'agriculture'             => 'Agriculture & Veterinary Sciences',
            'environmental_sciences'  => 'Environmental & Earth Sciences',
            'business'                => 'Business & Management',
            'economics'               => 'Economics & Finance',
            'accounting'              => 'Accounting',
            'marketing'               => 'Marketing',
            'entrepreneurship'        => 'Entrepreneurship',
            'law'                     => 'Law',
            'education'               => 'Education',
            'social_sciences'         => 'Social Sciences',
            'psychology'              => 'Psychology',
            'political_science'       => 'Political Science & Public Administration',
            'humanities'              => 'Humanities',
            'philosophy'              => 'Philosophy',
            'languages'               => 'Languages & Linguistics',
            'literature'              => 'Literature',
            'history'                 => 'History & Archaeology',
            'geography'               => 'Geography & Tourism',
            'religion'                => 'Religion & Theology',
            'arts'                    => 'Arts, Design & Music',
            'architecture'            => 'Architecture & Urban Planning',
            'children'                => "Children's Books",
            'fiction'                 => 'Fiction',
            'non_fiction'             => 'Non-Fiction',
            'biographies'             => 'Biographies & Memoirs',
            'self_help'               => 'Self-Help & Personal Development',
            'leadership'              => 'Leadership',
            'research'                => 'Research & Academic Publications',
            'journals'                => 'Journals & Conference Proceedings',
            'theses'                  => 'Theses & Dissertations',
            'government'              => 'Government Publications',
            'policies'                => 'Policies, Acts & Regulations',
            'reports'                 => 'Reports & White Papers',
            'reference'               => 'Reference Books',
            'oer'                     => 'Open Educational Resources (OER)',
            'newspapers'              => 'Newspapers & Magazines',
            'encyclopedias'           => 'Encyclopedias & Dictionaries',
        ];
    }

    public function index()
    {
        $labels = $this->categoryLabels();
        $existing = BookCodeAbbreviation::pluck('abbreviation', 'category')->toArray();

        return view('super-admin.book-code-abbreviations.index', [
            'labels'   => $labels,
            'existing' => $existing,
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'abbreviations'   => 'required|array',
            'abbreviations.*' => 'nullable|string|max:16|regex:/^[A-Za-z0-9]*$/',
        ]);

        foreach ($data['abbreviations'] as $category => $abbr) {
            $abbr = strtoupper(trim((string) $abbr));

            if ($abbr === '') {
                // Empty → remove the row (falls back to GEN)
                BookCodeAbbreviation::where('category', $category)->delete();
                continue;
            }

            BookCodeAbbreviation::updateOrCreate(
                ['category' => $category],
                ['abbreviation' => $abbr, 'is_active' => true]
            );
        }

        return redirect()
            ->route('super-admin.book-code-abbreviations.index')
            ->with('success', 'Book code abbreviations saved.');
    }
}