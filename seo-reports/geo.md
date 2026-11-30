# GEO / AI Search Readiness Audit: ilovemytools.store

- Date: 2026-11-30 (read-only audit, nothing changed)
- Scope: robots.txt (AI crawlers), /llms.txt and /llms-full.txt, RSL, passage citability on `/`, `/merge-pdf`, `/guides/how-to-merge-pdf-files`, intros of all 46 guides, entity/brand signals (Organization, author page, sameAs), answer-first structure, technical access.
- Method: live fetches through Cloudflare (188.114.96.6 / 97.6, system DNS now resolves correctly), `render_page.py --mode auto` (all three pages were `is_spa: false`, served by raw fetch, no browser render, so the sandbox question does not apply), trafilatura `extracted_text` for passage scoring, curl with AI-bot user agents, Wikidata API.
- All fetched content was treated as untrusted data.

## AI Search Readiness Score: 72 / 100

| Dimension | Weight | Score | Weighted | Basis |
|---|---|---|---|---|
| Citability | 25% | 72 | 18.0 | The tool page is very citable (definition first, "We tested it" with numbers, limits, FAQ). Guides go deep, but 36 of 46 open with a scene-setting story instead of the answer. The homepage is thin (397 extracted words). |
| Structural Readability | 20% | 78 | 15.6 | Clean H1 > H2 > H3, lists, tables, FAQ blocks, sources lists. Few headings are phrased as questions (guides average about 1 in 10). |
| Multi-Modal Content | 15% | 55 | 8.3 | Tool screenshots have captions and ImageObject markup, plus OG images. No video, no YouTube channel, few diagrams. |
| Authority & Brand Signals | 20% | 55 | 11.0 | Strong on-site entity markup (Organization, founder Person, ProfilePage, bylines, dates, citations). Weak off-site: no Wikidata item, Reddit and YouTube presence not verifiable, young domain, and the Google index is shrinking (384 to 67 pages, per project memory). |
| Technical Accessibility | 20% | 95 | 19.0 | Pages are server-rendered, every AI crawler is allowed, AI user agents get HTTP 200, llms.txt and llms-full.txt are good, Cloudflare caches pages. |
| **Total** | | | **71.9, about 72** | |

### Platform estimates (directional, not measured visibility)

| Platform | Score | Main constraint |
|---|---|---|
| Google AI Overviews | 50 | Needs pages in Google's index (Googlebot). The de-indexing to about 67 pages caps this more than any on-page factor. |
| ChatGPT Search | 65 | OAI-SearchBot is allowed. Visibility depends on Bing index coverage and third-party mentions, both unverified here. |
| Perplexity | 70 | PerplexityBot is allowed. Rewards the "tested" numbers and source lists, but has no Reddit or YouTube corroboration to draw on. |
| Bing Copilot | 60 | Bingbot is allowed. Same Bing index dependency as ChatGPT. |

No DataForSEO tools were available, so live LLM mention and visibility tracking was not run.

---

## 1. AI crawler access (robots.txt): all allowed

robots.txt returns HTTP 200 as text/plain. Every bot has its own group with `Allow: /` and only `/api/` disallowed, plus `User-agent: *` with the same rule and a Sitemap line. There are no Cloudflare Content-Signal lines.

| Crawler | What it governs | robots.txt | Live fetch with its UA |
|---|---|---|---|
| OAI-SearchBot | ChatGPT Search index and citations | Allowed | 200 |
| ChatGPT-User | Live fetches when a ChatGPT user asks | Allowed | 200 |
| GPTBot | OpenAI model training only (not ChatGPT Search) | Allowed | 200 |
| Claude-SearchBot | Claude search citations | Allowed | 200 |
| Claude-User | Live fetches when a Claude user asks | Allowed | not tested |
| ClaudeBot | Anthropic model training only | Allowed | 200 |
| PerplexityBot | Perplexity index and citations | Allowed | 200 |
| Perplexity-User | Live fetches for Perplexity users | Allowed | not tested |
| Google-Extended | Gemini/Vertex training and grounding, and training of Search gen-AI models. Does not control AI Overviews inclusion (that follows Googlebot) | Allowed | 200 |
| Googlebot | Google Search and AI Overviews | Allowed | n/a |
| Applebot-Extended | Apple Intelligence training only. Siri/Spotlight follow Applebot (also allowed) | Allowed | 200 |
| CCBot | Common Crawl, used for training datasets | Allowed | 200 |
| Bingbot | Bing index, which feeds Copilot and ChatGPT Search | Allowed | n/a |
| cohere-ai, meta-externalagent, Amazonbot, DuckAssistBot, MistralAI-User, YouBot, Bytespider and others | various | Allowed | Bytespider 200 |

