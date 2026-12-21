// Harder first-hand tests of the flagship tools on the live site: how they behave at their limits,
// what survives, what fails and how long it takes. Results go to resources/data/tool-limit-tests.json
// and feed the "We tested it" notes in config/tool-notes.php. Never write a figure there that this
// script (or scripts/tool-tests.mjs) didn't produce. Ads and analytics stay blocked; every request is
// logged to confirm that file tools send no file anywhere.
// Usage: node scripts/tool-limit-tests.mjs [base-url] [test,test]
import fs from 'node:fs';
import os from 'node:os';
import path from 'node:path';
import { chromium } from '@playwright/test';
import { PDFDocument, PDFName, PDFString, StandardFonts } from 'pdf-lib';

const root = path.resolve(import.meta.dirname, '..');
const base = (process.argv[2] || 'https://ilovemytools.store').replace(/\/$/, '');
const only = process.argv[3] ? process.argv[3].split(',') : null;
const outFile = path.join(root, 'resources/data/tool-limit-tests.json');

const kb = (n) => Math.round(n / 1024);
const mb = (n) => Math.round((n / 1024 / 1024) * 10) / 10;
const secs = (ms) => Math.round(ms / 100) / 10;
const pdfFile = (name, buffer) => ({ name, mimeType: 'application/pdf', buffer });
const input = (page) => page.getByTestId('file-input');
const panelText = async (page) => (await page.locator('.tool-panel').first().innerText()).replace(/\s+/g, ' ');

// Files are written to a temporary folder and chosen from disk, as a visitor would (and because
// the test driver cannot pass more than 50 MB from memory).
const tmpRoot = fs.mkdtempSync(path.join(os.tmpdir(), 'limit-tests-'));
let tmpCount = 0;
async function setFiles(page, files) {
    const paths = [files].flat().map((file) => {
        const dir = path.join(tmpRoot, String(++tmpCount));
        fs.mkdirSync(dir);
        const full = path.join(dir, file.name);
        fs.writeFileSync(full, file.buffer);
        return full;
    });
    await input(page).setInputFiles(paths);
}

async function grab(page, button) {
    const [dl] = await Promise.all([page.waitForEvent('download', { timeout: 120_000 }), button.click()]);
    return { name: dl.suggestedFilename(), bytes: fs.readFileSync(await dl.path()) };
}

async function makePdf(pages, label) {
    const doc = await PDFDocument.create();
    const font = await doc.embedFont(StandardFonts.Helvetica);
    for (let i = 1; i <= pages; i++) {
        const page = doc.addPage([595, 842]);
        page.drawText(`${label} page ${i}`, { x: 60, y: 760, size: 24, font });
        for (let line = 0; line < 30; line++) page.drawText(`Line ${line + 1} of sample text for ${label}, page ${i}.`, { x: 60, y: 700 - line * 20, size: 11, font });
    }
    return Buffer.from(await doc.save());
}

// A photo-like image: fractal value noise (terrain and sky), light falloff and sensor grain, drawn from
// a fixed seed so anyone gets the same file. Not a real camera photo.
async function makePhoto(page, width, height, type = 'image/jpeg', quality = 0.95, seed = 7) {
    const url = await page.evaluate(({ width, height, type, quality, seed }) => {
        const c = document.createElement('canvas');
        c.width = width;
        c.height = height;
        const g = c.getContext('2d');
        let s = seed;
        const rnd = () => ((s = (s * 1103515245 + 12345) & 0x7fffffff) / 0x7fffffff);
        // Value noise, built by upscaling small random grids with the browser's smoothing.
        const layer = (cells, alpha) => {
            const small = document.createElement('canvas');
            small.width = cells;
            small.height = Math.max(2, Math.round((cells * height) / width));
            const sg = small.getContext('2d');
            const d = sg.createImageData(small.width, small.height);
            for (let i = 0; i < d.data.length; i += 4) {
                d.data[i] = 60 + rnd() * 180;
                d.data[i + 1] = 70 + rnd() * 150;
                d.data[i + 2] = 50 + rnd() * 170;
                d.data[i + 3] = 255;
            }
            sg.putImageData(d, 0, 0);
            g.globalAlpha = alpha;
            g.imageSmoothingQuality = 'high';
            g.drawImage(small, 0, 0, width, height);
        };
        const sky = g.createLinearGradient(0, 0, 0, height);
        sky.addColorStop(0, '#6fa3d0');
        sky.addColorStop(0.55, '#e9d3ad');
        sky.addColorStop(1, '#4f6e45');
        g.fillStyle = sky;
        g.fillRect(0, 0, width, height);
        [[4, 0.5], [16, 0.35], [64, 0.25], [256, 0.18], [1024, 0.12]].forEach(([cells, alpha]) => layer(cells, alpha));
        g.globalAlpha = 1;
        const img = g.getImageData(0, 0, width, height);
        for (let i = 0; i < img.data.length; i += 4) {
            const grain = (rnd() - 0.5) * 14;
            img.data[i] += grain;
            img.data[i + 1] += grain;
            img.data[i + 2] += grain;
        }
        g.putImageData(img, 0, 0);
        return c.toDataURL(type, quality);
    }, { width, height, type, quality, seed });
    return Buffer.from(url.split(',')[1], 'base64');
}

// Adds an Exif block (camera make "TestCam", orientation 6 = rotate 90° clockwise to view) to a JPEG.
function withExif(jpeg, orientation = 6) {
    const tiff = Buffer.alloc(8 + 2 + 12 * 2 + 4 + 8);
    tiff.write('II', 0, 'latin1');
    tiff.writeUInt16LE(42, 2);
    tiff.writeUInt32LE(8, 4);
    tiff.writeUInt16LE(2, 8);
    const entry = (at, tag, type, count, value) => {
        tiff.writeUInt16LE(tag, at);
        tiff.writeUInt16LE(type, at + 2);
        tiff.writeUInt32LE(count, at + 4);
        tiff.writeUInt32LE(value, at + 8);
    };
    entry(10, 0x010f, 2, 8, 38); // Make, ASCII, at offset 38
    entry(22, 0x0112, 3, 1, orientation);
    tiff.writeUInt32LE(0, 34);
    tiff.write('TestCam\0', 38, 'latin1');
    const body = Buffer.concat([Buffer.from('Exif\0\0', 'latin1'), tiff]);
    const head = Buffer.alloc(4);
    head.writeUInt16BE(0xffe1, 0);
    head.writeUInt16BE(body.length + 2, 2);
    return Buffer.concat([jpeg.subarray(0, 2), head, body, jpeg.subarray(2)]);
}

