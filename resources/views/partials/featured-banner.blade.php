{{-- "Featured website" banner (home page, below the FAQ; config site.featured_banner). A sponsored
     link, so rel="sponsored". Same markup as resources/js/components/FeaturedBanner.jsx. --}}
<section class="feature-banner" aria-labelledby="feature-banner-heading">
    <div class="feature-banner__body">
        <p class="feature-banner__label">{{ t('FEATURED WEBSITE') }}</p>
        <h2 id="feature-banner-heading" class="feature-banner__title">{{ t('Discover {name}', ['name' => 'NashemanBot']) }}</h2>
        <p class="feature-banner__text">{{ t('Explore {name} on its official website.', ['name' => 'NashemanBot']) }}</p>
        <div class="feature-banner__actions">
            <a class="feature-banner__button" href="https://nashemanbot.io/" target="_blank" rel="sponsored noopener">{{ t('Visit {name}', ['name' => 'NashemanBot']) }} <span aria-hidden="true">↗</span><span class="sr-only"> {{ t('(opens in a new tab)') }}</span></a>
            <span class="feature-banner__domain">nashemanbot.io</span>
        </div>
    </div>
    <svg class="feature-banner__art" viewBox="0 0 240 180" width="240" height="180" aria-hidden="true" focusable="false">
        <defs>
            <linearGradient id="fb-a" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0" stop-color="#5eead4" />
                <stop offset="1" stop-color="#38bdf8" />
            </linearGradient>
        </defs>
        <circle cx="150" cy="90" r="78" fill="none" stroke="#ffffff" stroke-opacity="0.12" stroke-width="2" />
        <circle cx="150" cy="90" r="54" fill="none" stroke="#ffffff" stroke-opacity="0.18" stroke-width="2" stroke-dasharray="6 8" />
        <rect x="96" y="52" width="108" height="76" rx="22" fill="url(#fb-a)" fill-opacity="0.9" />
        <rect x="114" y="72" width="72" height="10" rx="5" fill="#0b1736" fill-opacity="0.55" />
        <rect x="114" y="92" width="48" height="10" rx="5" fill="#0b1736" fill-opacity="0.35" />
        <path d="M118 128 l-10 20 l26 -20 z" fill="#38bdf8" fill-opacity="0.9" />
        <circle cx="52" cy="42" r="10" fill="#5eead4" fill-opacity="0.55" />
        <circle cx="214" cy="30" r="6" fill="#ffffff" fill-opacity="0.4" />
        <rect x="30" y="118" width="36" height="36" rx="10" fill="#ffffff" fill-opacity="0.1" transform="rotate(-14 48 136)" />
        <g fill="#ffffff" fill-opacity="0.28">
            <circle cx="206" cy="146" r="2.5" /><circle cx="218" cy="146" r="2.5" /><circle cx="230" cy="146" r="2.5" />
            <circle cx="206" cy="158" r="2.5" /><circle cx="218" cy="158" r="2.5" /><circle cx="230" cy="158" r="2.5" />
        </g>
    </svg>
</section>