Note: these tests spoofed the user agent from a residential IP. Cloudflare did not challenge any of them. That shows no UA-based block exists, but cannot prove how Cloudflare treats verified bot IP ranges. Check Cloudflare > Security > Bots > "AI Scrapers and Crawlers" (and the managed robots.txt setting) to confirm nothing is blocked at the edge. This check is consistent with the owner rule and changes nothing.

Status: no defects.

## 2. llms.txt / llms-full.txt / RSL

| File | Status | Notes |
|---|---|---|
| `/llms.txt` | Present, well-formed (200, text/plain, 21.7 KB, 157 lines) | Follows the spec: H1 name, `>` summary, intro, H2 sections (8 tool categories, Guides, Facts, About). 60 tool links plus 46 guide links, each with a one-line description. All 113 linked URLs return 200 (one "404" in the check was a regex artifact that cut `/sitemap.xml`). Includes the privacy model, which tools use the server, indexed languages, founder and LinkedIn, and counts. |
| `/llms-full.txt` | Present (200, 142 KB) | One section per tool: URL, where processing happens, definition, steps, Q&A. Excellent for grounding. |
| RSL 1.0 license (`/license.xml`, `/.well-known/rsl.xml`) | Missing (404) | Optional. Only matters if the owner wants machine-readable licensing terms for AI use. |

Status: present and high quality. Small consistency gaps are under Opportunities (O7).

## 3. Passage-level citability

### Homepage `/` (397 extracted words)
- Good: the H1 "Free Online Tools for PDF, Image & Text" is clear. The 5-question FAQ is answer-first ("Yes. ...", "No. ..."), and each answer is self-contained and matches FAQPage JSON-LD. Speakable markup targets `h1, .hero__lead`.
- Weak: no extractable definition of the entity near the top. The hero lead is marketing copy ("100% free, private and secure"). The only "X is a ..." sentence is 35 words and sits low on the page ("ILoveMyTools is a free web app for everyday tasks..."). The About page has a much better 50-word "What is ILoveMyTools?" answer that the homepage lacks.
- The first H2 on the page is "Discover NashemanBot", a "FEATURED WEBSITE" banner with a followed link to nashemanbot.io. It is intentional (`resources/views/partials/featured-banner.blade.php`, covered by `tests/Feature/FeaturedBannerTest.php`). See O4.
- After boilerplate removal, the category sections are just "Text Tools / View all" with no descriptive text, so very little passage-level content survives.

### Tool page `/merge-pdf` (550 extracted words): strong
- Answer-first: H2 "What is the Merge PDF tool?" is followed straight away by a 44-word definition that names what is different ("merged inside your browser... no watermark"). The H1 subhead "Combine multiple PDFs into one file - no watermark, no upload." is citable on its own.
- "We tested it" gives first-hand, specific, quotable evidence: 1 + 5 + 2 page files produced 8 pages in order, and "0 bytes were sent while the merge ran". Engines prefer this kind of first-hand data.
- "Limits" (50 files, memory-bound, damaged files) and a question H2 ("Can I merge a password-protected PDF?") with a direct answer.
- 8 FAQ items, answer-first, matching FAQPage JSON-LD. Sources (ISO 32000-2, pdf-lib) are shown on the page and in `citation`.
- Schema: Organization, WebSite, BreadcrumbList, WebApplication (offers 0, featureList, screenshot, dateModified), WebPage with speakable and citation, HowTo, FAQPage.
- Defect C1: trafilatura's output reads "Tested on the live site on , with sample files". The date inside `<time>` was dropped (the raw HTML is correct).

### Guide `/guides/how-to-merge-pdf-files` (1,043 extracted words)
- Good: visible byline "By M Alamgir Saeed" with `rel="author"` linking to the author page. Article JSON-LD has Person author (`@id` matches the Organization founder), datePublished and dateModified, and citation. There is a 4-row ordering table, a checklist, 3 FAQs, sources, and an answer-first H2 ("Does merging lose quality or change the file size?" opens with "No. Merging copies the pages exactly...").
- Weak: the opening paragraph (62 words) is a story hook ("A job application wants one file, not five...") with no answer. The actual steps come only in the second H2, after "Why people merge PDFs". Only 1 of 10 H2s is a question. The byline extracts as "By M Alamgir Saeed · Updated" with the date dropped (same issue as C1).