function imageSize(bytes) {
    if (bytes.readUInt32BE(0) === 0x89504e47) return { width: bytes.readUInt32BE(16), height: bytes.readUInt32BE(20) };
    if (bytes.toString('latin1', 0, 4) === 'RIFF') {
        const kind = bytes.toString('latin1', 12, 16);
        if (kind === 'VP8X') return { width: bytes.readUIntLE(24, 3) + 1, height: bytes.readUIntLE(27, 3) + 1 };
        if (kind === 'VP8 ') return { width: bytes.readUInt16LE(26) & 0x3fff, height: bytes.readUInt16LE(28) & 0x3fff };
        const b = bytes.readUInt32LE(21);
        return { width: (b & 0x3fff) + 1, height: ((b >> 14) & 0x3fff) + 1 };
    }
    for (let i = 2; i < bytes.length; ) {
        const marker = bytes[i + 1];
        if (marker >= 0xc0 && marker <= 0xcf && ![0xc4, 0xc8, 0xcc].includes(marker)) return { width: bytes.readUInt16BE(i + 7), height: bytes.readUInt16BE(i + 5) };
        i += 2 + bytes.readUInt16BE(i + 2);
    }
    return null;
}

// All the text pdf.js can read from a PDF: what a search or copy-and-paste would find.
async function pdfText(bytes) {
    const pdfjs = await import('pdfjs-dist/legacy/build/pdf.mjs');
    const doc = await pdfjs.getDocument({ data: new Uint8Array(bytes), useSystemFonts: true, verbosity: 0 }).promise;
    let text = '';
    for (let i = 1; i <= doc.numPages; i++) text += (await (await doc.getPage(i)).getTextContent()).items.map((it) => it.str).join(' ') + ' ';
    await doc.destroy();
    return text.replace(/\s+/g, ' ').trim();
}

async function fontNames(bytes) {
    const doc = await PDFDocument.load(bytes, { updateMetadata: false });
    return [...new Set(doc.context.enumerateIndirectObjects().map(([, obj]) => obj?.get?.(PDFName.of('BaseFont'))?.toString()).filter(Boolean))].sort();
}

// A PDF with the things people fear losing in a merge: bookmarks, a web link, a link to another page,
// a filled-in form field, mixed page sizes, a rotated page and a document title.
async function makeFeaturePdf() {
    const doc = await PDFDocument.create();
    const font = await doc.embedFont(StandardFonts.Helvetica);
    doc.setTitle('Feature test document');
    const sizes = [[595, 842], [612, 792], [1191, 842], [595, 842]];
    const pages = sizes.map((size, i) => {
        const p = doc.addPage(size);
        p.drawText(`Feature page ${i + 1}`, { x: 60, y: size[1] - 80, size: 24, font });
        return p;
    });
    pages[3].setRotation({ type: 'degrees', angle: 90 });
    const ctx = doc.context;
    const link = (rect, extra) => ctx.register(ctx.obj({ Type: 'Annot', Subtype: 'Link', Rect: rect, Border: [0, 0, 0], ...extra }));
    const web = link([60, 700, 300, 720], { A: { Type: 'Action', S: 'URI', URI: PDFString.of('https://example.com/') } });
    const jump = link([60, 660, 300, 680], { Dest: [pages[2].ref, PDFName.of('Fit')] });
    pages[0].node.set(PDFName.of('Annots'), ctx.obj([web, jump]));
    const outlineRef = ctx.nextRef();
    const itemRef = ctx.nextRef();
    ctx.assign(itemRef, ctx.obj({ Title: PDFString.of('Chapter 1'), Parent: outlineRef, Dest: [pages[1].ref, PDFName.of('Fit')] }));
    ctx.assign(outlineRef, ctx.obj({ Type: 'Outlines', First: itemRef, Last: itemRef, Count: 1 }));
    doc.catalog.set(PDFName.of('Outlines'), outlineRef);
    const field = doc.getForm().createTextField('applicant.name');
    field.setText('Ann Example');
    field.addToPage(pages[1], { x: 60, y: 600, width: 240, height: 24 });
    return Buffer.from(await doc.save());
}

async function inspectPdf(bytes) {
    const doc = await PDFDocument.load(bytes, { updateMetadata: false });
    const pages = doc.getPages();
    const annots = pages.map((p) => {
        const list = p.node.Annots();
        if (!list) return [];
        return list.asArray().map((ref) => {
            const a = doc.context.lookup(ref);
            const action = a.lookup(PDFName.of('A'));
            const dest = a.lookup(PDFName.of('Dest'));
            // Which page of this file an in-document link points to (1-based), or 'missing' if that page is not in the file.
            const destPage = dest ? pages.findIndex((pg) => pg.ref === dest.get(0)) + 1 || 'missing' : null;
            return { subtype: a.get(PDFName.of('Subtype'))?.toString(), uri: action?.get?.(PDFName.of('URI'))?.toString() ?? null, destPage, hasAppearance: Boolean(a.get(PDFName.of('AP'))) };
        });
    });
    const hasAcroForm = Boolean(doc.catalog.get(PDFName.of('AcroForm')));
    let fields = [];
    try {
        fields = doc.getForm().getFields().map((f) => ({ name: f.getName(), value: f.getText?.() ?? null }));
    } catch {
        fields = [];
    }
    return {
        pages: pages.length,
        sizes: pages.map((p) => `${Math.round(p.getWidth())}x${Math.round(p.getHeight())}`),
        rotations: pages.map((p) => p.getRotation().angle),
        hasOutline: Boolean(doc.catalog.get(PDFName.of('Outlines'))),
        hasAcroForm,
        fields,
        annots,
        title: doc.getTitle() ?? null,
    };
}

// Makes a password-protected copy with the site's own Protect PDF tool.
async function protect(context, bytes, password) {
    const page = await context.newPage();
    await page.goto(`${base}/protect-pdf`, { waitUntil: 'load', timeout: 60_000 });
    await page.locator('.tool-panel').first().waitFor();
    await setFiles(page, pdfFile('secret.pdf', bytes));
    await page.getByLabel('Choose a password').fill(password);
    await page.getByLabel('Confirm password').fill(password);
    await page.getByRole('button', { name: 'Protect PDF', exact: true }).click();
    const out = await grab(page, page.getByRole('button', { name: 'Download protected PDF' }));
    await page.close();
    return out.bytes;
}

