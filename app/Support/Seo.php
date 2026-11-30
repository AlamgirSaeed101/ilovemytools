<?php

namespace App\Support;

/**
 * Builds everything that goes into <head> for SEO: title, meta description,
 * canonical URL, robots, Open Graph, Twitter card and JSON-LD structured data.
 *
 * Controllers create one of these and pass it to the view as $seo.
 */
class Seo
{
    public string $title;

    public string $description;

    public string $canonical;

    /** False on error pages: a URL that doesn't exist has no canonical. */
    public bool $hasCanonical = true;

    public string $robots = 'index, follow, max-image-preview:large';

    public string $ogType = 'website';

    public string $image;

    /** @var array<int, array<string, mixed>> */
    public array $schemas = [];

    /** @var array<int, array{name: string, url: string}> */
    public array $breadcrumbs = [];

    /** Logical path of this page (without the language prefix), used for hreflang links. */
    public ?string $path;

    /** Indexed in English only (legal pages): no hreflang, and the other languages' copies are noindex. */
    public bool $englishOnly = false;

    public function __construct(string $title, string $description, ?string $path = null)
    {
        $this->path = $path ?? self::logicalPath();
        $this->title = self::fullTitle($title);
        $this->description = self::limit($description, 160);
        $this->canonical = Locale::url($this->path);
        $this->image = self::absoluteUrl((string) config('site.og_image'));

        $this->schemas[] = $this->organizationSchema();
        $this->schemas[] = $this->websiteSchema();

        // Languages that are not ready (config locales.supported.*.ready) stay usable but aren't offered to search engines.
        if (! Locale::isIndexable()) {
            $this->noindex();
        }
    }

    public static function make(string $title, string $description, ?string $path = null): self
    {
        return new self($title, $description, $path);
    }

    /** The current request path without its language prefix ("es/about" -> "/about"). */
    public static function logicalPath(): string
    {
        $path = '/'.ltrim(request()->path(), '/');
        $prefix = Locale::prefix();
        if ($prefix !== '' && ($path === $prefix || str_starts_with($path, $prefix.'/'))) {
            $path = substr($path, strlen($prefix)) ?: '/';
        }

        return $path;
    }

    /**
     * hreflang links: the same page in every indexable language, plus x-default (English).
     * None for noindex pages, English-only pages and pages without language versions (guides),
     * so hreflang never points at a redirect or a noindex page.
     *
     * @return array<int, array{hreflang: string, href: string}>
     */
    public function alternates(): array
    {
        if ($this->robots !== 'index, follow, max-image-preview:large' || $this->path === null || $this->englishOnly) {
            return [];
        }
        $links = [];
        foreach (Locale::indexable() as $code) {
            $links[] = ['hreflang' => Locale::hreflang($code), 'href' => Locale::url($this->path, $code)];
        }
        $links[] = ['hreflang' => 'x-default', 'href' => Locale::url($this->path, Locale::default())];

        return $links;
    }

    public function noindex(): self
    {
        $this->robots = 'noindex, follow';

        return $this;
    }

    /** Indexed only in English: the copies in other languages are noindex and nothing gets hreflang. */
    public function englishOnly(): self
    {
        $this->englishOnly = true;
        if (Locale::current() !== Locale::default()) {
            $this->noindex();
        }

        return $this;
    }

    public function addSchema(array $schema): self
    {
        $this->schemas[] = $schema;

        return $this;
    }

    /** @param array<int, array{0: string, 1: string}> $items [name, path] pairs, Home is added first */
    public function breadcrumbs(array $items): self
    {
        $this->breadcrumbs = [['name' => Locale::t('Home'), 'url' => Locale::url('/')]];
        foreach ($items as [$name, $path]) {
            $this->breadcrumbs[] = ['name' => $name, 'url' => Locale::url($path)];
        }

        $this->schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => collect($this->breadcrumbs)->values()->map(fn ($crumb, $i) => [
                '@type' => 'ListItem',
                'position' => $i + 1,
                'name' => $crumb['name'],
                'item' => $crumb['url'],
            ])->all(),
        ];