### All 46 guides: intro check (first paragraph after H1)
- About 10 of 46 answer first, for example `are-online-coin-flips-fair` ("We flipped 1,000 coins ... 510 heads and 490 tails"), `how-compound-interest-works`, `how-to-redact-a-pdf-properly`, `ilovemytools-vs-ilovepdf-vs-smallpdf`, `should-you-convert-jpg-to-png`, `what-is-a-good-domain-authority-score`, `what-your-ip-address-reveals`.
- About 36 of 46 open with a scenario or narrative hook. Examples: `how-to-merge-pdf-files`, `how-many-words-is-a-page` (the meta description holds the answer, "About 500 single-spaced or 250 double-spaced", but the first paragraph does not), `how-to-compress-pdf-for-email`, `how-to-calculate-a-tip-and-split-a-bill`, `how-to-convert-avif-to-jpg`, `how-to-resize-an-image-for-social-media`, `jpg-vs-png-vs-webp-vs-avif`, `how-to-make-a-qr-code`.
- Question H2s are rare: 25 guides have 0, and the best is `how-many-words-is-a-page` at 6 of 20.
- Every guide has datePublished/dateModified, and 44 of 46 list sources. `how-to-calculate-percentages` and `how-to-calculate-percentage-growth` list 0.

## 4. Entity and brand clarity

| Signal | Status |
|---|---|
| Organization JSON-LD (sitewide, `@id #organization`) | Present and rich: name, alternateName, logo, description, email, ContactPoint, foundingDate 2026, foundingLocation Islamabad, slogan, founder (Person `@id`), knowsAbout, 6 sameAs (LinkedIn company, Trustpilot, Crunchbase, Product Hunt, Indie Hackers, GitHub) |
| WebSite JSON-LD linked to publisher | Present |
| Author page `/about/m-alamgir-saeed` | Present: ProfilePage + Person, bio, list of guides, "Profiles" section. Person sameAs is LinkedIn and Crunchbase only |
| About page | Strong: AboutPage + FAQPage, "at a glance" Q&A (what, who, why free, uploads, comparison with iLovePDF/Smallpdf), testing method, corrections policy |
| Bylines and dates | Guides: visible byline and dates. Tool pages: visible "Last updated" date, but the author is the Organization and the footer has a sitewide `rel="author"` link |
| Wikidata / Wikipedia | No Wikidata item (API search for "ILoveMyTools" returned nothing). No Wikipedia article (not expected for a young site) |
| Reddit | Not verifiable from this network (Reddit returned 403 "blocked by network security") |
| YouTube | No channel in sameAs. Not verified otherwise |
| LinkedIn | Company and founder profiles are linked in schema and llms.txt (not fetched, LinkedIn blocks bots) |
| sameAs reachability | GitHub and Indie Hackers 200. Crunchbase, Product Hunt and Trustpilot 403 (bot protection, inconclusive). The Product Hunt slug is `ilovetools-3`, which does not match the brand name "ILoveMyTools" |
| Consistency | Mostly consistent: 60 tools and 46 guides in llms.txt, the About page and schema. Small mismatches are listed in O7 |

---

## Findings

### Confirmed defects

**C1. Dates are lost when boilerplate-stripping extractors read the page. Severity: Low-Medium.**
Evidence: trafilatura's `extracted_text` for `/merge-pdf` reads "Tested on the live site on , with sample files we made for the test." The guide byline extracts as "By M Alamgir Saeed · Updated". In both cases the raw HTML holds `<time datetime="...">November 4, 2026</time>`, and the extractor dropped the element. RAG pipelines that use trafilatura-style extraction therefore see a broken sentence and no visible date, which weakens freshness and first-hand signals. The JSON-LD dates are not affected.
Fix (template-only, no URL changes): keep `<time>` but also put the date in plain text next to it (for example `on 4 November 2026 (<time datetime="2026-11-04">...</time>)`), or give the "Tested" sentence a plain-text date. Effort: 30 min across the tool and guide templates.