// ---- Merge PDF -----------------------------------------------------------------------------------

async function mergeRun(page, files) {
    // A fresh page each time: after a merge the list stays, and there is no Clear button.
    await page.reload({ waitUntil: 'load' });
    await page.locator('.tool-panel').first().waitFor();
    await page.waitForTimeout(1000);
    const t0 = Date.now();
    await setFiles(page, files);
    await page.waitForFunction((n) => {
        const items = [...document.querySelectorAll('.tool-panel .file-item')];
        return items.length === n && items.every((el) => !/reading/.test(el.innerText));
    }, files.length, { timeout: 300_000 });
    const readMs = Date.now() - t0;
    const t1 = Date.now();
    await page.getByRole('button', { name: 'Merge PDF', exact: true }).click();
    const done = page.getByRole('button', { name: 'Download merged PDF' });
    await done.waitFor({ timeout: 600_000 });
    const mergeMs = Date.now() - t1;
    const out = await grab(page, done);
    return { readSeconds: secs(readMs), mergeSeconds: secs(mergeMs), outputMB: mb(out.bytes.length), bytes: out.bytes };
}

const tests = {
    'merge-scale': { slug: 'merge-pdf', run: async (page) => {
        const results = {};
        // 50 text files of 10 pages each: the file limit.
        const text = await makePdf(10, 'Report');
        const fifty = Array.from({ length: 50 }, (_, i) => pdfFile(`report-${String(i + 1).padStart(2, '0')}.pdf`, text));
        let r = await mergeRun(page, fifty);
        results.fiftyTextFiles = { files: 50, inputPages: 500, inputMB: mb(text.length * 50), readSeconds: r.readSeconds, mergeSeconds: r.mergeSeconds, outputMB: r.outputMB, outputPages: (await PDFDocument.load(r.bytes)).getPageCount() };

        // Two long documents of 1,000 pages each.
        const long = await makePdf(1000, 'Manual');
        r = await mergeRun(page, [pdfFile('manual-a.pdf', long), pdfFile('manual-b.pdf', long)]);
        results.twoLongFiles = { files: 2, inputPages: 2000, inputMB: mb(long.length * 2), readSeconds: r.readSeconds, mergeSeconds: r.mergeSeconds, outputMB: r.outputMB, outputPages: (await PDFDocument.load(r.bytes)).getPageCount() };

        // Photo-heavy scans: each file holds several large JPEG pages.
        const jpeg = await makePhoto(page, 2480, 3508, 'image/jpeg', 0.9); // A4 at 300 DPI
        const scan = async (pagesPerFile) => {
            const doc = await PDFDocument.create();
            for (let i = 0; i < pagesPerFile; i++) {
                const img = await doc.embedJpg(jpeg);
                doc.addPage([595, 842]).drawImage(img, { x: 0, y: 0, width: 595, height: 842 });
            }
            return Buffer.from(await doc.save());
        };
        results.scanPageMB = mb(jpeg.length);
        for (const [key, pagesPerFile, count] of [['scans40MB', 5, 4], ['scans120MB', 10, 6], ['scans320MB', 20, 8], ['scans650MB', 20, 16], ['scans1300MB', 20, 32]]) {
            const one = await scan(pagesPerFile);
            const inputMB = mb(one.length * count);
            try {
                r = await mergeRun(page, Array.from({ length: count }, (_, i) => pdfFile(`scan-${i + 1}.pdf`, one)));
                results[key] = { files: count, fileMB: mb(one.length), inputPages: pagesPerFile * count, inputMB, readSeconds: r.readSeconds, mergeSeconds: r.mergeSeconds, outputMB: r.outputMB, outputPages: (await PDFDocument.load(r.bytes)).getPageCount() };
            } catch (e) {
                results[key] = { files: count, fileMB: mb(one.length), inputPages: pagesPerFile * count, inputMB, failed: String(e.message).split('\n')[0].slice(0, 200), panel: (await panelText(page).catch(() => '')).slice(0, 300) };
                break;
            }
        }
        return results;
    } },

    // Looking for the point where it stops: 50 files of scans, the file limit, at growing sizes.
    'merge-huge': { slug: 'merge-pdf', run: async (page) => {
        const jpeg = await makePhoto(page, 2480, 3508, 'image/jpeg', 0.9);
        const results = {};
        for (const [key, pagesPerFile] of [['fifty40MBFiles', 20], ['fifty80MBFiles', 40], ['fifty160MBFiles', 80]]) {
            const doc = await PDFDocument.create();
            for (let i = 0; i < pagesPerFile; i++) doc.addPage([595, 842]).drawImage(await doc.embedJpg(jpeg), { x: 0, y: 0, width: 595, height: 842 });
            const one = Buffer.from(await doc.save());
            const entry = { files: 50, fileMB: mb(one.length), inputPages: pagesPerFile * 50, inputMB: mb(one.length * 50) };
            try {
                await page.reload({ waitUntil: 'load' });
                await page.locator('.tool-panel').first().waitFor();
                await page.waitForTimeout(1000);
                let t0 = Date.now();
                await setFiles(page, Array.from({ length: 50 }, (_, i) => pdfFile(`scan-${i + 1}.pdf`, one)));
                await page.waitForFunction(() => {
                    const items = [...document.querySelectorAll('.tool-panel .file-item')];
                    return items.length === 50 && items.every((el) => !/reading/.test(el.innerText));
                }, null, { timeout: 600_000 });
                entry.readSeconds = secs(Date.now() - t0);
                entry.fileErrors = (await page.locator('.tool-panel .file-item').allInnerTexts()).filter((x) => !/pages?/.test(x)).length;
                t0 = Date.now();
                await page.getByRole('button', { name: 'Merge PDF', exact: true }).click();
                await page.waitForFunction(() => /Done!|Merging failed/.test(document.querySelector('.tool-panel').innerText), null, { timeout: 900_000 });
                entry.mergeSeconds = secs(Date.now() - t0);
                entry.message = (await page.locator('.tool-panel .notice').allInnerTexts()).map((x) => x.replace(/\s+/g, ' ')).filter(Boolean).join(' | ').slice(0, 300);
                const button = page.getByRole('button', { name: 'Download merged PDF' });
                if (await button.count()) {
                    const [dl] = await Promise.all([page.waitForEvent('download', { timeout: 600_000 }), button.click()]);
                    entry.outputMB = mb(fs.statSync(await dl.path()).size);
                }
            } catch (e) {
                entry.failed = String(e.message).split('\n')[0].slice(0, 200);
                entry.panel = (await panelText(page).catch(() => 'page not responding')).slice(0, 300);
            }
            results[key] = entry;
            if (entry.failed || !entry.outputMB) break;
        }
        return results;
    } },

    'merge-survival': { slug: 'merge-pdf', run: async (page) => {
        const feature = await makeFeaturePdf();
        const before = await inspectPdf(feature);
        const r = await mergeRun(page, [pdfFile('cover.pdf', await makePdf(1, 'Cover')), pdfFile('features.pdf', feature)]);
        const after = await inspectPdf(r.bytes);
        // The same file twice is allowed?
        const twice = await mergeRun(page, [pdfFile('same.pdf', feature), pdfFile('same.pdf', feature)]);
        return { before, after, sameFileTwicePages: (await PDFDocument.load(twice.bytes)).getPageCount() };
    } },

    'merge-errors': { slug: 'merge-pdf', run: async (page, context) => {
        const good = await makePdf(3, 'Good');
        const out = {};
        const tryFiles = async (key, files) => {
            await page.getByRole('button', { name: 'Clear', exact: true }).click({ timeout: 1500 }).catch(() => {});
            await setFiles(page, files);
            await page.waitForTimeout(4000);
            const items = await page.locator('.tool-panel .file-item').allInnerTexts();
            out[key] = {
                items: items.map((s) => s.replace(/\s+/g, ' ').replace(/ ↑ ↓ ✕$/, '')),
                notices: (await page.locator('.tool-panel .notice').allInnerTexts()).map((s) => s.replace(/\s+/g, ' ')).filter(Boolean),
                mergeEnabled: await page.getByRole('button', { name: 'Merge PDF', exact: true }).isEnabled().catch(() => false),
            };
        };
        const locked = await protect(context, good, 'test-1234');
        await tryFiles('passwordProtected', [pdfFile('good.pdf', good), pdfFile('locked.pdf', locked)]);
        await tryFiles('cutInHalf', [pdfFile('good.pdf', good), pdfFile('half.pdf', good.subarray(0, Math.floor(good.length / 2)))]);
        await tryFiles('textFileRenamed', [pdfFile('good.pdf', good), pdfFile('notes.pdf', Buffer.from('These are plain notes, not a PDF.'))]);
        await tryFiles('emptyFile', [pdfFile('good.pdf', good), pdfFile('empty.pdf', Buffer.alloc(0))]);
        await tryFiles('wordFile', [pdfFile('good.pdf', good), { name: 'letter.docx', mimeType: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document', buffer: Buffer.from('PK') }]);
        const one = await makePdf(1, 'One');
        await tryFiles('fiftyOneFiles', Array.from({ length: 51 }, (_, i) => pdfFile(`f${i + 1}.pdf`, one)));
        out.fiftyOneFiles = { accepted: out.fiftyOneFiles.items.length, notices: out.fiftyOneFiles.notices };
        return out;
    } },

    // ---- Image Compressor ------------------------------------------------------------------------

    'image-limits': { slug: 'image-compressor', run: async (page) => {
        const item = page.locator('.tool-panel .file-item').first();
        const clear = async () => page.getByRole('button', { name: 'Clear all' }).click({ timeout: 1500 }).catch(() => {});
        async function run(file, { quality, targetKB, format = 'same', maxWidth = '' } = {}) {
            await clear();
            await page.getByRole('tab', { name: targetKB ? /Target size/ : 'Quality' }).click();
            if (targetKB) await page.locator('#ic-target').fill(String(targetKB));
            else await page.locator('#ic-quality').fill(String(quality ?? 75));
            await page.locator('#ic-format').selectOption(format);
            await page.locator('#ic-width').fill(String(maxWidth));
            const t0 = Date.now();
            await setFiles(page, file);
            await item.getByRole('button', { name: 'Download' }).waitFor({ timeout: 300_000 });
            const seconds = secs(Date.now() - t0);
            const line = (await item.innerText()).replace(/\s+/g, ' ');
            const out = await grab(page, item.getByRole('button', { name: 'Download' }));
            const size = imageSize(out.bytes);
            return { kb: kb(out.bytes.length), bytes: out.bytes.length, size: size ? `${size.width}x${size.height}` : null, seconds, name: out.name, line: line.slice(0, 200), out: out.bytes };
        }
        const slim = ({ out, ...rest }) => rest;
        const results = {};

        // A 12-megapixel photo-like JPG, the size a phone camera saves.
        const photo = await makePhoto(page, 4000, 3000, 'image/jpeg', 0.95);
        const photoFile = { name: 'photo.jpg', mimeType: 'image/jpeg', buffer: photo };
        results.photo = { size: '4000x3000', kb: kb(photo.length) };
        results.quality = {};
        for (const q of [90, 75, 60, 40, 20]) results.quality[q] = slim(await run(photoFile, { quality: q }));
        results.webpAt75 = slim(await run(photoFile, { quality: 75, format: 'image/webp' }));
        results.pngOut = slim(await run(photoFile, { quality: 75, format: 'image/png' }));
        results.maxWidth1920 = slim(await run(photoFile, { quality: 75, maxWidth: 1920 }));
        results.target = {};
        for (const target of [1024, 500, 200, 100, 50, 20, 5]) results.target[target] = slim(await run(photoFile, { targetKB: target }));
        results.targetWebp = {};
        for (const target of [100, 20]) results.targetWebp[target] = slim(await run(photoFile, { targetKB: target, format: 'image/webp' }));

        // A real screenshot: this site's own home page, saved as PNG by the browser.
        const shotPage = await page.context().newPage();
        await shotPage.setViewportSize({ width: 1440, height: 900 });
        await shotPage.route(/googlesyndication|doubleclick|googletagmanager|google-analytics|adservice|fundingchoices/, (r) => r.abort());
        await shotPage.goto(`${base}/`, { waitUntil: 'load' });
        await shotPage.waitForTimeout(1500);
        const shot = await shotPage.screenshot({ type: 'png' });
        await shotPage.close();
        const shotFile = { name: 'screenshot.png', mimeType: 'image/png', buffer: shot };
        results.screenshot = { size: '1440x900', kb: kb(shot.length) };
        results.screenshotSame = slim(await run(shotFile, { quality: 75 }));
        results.screenshotWebp = slim(await run(shotFile, { quality: 75, format: 'image/webp' }));
        results.screenshotJpg = slim(await run(shotFile, { quality: 75, format: 'image/jpeg' }));
        results.screenshotTarget100 = slim(await run(shotFile, { targetKB: 100 }));

        // A badge with a transparent background, drawn for the test (800 x 800 PNG).
        const logo = Buffer.from((await page.evaluate(() => {
            const c = document.createElement('canvas');
            c.width = 800;
            c.height = 800;
            const g = c.getContext('2d');
            const fill = g.createLinearGradient(0, 0, 800, 800);
            fill.addColorStop(0, '#2563eb');
            fill.addColorStop(1, '#7c3aed');
            g.fillStyle = fill;
            g.beginPath();
            g.arc(400, 400, 340, 0, Math.PI * 2);
            g.fill();
            g.fillStyle = 'rgba(255,255,255,0.35)';
            g.beginPath();
            g.arc(300, 300, 160, 0, Math.PI * 2);
            g.fill();
            g.fillStyle = '#ffffff';
            g.font = 'bold 150px Arial';
            g.textAlign = 'center';
            g.fillText('SALE', 400, 455);
            return c.toDataURL('image/png');
        })).split(',')[1], 'base64');
        const logoFile = { name: 'badge.png', mimeType: 'image/png', buffer: logo };
        const corner = async (bytes, mime) => page.evaluate(async ({ b64, mime }) => {
            const img = new Image();
            img.src = `data:${mime};base64,${b64}`;
            await img.decode();
            const c = document.createElement('canvas');
            c.width = img.naturalWidth;
            c.height = img.naturalHeight;
            const g = c.getContext('2d');
            g.drawImage(img, 0, 0);
            return [...g.getImageData(0, 0, 1, 1).data];
        }, { b64: bytes.toString('base64'), mime });
        results.logo = { kb: kb(logo.length), cornerPixel: await corner(logo, 'image/png') };
        let r = await run(logoFile, { quality: 75, format: 'image/webp' });
        results.logoWebp = { ...slim(r), cornerPixel: await corner(r.out, 'image/webp') };
        r = await run(logoFile, { quality: 75, format: 'image/jpeg' });
        results.logoJpg = { ...slim(r), cornerPixel: await corner(r.out, 'image/jpeg') };

        // Camera data: an Exif block with a camera name and a "turn 90°" flag, as phones write.
        const exif = withExif(await makePhoto(page, 1600, 1200, 'image/jpeg', 0.92), 6);
        r = await run({ name: 'phone.jpg', mimeType: 'image/jpeg', buffer: exif }, { quality: 75 });
        results.exif = { inputHasExif: exif.includes('Exif'), inputStored: '1600x1200', outputHasExif: r.out.includes('Exif'), outputHasCameraName: r.out.includes('TestCam'), outputSize: r.size, kb: r.kb };

        // 30 phone-size photos in one go: the batch limit.
        await clear();
        await page.getByRole('tab', { name: 'Quality' }).click();
        await page.locator('#ic-quality').fill('75');
        await page.locator('#ic-format').selectOption('same');
        await page.locator('#ic-width').fill('');
        const batch = Array.from({ length: 31 }, (_, i) => ({ name: `photo-${i + 1}.jpg`, mimeType: 'image/jpeg', buffer: photo }));
        const t0 = Date.now();
        await setFiles(page, batch);
        await page.getByRole('button', { name: 'Download all (ZIP)' }).waitFor({ timeout: 900_000 });
        await page.waitForFunction(() => !/Compressing…|waiting…|compressing…/.test(document.querySelector('.tool-panel').innerText), null, { timeout: 900_000 });
        const batchSeconds = secs(Date.now() - t0);
        const accepted = await page.locator('.tool-panel .file-item').count();
        const notices = (await page.locator('.tool-panel .notice').allInnerTexts()).map((s) => s.replace(/\s+/g, ' ')).filter(Boolean);
        const zip = await grab(page, page.getByRole('button', { name: 'Download all (ZIP)' }));
        results.batch = { sent: 31, accepted, inputMB: mb(photo.length * accepted), seconds: batchSeconds, zipMB: mb(zip.bytes.length), notices: notices.map((s) => s.slice(0, 200)) };

        // Files it refuses.
        const refuse = async (file) => {
            await clear();
            await setFiles(page, file);
            await page.waitForTimeout(2500);
            return { items: await page.locator('.tool-panel .file-item').count(), notices: (await page.locator('.tool-panel .notice').allInnerTexts()).map((s) => s.replace(/\s+/g, ' ')).filter(Boolean), itemText: (await item.innerText().catch(() => '')).replace(/\s+/g, ' ').slice(0, 200) };
        };
        results.refused = {
            heic: await refuse({ name: 'IMG_0001.heic', mimeType: 'image/heic', buffer: Buffer.from('not really') }),
            gif: await refuse({ name: 'anim.gif', mimeType: 'image/gif', buffer: Buffer.from('GIF89a') }),
            brokenJpg: await refuse({ name: 'broken.jpg', mimeType: 'image/jpeg', buffer: photo.subarray(0, 2000) }),
            over50MB: await refuse({ name: 'huge.jpg', mimeType: 'image/jpeg', buffer: Buffer.concat([photo, Buffer.alloc(51 * 1024 * 1024)]) }),
        };
        return results;
    } },
    // ---- Domain Authority Checker ----------------------------------------------------------------

    'authority-checks': { slug: 'domain-authority-checker', run: async (page) => {
        const box = page.locator('.tool-panel textarea').first();
        async function check(lines) {
            await box.fill(lines.join('\n'));
            const t0 = Date.now();
            const [response] = await Promise.all([
                page.waitForResponse((r) => r.url().includes('/api/domain-authority') && r.request().method() === 'POST', { timeout: 120_000 }).catch(() => null),
                page.getByRole('button', { name: 'Check authority' }).click(),
            ]);
            await page.waitForTimeout(1200);
            const rows = await page.locator('.tool-panel table tbody tr').evaluateAll((trs) => trs.map((tr) => [...tr.children].slice(0, 4).map((td) => td.innerText.trim())).filter((r) => r.length === 4));
            const notices = (await page.locator('.tool-panel .notice').allInnerTexts()).map((x) => x.replace(/\s+/g, ' ')).filter(Boolean);
            return { status: response?.status() ?? null, seconds: secs(Date.now() - t0), requestBytes: (response?.request().postDataBuffer() || Buffer.alloc(0)).length, rows, notices };
        }
        const results = {};

        // What the box accepts: full URLs, capitals, subdomains, and things that are not domains.
        results.inputs = await check(['https://www.Wikipedia.org/wiki/PDF?x=1#top', 'GITHUB.COM', 'en.wikipedia.org', 'blog.cloudflare.com', 'http://bbc.co.uk:80/news', 'münchen.de', '8.8.8.8', 'localhost', 'not a domain', 'hello@example.com', 'wikipedia.org']);

        // Does the scale on this page hold? Sites of very different sizes, checked in one go.
        const groups = {
            giants: ['google.com', 'youtube.com', 'facebook.com', 'wikipedia.org', 'amazon.com', 'apple.com', 'microsoft.com', 'github.com', 'linkedin.com', 'instagram.com'],
            wellKnown: ['bbc.co.uk', 'nytimes.com', 'theguardian.com', 'mozilla.org', 'stackoverflow.com', 'w3.org', 'python.org', 'nasa.gov', 'harvard.edu', 'cloudflare.com', 'adobe.com', 'wordpress.org', 'reddit.com', 'imdb.com', 'spotify.com'],
            toolSites: ['ilovepdf.com', 'smallpdf.com', 'sejda.com', 'pdf24.org', 'tinypng.com', 'squoosh.app', 'canva.com', 'convertio.co', 'freeconvert.com', 'calculator.net', 'timeanddate.com', 'wordcounter.net', 'jsonlint.com', 'regex101.com', 'caniuse.com'],
            smaller: ['pdf-lib.js.org', 'sharp.pixelplumbing.com', 'libvips.org', 'commoncrawl.org', 'httpbin.org', 'example.com', 'sqlite.org', 'curl.se', 'lobste.rs', 'jvns.ca', 'danluu.com', 'ilovemytools.store'],
        };
        const all = Object.values(groups).flat();
        const tiers = await check(all);
        results.tiers = { status: tiers.status, seconds: tiers.seconds, requestBytes: tiers.requestBytes, notices: tiers.notices, groups: Object.fromEntries(Object.entries(groups).map(([k, list]) => [k, tiers.rows.filter((r) => list.includes(r[0]))])) };

        // Details panel for one domain.
        await box.fill('wikipedia.org');
        const t0 = Date.now();
        await page.getByRole('button', { name: 'Check authority' }).click();
        await page.waitForTimeout(12_000);
        results.details = { waitedSeconds: secs(Date.now() - t0), panel: (await panelText(page)).slice(0, 1500) };

        // CSV export.
        await box.fill(['wikipedia.org', 'github.com', 'ilovemytools.store'].join('\n'));
        await page.getByRole('button', { name: 'Check authority' }).click();
        await page.waitForTimeout(6000);
        const csv = await grab(page, page.getByRole('button', { name: 'Download CSV' }));
        results.csv = { name: csv.name, text: csv.bytes.toString('utf8').slice(0, 600) };

        // The limit: 100 domains in one check, then 101.
        const extra = ['bing.com', 'yahoo.com', 'twitter.com', 'x.com', 'netflix.com', 'paypal.com', 'ebay.com', 'cnn.com', 'forbes.com', 'medium.com', 'quora.com', 'pinterest.com', 'tumblr.com', 'dropbox.com', 'slack.com', 'zoom.us', 'salesforce.com', 'oracle.com', 'ibm.com', 'intel.com', 'nvidia.com', 'amd.com', 'samsung.com', 'sony.com', 'dell.com', 'hp.com', 'cisco.com', 'stripe.com', 'shopify.com', 'etsy.com', 'airbnb.com', 'booking.com', 'tripadvisor.com', 'yelp.com', 'npmjs.com', 'gitlab.com', 'bitbucket.org', 'docker.com', 'kubernetes.io', 'rust-lang.org', 'golang.org', 'php.net', 'laravel.com', 'react.dev', 'vuejs.org', 'angular.dev', 'nodejs.org', 'debian.org'];
        const hundred = [...new Set([...all, ...extra])].slice(0, 100);
        const full = await check(hundred);
        results.hundred = { sent: hundred.length, status: full.status, seconds: full.seconds, requestBytes: full.requestBytes, rows: full.rows.length, withScore: full.rows.filter((r) => /\d/.test(r[1])).length, notFound: full.rows.filter((r) => !/\d/.test(r[1])).map((r) => r[0]), notices: full.notices };
        const over = await check([...hundred, 'archive.org']);
        results.hundredAndOne = { sent: 101, status: over.status, rows: over.rows.length, notices: over.notices };
        return results;
    } },

    // ---- Edit PDF --------------------------------------------------------------------------------

    'edit-real-pdf': { slug: 'edit-pdf', run: async (page, context, open) => {
        const results = {};
        const toolbar = (p) => p.getByRole('toolbar', { name: 'PDF editing tools' });
        async function pickTool(p, name) {
            if (name === 'Add new text' || name === 'Edit existing text') {
                await toolbar(p).getByRole('button', { name: 'Text', exact: true }).click();
                await p.getByRole('menuitemradio', { name, exact: true }).click();
            } else await toolbar(p).getByRole('button', { name, exact: true }).click();
        }
        async function load(p, file) {
            const t0 = Date.now();
            await setFiles(p, file);
            await p.waitForFunction(() => (document.querySelector('.pdf-editor__canvas')?.getBoundingClientRect().height ?? 0) > 100, null, { timeout: 300_000 });
            return secs(Date.now() - t0);
        }
        async function save(p) {
            const t0 = Date.now();
            await p.getByRole('button', { name: 'Apply changes' }).click();
            const button = p.getByRole('button', { name: 'Download PDF' });
            await button.waitFor({ timeout: 600_000 });
            const seconds = secs(Date.now() - t0);
            const out = await grab(p, button);
            return { seconds, bytes: out.bytes, name: out.name };
        }
        async function replaceAll(p, find, replacement) {
            await toolbar(p).getByRole('button', { name: 'Find & replace', exact: true }).click();
            await p.getByLabel('Find', { exact: true }).fill(find);
            await p.getByLabel('Replace with').fill(replacement);
            await p.getByRole('button', { name: 'Replace all' }).click();
            await p.waitForTimeout(1500);
            return (await p.locator('.tool-panel').getByText(/Replaced \d+ time|No match|not found|Nothing/i).first().innerText({ timeout: 5000 }).catch(() => '')).replace(/\s+/g, ' ');
        }
        const count = (text, word) => text.split(word).length - 1;

        // 1. A real-world PDF: one of this site's own guides, saved as PDF by Chrome (embedded web fonts, links).
        const printer = await context.newPage();
        await printer.goto(`${base}/guides/how-many-words-is-a-page`, { waitUntil: 'load' });
        await printer.waitForTimeout(1500);
        const guide = await printer.pdf({ format: 'A4', printBackground: true });
        await printer.close();
        const guideText = await pdfText(guide);
        let p = await open('edit-pdf');
        const openSeconds = await load(p, pdfFile('guide.pdf', guide));
        await p.waitForTimeout(3000);
        const editable = await p.getByRole('button', { name: /^Edit text: / }).count();
        const shots = path.join(root, 'storage/app/limit-tests');
        fs.mkdirSync(shots, { recursive: true });
        await p.locator('.pdf-editor__stage').screenshot({ path: path.join(shots, 'replace-before.png') });
        const note = await replaceAll(p, 'double-spaced', 'double spaced');
        await p.locator('.pdf-editor__stage').screenshot({ path: path.join(shots, 'replace-after.png') });
        let saved = await save(p);
        let text = await pdfText(saved.bytes);
        const viewer1 = await open('edit-pdf');
        await load(viewer1, pdfFile('saved.pdf', saved.bytes));
        await viewer1.waitForTimeout(2500);
        await viewer1.locator('.pdf-editor__stage').screenshot({ path: path.join(shots, 'replace-saved.png') });
        await viewer1.context().close();
        fs.writeFileSync(path.join(shots, 'replace-saved.pdf'), saved.bytes);
        results.chromePdf = {
            pages: (await PDFDocument.load(guide)).getPageCount(), inputKB: kb(guide.length), fontsBefore: await fontNames(guide), openSeconds, editableBlocksOnPage1: editable,
            find: 'double-spaced', replaceWith: 'double spaced', inFileBefore: count(guideText, 'double-spaced'), toolSaid: note, inFileAfter: count(text, 'double-spaced'), newWordingAfter: count(text, 'double spaced'),
            saveSeconds: saved.seconds, outputKB: kb(saved.bytes.length), fontsAfter: await fontNames(saved.bytes), outputPages: (await PDFDocument.load(saved.bytes)).getPageCount(),
        };

        // 2. Letters outside English: typed as new text, then read back from the saved file.
        results.scripts = {};
        for (const [name, sample] of Object.entries({ westernEuropean: 'Café Zürich, 20 € für Ñandú', polish: 'Zażółć gęślą jaźń', cyrillic: 'Привет, мир', greek: 'Καλημέρα κόσμε', arabic: 'مرحبا بالعالم', chinese: '你好，世界', emoji: 'Done ✅ 😀' })) {
            p = await open('edit-pdf');
            await load(p, pdfFile('blank.pdf', await makePdf(1, 'Letter')));
            await pickTool(p, 'Add new text');
            await p.getByLabel('Text to add').fill(sample);
            await p.getByRole('button', { name: 'Add text to page' }).click();
            await p.waitForTimeout(800);
            const warnings = (await p.locator('.tool-panel .notice').allInnerTexts()).map((x) => x.replace(/\s+/g, ' ')).filter(Boolean);
            try {
                saved = await save(p);
                text = await pdfText(saved.bytes);
                const viewer = await open('edit-pdf');
                await load(viewer, pdfFile('saved.pdf', saved.bytes));
                await viewer.waitForTimeout(1500);
                await viewer.locator('.pdf-editor__stage').screenshot({ path: path.join(root, 'storage/app/limit-tests', `script-${name}.png`) });
                await viewer.context().close();
                results.scripts[name] = { typed: sample, readBackExactly: text.includes(sample), readBack: text.replace(/Line \d+ of sample text for Letter, page 1\.|Letter page 1/g, '').trim().slice(0, 80), warnings };
            } catch (e) {
                results.scripts[name] = { typed: sample, failed: String(e.message).split('\n')[0].slice(0, 160), warnings, panel: (await panelText(p)).slice(-300) };
            }
            await p.context().close();
        }

        // 3. Whiteout: is the covered text still inside the file?
        p = await open('edit-pdf');
        const secretDoc = await PDFDocument.create();
        const helv = await secretDoc.embedFont(StandardFonts.Helvetica);
        const sp = secretDoc.addPage([595, 842]);
        sp.drawText('Account number 4711-0815', { x: 60, y: 700, size: 18, font: helv });
        sp.drawText('This line stays visible.', { x: 60, y: 600, size: 18, font: helv });
        await load(p, pdfFile('statement.pdf', Buffer.from(await secretDoc.save())));
        await pickTool(p, 'Whiteout');
        const stage = p.locator('.pdf-editor__stage');
        await stage.scrollIntoViewIfNeeded();
        const sb = await stage.boundingBox();
        const canvasBox = await p.locator('.pdf-editor__canvas').boundingBox();
        const scale = canvasBox.width / 595;
        const cx = canvasBox.x - sb.x;
        const cy = canvasBox.y - sb.y;
        await p.mouse.move(sb.x + cx + 50 * scale, sb.y + cy + (842 - 725) * scale);
        await p.mouse.down();
        await p.mouse.move(sb.x + cx + 330 * scale, sb.y + cy + (842 - 690) * scale, { steps: 8 });
        await p.mouse.up();
        const placed = await p.getByRole('button', { name: 'Whiteout - drag to move' }).count();
        const shot = await p.locator('.pdf-editor__stage').screenshot();
        saved = await save(p);
        text = await pdfText(saved.bytes);
        results.whiteout = { boxesPlaced: placed, coveredTextStillInFile: text.includes('4711-0815'), textReadBack: text.slice(0, 120) };
        fs.mkdirSync(path.join(root, 'storage/app/limit-tests'), { recursive: true });
        fs.writeFileSync(path.join(root, 'storage/app/limit-tests/whiteout.png'), shot);
        fs.writeFileSync(path.join(root, 'storage/app/limit-tests/whiteout.pdf'), saved.bytes);

        // 4. A scan: pages that are pictures of text.
        p = await open('edit-pdf');
        const scanJpeg = await makePhoto(p, 1240, 1754, 'image/jpeg', 0.85);
        const scanDoc = await PDFDocument.create();
        scanDoc.addPage([595, 842]).drawImage(await scanDoc.embedJpg(scanJpeg), { x: 0, y: 0, width: 595, height: 842 });
        await load(p, pdfFile('scan.pdf', Buffer.from(await scanDoc.save())));
        results.scan = { editableBlocks: await p.getByRole('button', { name: /^Edit text: / }).count(), findSaid: await replaceAll(p, 'the', 'a'), panelTail: (await panelText(p)).slice(0, 400) };

        // 5. Long and heavy files: time to open, and to save one small change.
        results.big = {};
        const heavyJpeg = await makePhoto(p, 2480, 3508, 'image/jpeg', 0.9);
        const heavy = async (pages) => {
            const d = await PDFDocument.create();
            for (let i = 0; i < pages; i++) d.addPage([595, 842]).drawImage(await d.embedJpg(heavyJpeg), { x: 0, y: 0, width: 595, height: 842 });
            return Buffer.from(await d.save());
        };
        for (const [name, make] of Object.entries({ text300Pages: () => makePdf(300, 'Manual'), text1000Pages: () => makePdf(1000, 'Manual'), scans50MB: () => heavy(20), scans150MB: () => heavy(60) })) {
            const bytes = await make();
            p = await open('edit-pdf');
            try {
                var step = 'open';
                const opened = await load(p, pdfFile(`${name}.pdf`, bytes));
                step = 'pick tool';
                await pickTool(p, 'Add new text');
                step = 'type';
                await p.waitForTimeout(4000); // a large page is still being drawn; a click before that adds nothing
                await p.getByLabel('Text to add').fill('Approved');
                step = 'add text';
                await p.getByRole('button', { name: 'Add text to page' }).click({ timeout: 120_000 });
                step = 'save';
                await p.waitForTimeout(3000);
                var extra = { elementsOnPage: await p.locator('.pdf-editor__overlay [role=button]').count(), applyEnabled: await p.getByRole('button', { name: 'Apply changes' }).isEnabled() };
                await p.getByRole('button', { name: 'Apply changes' }).click({ timeout: 180_000 });
                step = 'download';
                const t1 = Date.now();
                const dlButton = p.getByRole('button', { name: 'Download PDF' });
                await dlButton.waitFor({ timeout: 600_000 });
                saved = { seconds: secs(Date.now() - t1 ), ...(await grab(p, dlButton)) };
                results.big[name] = { pages: (await PDFDocument.load(bytes)).getPageCount(), inputMB: mb(bytes.length), openSeconds: opened, saveSeconds: saved.seconds, outputMB: mb(saved.bytes.length), outputPages: (await PDFDocument.load(saved.bytes)).getPageCount() };
            } catch (e) {
                await p.screenshot({ path: path.join(root, 'storage/app/limit-tests', `big-${name}.png`), fullPage: false }).catch(() => {});
                results.big[name] = { inputMB: mb(bytes.length), failedAt: step, ...(extra ?? {}), failed: String(e.message).split('\n')[0].slice(0, 160), panel: (await panelText(p).catch(() => '')).slice(0, 300) };
            }
            await p.context().close();
        }

        // 6. Files it refuses.
        p = await open('edit-pdf');
        await setFiles(p, pdfFile('locked.pdf', await protect(context, await makePdf(2, 'Private'), 'test-1234')));
        await p.waitForTimeout(8000);
        await p.screenshot({ path: path.join(root, 'storage/app/limit-tests', 'password.png') });
        results.passwordProtected = { panel: (await panelText(p)).slice(0, 400), dialogs: (await p.locator('[role=dialog], [role=alert], .notice').allInnerTexts()).map((x) => x.replace(/\s+/g, ' ')).filter(Boolean).slice(0, 5) };
        return results;
    } },
};

const results = fs.existsSync(outFile) ? JSON.parse(fs.readFileSync(outFile, 'utf8')) : {};
const browser = await chromium.launch({ channel: 'chrome', args: process.env.HOST_RULES ? [`--host-resolver-rules=${process.env.HOST_RULES}`] : [] });
const machine = { cpu: os.cpus()[0].model.trim(), memoryGB: Math.round(os.totalmem() / 1024 ** 3), os: `${os.type()} ${os.release()}`, chrome: browser.version() };
for (const [name, entry] of Object.entries(tests)) {
    if (only && !only.includes(name)) continue;
    let largestUpload = 0;
    const started = [];
    const contexts = [];
    const newContext = async () => {
        const context = await browser.newContext({ acceptDownloads: true, viewport: { width: 1350, height: 1000 } });
        await context.route(/googlesyndication|doubleclick|googletagmanager|google-analytics|adservice|fundingchoices/, (r) => r.abort());
        context.on('request', (r) => {
            const size = (r.postDataBuffer() || Buffer.alloc(0)).length;
            if (r.method() !== 'GET') started.push(`${r.method()} ${new URL(r.url()).pathname} (${size} bytes)`);
            largestUpload = Math.max(largestUpload, size);
        });
        contexts.push(context);
        return context;
    };
    // A tool page in a browser profile of its own, so nothing is left over from an earlier step.
    const open = async (slug) => {
        const page = await (await newContext()).newPage();
        await page.goto(`${base}/${slug}`, { waitUntil: 'load', timeout: 60_000 });
        await page.locator('.tool-panel').first().waitFor();
        await page.waitForTimeout(1500);
        return page;
    };
    const t0 = Date.now();
    try {
        const page = await open(entry.slug);
        const result = await entry.run(page, page.context(), open);
        results[name] = { tested: new Date().toISOString().slice(0, 10), tool: entry.slug, machine, ...result, largestUploadBytes: largestUpload, nonGetRequests: [...new Set(started.map((x) => x.replace(/ \(\d+ bytes\)$/, '')))] };
        console.log('OK  ', name, `${secs(Date.now() - t0)}s`, JSON.stringify(results[name]).slice(0, 6000));
    } catch (e) {
        console.log('FAIL', name, String(e.message).split('\n').slice(0, 3).join(' | ').slice(0, 400));
    }
    for (const context of contexts) await context.close().catch(() => {});
    fs.writeFileSync(outFile, JSON.stringify(Object.fromEntries(Object.entries(results).sort()), null, 4) + '\n');
}
await browser.close();
fs.rmSync(tmpRoot, { recursive: true, force: true });
