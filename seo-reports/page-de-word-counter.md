# Page review: https://ilovemytools.store/de/word-counter

Date: 30 Nov 2026. Read-only review of the live server-rendered HTML (fetched through Cloudflare, `cf-cache-status: HIT`, `x-page-cache: HIT`, `last-modified: Mon, 30 Nov 2026 15:23:32 GMT`). Compared with https://ilovemytools.store/word-counter fetched the same way.
Search Console context: German is the biggest market (940 impressions); this URL is "Crawled - currently not indexed".
Target queries: "wortzähler online", "wörter zählen", "wie viele wörter hat mein text".

**Scores:** Content 62/100 · On-page 80/100

| E-E-A-T factor (internal model) | Score | Notes |
|---|---|---|
| Experience (20%) | 30 | The English "We tested it" table (dated test, 5 sample texts) is missing on DE. No screenshot. No first-hand signals on the German page. |
| Expertise (25%) | 70 | The counting rules are accurate and specific (hyphens, numbers, umlauts, Normseite/Anschläge). Brysbaert (2019) is cited. |
| Authoritativeness (25%) | 50 | No byline or reviewer on the page. Founder and organisation appear only in the footer and schema. |
| Trustworthiness (30%) | 75 | Clear privacy claim, "Zuletzt aktualisiert" date, contact/privacy/terms in the footer, cited source. |
| Weighted | ~58 | |

AI citation readiness: 65/100. There are quotable definitions and figures (1.800 Anschläge = Normseite ≈ 250 Wörter; 238/150 Wörter/Min.) and 9 FAQ Q&As, but no table or worked example. A few figures don't agree with each other (see F9).

---

## 1. Head and indexing signals (as found)

| Item | Value | Verdict |
|---|---|---|
| `<title>` | `Wortzähler Online: Wörter, Zeichen kostenlos zählen` (51 chars) | OK length. Primary keyword comes first. |
| Meta description | `Kostenloser Wortzähler online: Zähle Wörter, Zeichen, Sätze und Absätze sofort, inklusive Lesezeit, Sprechzeit und Keyword-Dichte. Ohne Anmeldung.` (146 chars) | OK. metadata_template.py: not templated, site_risk low. |
| robots meta | `index, follow, max-image-preview:large` | OK |
| canonical | `https://ilovemytools.store/de/word-counter` (self) | OK |
| hreflang (head) | en, de, it, x-default → /word-counter | OK and reciprocal with EN. es/pt/fr/pl/ur/ko/zh are `noindex, follow` and correctly left out. |
| `<html lang>` / og:locale / Content-Language | `de` / `de_DE` / `de` | OK |
| Schema | Organization, WebSite, BreadcrumbList, WebApplication, WebPage (with citation), HowTo, FAQPage (9 Q) | See F3, F11 |

## 2. Heading outline

- H1 Wortzähler Online
- H2 Was ist das Tool „Wortzähler“?
- H2 So verwendest du das Tool „Wortzähler“
- H2 Funktionen
- H2 Warum ist die Wortzahl wichtig?
- H2 Wie werden Wörter gezählt?
- H2 Wortzähler, Wörterzähler oder Zeichenzähler – was zählt das Tool?
- H2 Zeichenzähler: Zeichen mit und ohne Leerzeichen zählen
- H2 Wie viele Wörter hat eine Seite?
- H2 Wie viele Wörter sind 2.000 Zeichen? Anschläge und Normseite
- H2 Häufig gestellte Fragen → 9 × H3 (kostenlos · gespeichert/hochgeladen · Lesezeit · Zeichen mit/ohne Leerzeichen · Wie viele Wörter hat mein Text? · Normseite · Zeichen für 500 Wörter · Bindestrich/Zahlen · Anschläge und Leerzeichen)
- H2 Quellen · H2 Zum Ratgeber · H2 Ähnliche Tools · H2 Mehr in Text-Tools

## 3. Word count

- Main content (H1 through the last FAQ answer, headings included): about **908 words** (EN equivalent: about 1,048).
- **About 800 of those words are unique German text.** The rest repeats itself: the intro says "zählt Wörter, Zeichen, Sätze und Absätze" twice in a row; the feature list appears three times (intro, Funktionen, "Wortzähler, Wörterzähler…" section); the Normseite fact "1.800 Zeichen / 30 Zeilen × 60 Anschläge / ≈250 Wörter" appears three times.
- That is above the 500–800 floor for a tool page. Word count is not the problem here. The problem is how much of the text is repetition or translated template.

## 4. Keyword coverage