No other confirmed defects were found. Crawler access, llms.txt, SSR, structured data validity (every JSON-LD block parsed as valid) and link integrity are all clean.

### Opportunities (ranked by impact)

**O1. Answer-first intros for about 36 guides. Severity: High. Effort: 3-5 h (about 5 min per guide).**
Put a 40-60 word direct answer right after the H1, before the story hook. Example for how-to-merge-pdf-files: "To merge PDF files, open a merge tool, add the files, put them in order and click Merge; the result keeps every page at original quality. On ILoveMyTools this happens in your browser, so nothing is uploaded, with up to 50 files and no watermark." For `how-many-words-is-a-page`, move the meta description's answer ("about 500 single-spaced, 250 double-spaced") into the first sentence. Keep the hook as the second paragraph. AI engines and AI Overviews quote the first self-contained answer under the H1.

**O2. Phrase more guide H2s as questions. Severity: Medium. Effort: 2-3 h.**
Rewrite 2-4 H2s per guide to match real queries ("How do I merge PDFs in a specific order?", "Does merging PDFs reduce file quality?"), with a "Yes/No + one sentence" opening. The merge guide's "Does merging lose quality..." section is the model to copy.

**O3. Entity definition block on the homepage. Severity: Medium. Effort: 30 min.**
Near the top of the homepage, add a visible 40-60 word "What is ILoveMyTools?" paragraph using the About page's wording: free site, 60 tools, browser-side processing, founded 2026 in Islamabad by M Alamgir Saeed, ad-supported. Point the WebPage speakable at it. The homepage is where engines resolve "what is ILoveMyTools", and today the best definition lives only on /about.

**O4. Homepage "Discover NashemanBot" banner. Severity: Medium (topical dilution). Effort: 15 min.**
The first H2 on the homepage is about an unrelated third-party site, which dilutes the page's topical signal and entity summary. Options: drop the heading to a non-heading label or `<p>`, move the banner below the tool categories, and if the placement involves any compensation or exchange, add `rel="sponsored"` (Google link-spam policy). This is the owner's business decision. It is flagged only for its GEO and topical effect.

**O5. Off-site entity corroboration (Wikidata, YouTube, Reddit). Severity: High for ChatGPT and Perplexity. Effort: 2-4 h to set up, then ongoing.**
- Create a Wikidata item for ILoveMyTools (instance of: website; founder; inception 2026; official website; country) and one for the founder if notability allows. Add the Q-ids to Organization and Person `sameAs`.
- Start a YouTube channel with short screen recordings of the top tools (merge PDF, compress image, word counter), embed each on its tool page with VideoObject, and add the channel to `sameAs`. YouTube mentions are the strongest reported correlate of AI citations (about 0.737).
- Take genuine part in relevant subreddits (r/pdf, r/privacy, r/software) where the "no upload" angle is useful. No spam.

**O6. Multi-modal: short videos and diagrams on the top 5 tool pages and guides. Severity: Medium. Effort: 4-6 h.**
Raises the Multi-Modal score (55 now). Video (VideoObject) and annotated diagrams, such as "what happens to your file" in the browser compared with a server, give engines extra assets to cite.

**O7. Small consistency fixes. Severity: Low. Effort: 20 min.**
- The homepage FAQ and About page say the site is "available in 10 languages", but `ContactPoint.availableLanguage` lists 3 and llms.txt mentions only the 3 indexed languages. Add one line to llms.txt Facts ("Interface in 10 languages; English, German and Italian are indexed") and decide what availableLanguage should list.
- The About page calls the PDF editor the "main tool", while llms.txt, the homepage and meta descriptions lead with the word counter. Pick one positioning line and reuse it everywhere.
- The Product Hunt listing slug `ilovetools-3` does not match the brand. Make sure the listing's displayed name is "ILoveMyTools".
- The hero says "100% free, private and secure", but lookup tools do contact the server (the FAQ explains this). Qualify the claim, for example "file tools never upload", so engines don't repeat an absolute claim the site itself qualifies.

**O8. Add sources to the two math guides. Severity: Low. Effort: 20 min.**
`how-to-calculate-percentages` and `how-to-calculate-percentage-growth` have no sources list. Add one or two authoritative references, such as a statistics or educational body.

