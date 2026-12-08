<?php

namespace App\Services;

use App\Http\Controllers\BlogController;
use App\Http\Controllers\ServiceController;
use App\Models\Blog;
use App\Models\Industry;
use App\Models\SeoMetadata;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoService
{
    /**
     * Normalize any path or URL into a canonical HTTPS www.thenexteck.com URL.
     */
    public static function canonicalUrl(?string $pathOrUrl = null): string
    {
        $base = rtrim(config('seo.canonical_base', 'https://www.thenexteck.com'), '/');

        if ($pathOrUrl === null || $pathOrUrl === '') {
            $requestPath = request() ? '/' . ltrim(request()->path(), '/') : '/';
            return $requestPath === '/' ? $base . '/' : $base . $requestPath;
        }

        if (Str::startsWith($pathOrUrl, ['http://', 'https://'])) {
            $parsed = parse_url($pathOrUrl);
            $path = $parsed['path'] ?? '/';
            $query = isset($parsed['query']) && $parsed['query'] !== '' ? '?' . $parsed['query'] : '';
            return ($path === '/' ? $base . '/' : $base . '/' . ltrim($path, '/')) . $query;
        }

        $clean = '/' . ltrim($pathOrUrl, '/');
        return $clean === '/' ? $base . '/' : $base . $clean;
    }

    /**
     * Resolve an asset path or external URL to an absolute HTTPS URL.
     */
    public static function resolveAssetUrl(?string $path = null): string
    {
        if (empty($path)) {
            $path = config('seo.defaults.og_image', 'images/nexteck-og.png');
        }

        if (Str::startsWith($path, ['http://', 'https://'])) {
            return $path;
        }

        return rtrim(config('seo.canonical_base', 'https://www.thenexteck.com'), '/') . '/' . ltrim($path, '/');
    }

    /**
     * Validate a JSON-LD string and return decoded array if valid, or null.
     */
    public static function validateJsonLd(?string $rawJson): ?array
    {
        if (empty($rawJson) || !is_string($rawJson)) {
            return null;
        }

        $decoded = json_decode(trim($rawJson), true);
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($decoded)) {
            return null;
        }

        if (!isset($decoded['@context'])) {
            $decoded['@context'] = 'https://schema.org';
        }

        return $decoded;
    }

    /**
     * Safely truncate text to fit SERP pixel/character targets without cutting mid-word.
     */
    public static function clampText(string $text, int $maxLength): string
    {
        $clean = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8'))));
        if (mb_strlen($clean) <= $maxLength) {
            return $clean;
        }

        $cut = mb_substr($clean, 0, $maxLength - 1);
        $lastSpace = mb_strrpos($cut, ' ');
        if ($lastSpace !== false && $lastSpace > (int)($maxLength * 0.6)) {
            $cut = mb_substr($cut, 0, $lastSpace);
        }

        return rtrim($cut, " \t\n\r\0\x0B.,;:-") . '…';
    }

    /**
     * Load DB SeoMetadata override by route_key safely (returns null if unavailable).
     */
    public static function findOverride(string $routeKey): ?SeoMetadata
    {
        try {
            if (!Schema::hasTable('seo_metadata')) {
                return null;
            }
            return SeoMetadata::where('route_key', $routeKey)->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Build complete resolved SEO array for any page.
     */
    public static function resolve(string $routeKey, array $defaults = []): array
    {
        $global = config('seo.defaults', []);
        $override = self::findOverride($routeKey);

        $title = $override?->seo_title ?: ($defaults['title'] ?? $global['title']);
        $description = $override?->meta_description ?: ($defaults['description'] ?? $global['description']);
        $focusKeyword = $override?->focus_keyword ?: ($defaults['focus_keyword'] ?? ($global['focus_keyword'] ?? ''));
        $secondaryKeywords = $override?->secondary_keywords ?: ($defaults['secondary_keywords'] ?? ($global['secondary_keywords'] ?? ''));
        $canonical = $override?->canonical_url ?: ($defaults['canonical'] ?? self::canonicalUrl());
        $isIndexable = $override ? (bool)$override->is_indexable : ($defaults['is_indexable'] ?? true);
        $robots = $override?->meta_robots ?: ($defaults['robots'] ?? ($isIndexable ? $global['robots'] : 'noindex, follow'));

        $ogType = $defaults['og_type'] ?? ($global['og_type'] ?? 'website');
        $ogTitle = $override?->og_title ?: ($defaults['og_title'] ?? $title);
        $ogDesc = $override?->og_description ?: ($defaults['og_description'] ?? $description);
        $ogImage = self::resolveAssetUrl($override?->og_image ?: ($defaults['og_image'] ?? $global['og_image']));

        $twitterTitle = $override?->twitter_title ?: ($defaults['twitter_title'] ?? $ogTitle);
        $twitterDesc = $override?->twitter_description ?: ($defaults['twitter_description'] ?? $ogDesc);
        $twitterImage = self::resolveAssetUrl($override?->twitter_image ?: ($defaults['twitter_image'] ?? $ogImage));

        $keywordsList = array_values(array_unique(array_filter(array_map('trim', array_merge(
            explode(',', (string)$focusKeyword),
            explode(',', (string)$secondaryKeywords)
        )))));

        $customSchema = self::validateJsonLd($override?->custom_json_ld ?? ($defaults['custom_json_ld'] ?? null));

        return [
            'route_key' => $routeKey,
            'title' => $title,
            'description' => $description,
            'focus_keyword' => $focusKeyword,
            'secondary_keywords' => $secondaryKeywords,
            'keywords' => implode(', ', $keywordsList),
            'canonical' => $canonical,
            'robots' => $robots,
            'is_indexable' => $isIndexable,
            'og_type' => $ogType,
            'og_site_name' => config('seo.site_name', 'Nexteck'),
            'og_title' => $ogTitle,
            'og_description' => $ogDesc,
            'og_url' => $canonical,
            'og_image' => $ogImage,
            'og_locale' => $defaults['og_locale'] ?? 'en_GB',
            'twitter_card' => $defaults['twitter_card'] ?? ($global['twitter_card'] ?? 'summary_large_image'),
            'twitter_title' => $twitterTitle,
            'twitter_description' => $twitterDesc,
            'twitter_image' => $twitterImage,
            'schema_type' => $override?->schema_type ?: ($defaults['schema_type'] ?? 'WebPage'),
            'custom_schema' => $customSchema,
            'hreflang' => $defaults['hreflang'] ?? false,
        ];
    }

    /**
     * Organization + ProfessionalService Schema.org object (with explicit url & logo).
     */
    public static function organizationSchema(): array
    {
        $org = config('seo.organization');
        $base = rtrim($org['url'], '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => ['Organization', 'ProfessionalService'],
            '@id' => $base . '/#organization',
            'name' => $org['name'],
            'legalName' => $org['legal_name'],
            'url' => $base . '/',
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $org['logo'],
            ],
            'image' => self::resolveAssetUrl(config('seo.defaults.og_image')),
            'description' => config('seo.defaults.description'),
            'email' => $org['email'],
            'telephone' => $org['telephone'],
            'address' => [
                '@type' => 'PostalAddress',
                'addressLocality' => $org['locality'],
                'addressCountry' => $org['country'],
            ],
            'areaServed' => $org['area_served'],
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'telephone' => $org['telephone'],
                'email' => $org['email'],
                'contactType' => 'sales',
                'areaServed' => ['GB', 'US', 'AE'],
                'availableLanguage' => ['English'],
            ],
            'knowsAbout' => [
                'Custom Software Development',
                'Enterprise Software Architecture',
                'AI Development and Integration',
                'Business Process Automation',
                'Custom ERP Software Development',
                'CRM Development and Integration',
                'Enterprise System Integration',
                'IT Consulting and Technology Strategy',
                'Cyber Security Consulting',
            ],
        ];
    }

    /**
     * WebSite Schema.org object.
     */
    public static function websiteSchema(): array
    {
        $base = rtrim(config('seo.canonical_base', 'https://www.thenexteck.com'), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $base . '/#website',
            'url' => $base . '/',
            'name' => 'Nexteck — Software Development & AI Strategy Consultancy',
            'publisher' => [
                '@id' => $base . '/#organization',
            ],
            'inLanguage' => 'en-GB',
        ];
    }

    /**
     * BreadcrumbList Schema.org object.
     */
    public static function breadcrumbSchema(array $items): array
    {
        $listItems = [];
        foreach (array_values($items) as $index => $item) {
            $entry = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
            ];
            if (!empty($item['url'])) {
                $entry['item'] = self::canonicalUrl($item['url']);
            }
            $listItems[] = $entry;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $listItems,
        ];
    }

    /**
     * Service Schema.org object.
     */
    public static function serviceSchema(string $name, string $serviceType, string $description, string $url, array $areaServed = ['United Kingdom', 'United States', 'United Arab Emirates']): array
    {
        $base = rtrim(config('seo.canonical_base', 'https://www.thenexteck.com'), '/');

        return [
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $name,
            'serviceType' => $serviceType,
            'description' => $description,
            'url' => self::canonicalUrl($url),
            'provider' => [
                '@type' => 'Organization',
                'name' => config('seo.site_name', 'Nexteck'),
                'url' => $base . '/',
            ],
            'areaServed' => $areaServed,
        ];
    }

    /**
     * FAQPage Schema.org object.
     */
    public static function faqSchema(array $faqs): array
    {
        $entities = [];
        foreach ($faqs as $faq) {
            if (empty($faq['q']) || empty($faq['a'])) {
                continue;
            }
            $entities[] = [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $faq['a'],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    /**
     * BlogPosting Schema.org object.
     */
    public static function blogPostingSchema(object $blog, string $url, string $imageUrl, string $description): array
    {
        $base = rtrim(config('seo.canonical_base', 'https://www.thenexteck.com'), '/');
        $authorName = !empty($blog->author_name) ? $blog->author_name : 'Nexteck Architecture & Advisory Team';
        $publishedAt = $blog->created_at ? $blog->created_at->toIso8601String() : now()->toIso8601String();
        $updatedAt = $blog->updated_at ? $blog->updated_at->toIso8601String() : $publishedAt;

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => (string)$blog->title,
            'description' => $description,
            'url' => $url,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
            'image' => [$imageUrl],
            'datePublished' => $publishedAt,
            'dateModified' => $updatedAt,
            'author' => [
                '@type' => 'Organization',
                'name' => $authorName,
                'url' => $base . '/',
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('seo.organization.legal_name', 'Nexteck Consulting Ltd'),
                'url' => $base . '/',
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => config('seo.organization.logo'),
                ],
            ],
        ];
    }

    /**
     * Collect live SEO health audit metrics across public views, models, robots.txt, and sitemap.
     */
    public static function runSiteAudit(): array
    {
        $staticTargets = [
            ['route_key' => 'home', 'name' => 'Homepage', 'url' => '/', 'view' => 'resources/views/home.blade.php'],
            ['route_key' => 'services.index', 'name' => 'Services Hub', 'url' => '/services', 'view' => 'resources/views/services/index.blade.php'],
            ['route_key' => 'landing', 'name' => 'Strategy Call Landing', 'url' => '/landing', 'view' => 'resources/views/landing.blade.php'],
            ['route_key' => 'cybersecurity', 'name' => 'Cyber Security & Audit', 'url' => '/cyber-security', 'view' => 'resources/views/pages/cybersecurity.blade.php'],
            ['route_key' => 'industries.index', 'name' => 'Industries Index', 'url' => '/industries', 'view' => 'resources/views/industries/index.blade.php'],
            ['route_key' => 'blogs.index', 'name' => 'Insights & Blogs Index', 'url' => '/blogs', 'view' => 'resources/views/blogs/index.blade.php'],
            ['route_key' => 'assessment', 'name' => 'Tech Health Check', 'url' => '/assessment', 'view' => 'resources/views/pages/assessment.blade.php'],
            ['route_key' => 'calculator', 'name' => 'Automation ROI Calculator', 'url' => '/calculator', 'view' => 'resources/views/pages/calculator.blade.php'],
            ['route_key' => 'privacy-policy', 'name' => 'Privacy Policy', 'url' => '/privacy-policy', 'view' => 'resources/views/pages/privacy-policy.blade.php'],
        ];

        $services = class_exists(ServiceController::class) ? ServiceController::getServicesCatalog() : [];
        $serviceCount = count(array_filter($services, fn ($s) => empty($s['redirect_route'])));

        try {
            $industries = Industry::where('is_active', true)->get();
        } catch (\Throwable $e) {
            $industries = collect(Industry::getDefaultCatalog())->map(fn ($i) => (object) $i);
        }

        try {
            $blogs = Blog::where('is_active', true)->get();
        } catch (\Throwable $e) {
            $blogs = collect(BlogController::getDefaultCatalog())->map(fn ($b) => (object) $b);
        }

        try {
            $overrides = Schema::hasTable('seo_metadata') ? SeoMetadata::all()->keyBy('route_key') : collect();
        } catch (\Throwable $e) {
            $overrides = collect();
        }

        $missingTitles = [];
        $missingDescriptions = [];
        $missingH1 = [];
        $missingAlt = [];
        $missingCanonical = [];
        $noindexPages = [];
        $brokenInternalLinks = [];

        foreach ($staticTargets as $t) {
            $fullPath = base_path($t['view']);
            if (!File::exists($fullPath)) {
                continue;
            }
            $html = File::get($fullPath);
            $usesSeoMeta = Str::contains($html, '<x-seo.meta');

            if (!$usesSeoMeta && !preg_match('/<title>.+?<\/title>/is', $html)) {
                $missingTitles[] = $t['url'];
            }
            if (!$usesSeoMeta && !preg_match('/name=["\']description["\']/i', $html)) {
                $missingDescriptions[] = $t['url'];
            }
            if (!$usesSeoMeta && !preg_match('/rel=["\']canonical["\']/i', $html)) {
                $missingCanonical[] = $t['url'];
            }
            if (!preg_match('/<h1\b/i', $html)) {
                $missingH1[] = $t['url'];
            }

            if (preg_match_all('/<img\s+([^>]+)>/i', $html, $imgMatches)) {
                foreach ($imgMatches[1] as $attrs) {
                    if (!preg_match('/\balt\s*=\s*["\'][^"\']+["\']/i', $attrs)) {
                        $missingAlt[] = $t['url'];
                        break;
                    }
                }
            }

            $override = $overrides->get($t['route_key']);
            if ($override && !$override->is_indexable) {
                $noindexPages[] = $t['url'];
            }
        }

        $blogSeoDone = 0;
        foreach ($blogs as $b) {
            $hasTitle = !empty($b->seo_title) || !empty($b->title);
            $hasDesc = !empty($b->meta_description) || !empty($b->description);
            if ($hasTitle && $hasDesc) {
                $blogSeoDone++;
            }
        }
        $blogSeoPct = $blogs->count() > 0 ? (int)round(($blogSeoDone / $blogs->count()) * 100) : 100;

        $industrySeoDone = 0;
        foreach ($industries as $ind) {
            if (!empty($ind->seo_title) && !empty($ind->meta_desc)) {
                $industrySeoDone++;
            }
        }
        $industrySeoPct = $industries->count() > 0 ? (int)round(($industrySeoDone / $industries->count()) * 100) : 100;

        $robotsPath = public_path('robots.txt');
        $robotsContent = File::exists($robotsPath) ? File::get($robotsPath) : '';
        $robotsOk = File::exists($robotsPath)
            && Str::contains($robotsContent, 'Disallow: /admin')
            && Str::contains($robotsContent, 'Sitemap:');

        $totalIndexable = count($staticTargets) + $serviceCount + $industries->count() + $blogs->count() - count($noindexPages);

        return [
            'total_indexable_pages' => max(0, $totalIndexable),
            'service_pages_count' => $serviceCount,
            'industry_pages_count' => $industries->count(),
            'blog_pages_count' => $blogs->count(),
            'missing_titles' => $missingTitles,
            'missing_descriptions' => $missingDescriptions,
            'missing_h1' => $missingH1,
            'missing_alt' => $missingAlt,
            'missing_canonical' => $missingCanonical,
            'broken_internal_links' => $brokenInternalLinks,
            'noindex_pages' => $noindexPages,
            'sitemap_status' => File::exists(resource_path('views/sitemap.blade.php')) ? 'Active (Dynamic XML)' : 'Missing',
            'robots_status' => $robotsOk ? 'Configured & Valid' : 'Needs Review',
            'blog_seo_completion' => $blogSeoPct,
            'industry_seo_completion' => $industrySeoPct,
            'ga4_configured' => !empty(config('seo.analytics.ga4_measurement_id')),
            'gtm_configured' => !empty(config('seo.analytics.gtm_container_id')),
            'gsc_configured' => !empty(config('seo.analytics.google_site_verification')),
            'overrides_count' => $overrides->count(),
        ];
    }
}