| Query | Where it appears | Verdict |
|---|---|---|
| wortzähler online | Title (first words), H1 "Wortzähler Online", meta description, intro ("Mit diesem Wortzähler online…") | Strong. The intro use reads as stuffed (see T3). |
| wörter zählen | **The exact phrase is not in any heading or body sentence.** It appears only split ("Wörter, Zeichen kostenlos zählen" in the title, "Zähle Wörter", "zählst du Wörter") | Weak (OPPORTUNITY F5) |
| wie viele wörter hat mein text | FAQ H3 "Wie viele Wörter hat mein Text?" (exact) and FAQPage schema | Present, but the answer is a single generic sentence with no example (F6) |

## 5. English text left on the German page

| Location | Text |
|---|---|
| "Zum Ratgeber" block (visible) | "How many words is a page?" + "How many words is a page? About 500 single-spaced or 250 double-spaced (12 pt, 1-inch margins). Charts for 1-10 pages, A4 pages and reading time." |
| "Zum Ratgeber" block (visible) | "How to check if text was written by AI" + "How AI content detectors actually work, why none of them are fully reliable, and a practical way to use a detector score without treating it as proof." |
| Body, "Wie viele Wörter hat eine Seite?" | Sends readers to "unserem englischsprachigen Ratgeber „How many words is a page?“". It says the guide is in English, but it still sends German users to English content. |
| Quellen | Brysbaert (2019) title in English. Acceptable: it is the original title of the paper. |
| Footer badge alt | `alt="Featured on Hype Star"` |
| Schema (WebApplication) | `browserRequirements: "Requires JavaScript. Works in all modern browsers."` |
| Schema (Organization) | `slogan: "Free PDF, image and text tools that run in your browser"` |

About 55 visible English words sit in the main column of a German page.

## 6. Literal machine translation / unnatural German

Each entry gives the quoted live text, a suggested rewrite, and why.

