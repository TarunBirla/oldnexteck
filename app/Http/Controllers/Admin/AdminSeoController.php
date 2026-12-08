<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\ServiceController;
use App\Models\SeoMetadata;
use App\Services\SeoService;
use Illuminate\Http\Request;

class AdminSeoController extends Controller
{
    /**
     * Predefined editable route keys so admins can manage SEO for any public page.
     */
    public static function getEditablePages(): array
    {
        $pages = [
            'home' => ['name' => 'Homepage', 'url' => '/'],
            'services.index' => ['name' => 'Services Hub', 'url' => '/services'],
            'landing' => ['name' => 'Book Strategy Call Landing', 'url' => '/landing'],
            'cybersecurity' => ['name' => 'Cyber Security & Audit', 'url' => '/cyber-security'],
            'industries.index' => ['name' => 'Industries Index', 'url' => '/industries'],
            'blogs.index' => ['name' => 'Blogs & Insights Index', 'url' => '/blogs'],
            'assessment' => ['name' => 'Technology Health Check', 'url' => '/assessment'],
            'calculator' => ['name' => 'Automation ROI Calculator', 'url' => '/calculator'],
            'privacy-policy' => ['name' => 'Privacy Policy', 'url' => '/privacy-policy'],
        ];

        foreach (ServiceController::getServicesCatalog() as $slug => $svc) {
            if (!empty($svc['redirect_route'])) {
                continue;
            }
            $pages['service:' . $slug] = [
                'name' => 'Service: ' . $svc['name'],
                'url' => '/services/' . $slug,
            ];
        }

        return $pages;
    }

    /**
     * SEO Admin Dashboard & Audit Overview.
     */
    public function index()
    {
        SeoMetadata::ensureTableExists();

        $audit = SeoService::runSiteAudit();
        $editablePages = self::getEditablePages();
        $savedOverrides = SeoMetadata::orderBy('page_name', 'asc')->get()->keyBy('route_key');
        $keywordStrategy = config('seo.keyword_strategy', []);
        $blogTopics = config('seo.recommended_blog_topics', []);

        return view('admin.seo.index', compact(
            'audit',
            'editablePages',
            'savedOverrides',
            'keywordStrategy',
            'blogTopics'
        ));
    }

    /**
     * Show edit form for a specific route_key.
     */
    public function edit(string $routeKey)
    {
        SeoMetadata::ensureTableExists();

        $editablePages = self::getEditablePages();
        $record = SeoMetadata::where('route_key', $routeKey)->first();
        $pageName = $record?->page_name ?? ($editablePages[$routeKey]['name'] ?? $routeKey);
        $pageUrl = $editablePages[$routeKey]['url'] ?? '/';

        return view('admin.seo.edit', compact('routeKey', 'pageName', 'pageUrl', 'record'));
    }

    /**
     * Save or update page-level SEO metadata with JSON-LD validation.
     */
    public function update(Request $request, string $routeKey)
    {
        SeoMetadata::ensureTableExists();

        $validated = $request->validate([
            'page_name' => 'required|string|max:255',
            'seo_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string|max:500',
            'focus_keyword' => 'nullable|string|max:255',
            'secondary_keywords' => 'nullable|string|max:1000',
            'canonical_url' => 'nullable|url|max:500',
            'meta_robots' => 'nullable|string|max:120',
            'og_title' => 'nullable|string|max:255',
            'og_description' => 'nullable|string|max:500',
            'og_image' => 'nullable|string|max:500',
            'twitter_title' => 'nullable|string|max:255',
            'twitter_description' => 'nullable|string|max:500',
            'twitter_image' => 'nullable|string|max:500',
            'schema_type' => 'nullable|string|max:100',
            'custom_json_ld' => 'nullable|string',
            'is_indexable' => 'nullable|boolean',
        ]);

        if (!empty($validated['custom_json_ld'])) {
            $parsed = SeoService::validateJsonLd($validated['custom_json_ld']);
            if ($parsed === null) {
                return back()
                    ->withInput()
                    ->withErrors(['custom_json_ld' => 'Custom JSON-LD must be valid JSON syntax.']);
            }
        }

        SeoMetadata::updateOrCreate(
            ['route_key' => $routeKey],
            [
                'page_name' => $validated['page_name'],
                'seo_title' => $validated['seo_title'] ?? null,
                'meta_description' => $validated['meta_description'] ?? null,
                'focus_keyword' => $validated['focus_keyword'] ?? null,
                'secondary_keywords' => $validated['secondary_keywords'] ?? null,
                'canonical_url' => $validated['canonical_url'] ?? null,
                'meta_robots' => !empty($validated['meta_robots']) ? $validated['meta_robots'] : config('seo.defaults.robots'),
                'og_title' => $validated['og_title'] ?? null,
                'og_description' => $validated['og_description'] ?? null,
                'og_image' => $validated['og_image'] ?? null,
                'twitter_title' => $validated['twitter_title'] ?? null,
                'twitter_description' => $validated['twitter_description'] ?? null,
                'twitter_image' => $validated['twitter_image'] ?? null,
                'schema_type' => !empty($validated['schema_type']) ? $validated['schema_type'] : 'WebPage',
                'custom_json_ld' => $validated['custom_json_ld'] ?? null,
                'is_indexable' => $request->has('is_indexable') ? (bool)$request->is_indexable : false,
            ]
        );

        return redirect()->route('admin.seo.index')->with('success', 'SEO metadata saved for ' . $validated['page_name']);
    }
}
