<?php

namespace Tests\Unit;

use App\Services\SeoService;
use Tests\TestCase;

class SeoServiceTest extends TestCase
{
    public function test_canonical_url_normalizes_to_https_www(): void
    {
        $this->assertEquals('https://www.thenexteck.com/', SeoService::canonicalUrl('/'));
        $this->assertEquals('https://www.thenexteck.com/services/ai-development', SeoService::canonicalUrl('/services/ai-development'));
        $this->assertEquals('https://www.thenexteck.com/blogs/test-post', SeoService::canonicalUrl('http://thenexteck.com/blogs/test-post'));
    }

    public function test_clamp_text_respects_length_and_word_boundaries(): void
    {
        $short = SeoService::clampText('Custom Software Company UK | Nexteck', 60);
        $this->assertEquals('Custom Software Company UK | Nexteck', $short);

        $long = SeoService::clampText(str_repeat('Enterprise software architecture ', 10), 60);
        $this->assertLessThanOrEqual(60, mb_strlen($long));
    }

    public function test_validate_json_ld_rejects_invalid_json_and_accepts_valid(): void
    {
        $this->assertNull(SeoService::validateJsonLd('{invalid json'));
        $this->assertNull(SeoService::validateJsonLd(''));

        $valid = SeoService::validateJsonLd('{"@type":"WebPage","name":"Nexteck"}');
        $this->assertIsArray($valid);
        $this->assertEquals('https://schema.org', $valid['@context']);
        $this->assertEquals('WebPage', $valid['@type']);
    }

    public function test_organization_schema_contains_required_url_and_markets(): void
    {
        $org = SeoService::organizationSchema();
        $this->assertEquals('https://www.thenexteck.com/', $org['url']);
        $this->assertContains('Organization', $org['@type']);
        $this->assertContains('United Kingdom', $org['areaServed']);
        $this->assertContains('United States', $org['areaServed']);
        $this->assertContains('United Arab Emirates', $org['areaServed']);
    }
}
