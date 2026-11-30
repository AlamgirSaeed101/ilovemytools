# Page analysis: /guides/how-to-merge-pdf-files

URL: https://ilovemytools.store/guides/how-to-merge-pdf-files
Fetched 2026-11-30 (raw fetch, HTTP 200, not an SPA shell, no redirects). Read-only review; nothing changed.
Owner rules respected: no URL or canonical changes recommended.

## Scores

| Score | Value |
|---|---|
| Content quality | 76 / 100 |
| On-page SEO | 80 / 100 |
| E-E-A-T (internal model) | 69 / 100 |
| AI citation readiness | 72 / 100 |

E-E-A-T breakdown (this skill's internal weights, not Google's):

| Factor | Score | Evidence |
|---|---|---|
| Experience (20) | 11 | Practical advice (file-number prefixes, order table, checklist) but no first-hand test on this page. The tool page /merge-pdf has a "We tested it" block (3 PDFs, 8 pages, 0 bytes uploaded, 2026-11-04); the guide doesn't reuse or link to it. No screenshot. |
| Expertise (25) | 19 | Technically accurate (merging copies pages without re-encoding; OCR before merge; mixed page sizes keep their own MediaBox and rotation). Cites ISO 32000-2 and pdf-lib. Byline links to /about/m-alamgir-saeed (rel="author"), and the Person schema has LinkedIn and Crunchbase sameAs. |
| Authoritativeness (25) | 13 | Young domain (founded 2026), and indexing has recently fallen. No external citations or mentions on the page. |
| Trustworthiness (30) | 26 | Visible author and date, Article + Organization schema with contact email, privacy-first claim backed on the tool page, sources open with rel="noopener noreferrer". |

## Metadata

| Item | Value | Verdict |
|---|---|---|
| Title | "How to Merge PDF Files Into One Document (Free)" (47 chars) | Good. Some other guides add "\| ILoveMyTools" (for example the split-PDF guide), so the suffix is used inconsistently. |
| Meta description | "Combine several PDFs into a single file in the right order, keep the quality intact, and avoid common mistakes, all without uploading your documents anywhere." (158 chars) | Good. Specific, and not templated (metadata_template.py: templated=false, no flags). |
| Robots | index, follow, max-image-preview:large | OK |
| og:image | /images/og/merge-pdf.jpg 1200x630 | OK |
| og:image:alt | absent | Defect (low), see F5 |
| twitter:site | absent | Defect (low), see F5 |

## Heading structure

H1 "How to merge PDF files into one" (one H1, matches the topic). H2s: Why people merge PDFs / How to merge PDF files step by step / Getting the order right the first time / Does merging lose quality or change the file size? / Password-protected and scanned PDFs / Mixed page sizes and orientations / Checklist before you send the merged file / Frequently asked questions (3 x H3 questions) / Sources / More guides.
The hierarchy is clean and has a TOC with anchor IDs. Several H2s are phrased as questions, which helps AI citation.

## Content metrics

- Main-content words (extracted_text): about 1,043. The blog/guide floor in this skill is 1,500. That floor measures coverage, not a target: topical coverage here is good, and only a few subtopics are missing (see F7).
- Readability: about 53 sentences, averaging about 20 words. The Flesch Reading Ease estimate is about 60 (plain English, roughly grade 8-9). Short paragraphs, lists and a table.
- Keyword use is natural: "merge"/"merging" spread across headings and body, no stuffing.
- Dates: visible "Updated October 10, 2026". In Article schema, datePublished = dateModified = 2026-10-10, so "Updated" is really the publish date. That's fine, but the page hasn't been refreshed in 7 weeks.

## Findings

### F1. "Merge PDF tool" mentioned without a link (CONFIRMED DEFECT, Medium)
Evidence: under the H2 "How to merge PDF files step by step", the paragraph "The Merge PDF tool on this site combines files inside your browser..." and the list item "Open the Merge PDF tool and drop in every file..." are plain text. In the article body, /merge-pdf is linked only by the CTA button "Try the free Merge PDF" after the checklist, about 80% of the way down.
Fix: link the first "Merge PDF tool" (paragraph) to https://ilovemytools.store/merge-pdf. The list item can stay plain or be linked too. Leave "Click Merge PDF" (the UI button label) unlinked.

