<?php

namespace App\Support;

use Illuminate\Support\Collection;

/**
 * Hand-written guides from config/guides.php (English only: they are not
 * machine-translated, so they exist once, at /guides/{slug}).
 */
class Guides
{
    /** The author page of the guides' writer (the founder), linked from every byline. */
    public const AUTHOR_PATH = '/about/m-alamgir-saeed';

    /** Tool pages that are not a tool name to link from guide text (comparison pages). */
    private const NOT_AUTO_LINKED = ['sejda-alternative'];

    /** @var array<string, array{guide: array<string, mixed>, links: list<array{0: string, 1: string}>}> */
    private static array $linked = [];

    /** @return Collection<string, array<string, mixed>> */
    public static function all(): Collection
    {
        return collect(config('guides', []))
            ->map(fn (array $guide, string $slug) => self::withToolLinks($guide + ['slug' => $slug, 'related' => [], 'faqs' => [], 'sources' => []]))
            ->sortByDesc('published');
    }

    /**
     * Every tool mentioned by name in a guide's body links to its tool page once: the FIRST plain
     * mention in the section paragraphs and lists (never headings, the intro, the FAQ or the tool's
     * own "Try the free ..." button) becomes "[Name](/slug)". Tools the guide already links are left
     * alone. Done at load time, so new guides get their links automatically.
     *
     * @return list<array{0: string, 1: string}> [anchor, path] pairs added to this guide
     */
    public static function autoLinks(array $guide): array
    {
        return self::linkGuide($guide)['links'];
    }

    private static function withToolLinks(array $guide): array
    {
        return self::linkGuide($guide)['guide'];
    }

    /** @return array{guide: array<string, mixed>, links: list<array{0: string, 1: string}>} */
    private static function linkGuide(array $guide): array
    {
        $key = $guide['slug'].'|'.md5(serialize($guide['sections'] ?? []));
        if (isset(self::$linked[$key])) {
            return self::$linked[$key];
        }

        // Tool names, longest first, so "Edit PDF Text" wins over "Edit PDF".
        $names = [];
        foreach (config('tools', []) as $slug => $tool) {
            if (! in_array($slug, self::NOT_AUTO_LINKED, true) && ! empty($tool['name'])) {
                $names[$tool['name']] = '/'.$slug;
            }
        }
        uksort($names, fn (string $a, string $b) => strlen($b) <=> strlen($a) ?: strcmp($a, $b));

        // Body texts in reading order, as references so a link can be written back in place.
        $texts = [];
        foreach ($guide['sections'] ?? [] as $i => $section) {
            foreach (array_keys($section['paragraphs'] ?? []) as $j) {
                $texts[] = ['paragraphs', $i, $j];
            }
            foreach (array_keys($section['list'] ?? []) as $j) {
                $texts[] = ['list', $i, $j];
            }
        }

        $body = implode(PHP_EOL, array_map(fn (array $r) => $guide['sections'][$r[1]][$r[0]][$r[2]], $texts));
        preg_match_all('#\]\((/[a-z0-9/-]*)\)#', $body, $m);
        $linked = array_flip($m[1]);

        $links = [];
        foreach ($names as $name => $path) {
            if (isset($linked[$path])) {
                continue;
            }
            foreach ($texts as [$field, $i, $j]) {
                $text = $guide['sections'][$i][$field][$j];
                $pos = self::plainMention($text, $name, array_keys($names));
                if ($pos !== null) {
                    $guide['sections'][$i][$field][$j] = substr($text, 0, $pos).'['.$name.']('.$path.')'.substr($text, $pos + strlen($name));
                    $linked[$path] = true;
                    $links[] = [$name, $path];
                    break;
                }
            }
        }

        return self::$linked[$key] = ['guide' => $guide, 'links' => $links];
    }

    /**
     * Byte offset of the first mention of $name that is a whole phrase, outside any existing
     * "[...](...)" link and outside **bold**, and not the start of a longer tool name.
     *
     * @param  list<string>  $allNames
     */
    private static function plainMention(string $text, string $name, array $allNames): ?int
    {
        // Mask existing links and bold spans so nothing inside them can match.
        $masked = preg_replace_callback('#\[[^\]]*\]\([^)]*\)|\*\*.+?\*\*#', fn (array $x) => str_repeat("\0", strlen($x[0])), $text);
        $longer = array_values(array_filter($allNames, fn (string $n) => $n !== $name && str_starts_with($n, $name)));

        $offset = 0;
        while (preg_match('/(?<![A-Za-z0-9])'.preg_quote($name, '/').'(?![A-Za-z0-9])/', $masked, $hit, PREG_OFFSET_CAPTURE, $offset)) {
            $pos = $hit[0][1];
            $isLonger = false;
            foreach ($longer as $n) {
                if (substr($text, $pos, strlen($n)) === $n) {
                    $isLonger = true;
                    break;
                }
            }
            if (! $isLonger) {
                return $pos;
            }
            $offset = $pos + strlen($name);
        }

        return null;
    }

