<?php

namespace Tests\Feature;

use App\Http\Middleware\TrackVisitorMiddleware;
use App\Models\User;
use Illuminate\Support\Facades\Config;
use Tests\TestCase;

class SeoImplementationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // Use in-memory SQLite so feature tests run offline without external MySQL
        Config::set('database.default', 'sqlite');
        Config::set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]);

        // Skip external IP geo lookups / remote DB visitor logging in HTTP tests
        $this->withoutMiddleware(TrackVisitorMiddleware::class);
    }

    public function test_all_primary_public_routes_return_200_with_valid_seo_tags(): void
    {
        $routes = [
            '/',
            '/services',
            '/services/custom-software-development',
            '/services/ai-development',
            '/services/business-automation',
            '/services/erp-development',
            '/services/crm-development',
            '/services/system-integration',
            '/services/it-consulting',
            '/cyber-security',
            '/landing',
            '/industries',
            '/industries/banking-fintech',
            '/industries/logistics-supply-chain',
            '/blogs',
            '/blogs/spare-parts-oem-sourcing-oil-gas-petrochemicals',
            '/assessment',
            '/calculator',
            '/privacy-policy',
        ];

        foreach ($routes as $uri) {
            $response = $this->get($uri);
            $response->assertStatus(200);

            $html = $response->getContent();

            // Exactly 1 <title> (<= 55 chars), 1 meta description (<= 140 chars), 1 canonical, og:image, H1, JSON-LD
            $this->assertEquals(1, preg_match_all('/<title\b[^>]*>(.*?)<\/title>/is', $html, $tMatch), "Expected single <title> on {$uri}");
            $this->assertLessThanOrEqual(55, mb_strlen(html_entity_decode(trim($tMatch[1][0] ?? ''))), "Title too long on {$uri}");

            $this->assertEquals(1, preg_match_all('/<meta\s+name=["\']description["\']\s+content=["\'](.*?)["\']/is', $html, $dMatch), "Expected single meta description on {$uri}");
            $this->assertLessThanOrEqual(140, mb_strlen(html_entity_decode(trim($dMatch[1][0] ?? ''))), "Description too long on {$uri}");

            $this->assertEquals(1, preg_match_all('/<link\s+rel=["\']canonical["\']/i', $html), "Expected single canonical tag on {$uri}");
            $this->assertStringContainsString('property="og:image"', $html, "Missing og:image on {$uri}");
            $this->assertEquals(1, preg_match_all('/<h1\b/i', $html), "Expected single <h1> on {$uri}");
            $this->assertStringContainsString('application/ld+json', $html, "Missing JSON-LD on {$uri}");

            // Zero heading skips across every public route
            preg_match_all('/<(h[1-6])\b[^>]*>/i', $html, $hmRoute);
            $prevH = 0;
            foreach ($hmRoute[1] as $hTag) {
                $lvl = (int) substr($hTag, 1);
                if ($prevH > 0) {
                    $this->assertLessThanOrEqual($prevH + 1, $lvl, "Heading hierarchy skipped from H{$prevH} to H{$lvl} on {$uri}");
                }
                $prevH = $lvl;
            }

            // Every image on every public route has width, height, and alt
            if (preg_match_all('/<img\s+([^>]+)>/i', $html, $imRoute)) {
                foreach ($imRoute[1] as $attrs) {
                    $this->assertMatchesRegularExpression('/\bwidth\s*=/i', $attrs, "Image missing width on {$uri}");
                    $this->assertMatchesRegularExpression('/\bheight\s*=/i', $attrs, "Image missing height on {$uri}");
                    $this->assertMatchesRegularExpression('/\balt\s*=/i', $attrs, "Image missing alt on {$uri}");
                }
            }

            // Ensure all JSON-LD blocks decode as valid JSON
            preg_match_all('/<script\s+type=["\']application\/ld\+json["\'][^>]*>(.*?)<\/script>/is', $html, $ldMatches);
            $this->assertNotEmpty($ldMatches[1], "No JSON-LD blocks found on {$uri}");
            foreach ($ldMatches[1] as $rawJson) {
                $decoded = json_decode(trim($rawJson), true);
                $this->assertEquals(JSON_ERROR_NONE, json_last_error(), "Invalid JSON-LD on {$uri}: " . json_last_error_msg());
            }
        }
    }

    public function test_homepage_has_short_title_description_and_no_generic_read_more(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $html = $response->getContent();

        preg_match('/<title>(.*?)<\/title>/is', $html, $tMatch);
        $title = html_entity_decode(trim($tMatch[1] ?? ''));
        $this->assertLessThanOrEqual(60, mb_strlen($title), "Homepage title too long: {$title}");

        preg_match('/<meta\s+name=["\']description["\']\s+content=["\'](.*?)["\']/is', $html, $dMatch);
        $desc = html_entity_decode(trim($dMatch[1] ?? ''));
        $this->assertLessThanOrEqual(155, mb_strlen($desc), "Homepage description too long: {$desc}");

        $this->assertStringContainsString('"url": "https://www.thenexteck.com/"', $html);
        $this->assertDoesNotMatchRegularExpression('/>\s*Read More\s*</i', $html);
        $this->assertDoesNotMatchRegularExpression('/>\s*Learn More\s*</i', $html);

        // Verify zero heading hierarchy skips and zero images missing width/height/alt
        preg_match_all('/<(h[1-6])\b[^>]*>/i', $html, $hm);
        $prev = 0;
        foreach ($hm[1] as $h) {
            $lvl = (int) substr($h, 1);
            if ($prev > 0) {
                $this->assertLessThanOrEqual($prev + 1, $lvl, "Heading hierarchy skipped from H{$prev} to H{$lvl}");
            }
            $prev = $lvl;
        }

        preg_match_all('/<img\s+([^>]+)>/i', $html, $im);
        $this->assertNotEmpty($im[1]);
        foreach ($im[1] as $attrs) {
            $this->assertMatchesRegularExpression('/\bwidth\s*=/i', $attrs, 'Image missing width attribute');
            $this->assertMatchesRegularExpression('/\bheight\s*=/i', $attrs, 'Image missing height attribute');
            $this->assertMatchesRegularExpression('/\balt\s*=/i', $attrs, 'Image missing alt attribute');
        }
    }

    public function test_301_redirects_and_404_behavior(): void
    {
        $redirects = [
            '/home' => '/',
            '/cybersecurity' => '/cyber-security',
            '/toolkit' => '/cyber-security',
            '/services/cyber-security' => '/cyber-security',
            '/industries/railways-pearlconrail' => '/industries/railways',
            '/industries/rail-engineering' => '/industries/railways',
            '/industries/smart-factory-automation' => '/industries/manufacturing-plants',
            '/industries/financial-services' => '/industries/banking-fintech',
            '/industries/healthcare' => '/industries/lab-medical-equipment',
            '/industries/retail-ecommerce' => '/industries/e-commerce',
        ];

        foreach ($redirects as $from => $to) {
            $res = $this->get($from);
            $res->assertStatus(301);
            $locationPath = parse_url($res->headers->get('Location'), PHP_URL_PATH) ?: '/';
            $this->assertEquals($to, $locationPath, "Unexpected redirect target for {$from}");
        }

        $notFound = $this->get('/this-route-definitely-does-not-exist-404');
        $notFound->assertStatus(404);
        $notFound->assertSee('noindex, follow', false);
    }

    public function test_sitemap_xml_is_valid_and_excludes_admin_and_setup_routes(): void
    {
        $res = $this->get('/sitemap.xml');
        $res->assertStatus(200);
        $this->assertStringContainsString('xml', strtolower($res->headers->get('Content-Type')));

        $xml = $res->getContent();
        $parsed = @simplexml_load_string($xml);
        $this->assertNotFalse($parsed, 'sitemap.xml must be valid XML');

        $this->assertStringContainsString('https://www.thenexteck.com/services/custom-software-development', $xml);
        $this->assertStringContainsString('https://www.thenexteck.com/industries/logistics-supply-chain', $xml);
        $this->assertStringNotContainsString('/admin', $xml);
        $this->assertStringNotContainsString('/login', $xml);
        $this->assertStringNotContainsString('/run-migrations', $xml);
        $this->assertStringNotContainsString('/setup-', $xml);
    }

    public function test_robots_txt_blocks_admin_and_allows_ai_crawlers(): void
    {
        $robots = file_get_contents(public_path('robots.txt'));
        $this->assertStringContainsString('Disallow: /admin', $robots);
        $this->assertStringContainsString('User-agent: GPTBot', $robots);
        $this->assertStringContainsString('User-agent: OAI-SearchBot', $robots);
        $this->assertStringContainsString('User-agent: PerplexityBot', $robots);
        $this->assertStringContainsString('User-agent: ClaudeBot', $robots);
        $this->assertStringContainsString('Sitemap: https://www.thenexteck.com/sitemap.xml', $robots);
    }

    public function test_admin_seo_dashboard_requires_authentication(): void
    {
        $guestRes = $this->get('/admin/seo');
        $guestRes->assertRedirect('/admin/login');

        $user = new User(['id' => 1, 'name' => 'Admin', 'email' => 'admin@nexteck.co.uk']);
        $authRes = $this->actingAs($user)->get('/admin/seo');
        $authRes->assertStatus(200);
        $authRes->assertSee('SEO Health Dashboard');

        $editRes = $this->actingAs($user)->get('/admin/seo/home/edit');
        $editRes->assertStatus(200);
        $editRes->assertSee('Edit Page SEO');

        // Reject invalid custom JSON-LD
        $badJson = $this->actingAs($user)->put('/admin/seo/home', [
            'page_name' => 'Homepage',
            'custom_json_ld' => '{bad json',
            'is_indexable' => '1',
        ]);
        $badJson->assertSessionHasErrors('custom_json_ld');

        // Save valid metadata override & confirm HTML tags are stripped and quotes/ampersands are escaped on homepage
        $goodSave = $this->actingAs($user)->put('/admin/seo/home', [
            'page_name' => 'Homepage',
            'seo_title' => 'Custom Software UK & <script>alert(1)</script> "AI" | Nexteck',
            'meta_description' => 'UK enterprise software development & AI integration.',
            'is_indexable' => '1',
        ]);
        $goodSave->assertRedirect('/admin/seo');

        $homeRes = $this->get('/');
        $homeRes->assertStatus(200);
        $homeRes->assertDontSee('<script>alert(1)</script>', false);
        $homeRes->assertSee('Custom Software UK &amp;', false);
    }

    public function test_existing_admin_and_form_routes_work(): void
    {
        $user = new User(['id' => 1, 'name' => 'Admin', 'email' => 'admin@nexteck.co.uk']);
        $this->actingAs($user)->get('/admin/blogs/create')->assertStatus(200);
        $this->actingAs($user)->get('/admin/industries/create')->assertStatus(200);

        $invalidLead = $this->postJson('/submit-strategy-call', []);
        $invalidLead->assertStatus(422);

        $invalidCyber = $this->postJson('/cyber-security/audit', []);
        $invalidCyber->assertStatus(422);

        $setupSeo = $this->get('/setup-seo-tables');
        $setupSeo->assertStatus(200)->assertJson(['status' => 'success']);
    }
}
