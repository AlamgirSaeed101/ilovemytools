@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="shell hero__inner">
            <h1 class="hero__title">{{ t('Free Online Tools for PDF, Image & Text') }}</h1>
            <p class="hero__lead">{{ t('Access {count} free online tools. 100% free, private and secure.', ['count' => $registry->all()->count()]) }}</p>
            <p class="hero__lead">{{ t('Every tool you need for PDFs, images, text, maths and code, right in your browser. All are 100% free and private: merge PDFs, compress images, count words, make QR codes and more in just a few clicks.') }}</p>
            {{-- Owner's pick (24 Dec 2026): itch.io's widget for the game Ultimate Chaos Run. Same widget as in Home.jsx. --}}
            <div class="hero__embed">
                <iframe title="Ultimate Chaos Run by Nana Gaming Studio (itch.io)" src="https://itch.io/embed/5738765?link_color=fa765b" width="552" height="167" loading="lazy"><a href="https://nanagamingstudio.itch.io/ultimate-chaos-run">Ultimate Chaos Run by Nana Gaming Studio</a></iframe>
            </div>
        </div>
    </section>

    <div class="shell">
        @foreach ($categories as $slug => $category)
            <section class="section" id="{{ $slug }}" aria-labelledby="heading-{{ $slug }}">
                <div class="section__head">
                    <h2 id="heading-{{ $slug }}" class="section__title">{{ $category['name'] }}</h2>
                    <a class="section__link" href="{{ lurl('category/'.$slug) }}">{{ t('View all') }}</a>
                </div>
                <div class="tool-grid">
                    @foreach ($registry->inCategory($slug) as $card)
                        @include('partials.tool-card', ['card' => $card])
                    @endforeach
                </div>
            </section>
        @endforeach

        {{-- The newest hand-written guides. Guides are English only, so other languages show just the
             translated link to the guides hub instead of English titles on a German or Italian page. --}}
        @if (\App\Support\Locale::current() !== \App\Support\Locale::default())
        <p class="section"><a href="{{ url('/guides') }}">{{ t('All guides') }}</a></p>
        @else
        <section class="section cv-auto" aria-labelledby="home-guides-heading">
            <h2 id="home-guides-heading" class="section__title">{{ t('Latest guides') }}</h2>
            <ul class="guide-links">
                @foreach (\App\Support\Guides::all()->take(3) as $guide)
                    <li>
                        <a href="{{ url('/guides/'.$guide['slug']) }}" lang="en">{{ $guide['h1'] }}</a>
                        <p lang="en">{{ $guide['description'] }}</p>
                    </li>
                @endforeach
            </ul>
            <p><a href="{{ url('/guides') }}">{{ t('All guides') }}</a></p>
        </section>
        @endif

        <section class="section prose cv-auto" aria-labelledby="why-heading">
            <h2 id="why-heading">{{ t('Free tools people can trust') }}</h2>
            <p>{{ t('{name} is a free web app for everyday tasks with PDFs, images, text and data. Every tool runs in your browser, so your work stays private and results appear instantly.', ['name' => config('site.name')]) }}</p>
        </section>

        <section class="section prose cv-auto" aria-labelledby="home-faq-heading">
            <h2 id="home-faq-heading">{{ t('Frequently asked questions') }}</h2>
            <div class="faq">
                @foreach (\App\Support\HomeFaq::all() as $faq)
                    <details class="faq__item" @if ($loop->first) open @endif>
                        <summary><h3 class="faq__q">{{ $faq['q'] }}</h3></summary>
                        <p>{{ $faq['a'] }}</p>
                    </details>
                @endforeach
            </div>
        </section>

        @if (config('site.featured_banner'))
            @include('partials.featured-banner')
        @endif
    </div>
@endsection