| # | Live text | Natural rewrite | Why |
|---|---|---|---|
| T1 | „Zähle Wörter, Zeichen, Sätze und **Lesezeit** sofort." (subtitle under H1) | „Zähle Wörter, Zeichen und Sätze – und sieh sofort die Lesezeit." | Word-for-word from "Count words, characters, sentences and reading time". In German you don't *zählen* a Lesezeit. |
| T2 | H2 „Was ist das Tool „Wortzähler“?" and H2 „So verwendest du das Tool „Wortzähler“" | „Was ist ein Wortzähler?" / „So benutzt du den Wortzähler" | Template literal of "What is the Word Counter tool?". Native speakers don't write "das Tool „X“". The pattern repeats on every tool page, a sign of repetitive structure across pages. |
| T3 | „Ein Wortzähler zählt die Wörter, Zeichen, Sätze und Absätze eines Textes automatisch. **Mit diesem Wortzähler online** zählst du Wörter, Zeichen, Sätze und Absätze eines Textes sofort." | „Ein Wortzähler zählt automatisch die Wörter, Zeichen, Sätze und Absätze eines Textes. Mit diesem Online-Wortzähler siehst du die Zahlen schon beim Tippen." | Two sentences in a row with the same list. "Wortzähler online" after a demonstrative is ungrammatical word order, there only to match the keyword. Reads as written for search engines. |
| T4 | „Der Wortzähler zeigt außerdem … deine häufigsten **Schlüsselwörter**" | „… und die Wörter, die du am häufigsten verwendest" | Literal of "most used keywords". The page also says "Keyword-Dichte", so the terms clash. |
| T5 | „**Sieh zu**, wie sich die Zahl der Wörter, Zeichen, Sätze und Absätze live aktualisiert." | „Die Zahl der Wörter, Zeichen, Sätze und Absätze aktualisiert sich beim Tippen sofort." | Literal of "Watch the … counts update live". "Sieh zu" sounds like "watch out / look on" and makes an odd instruction step. |
| T6 | „**Nutze Kopieren oder Leeren**, wenn du fertig bist." | „Mit „Kopieren“ übernimmst du den Text, mit „Leeren“ setzt du das Feld zurück." | Literal of "Use Copy or Clear". Button names are not marked as names, so the sentence is hard to parse. |
| T7 | „Prüfe Lesezeit, Sprechzeit und Keyword-Dichte **unter dem Feld**." | „… unterhalb des Textfelds." | Small fix. "unter dem Feld" is understandable but colloquial and literal. |
| T8 | Feature: „Keyword-Dichte, **um Wortwiederholungen zu vermeiden**" | „Keyword-Dichte: zeigt, welche Wörter du zu oft verwendest" | A final clause hung on a bare noun, copied from "Top keyword density to avoid overusing words". |
| T9 | „Schulen, Hochschulen und Verlage setzen oft strenge **Wortgrenzen**" | „… setzen oft feste Wortvorgaben (Mindest- oder Höchstzahl an Wörtern)" | **Mistranslation.** "Wortgrenze" means *word boundary* (linguistics), not a word limit. German readers will notice. |
| T10 | „Suchmaschinen zeigen **meist etwa** 155-160 Zeichen …" | „Suchmaschinen zeigen in der Regel 155–160 Zeichen …" | Double hedge, copied from "typically around". German style also uses an en dash in ranges. |
| T11 | „Wenn du die genaue Zahl kennst, **triffst du diese Vorgaben ohne Raten**." | „Mit der genauen Zahl hältst du diese Vorgaben sicher ein." | "Vorgaben treffen" and "ohne Raten" are calques of "hit these targets without guesswork". The idiom is "Vorgaben einhalten". |
| T12 | „Ein Wort ist jede **Gruppe** von Buchstaben oder Ziffern, die durch Leerzeichen oder Zeilenumbrüche getrennt ist." | „Als Wort zählt jede Folge von Buchstaben oder Ziffern zwischen zwei Leerzeichen oder Zeilenumbrüchen." | Literal of "any group of letters…". "Gruppe … getrennt ist" is stiff. "Folge"/"Zeichenfolge" is the natural term. |
| T13 | „Sätze werden anhand der **Schlusszeichen** (. ! ?) gezählt" | „… anhand der Satzzeichen am Satzende (. ! ?)" | "Schlusszeichen" is not a standard German term. The usual terms are "Satzendzeichen" or "Satzschlusszeichen". |
| T14 | „Egal, ob du nach einem Wortzähler, einem Wörterzähler oder einem **Wort-Zähler** suchst: Dieses Tool zählt beim Tippen die Wörter, die Zeichen mit und ohne Leerzeichen, die Sätze und die Absätze deines Textes." | „Ob Wortzähler, Wörterzähler oder Zeichenzähler: Das Tool zählt beim Tippen Wörter, Zeichen (mit und ohne Leerzeichen), Sätze und Absätze." | A keyword-variant list taken from the EN "word counter, words counter…" sentence. "Wort-Zähler" is a misspelling variant written for search engines. The heading promises "Zeichenzähler", but the body swaps in "Wort-Zähler". Repeating the article ("die … die … die") is an English pattern. |
| T15 | „Im Verlagswesen werden Texte oft in Zeichen statt in Wörtern gemessen, **auch Anschläge genannt**" | „Im Verlagswesen misst man Texte oft in Zeichen – sogenannten Anschlägen – statt in Wörtern." | The dangling apposition after "Wörtern" makes it look as if *words* are called Anschläge. |
| T16 | „**Die Anschläge deines Textes sind die Zahl unter „Zeichen“.**" | „Die Anzahl der Anschläge deines Textes siehst du unter „Zeichen“." | Clunky equation sentence, copied from "The number to compare … is the one shown under Characters". |
| T17 | FAQ: „Die Lesezeit basiert auf einer durchschnittlichen **stillen Lesegeschwindigkeit Erwachsener** von 238 Wörtern pro Minute. Die Sprechzeit **nutzt** 150 Wörter pro Minute …" | „Für die Lesezeit rechnen wir mit 238 Wörtern pro Minute – so schnell lesen Erwachsene im Schnitt still (Brysbaert 2019). Für die Sprechzeit setzen wir 150 Wörter pro Minute an, ein typisches Vortragstempo." | Stacked genitive noun chain and "Sprechzeit nutzt" (from "uses"). Both sound translated. |
| T18 | FAQ H3: „**Zählen Anschläge auch Leerzeichen?**" | „Zählen Leerzeichen bei Anschlägen mit?" | Anschläge don't *count* anything. Leerzeichen *count as* Anschläge. Literal of "Do character limits include spaces?". |
| T19 | Title: „Wörter, Zeichen kostenlos zählen" | „Wortzähler Online: Wörter und Zeichen kostenlos zählen" (55 chars) | Comma lists in place of "und" read like telegraphic English. The rewrite also contains the exact phrase "Wörter … zählen" with less break. |
| T20 | „Mehr in Text-Tools" (H2) | „Weitere Text-Tools" | Literal of "More in Text Tools". |
| T21 | Footer: „PDF Weiß Abdecken", „PDF-Text Bearbeiten", „Wie ist meine IP" | „PDF weiß abdecken", „PDF-Text bearbeiten", „Wie lautet meine IP?" / „Meine IP-Adresse" | English Title Case on German verbs, and a literal "What is my IP". Site-wide, low severity. |

## 7. Findings

### CONFIRMED DEFECTS

