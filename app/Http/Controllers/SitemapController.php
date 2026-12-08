<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Industry;
use App\Models\SeoMetadata;
use App\Services\SeoService;
use Illuminate\Support\Facades\Schema;

class SitemapController extends Controller
{
    /**
     * Generate dynamic XML sitemap with canonical, indexable public URLs only.
     */
    public function index()
    {
        $now = now()->utc()->toAtomString();
        $urls = [];

        $noindexRoutes = [];
        try {
            if (Schema::hasTable('seo_metadata')) {
                $noindexRoutes = SeoMetadata::where('is_indexable', false)->pluck('route_key')->toArray();
            }
        } catch (\Throwable $e) {
            $noindexRoutes = [];
        }

        $addUrl = function (string $path, string $priority, string $changefreq, ?string $lastmod = null, ?string $routeKey = null) use (&$urls, $now, $noindexRoutes) {
            if ($routeKey && in_array($routeKey, $noindexRoutes, true)) {
                return;
            }
            $urls[] = [
                'loc' => SeoService::canonicalUrl($path),
                'lastmod' => $lastmod ?: $now,
                'changefreq' => $changefreq,
                'priority' => $priority,
            ];
        };

        // Core public pages
        $addUrl('/', '1.0', 'weekly', $now, 'home');
        $addUrl('/services', '0.95', 'weekly', $now, 'services.index');

        foreach (ServiceController::getServicesCatalog() as $slug => $service) {
            if (!empty($service['redirect_route'])) {
                continue;
            }
            $addUrl('/services/' . $slug, '0.9', 'weekly', $now, 'service:' . $slug);
        }

        $addUrl('/cyber-security', '0.9', 'weekly', $now, 'cybersecurity');
        $addUrl('/landing', '0.9', 'weekly', $now, 'landing');
        $addUrl('/assessment', '0.85', 'monthly', $now, 'assessment');
        $addUrl('/calculator', '0.85', 'monthly', $now, 'calculator');
        $addUrl('/industries', '0.9', 'weekly', $now, 'industries.index');

        // Dynamic active industries (fallback to default catalog)
        try {
            $industries = Industry::where('is_active', true)->orderBy('sort_order', 'asc')->get();
        } catch (\Throwable $e) {
            $industries = collect(Industry::getDefaultCatalog())->map(fn ($item) => (object) $item);
        }

        foreach ($industries as $industry) {
            $slug = is_object($industry) ? $industry->slug : $industry['slug'];
            $updated = (is_object($industry) && !empty($industry->updated_at))
                ? $industry->updated_at->copy()->utc()->toAtomString()
                : $now;
            $addUrl('/industries/' . $slug, '0.85', 'weekly', $updated, 'industry:' . $slug);
        }

        // Blogs index & active blog posts
        $addUrl('/blogs', '0.85', 'daily', $now, 'blogs.index');

        try {
            $blogs = Blog::where('is_active', true)->latest()->get();
        } catch (\Throwable $e) {
            $blogs = collect(BlogController::getDefaultCatalog())->map(fn ($item) => (object) $item);
        }

        foreach ($blogs as $blog) {
            $slug = is_object($blog) ? $blog->slug : $blog['slug'];
            $updated = (is_object($blog) && !empty($blog->updated_at))
                ? $blog->updated_at->copy()->utc()->toAtomString()
                : $now;
            $addUrl('/blogs/' . $slug, '0.75', 'monthly', $updated, 'blog:' . $slug);
        }

        $addUrl('/privacy-policy', '0.4', 'yearly', $now, 'privacy-policy');

        $content = view('sitemap', compact('urls'))->render();

        return response($content, 200)
            ->header('Content-Type', 'application/xml; charset=UTF-8')
            ->header('Cache-Control', 'public, max-age=3600');
    }
}
