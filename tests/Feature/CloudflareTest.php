<?php

namespace Tests\Feature;

use Tests\TestCase;

class CloudflareTest extends TestCase
{
    public function test_what_is_my_ip_shows_the_visitor_ip_from_cf_connecting_ip_behind_cloudflare(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '172.70.1.20'])
            ->withHeaders(['CF-Connecting-IP' => '198.51.100.23', 'X-Forwarded-For' => '6.6.6.6, 198.51.100.23'])
            ->getJson('/api/ip')
            ->assertExactJson(['ip' => '198.51.100.23', 'version' => 'IPv4']);

        $this->withServerVariables(['REMOTE_ADDR' => '2606:4700:10::6816:1'])
            ->withHeaders(['CF-Connecting-IP' => '2001:db8::7'])
            ->getJson('/api/ip')
            ->assertExactJson(['ip' => '2001:db8::7', 'version' => 'IPv6']);
    }

    public function test_cf_connecting_ip_from_a_non_cloudflare_address_is_ignored(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '203.0.113.9'])
            ->withHeaders(['CF-Connecting-IP' => '1.2.3.4'])
            ->getJson('/api/ip')
            ->assertJsonPath('ip', '203.0.113.9');
    }

    public function test_invalid_cf_connecting_ip_falls_back_to_the_remote_address(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '172.70.1.20'])
            ->withHeaders(['CF-Connecting-IP' => 'not-an-ip'])
            ->getJson('/api/ip')
            ->assertJsonPath('ip', '172.70.1.20');
    }

    public function test_api_responses_are_never_cached(): void
    {
        foreach (['/api/site', '/api/ip', '/api/tools/merge-pdf'] as $url) {
            $this->assertSame('no-store, private', $this->getJson($url)->headers->get('Cache-Control'), $url);
        }
    }

    public function test_public_html_has_short_browser_cache_and_long_edge_cache_and_no_cookies(): void
    {
        foreach (['/', '/merge-pdf', '/guides/how-to-merge-pdf-files', '/category/pdf-tools'] as $url) {
            $response = $this->get($url)->assertOk();
            $cache = (string) $response->headers->get('Cache-Control');
            $this->assertStringContainsString('max-age=600', $cache, $url);
            $this->assertStringContainsString('s-maxage=86400', $cache, $url);
            $this->assertStringContainsString('public', $cache, $url);
            $this->assertSame([], $response->headers->getCookies(), $url);
        }
    }

    public function test_missing_pages_are_a_real_noindex_404(): void
    {
        $response = $this->get('/this-page-does-not-exist')->assertNotFound();
        $this->assertStringContainsString('noindex', $response->getContent());
    }
}