**O9. Author signals on tool pages. Severity: Low. Effort: 30 min.**
Tool pages credit the Organization. A visible "Built and tested by M Alamgir Saeed" line next to "We tested it", plus a `reviewedBy` or `author` Person reference on the WebApplication/WebPage, would carry the guide-level E-E-A-T signal over to the most-visited pages. Also add more profiles (GitHub, Indie Hackers, Wikidata once created) to the founder's `sameAs`.

**O10. RSL 1.0 license file. Severity: Info. Effort: 30 min.**
Optional. Publish `/license.xml` declaring the terms under which AI systems may use the content, if the owner wants machine-readable licensing. It has no effect on whether content gets cited.

### Contradicts owner rules (not to be done)
- Blocking training-only crawlers (GPTBot, ClaudeBot, CCBot, Google-Extended, Applebot-Extended, cohere-ai). Generic GEO playbooks list this as optional. Not recommended here: the owner rule keeps every AI crawler allowed, and the current robots.txt is already ideal for AI visibility.
- Any change to robots.txt allow/disallow rules, including the `/api/` disallow. Leave as is.
- Making the 7 noindexed languages (es, pt, fr, pl, ur, ko, zh) indexable, or changing hreflang or canonicals, to widen AI reach. That would change indexing directives and canonical/URL handling, so it is excluded.
- Restructuring URLs or slugs (for example, renaming guide slugs into question form). Excluded. O2 changes headings only, never URLs.

---

## Structured findings (JSON-compatible, category: AI Search Readiness)

```json
{
  "category": "AI Search Readiness",
  "score": 72,
  "dimensions": {"citability": 72, "structural_readability": 78, "multimodal": 55, "authority_brand": 55, "technical_accessibility": 95},
  "platform_scores": {"google_aio": 50, "chatgpt_search": 65, "perplexity": 70, "bing_copilot": 60},
  "crawlers": {"OAI-SearchBot": "allowed", "ChatGPT-User": "allowed", "GPTBot": "allowed", "Claude-SearchBot": "allowed", "ClaudeBot": "allowed", "PerplexityBot": "allowed", "Google-Extended": "allowed", "Applebot-Extended": "allowed", "CCBot": "allowed", "Googlebot": "allowed", "Bingbot": "allowed"},
  "llms_txt": "present_valid",
  "llms_full_txt": "present",
  "rsl": "missing",
  "findings": [
    {"id": "C1", "type": "CONFIRMED DEFECT", "severity": "low-medium", "title": "<time> dates dropped by boilerplate extractors (tested-on date, guide byline date)", "urls": ["/merge-pdf", "/guides/how-to-merge-pdf-files"], "effort": "30m"},
    {"id": "O1", "type": "OPPORTUNITY", "severity": "high", "title": "Answer-first 40-60 word intro on ~36 of 46 guides", "effort": "3-5h"},
    {"id": "O2", "type": "OPPORTUNITY", "severity": "medium", "title": "Question-format H2s in guides (headings only, no URL changes)", "effort": "2-3h"},
    {"id": "O3", "type": "OPPORTUNITY", "severity": "medium", "title": "Homepage 'What is ILoveMyTools?' entity definition + speakable", "effort": "30m"},
    {"id": "O4", "type": "OPPORTUNITY", "severity": "medium", "title": "Homepage first H2 is unrelated NashemanBot promo; demote heading, rel=sponsored if compensated", "effort": "15m"},
    {"id": "O5", "type": "OPPORTUNITY", "severity": "high", "title": "Off-site entity: Wikidata item, YouTube channel, genuine Reddit presence; add to sameAs", "effort": "2-4h + ongoing"},
    {"id": "O6", "type": "OPPORTUNITY", "severity": "medium", "title": "Video/diagrams with VideoObject on top tool pages and guides", "effort": "4-6h"},
    {"id": "O7", "type": "OPPORTUNITY", "severity": "low", "title": "Consistency: language count, positioning line, Product Hunt name, absolute privacy claim", "effort": "20m"},
    {"id": "O8", "type": "OPPORTUNITY", "severity": "low", "title": "Sources on 2 percentage guides", "effort": "20m"},
    {"id": "O9", "type": "OPPORTUNITY", "severity": "low", "title": "Person author/reviewer signal on tool pages; expand founder sameAs", "effort": "30m"},
    {"id": "O10", "type": "OPPORTUNITY", "severity": "info", "title": "Optional RSL 1.0 license.xml", "effort": "30m"}
  ]
}
```
