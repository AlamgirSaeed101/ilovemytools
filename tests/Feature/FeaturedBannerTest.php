<?php

namespace Tests\Feature;

use Tests\TestCase;

class FeaturedBannerTest extends TestCase
{
    public function test_home_shows_the_sponsored_nashemanbot_banner_below_the_faq(): void
    {
        $html = $this->get('/')->assertOk()->getContent();

        $banner = strpos($html, 'class="feature-banner"');
        $this->assertNotFalse($banner);
        $this->assertGreaterThan(strpos($html, 'id="home-faq-heading"'), $banner);

        foreach (['FEATURED WEBSITE', 'Discover NashemanBot', 'Explore NashemanBot on its official website.', 'Visit NashemanBot', 'nashemanbot.io'] as $text) {
            $this->assertStringContainsString($text, $html);
        }
        $this->assertStringContainsString('<a class="feature-banner__button" href="https://nashemanbot.io/" target="_blank" rel="sponsored noopener">', $html);
    }

    public function test_banner_text_is_translated_on_german_and_italian_pages(): void
    {
        $this->assertStringContainsString('NashemanBot entdecken', $this->get('/de')->assertOk()->getContent());
        $this->assertStringContainsString('Scopri NashemanBot', $this->get('/it')->assertOk()->getContent());
    }

    public function test_banner_can_be_switched_off(): void
    {
        config(['site.featured_banner' => false]);

        $this->assertStringNotContainsString('class="feature-banner"', $this->get('/')->getContent());
    }

    public function test_banner_is_only_on_the_home_page(): void
    {
        $this->assertStringNotContainsString('class="feature-banner"', $this->get('/merge-pdf')->getContent());
    }

    public function test_english_guide_cards_are_left_out_of_other_languages_home_pages(): void
    {
        $this->assertStringContainsString('id="home-guides-heading"', $this->get('/')->getContent());
        $de = $this->get('/de')->getContent();
        $this->assertStringNotContainsString('id="home-guides-heading"', $de);
        $this->assertStringContainsString('/guides"', $de);
    }

    public function test_language_menu_links_only_ready_languages(): void
    {
        $html = $this->get('/merge-pdf')->getContent();
        preg_match('#<nav class="lang-list".*?</nav>#s', $html, $m);
        preg_match_all('#hreflang="([^"]+)"#', $m[0], $codes);

        $this->assertSame(['en', 'de', 'it'], $codes[1]);
    }
}
