<?php

namespace Tests\Feature;

use App\Support\Guides;
use Tests\TestCase;

class GuideToolLinksTest extends TestCase
{
    public function test_first_plain_tool_mentions_in_the_merge_guide_link_to_their_tools(): void
    {
        $html = $this->get('/guides/how-to-merge-pdf-files')->assertOk()->getContent();
        $article = explode('More guides', $html, 2)[0];

        $this->assertStringContainsString('<a href="'.url('/merge-pdf').'">Merge PDF</a>', $article);
        $this->assertStringContainsString('<a href="'.url('/rotate-pdf').'">Rotate PDF</a>', $article);
    }

    public function test_each_tool_is_auto_linked_at_most_once_and_never_twice_with_an_existing_link(): void
    {
        foreach (Guides::all() as $guide) {
            $body = collect($guide['sections'])->flatMap(fn ($s) => array_merge($s['paragraphs'] ?? [], $s['list'] ?? []))->implode("\n");
            preg_match_all('#\]\((/[a-z0-9-]+)\)#', $body, $m);
            $toolLinks = array_filter($m[1], fn ($p) => array_key_exists(ltrim($p, '/'), config('tools')));
            $added = array_column(Guides::autoLinks(config('guides.'.$guide['slug']) + ['slug' => $guide['slug']]), 1);

            $this->assertSame(count($added), count(array_unique($added)), $guide['slug']);
            foreach ($added as $path) {
                $this->assertSame(1, count(array_keys($toolLinks, $path)), $guide['slug'].' '.$path);
            }
        }
    }

    public function test_longer_tool_names_win_and_existing_links_and_bold_text_are_left_alone(): void
    {
        config(['guides' => ['t' => [
            'h1' => 'T', 'title' => 'T', 'description' => 'D', 'intro' => 'Merge PDF in the intro stays plain.', 'tool' => 'edit-pdf',
            'published' => '2026-11-30', 'updated' => '2026-11-30',
            'sections' => [[
                'heading' => 'Merge PDF heading',
                'paragraphs' => ['Use **Merge PDF** first, then [Split PDF](/split-pdf), then Edit PDF Text and later Edit PDF and Merge PDF.'],
            ]],
        ]]]);

        $text = Guides::find('t')['sections'][0]['paragraphs'][0];
        $this->assertSame('Use **Merge PDF** first, then [Split PDF](/split-pdf), then [Edit PDF Text](/edit-pdf-text) and later [Edit PDF](/edit-pdf) and [Merge PDF](/merge-pdf).', $text);
        $this->assertSame('Merge PDF heading', Guides::find('t')['sections'][0]['heading']);
    }
}