- **F1 – High – Mistranslation "Wortgrenzen"** (T9). It is a factual word error in the "Warum ist die Wortzahl wichtig?" section.
- **F2 – High – Missing first-hand test section (biggest content gap versus EN).** EN has "We tested it": tested on 4 Nov 2026, a 5-row table (plain sentence, hyphenated term, contraction, number, and a German sentence "Die Bachelorarbeit ist z. B. lang." → 6). DE has none of it. The page is "Crawled - currently not indexed", so this missing experience signal matters. The German test row already exists on the EN page, yet the German page doesn't have it. Fix: localize the section using the real test results only. Don't invent new counts; re-run any new sample before publishing it.
- **F3 – Medium – `WebApplication.screenshot` is `null` on DE.** EN has an ImageObject (`/images/tools/word-counter.jpg`, 838×666, captioned). The DE visible page also lacks that screenshot `<img>`. Either output the image (with a German caption/alt) or drop the property. Don't emit `null`.
- **F4 – Medium – Visible English text in the main column** (section 5, about 55 words in "Zum Ratgeber"). Translate the card titles and descriptions. If the guides exist only in English, mark the cards clearly (e.g. „Ratgeber (Englisch)") and write a German teaser.
- **F7 – Medium – Keyword-variant stuffing and in-page repetition** (T3, T14, plus the features list repeated three times and the Normseite fact repeated three times). These are typical low-quality / scaled-translation markers under the QRG ("generic phrasing", "repetitive structure"), and they cut the unique-text share from about 908 to about 800 words.
- **F8 – Medium – Literal-translation phrasing across the template** (T1, T2, T5, T6, T8, T11–T13, T15–T18). Headings T2 and T20 are generated per tool, so fixing the DE strings fixes every German tool page.
- **F9 – Low – Figures don't agree with each other.** "1.800 Zeichen ≈ 250 Wörter" means about 7.2 chars per word. "500 Wörter ≈ 3.000–3.600 Zeichen" means 6.0–7.2. "2.000 Zeichen ≈ 250–300 Wörter" means 6.7–8.0. Use one stated chars-per-word assumption for all three. Better: derive it by running the tool on real German sample text and say so.
- **F10 – Low – Footer label casing / literal labels** (T21, T20).
- **F11 – Low – English strings in DE schema** (`browserRequirements`, Organization `slogan`).

### OPPORTUNITIES

- **F5 – High – Add the exact phrase "Wörter zählen".** For example, rename H2 "Wie werden Wörter gezählt?" to „Wörter zählen: So zählt der Wortzähler" or open the intro with „Wörter zählen online: Füge deinen Text ein …", and use the title rewrite in T19. Keep it to 1–2 natural uses.
- **F6 – High – Give "Wie viele Wörter hat mein Text?" a real answer.** Add a short worked example: a German sample sentence, the counts the tool actually shows (words, characters with and without spaces, Lesezeit), and one line on common German limits (Normseite, Bewerbungsanschreiben in Zeichen). This doubles as the worked-example section the DE page lacks.
- **F12 – Medium – Strengthen the German-specific angle,** which is the page's real differentiator over a translated EN page. Cover Anschläge vs. Zeichen ohne Leerzeichen, how "z. B.", "usw." and Komposita are counted (from the existing EN test data), and Gendersternchen/Doppelpunkt (e.g. „Lehrer*innen“) only if tested on the live tool first.
- **F13 – Medium – Visible authorship.** Add a short „Erstellt und getestet von M Alamgir Saeed“ line with the date near "Zuletzt aktualisiert", linked to the existing /about/m-alamgir-saeed page. The founder is already in the schema, so this only surfaces a real signal that already exists.
- **F14 – Low – Brysbaert reading speed.** 238 wpm is the English non-fiction figure. The paper also discusses other languages. Check the paper before stating anything German-specific, and otherwise say the figure is the English average.
- **F15 – Low – A German guide for "Wie viele Wörter hat eine Seite?"** (or translate the existing guide), so the body stops sending German users to an English guide.

## 8. Sections in EN but missing or changed in DE

| EN section | DE status |
|---|---|
| H2 "We tested it" (dated test + 5-row worked-example table) | **Missing** |
| Tool screenshot image + WebApplication screenshot ImageObject | **Missing** (`screenshot: null`) |
| "How many words is 2,000 characters?" (Italian battute, Normseite) | Localized, and better than EN for DE users (Anschläge/Normseite focus) |
| FAQ "How many words is a page?" | Replaced with "Wie viele Zeichen und Wörter hat eine Normseite?" Good localization. |
| All other sections | Present, translated one-to-one with the same order and headings |

## 9. Priority fix list (no URL or canonical changes)

1. F1 Wortgrenzen → Wortvorgaben (one-line fix).
2. F2 + F6: localize the "We tested it" table as „So haben wir getestet“ using real results, and give the "Wie viele Wörter hat mein Text?" answer a worked example.
3. F8/T2/T20: rewrite the template headings in the DE language file. This fixes all German tool pages.
4. F7: remove the duplicate intro sentence and the keyword-variant sentence. Say the feature list and Normseite fact once each.
5. F5: work in "Wörter zählen" naturally (title per T19, plus one H2).
6. F3/F4/F11: screenshot schema and image, translate the "Zum Ratgeber" cards, German schema strings.