### F2. "Rotate PDF" mentioned without a link (CONFIRMED DEFECT, Medium)
Evidence: under "Mixed page sizes and orientations": "rotate any sideways pages first with Rotate PDF so every page reads the same way". This is plain text, and /rotate-pdf exists (it's linked in the site footer).
Fix: link it to https://ilovemytools.store/rotate-pdf. The related guide /guides/how-to-fix-a-sideways-or-upside-down-pdf already appears under "More guides".

### F3. Other tool mentions: full inventory (CONFIRMED)
Every tool reference in the article body:

| Mention in body | Linked? | Should go to |
|---|---|---|
| "The Merge PDF tool on this site..." | No | https://ilovemytools.store/merge-pdf |
| "Open the Merge PDF tool..." (step 1) | No | https://ilovemytools.store/merge-pdf (optional, same paragraph block) |
| "Click Merge PDF" (button label) | No | Leave unlinked (UI label) |
| "Compress PDF tool" | Yes | /compress-pdf |
| "Rotate PDF" | No | https://ilovemytools.store/rotate-pdf |
| "Organize PDF" | Yes | /organize-pdf |
| "JPG to PDF" | Yes | /jpg-to-pdf |
| "Try the free Merge PDF" (CTA) | Yes | /merge-pdf |

There are no other unlinked tool names: a scan against all 60 tool anchor texts found only Merge PDF and Rotate PDF. The owner's report is correct and complete.

Related tasks with no tool name in the text (OPPORTUNITY, Low):
- Password section and the FAQ "Can I merge a password-protected PDF?" describe a manual workaround (open in a reader, print an unprotected copy). The site has https://ilovemytools.store/unlock-pdf and a guide, /guides/how-to-remove-a-pdf-password. Add "or remove it with Unlock PDF".
- "pages you do not need": could also point to https://ilovemytools.store/delete-pdf-pages.
- "consider resizing scans": https://ilovemytools.store/image-resizer.
- Checklist "compress afterwards if needed": could link /compress-pdf again (optional).
- OCR: the site has no OCR tool, so there's nothing to link.

### F4. No images in the article (OPPORTUNITY, Medium)
Evidence: the only `<img>` elements are 4 logos (header and footer, each with a light and dark variant) and the Hype Star badge. There is no screenshot, even though /merge-pdf already serves /images/tools/merge-pdf.jpg (838x457, alt "Merge PDF tool with three PDF files listed in order, ready to combine").
Fix: add the step-by-step screenshot, with descriptive alt and width/height, under "How to merge PDF files step by step".

### F5. og:image:alt and twitter:site absent (CONFIRMED DEFECT, Low)
Evidence: neither tag is present in `<head>`. This is sitewide; see content.md.

### F6. Logo `<img>` alt duplicated (CONFIRMED DEFECT, Low)
Evidence: the header and footer logo links each contain two images (logo.svg and logo-white.svg), both with alt="ILoveMyTools". CSS display:none hides one, so assistive technology reads it once. Crawlers and non-CSS consumers see the anchor text "ILoveMyTools ILoveMyTools". Sitewide; see content.md.

### F7. Experience and coverage gaps (OPPORTUNITY, Medium)
- Add a short "We tested it" paragraph: the tool page already has the data (3 files, 8 pages, order kept, 0 bytes uploaded, 2026-11-04). This is the strongest Experience signal available and is missing from the guide.
- The guide says pages are copied "exactly as they are" but never mentions what doesn't carry over. The tool page FAQ says "bookmarks and form fields may not carry over". Add this caveat for consistency and accuracy.
- "a court or government portal often rejects a submission with more than one PDF attached" is unsupported. Soften it or cite an example.
- Possible extra subtopics: merging on a phone, merging specific pages only (Organize/Split), merged file size limits for common email providers (link to the compress-for-email guide).

### F8. Title brand suffix inconsistent across guides (OPPORTUNITY, Low)
Evidence: this title has no brand; the split-PDF guide title ends "| ILoveMyTools". Pick one convention. This is a title change only, not a URL change.

## Structured data (summary)
Organization, WebSite, BreadcrumbList (matches the visible breadcrumbs nav), FAQPage (3 Q&As matching the visible H3s), Article (author Person @id, citation x2), WebPage speakable (h1, .guide-article .lead; selector verified present). Google no longer shows FAQ rich results for most sites, but the FAQ markup is harmless and helps AI parsing.

## AI citation readiness: 72/100
Strengths: question-form H2s answered in the first word ("No."), comparison table, numbered steps, 3-item FAQ with schema, cited standards, a clear lead paragraph targeted by speakable.
Weaknesses: no original numbers or test data on the page (nothing quotable that is unique to this site), no images, and the in-body link to the actual tool comes late.

## Priority fixes
1. Link "Merge PDF tool" (F1) and "Rotate PDF" (F2).
2. Add the tested-it paragraph plus the screenshot with alt (F4, F7).
3. Mention Unlock PDF in the password section and FAQ (F3).
4. Add the bookmarks/form-fields caveat (F7).
5. Sitewide: og:image:alt, twitter:site, logo alt (F5, F6).
