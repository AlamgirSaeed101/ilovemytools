<?php

/*
|--------------------------------------------------------------------------
| "We tested it": first-hand results on the top tools (English pages)
|--------------------------------------------------------------------------
| Every number comes from running the live tool with scripts/tool-tests.mjs or, for the longer notes
| with sections, scripts/tool-limit-tests.mjs; the raw results are in resources/data/tool-tests.json
| and resources/data/tool-limit-tests.json. Re-run the script before changing a figure. Never write a result
| here that the script didn't produce.
*/

return [

    'merge-pdf' => [
        'tested' => '2026-12-21',
        'with' => 'on a desktop PC (AMD Ryzen 5 3600, 16 GB of memory, Chrome 159, Windows 11) with test files we made for the purpose',
        'paragraphs' => [
            'We ran three kinds of test on this page: how much it can take, what a merge keeps and loses, and what happens with files it cannot read. The timings are from one desktop PC; a phone or an older laptop will be slower and will run out of memory sooner.',
            'No PDF left the computer in any run. The only thing the page sent while we worked was a page-speed report of under 1 KB to Cloudflare, the network that delivers this site, while the PDFs ranged from 3 KB to 81 MB each.',
        ],
        'sections' => [
            [
                'heading' => 'How much it can handle',
                'paragraphs' => [
                    'The text files are plain pages of text. The "scan" files are A4 pages at 300 DPI (2480 x 3508 pixels, about 2 MB a page), filled with photo-like noise rather than real scans. "Read" is the time until every file showed its page count; "merge" is the time from clicking Merge PDF to the Done message.',
                    'In every run that worked, the merged file was the same size as the inputs added together: merging does not compress anything. On this PC the ceiling was somewhere between 2 GB and 4 GB in total. The 4 GB run stopped with the message "Merging failed: Array buffer allocation failed", which means the browser could not get enough memory for one file that large.',
                ],
                'table' => [
                    'headers' => ['Files', 'Pages and total size', 'Read', 'Merge', 'Result'],
                    'rows' => [
                        ['50 text PDFs, 10 pages each', '500 pages, 0.4 MB', '0.3 s', '0.4 s', '500 pages, 0.4 MB'],
                        ['2 text PDFs, 1,000 pages each', '2,000 pages, 1.6 MB', '0.3 s', '1.7 s', '2,000 pages, 1.6 MB'],
                        ['4 scan PDFs, 10 MB each', '20 pages, 40 MB', '0.1 s', '0.2 s', '20 pages, 40 MB'],
                        ['8 scan PDFs, 40 MB each', '160 pages, 323 MB', '1.1 s', '1.3 s', '160 pages, 323 MB'],
                        ['32 scan PDFs, 40 MB each', '640 pages, 1.26 GB', '6.0 s', '4.1 s', '640 pages, 1.26 GB'],
                        ['50 scan PDFs, 40 MB each', '1,000 pages, 1.97 GB', '7.2 s', '6.5 s', '1,000 pages, 1.97 GB'],
                        ['50 scan PDFs, 81 MB each', '2,000 pages, 3.95 GB', '22.2 s', 'Failed after 4.0 s', 'No file'],
                    ],
                ],
            ],
            [
                'heading' => 'What a merge keeps and what it loses',
                'paragraphs' => [
                    'We built a 4-page PDF containing the things people worry about, merged it behind a 1-page cover, and read the merged file back.',
                    'If bookmarks or links between pages matter, check the merged file before you send it.',
                ],
                'table' => [
                    'headers' => ['In the original', 'In the merged file'],
                    'rows' => [
                        ['Mixed page sizes (A4, US Letter, A3 landscape)', 'Kept: every page keeps its own size'],
                        ['A page rotated by 90 degrees', 'Kept'],
                        ['A link to a website', 'Kept'],
                        ['A link to another page of the same document', 'Broken: the link is still there, but it no longer points to a page in the merged file'],
                        ['Bookmarks (the outline in the side panel)', 'Lost'],
                        ['A filled-in form field', 'The box and its text are still on the page, but the file no longer lists it as a form field'],
                        ['The document title in the file properties', 'Lost'],
                        ['The same file added twice', 'Allowed: 4 pages twice gave 8 pages'],
                    ],
                ],
            ],
            [
                'heading' => 'Files it refuses',
                'paragraphs' => [
                    'A file that cannot be read is marked in red, and the Merge PDF button stays off until you remove it.',
                ],
                'list' => [
                    'A password-protected PDF (AES-256, made with our Protect PDF tool): "locked.pdf" is password-protected. Remove the password first (open it with the password and save a copy), then try again.',
                    'A PDF cut off halfway, a text file renamed to .pdf and an empty 0-byte file all got the same message: "could not be read. It may be damaged or not a real PDF."',
                    'A Word file chosen together with a PDF was left out of the list.',
                    'With 51 files, the first 50 were accepted and the page said "You can merge up to 50 files at a time."',
                ],
            ],
        ],
        'limits' => [
            'Up to 50 files at a time, each up to 200 MB.',
            'How much you can merge in total depends on your device\'s memory. On our 16 GB test PC, 2 GB worked and 4 GB did not.',
            'Bookmarks, the document title and links between pages are not carried over.',
        ],
    ],

    'compress-pdf' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'We compressed a 3-page PDF made of photos using the Recommended setting. It went from 716 KB to 122 KB, 83% smaller, and still had all 3 pages. No file was sent anywhere: the network log showed 0 bytes uploaded.',
            'That result comes from a photo-heavy test file, which is the best case. Recommended re-encodes the images and leaves the text alone, so a PDF that is mostly text has much less to gain.',
        ],
        'limits' => ['One PDF at a time, up to 200 MB.'],
    ],

    'split-pdf' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'We extracted pages 1-3 and 5 from a 12-page PDF. The download was a 4-page file named report-pages-1-3_5.pdf, and 0 bytes were uploaded. The range box accepts commas and semicolons, and Chinese and Urdu separators too.',
        ],
        'limits' => ['One PDF at a time, up to 200 MB.'],
    ],

    'pdf-to-jpg' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'Higher DPI means a sharper image and a larger file. We converted the same simple text page at each setting, with 0 bytes uploaded. A page full of photos will be much larger than these figures.',
        ],
        'table' => [
            'headers' => ['DPI', 'JPG size for one text page'],
            'rows' => [['72', '6 KB'], ['150', '18 KB'], ['300', '63 KB']],
        ],
        'limits' => ['One PDF at a time, up to 200 MB.'],
    ],

    'jpg-to-pdf' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'We combined three 484 KB photos into one PDF. It had 3 pages and came to 1,453 KB, about the same as the three images together, so expect the PDF to be roughly the size of your photos. If that is too big to send, shrink the images first with the Image Compressor. Nothing was uploaded.',
        ],
        'limits' => ['Up to 30 images at a time, 50 MB each.'],
    ],

    'edit-pdf' => [
        'tested' => '2026-12-21',
        'with' => 'on a desktop PC (AMD Ryzen 5 3600, 16 GB of memory, Chrome 159, Windows 11) with test files we made for the purpose',
        'paragraphs' => [
            'We tested the editor on harder files than a clean sample: a real web page saved as a PDF, text in seven writing systems, a scanned page, a password-protected file and documents of up to 1,000 pages and 121 MB. Some results were good and some were not, and both are below.',
            'No PDF left the computer in any run. The only thing the page sent was a page-speed report of under 1 KB to Cloudflare, the network that delivers this site.',
        ],
        'sections' => [
            [
                'heading' => 'Find and replace on a real document',
                'paragraphs' => [
                    'The file was one of this site\'s guides saved as a PDF from Chrome: 11 pages, 1.1 MB, carrying only the letters it uses of each font (a "subset", which is common). It opened in 0.4 seconds. We replaced "double-spaced" with "double spaced"; the tool reported "Replaced 8 times." and saved in 1.0 second. Reading the saved file back, the old wording appeared 0 times and the new wording 8 times, still on 11 pages.',
                    'The look is where it fell short. Each paragraph that contained the word was set again in a substitute font (the saved file had DejaVu Sans added) and not in the page\'s own typeface, and in a numbered list the line breaks moved, so "6." ended up at the end of line 5. After a find and replace on a designed document, look at every changed paragraph before you send the file.',
                ],
            ],
            [
                'heading' => 'Typing in other alphabets',
                'paragraphs' => [
                    'We added a line of new text in each script, saved, and read the text back from the saved file. Chinese is the one to know about: the editor accepted it and saved without any warning, but the file showed empty boxes.',
                ],
                'table' => [
                    'headers' => ['Text typed', 'Result in the saved PDF'],
                    'rows' => [
                        ['Café Zürich, 20 € für Ñandú', 'Correct'],
                        ['Polish: Zażółć gęślą jaźń', 'Correct'],
                        ['Russian: Привет, мир', 'Correct'],
                        ['Greek: Καλημέρα κόσμε', 'Correct'],
                        ['Arabic: مرحبا بالعالم', 'Correct: right to left, with the letters joined'],
                        ['Chinese: 你好，世界', 'Failed: five empty boxes, and no warning'],
                        ['Emoji: ✅ and 😀', 'The check mark became an empty box; the face was saved as a plain outline'],
                    ],
                ],
            ],
            [
                'heading' => 'Whiteout covers text; it does not delete it',
                'paragraphs' => [
                    'We covered the line "Account number 4711-0815" with a whiteout box and saved. The line was hidden on the page, but reading the saved file back still returned "Account number 4711-0815": anyone can find it by searching or by copying the text. To remove something for good, use the Redact PDF tool instead.',
                ],
            ],
            [
                'heading' => 'Scanned pages and password-protected files',
                'list' => [
                    'A scanned page (a picture of a page, with no text in the file) offered no text to edit. The editor said "No editable text was found on this page (it may be a scanned image)." and Find and replace said "No matches found." Adding new text on top worked.',
                    'A password-protected PDF did not open. In our test the editor gave no reason, only a "Choose another PDF" button; we fixed that the same day, and it now says the file is password-protected. Remove the password first with the Unlock PDF tool.',
                ],
            ],
            [
                'heading' => 'Long and heavy files',
                'paragraphs' => [
                    'For each file we added one word and saved. The saved file was the same size as the original each time. On the large scanned pages, a click on "Add text to page" in the first couple of seconds did nothing, because the page was still being drawn; after about four seconds it worked.',
                ],
                'table' => [
                    'headers' => ['File', 'Opened in', 'Saved in'],
                    'rows' => [
                        ['300 pages of text, 0.2 MB', '0.5 s', '1.0 s'],
                        ['1,000 pages of text, 0.8 MB', '0.8 s', '4.6 s'],
                        ['20 scanned pages, 40 MB', '1.2 s', '0.3 s'],
                        ['60 scanned pages, 121 MB', '1.0 s', '1.1 s'],
                    ],
                ],
            ],
        ],
        'limits' => [
            'One PDF at a time, up to 200 MB.',
            'New text in Chinese is saved as empty boxes; we did not test Japanese or Korean.',
            'Replaced text in a document with its own embedded fonts may be set in a substitute font.',
            'Password-protected PDFs have to be unlocked first.',
        ],
    ],

    'image-compressor' => [
        'tested' => '2026-12-21',
        'with' => 'on a desktop PC (AMD Ryzen 5 3600, 16 GB of memory, Chrome 159, Windows 11) with test files we made for the purpose',
        'paragraphs' => [
            'We used three test images: a 12-megapixel JPG the size a phone camera saves (4000 x 3000, 4.49 MB), a real screenshot of this site\'s home page (1440 x 900 PNG, 244 KB) and a badge with a transparent background (800 x 800 PNG, 343 KB). The photo is generated, not taken with a camera, and it is full of fine grain, which is hard to compress, so treat its sizes as a tough case.',
            'No image left the computer in any run. The only thing the page sent was a page-speed report of under 1 KB to Cloudflare, the network that delivers this site.',
        ],
        'sections' => [
            [
                'heading' => 'Quality setting: the 4.49 MB photo',
                'paragraphs' => [
                    'Each run took half a second or less and kept the full 4000 x 3000 pixels.',
                    'Changing the output format at quality 75% gave an 845 KB WebP (82% smaller, 2.0 seconds). Setting a maximum width of 1920 gave a 231 KB JPG at 1920 x 1440. Choosing PNG made the photo 26.2 MB, almost six times the original: never save a photo as PNG to make it smaller.',
                ],
                'table' => [
                    'headers' => ['Quality', 'Result', 'Saved'],
                    'rows' => [
                        ['90%', '3.20 MB', '29%'],
                        ['75% (the default)', '1.12 MB', '75%'],
                        ['60%', '694 KB', '85%'],
                        ['40%', '395 KB', '91%'],
                        ['20%', '157 KB', '97%'],
                    ],
                ],
            ],
            [
                'heading' => 'Target size: does it hit the number?',
                'paragraphs' => [
                    'Yes, in all nine runs the file came out just under the target, never over. Down to 100 KB the photo kept its full dimensions and only the quality dropped. Below that, the tool had to make the picture smaller as well. Each JPG run took 1 to 2 seconds; WebP took 4 to 8 seconds.',
                ],
                'table' => [
                    'headers' => ['Target', 'Result', 'Dimensions'],
                    'rows' => [
                        ['1,024 KB (1 MB)', '1,008 KB', '4000 x 3000 (unchanged)'],
                        ['500 KB', '499 KB', '4000 x 3000 (unchanged)'],
                        ['200 KB', '199 KB', '4000 x 3000 (unchanged)'],
                        ['100 KB', '97.5 KB', '4000 x 3000 (unchanged)'],
                        ['50 KB', '48.7 KB', '2560 x 1920'],
                        ['20 KB', '19.3 KB', '1638 x 1229'],
                        ['5 KB (the smallest allowed)', '4.90 KB', '838 x 629'],
                        ['100 KB, as WebP', '99.0 KB', '4000 x 3000 (unchanged)'],
                        ['20 KB, as WebP', '19.7 KB', '1638 x 1229'],
                    ],
                ],
            ],
            [
                'heading' => 'A PNG screenshot and a transparent badge',
                'paragraphs' => [
                    'PNG has no quality setting, so the output format decides everything. The row to notice is the target size: left as PNG, the screenshot could only reach 100 KB by shrinking to a third of its width, while switching the format to WebP gave 38 KB at full size. If a form needs a PNG screenshot under a size limit, change the output format first.',
                ],
                'table' => [
                    'headers' => ['Image and setting', 'Result', 'What happened'],
                    'rows' => [
                        ['Screenshot, same format (PNG)', '244 KB', '"Already optimised": you get the original back'],
                        ['Screenshot to WebP, 75%', '38.1 KB', '84% smaller, 1440 x 900 kept'],
                        ['Screenshot to JPG, 75%', '73.5 KB', '70% smaller, 1440 x 900 kept'],
                        ['Screenshot, target 100 KB, kept as PNG', '76.4 KB', 'Shrunk to 472 x 295'],
                        ['Badge to WebP, 75%', '13.7 KB', '96% smaller, background still transparent'],
                        ['Badge to JPG, 75%', '20.6 KB', '94% smaller, background turned white'],
                    ],
                ],
            ],
            [
                'heading' => 'Camera data, batches and files it refuses',
                'list' => [
                    'Camera data is removed. We added an Exif block to a JPG, the part of a photo file where cameras record the make and phones record the location, with a camera name and a "turn 90 degrees" flag. The compressed file had no Exif block at all, and the picture was saved already turned upright (stored as 1600 x 1200, saved as 1200 x 1600). That is good for privacy, but keep the original if you need the camera data.',
                    'A batch of 30: we chose 31 copies of the photo. 30 were accepted with the message "You can compress up to 30 images at a time." The 30 photos (134.7 MB) were compressed in 7.7 seconds, and the ZIP was 33.5 MB.',
                    'An iPhone HEIC file and a GIF were refused: "only JPG, PNG and WebP images are supported."',
                    'A file over 50 MB was refused: "1 file skipped because it is larger than 50 MB."',
                    'A damaged JPG was not caught. A photo cut off after the first 2 KB was listed as "Already optimised" and handed back unchanged, with no warning. Check that an image opens before you rely on the result.',
                ],
            ],
        ],
        'limits' => [
            'Up to 30 images at a time, 50 MB each.',
            'JPG, PNG and WebP only: no HEIC, GIF or AVIF.',
            'A very small target on a large photo lowers its quality and shrinks its dimensions.',
            'Camera data (Exif) is not kept.',
        ],
    ],

    'image-resizer' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'We set a 1600 x 1067 PNG to a width of 800 pixels. With the aspect ratio locked, the height filled in as 534, and the downloaded file measured exactly 800 x 534. Nothing was uploaded.',
        ],
        'limits' => ['Files up to 50 MB.'],
    ],

    'webp-to-png' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'Expect a much larger file. A 77 KB WebP photo became an 801 KB PNG, about 10 times the size, because PNG is lossless and photos compress poorly in it. For a photo that only needs to open everywhere, JPG is usually the better target. No image was uploaded.',
        ],
    ],

    'word-counter' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'Word counters differ on the tricky cases, so here is what this one does. We typed each sample and noted the count. Your text stays in your browser: 0 bytes were sent.',
        ],
        'table' => [
            'headers' => ['Text', 'Words counted', 'Why'],
            'rows' => [
                ['The quick brown fox jumps over the lazy dog.', '9', 'Plain sentence'],
                ['A state-of-the-art tool.', '3', 'A hyphenated term is one word'],
                ['Don\'t stop, it\'s fine.', '4', 'A contraction is one word'],
                ['In 2026 we paid 1,250.50 dollars.', '6', 'A number is one word'],
                ['Die Bachelorarbeit ist z. B. lang.', '6', 'A compound is one word; "z. B." is two'],
            ],
        ],
    ],

    'qr-code-generator' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'We made a QR code for a web address. The PNG download was 512 x 512 pixels and 8.6 KB, and the SVG download is vector, so it stays sharp at any print size. Scan a test print before you order a large batch.',
        ],
    ],

    'json-formatter' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'We pasted JSON with a stray comma at the end of an object. The tool pointed to the exact place and said what to do: "Invalid JSON: Expected double-quoted property name in JSON at position 31 (line 1, column 32). Remove the trailing comma before this bracket." With the comma removed, it reported "Valid JSON". Your JSON stays in your browser: 0 bytes were sent.',
        ],
    ],

    'password-generator' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'At the default settings, 16 characters using uppercase, lowercase, numbers and symbols, the tool showed 104 bits of entropy. No request sent the password anywhere: the network log showed 0 bytes uploaded.',
        ],
    ],

    'domain-authority-checker' => [
        'tested' => '2026-12-21',
        'with' => 'on a desktop PC with Chrome 159',
        'paragraphs' => [
            'We ran six checks covering more than 100 different domains to see how the scores spread, what the box accepts and how fast it is. The scores shown were OpenPageRank\'s data from November 1, 2026. This tool does use our server: the largest request, for 100 domains, was 1,379 bytes and carried only the domain names.',
        ],
        'sections' => [
            [
                'heading' => 'Scores for 52 sites of very different sizes',
                'paragraphs' => [
                    'All 52 were checked in one go, which took 2.3 seconds.',
                    'Scores bunch near the top. Every site most people have heard of scored 9 or more, and a personal blog with about 1,000 referring domains still scored 7. The big gaps are at the bottom: libvips.org, with 172 referring domains, scored 6.22, and our own site, registered on 29 September 2026, scored 0.18 with a global rank of 68,008,041. So read the referring domains and global rank columns too, and compare a site with its direct competitors.',
                    'The score counts links, not quality or visitors: example.com, a reserved demonstration address with no real content, scored 9.11 because so many pages link to it.',
                ],
                'table' => [
                    'headers' => ['Group', 'Score range', 'Examples'],
                    'rows' => [
                        ['10 of the largest sites', '9.47 to 9.99', 'google.com 9.99, facebook.com 9.95, wikipedia.org 9.63, amazon.com 9.47'],
                        ['15 well-known sites', '9.00 to 9.78', 'cloudflare.com 9.78, nytimes.com 9.28, bbc.co.uk 9.16, python.org 9.00'],
                        ['15 online tool sites', '6.68 to 9.12', 'canva.com 9.12, tinypng.com 8.44, smallpdf.com 7.92, ilovepdf.com 7.67, sejda.com 7.02, wordcounter.net 6.68'],
                        ['9 smaller and specialist sites', '6.22 to 9.11', 'example.com 9.11, sqlite.org 8.53, jvns.ca 7.82, danluu.com 7.02, libvips.org 6.22'],
                        ['Our own three-month-old site', '0.18', 'ilovemytools.store, global rank 68,008,041'],
                    ],
                ],
            ],
            [
                'heading' => 'What you can type in the box',
                'paragraphs' => [
                    'Subdomains are the thing to watch: the tool removes "www" but looks up any other subdomain exactly as typed, and OpenPageRank had no score for any of the four we tried (en.wikipedia.org, blog.cloudflare.com, pdf-lib.js.org and sharp.pixelplumbing.com). Enter the main domain instead.',
                ],
                'table' => [
                    'headers' => ['Typed', 'Result'],
                    'rows' => [
                        ['https://www.Wikipedia.org/wiki/PDF?x=1#top', 'Checked as wikipedia.org: 9.63'],
                        ['GITHUB.COM', 'Checked as github.com: 9.54'],
                        ['http://bbc.co.uk:80/news', 'Checked as bbc.co.uk: 9.16'],
                        ['wikipedia.org a second time', 'Merged into one row'],
                        ['en.wikipedia.org', 'Not found'],
                        ['blog.cloudflare.com', 'Not found'],
                        ['münchen.de (a name with a non-English letter)', 'Skipped as "not a domain"'],
                        ['8.8.8.8, localhost, hello@example.com', 'Skipped as "not a domain"'],
                    ],
                ],
            ],
            [
                'heading' => 'Speed, the 100-domain limit and the CSV',
                'list' => [
                    '100 domains came back in 2.5 seconds: 98 with a score and 2 "Not found" (both subdomains).',
                    'With 101 domains nothing was sent; the page said "Please enter at most 100 domains at a time."',
                    'The CSV has four columns: Domain, OpenPageRank (0-10), Global rank, Referring domains. Where the table shows a dash for referring domains, the CSV has 0.',
                    'Details for wikipedia.org showed its registrar (MarkMonitor Inc.), creation date (13 January 2001), age, expiry date, hosting network, nameservers, mail servers and HTTPS certificate issuer.',
                    'Scores move with each monthly update. On 4 November 2026 wikipedia.org showed rank 36 and 627,034 referring domains, and our site was "Not found"; on 21 December it showed rank 37 and 659,054, and our site had its first score.',
                ],
            ],
        ],
        'limits' => [
            'Up to 100 domains at a time, and up to 10 checks a minute.',
            'Subdomains other than "www" are not scored.',
            'Domain names with non-English letters are not accepted.',
        ],
    ],

    'domain-age-checker' => [
        'tested' => '2026-11-04',
        'paragraphs' => [
            'We looked up wikipedia.org. The tool reported it was created on January 13, 2001, an age of 25 years, 9 months and 22 days on the test date, along with its expiry, last update, registrar, status and nameservers. This tool does use our server: the request carried only the domain name.',
        ],
        'limits' => ['Up to 20 domains at a time.'],
    ],

];