        return $this;
    }

    /** @param array<int, array{q: string, a: string}> $faqs */
    public function faqs(array $faqs): self
    {
        if ($faqs === []) {
            return $this;
        }

        $this->schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($faq) => [
                '@type' => 'Question',
                'name' => $faq['q'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $faq['a']],
            ], $faqs),
        ];

        return $this;
    }

    /** Marks which parts of the page a voice assistant / AI answer engine can read aloud. */
    public function speakable(array $cssSelector): self
    {
        $this->schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            'name' => $this->title,
            'url' => $this->canonical,
            'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => $cssSelector],
        ];

        return $this;
    }

    public function tool(array $tool): self
    {
        $this->image = $this->toolImage($tool['slug'] ?? '');

        $this->schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebApplication',
            '@id' => $this->canonical.'#app',
            'name' => $tool['name'],
            'url' => $this->canonical,
            'mainEntityOfPage' => ['@id' => $this->canonical.'#webpage'],
            'description' => $tool['description'],
            'applicationCategory' => $tool['category'] === 'developer-tools' ? 'DeveloperApplication' : 'UtilitiesApplication',
            'operatingSystem' => 'Any',
            'browserRequirements' => 'Requires JavaScript. Works in all modern browsers.',
            'isAccessibleForFree' => true,
            'offers' => ['@type' => 'Offer', 'price' => '0', 'priceCurrency' => 'USD'],
            'featureList' => implode(', ', $tool['features']),
            'dateModified' => $tool['updated'] ?? null,
            'screenshot' => ($shot = SiteData::screenshot($tool['slug'])) ? [
                '@type' => 'ImageObject',
                'url' => self::absoluteUrl(ltrim($shot['url'], '/')),
                'width' => $shot['width'],
                'height' => $shot['height'],
                'caption' => $shot['alt'],
            ] : null,
            'inLanguage' => Locale::hreflang(Locale::current()),
            'image' => $this->toolImage($tool['slug'] ?? ''),
            'author' => ['@id' => self::absoluteUrl('/').'#organization'],
            'publisher' => ['@id' => self::absoluteUrl('/').'#organization'],
        ];

        // The page itself, with the parts a voice assistant can read aloud.
        $this->schemas[] = array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $this->canonical.'#webpage',
            'name' => $this->title,
            'url' => $this->canonical,
            'description' => $tool['description'],
            'mainEntity' => ['@id' => $this->canonical.'#app'],
            'inLanguage' => Locale::hreflang(Locale::current()),
            'dateModified' => $tool['updated'] ?? null,
            'isPartOf' => ['@id' => self::absoluteUrl('/').'#website'],
            'publisher' => ['@id' => self::absoluteUrl('/').'#organization'],
            // schema.org expects an ImageObject here, not a bare URL.
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => $this->image, 'width' => 1200, 'height' => 630],
            'speakable' => ['@type' => 'SpeakableSpecification', 'cssSelector' => ['h1', '.tool-intro']],
            'citation' => array_map(fn ($source) => ['@type' => 'CreativeWork', 'name' => $source['title'], 'url' => $source['url']], $tool['sources'] ?? []) ?: null,
        ], fn ($value) => $value !== null);

        // "How to use" steps, which answer engines can quote as a list.
        if (! empty($tool['steps'])) {
            $this->schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'HowTo',
                'name' => Locale::t('How to use the {name} tool', ['name' => $tool['name']]),
                'description' => $tool['tagline'] ?? $tool['description'],
                'tool' => ['@type' => 'HowToTool', 'name' => $tool['name']],
                'totalTime' => 'PT1M',
                'step' => array_map(fn ($text, $i) => [
                    '@type' => 'HowToStep',
                    'position' => $i + 1,
                    'name' => $text,
                    'text' => $text,
                    'url' => $this->canonical.'#how-to',
                ], array_values($tool['steps']), array_keys(array_values($tool['steps']))),
            ];
        }

        return $this;
    }

    /** A hand-written guide: Article schema with a named author. */
    public function article(array $guide, string $author): self
    {
        $this->schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $guide['h1'],
            'description' => $guide['description'],
            'url' => $this->canonical,
            'image' => $this->image,
            'inLanguage' => 'en',
            'datePublished' => $guide['published'],
            'dateModified' => $guide['updated'],
            'author' => ['@type' => 'Person', '@id' => Guides::authorUrl().'#person', 'name' => $author, 'url' => Guides::authorUrl()],
            'publisher' => ['@id' => self::absoluteUrl('/').'#organization'],
            'mainEntityOfPage' => $this->canonical,
            'citation' => array_map(fn ($s) => ['@type' => 'CreativeWork', 'name' => $s['title'], 'url' => $s['url']], $guide['sources'] ?? []),
        ];

        return $this;
    }

    /** The About page describes the organization behind the site. */
    public function about(): self
    {
        $this->schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'AboutPage',
            'name' => $this->title,
            'url' => $this->canonical,
            'inLanguage' => Locale::hreflang(Locale::current()),
            'isPartOf' => ['@id' => self::absoluteUrl('/').'#website'],
            'mainEntity' => ['@id' => self::absoluteUrl('/').'#organization'],
        ];

        return $this;
    }

    /**
     * The founder's author page: ProfilePage about a Person, linked to the Organization and to
     * his public profiles (config site.founder.same_as).
     */
    public function profile(array $founder): self
    {
        $url = Guides::authorUrl();
        $this->schemas[] = [
            '@context' => 'https://schema.org',
            '@type' => 'ProfilePage',
            'name' => $this->title,
            'url' => $url,
            'inLanguage' => 'en',
            'isPartOf' => ['@id' => self::absoluteUrl('/').'#website'],
            'mainEntity' => array_filter([
                '@type' => 'Person',
                '@id' => $url.'#person',
                'name' => $founder['name'],
                'url' => $url,
                'jobTitle' => 'Founder and developer of '.config('site.name'),
                'worksFor' => ['@type' => 'Organization', '@id' => self::absoluteUrl('/').'#organization', 'name' => config('site.name'), 'url' => self::absoluteUrl('/')],
                'homeLocation' => ['@type' => 'Place', 'name' => 'Islamabad, Pakistan'],
                'sameAs' => array_values($founder['same_as'] ?? []) ?: null,
            ], fn ($value) => $value !== null),
        ];

        return $this;
    }

    /** Use public/images/og/{name}.jpg as the share image when it exists. */
    public function shareImage(string $name): self
    {
        $this->image = $this->toolImage($name);

        return $this;
    }

    /** A tool's own 1200x630 share image, or the default one. */
    private function toolImage(string $slug): string
    {
        $path = '/images/og/'.$slug.'.jpg';

        return self::absoluteUrl($slug !== '' && is_file(public_path($path)) ? $path : (string) config('site.og_image'));
    }

    /** JSON-LD safe for inline <script>: "</script>" can never break out. */
    public function jsonLd(array $schema): string
    {
        return json_encode(
            $schema,
            JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_PRETTY_PRINT
        ) ?: '{}';
    }

    public static function absoluteUrl(string $path): string
    {
        if (preg_match('#^https?://#i', $path)) {
            return $path;
        }

        $base = rtrim((string) config('app.url'), '/');
        $path = '/'.ltrim($path, '/');

        return $path === '/' ? $base.'/' : $base.$path;
    }

    /** Append the brand only when the whole title still fits in the ~60 characters Google shows. */
    public static function fullTitle(string $title): string
    {
        $brand = (string) config('site.name');
        if ($brand === '' || str_contains($title, $brand)) {
            return $title;
        }

        $withBrand = $title.' | '.$brand;

        return mb_strlen($withBrand) <= 60 ? $withBrand : $title;
    }

    public static function limit(string $text, int $max): string
    {
        $text = trim(preg_replace('/\s+/', ' ', $text) ?? $text);
        if (mb_strlen($text) <= $max) {
            return $text;
        }

        $cut = mb_substr($text, 0, $max - 1);
        $space = mb_strrpos($cut, ' ');

        return rtrim($space !== false ? mb_substr($cut, 0, $space) : $cut, ' ,.;:-').'…';
    }

    private function organizationSchema(): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            '@id' => self::absoluteUrl('/').'#organization',
            'name' => config('site.name'),
            'alternateName' => self::brandAlternateNames(),
            'url' => self::absoluteUrl('/'),
            'logo' => self::absoluteUrl('/images/logo-512.png'),
            'description' => Locale::group('site')['description'] ?? config('site.description'),
            'email' => config('site.contact_email'),
            'contactPoint' => [
                '@type' => 'ContactPoint',
                'contactType' => 'customer support',
                'email' => config('site.contact_email'),
                // Support is offered in the indexed languages only (the others are machine-translated, noindex).
                'availableLanguage' => array_values(array_map(fn ($code) => Locale::all()[$code]['name'], Locale::indexable())),
            ],
            'foundingDate' => config('site.founded'),
            'foundingLocation' => ['@type' => 'Place', 'name' => 'Islamabad, Pakistan'],
            'slogan' => 'Free PDF, image and text tools that run in your browser',
            // The founder's url is his author page on this site; his external profiles stay in sameAs.
            'founder' => ($founder = config('site.founder')) ? array_filter(['@type' => 'Person', '@id' => Guides::authorUrl().'#person', 'name' => $founder['name'] ?? null, 'url' => Guides::authorUrl(), 'sameAs' => $founder['same_as'] ?? null]) : null,
            'knowsAbout' => ['PDF', 'Image compression', 'Image conversion', 'Word count', 'Readability', 'QR codes', 'Mortgage calculation', 'JSON', 'SEO'],
            'sameAs' => array_values(array_unique(array_filter([
                ...(array) config('site.same_as', []),
                config('site.twitter_handle') ? 'https://x.com/'.ltrim((string) config('site.twitter_handle'), '@') : null,
            ]))),
        ], fn ($value) => $value !== [] && $value !== '' && $value !== null);
    }

    /** Other ways people write the brand: the domain and the spaced-out name. */
    private static function brandAlternateNames(): array
    {
        $host = (string) parse_url(self::absoluteUrl('/'), PHP_URL_HOST);
        $spaced = trim((string) preg_replace('/(?<=.)(?=[A-Z][a-z])/', ' ', (string) config('site.name')));

        return array_values(array_unique(array_filter([
            $host !== '' ? ucfirst(preg_replace('/^www\./', '', $host)) : null,
            $spaced !== (string) config('site.name') ? $spaced : null,
        ])));
    }

    private function websiteSchema(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => self::absoluteUrl('/').'#website',
            'name' => config('site.name'),
            // Google's site-name system reads name + alternateName from the home page's WebSite schema.
            'alternateName' => self::brandAlternateNames(),
            'url' => self::absoluteUrl('/'),
            'description' => Locale::group('site')['description'] ?? config('site.description'),
            'inLanguage' => Locale::hreflang(Locale::current()),
            'publisher' => ['@id' => self::absoluteUrl('/').'#organization'],
        ];
    }
}