    public static function find(string $slug): ?array
    {
        return self::all()->get($slug);
    }

    /** The guide that explains a tool, if there is one. */
    public static function forTool(string $toolSlug): ?array
    {
        return self::all()->first(fn (array $guide) => $guide['tool'] === $toolSlug);
    }

    /** Guides about any of these tools, for category pages. @return array<int, array<string, string>> */
    public static function forTools(array $toolSlugs): array
    {
        return self::all()
            ->filter(fn (array $guide) => in_array($guide['tool'], $toolSlugs, true))
            ->map(fn (array $guide) => self::summary($guide))
            ->values()->all();
    }

    /** Short card data for lists and the React app. */
    public static function summary(array $guide): array
    {
        return [
            'slug' => $guide['slug'],
            'title' => $guide['h1'],
            'description' => $guide['description'],
            'tool' => $guide['tool'],
            'published' => $guide['published'],
        ];
    }

    /**
     * Other guides to read next: those about the same tool first, then those sharing a related
     * tool, then the newest. Gives every guide internal links from its siblings.
     *
     * @return list<array<string, mixed>> summaries
     */
    public static function relatedTo(array $guide, int $limit = 3): array
    {
        $tools = array_merge([$guide['tool']], $guide['related'] ?? []);

        return self::all()
            ->reject(fn (array $other) => $other['slug'] === $guide['slug'])
            ->sortByDesc(fn (array $other) => match (true) {
                $other['tool'] === $guide['tool'] => 2,
                array_intersect($tools, array_merge([$other['tool']], $other['related'])) !== [] => 1,
                default => 0,
            })
            ->take($limit)
            ->map(fn (array $other) => self::summary($other))
            ->values()->all();
    }

    /**
     * Guide text with inline links: "[anchor](/tool-slug)" becomes a link to that page; everything else
     * is escaped. Unknown paths stay plain text, so a typo never ships a broken link.
     */
    /** Anchor id for a guide heading (same rule as headingId() in resources/js/pages/Guides.jsx). */
    public static function headingId(string $heading): string
    {
        return trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($heading)), '-');
    }

    public static function inline(string $text): \Illuminate\Support\HtmlString
    {
        $parts = preg_split('#\[([^\]]+)\]\((/[a-z0-9/-]*)\)#', $text, -1, PREG_SPLIT_DELIM_CAPTURE);
        $html = '';
        foreach ($parts as $i => $part) {
            $html .= match ($i % 3) {
                0 => preg_replace('#\*\*(.+?)\*\*#', '<strong>$1</strong>', e($part)),
                1 => self::linkable($parts[$i + 1]) ? '<a href="'.e(url($parts[$i + 1])).'">'.e($part).'</a>' : e($part),
                default => '',
            };
        }

        return new \Illuminate\Support\HtmlString($html);
    }

    private static function linkable(string $path): bool
    {
        $slug = ltrim($path, '/');

        return array_key_exists($slug, config('tools', [])) || str_starts_with($slug, 'guides/') && self::find(substr($slug, 7)) !== null;
    }

    public static function author(): string
    {
        return (string) (config('site.founder')['name'] ?? config('site.name'));
    }

    /** Link text for one of the founder's profiles: the site's name ("LinkedIn"), else its host. */
    public static function profileLabel(string $url): string
    {
        $host = preg_replace('/^www\./', '', (string) parse_url($url, PHP_URL_HOST));

        return match ($host) {
            'linkedin.com' => 'LinkedIn',
            'crunchbase.com' => 'Crunchbase',
            'github.com' => 'GitHub',
            'x.com', 'twitter.com' => 'X',
            default => $host,
        };
    }

    /** Absolute URL of the author page (English only). */
    public static function authorUrl(): string
    {
        return Seo::absoluteUrl(self::AUTHOR_PATH);
    }
}
