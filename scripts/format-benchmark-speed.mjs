/**
 * Follow-up to scripts/format-benchmark.mjs for the guide
 * https://ilovemytools.store/guides/avif-vs-webp-vs-jpg-file-size-test: the things the October run
 * did not measure.
 *
 *   1. Encoding time: how long sharp takes to write each JPG, WebP and AVIF (same settings as October).
 *   2. Decoding time: how long Chrome takes to turn each file back into pixels.
 *   3. Chrome's own encoders: the size and time of canvas.toBlob() JPG and WebP at quality 0.8, which
 *      is what a browser-based image tool (including ours) uses, and whether Chrome can write AVIF.
 *
 * It needs the 24 test images as files. Make them first:
 *   npm i --no-save sharp
 *   node scripts/format-benchmark.mjs tmp/bench/check.csv --save-images tmp/bench
 *   node scripts/format-benchmark-speed.mjs tmp/bench
 * Output: docs/benchmarks/format-benchmark-speed-2026-12.csv (one row per image).
 * Every timing is the median of 5 runs, one at a time, on one computer: compare the formats with each
 * other, not with timings from another machine.
 */
import { readFileSync, readdirSync, writeFileSync } from 'node:fs';
import os from 'node:os';
import { join } from 'node:path';
import { chromium } from '@playwright/test';
import sharp from 'sharp';

const dir = process.argv[2] ?? 'tmp/bench';
const outCsv = process.argv[3] ?? 'docs/benchmarks/format-benchmark-speed-2026-12.csv';
const RUNS = 5;
const median = (list) => {
    const s = [...list].sort((a, b) => a - b);
    return s.length % 2 ? s[(s.length - 1) / 2] : (s[s.length / 2 - 1] + s[s.length / 2]) / 2;
};
const round = (n, d = 1) => Math.round(n * 10 ** d) / 10 ** d;

sharp.cache(false);
sharp.concurrency(0); // sharp's default: one thread per CPU core

const encoders = {
    jpg: (src) => sharp(src).flatten({ background: '#ffffff' }).jpeg({ quality: 80, mozjpeg: true }).toBuffer(),
    webp: (src) => sharp(src).webp({ quality: 80 }).toBuffer(),
    avif: (src) => sharp(src).avif({ quality: 50 }).toBuffer(),
};

async function timeEncode(encode, src) {
    const times = [];
    for (let i = 0; i < RUNS; i++) {
        const t0 = performance.now();
        await encode(src);
        times.push(performance.now() - t0);
    }
    return median(times);
}

const browser = await chromium.launch({ channel: 'chrome' });
const page = await browser.newPage();
await page.goto('about:blank');

// Decode: fetch the bytes first, then time only createImageBitmap (full decode to pixels).
const decode = (bytes, mime) => page.evaluate(async ({ b64, mime, runs }) => {
    const blob = await (await fetch(`data:${mime};base64,${b64}`)).blob();
    const times = [];
    for (let i = 0; i < runs; i++) {
        const t0 = performance.now();
        const bitmap = await createImageBitmap(blob);
        times.push(performance.now() - t0);
        bitmap.close();
    }
    times.sort((a, b) => a - b);
    return times[(times.length - 1) / 2];
}, { b64: bytes.toString('base64'), mime, runs: RUNS });

// Chrome's own encoders, from the lossless PNG. Transparent images go onto white for JPG only.
const canvasEncode = (png, mime, quality) => page.evaluate(async ({ b64, mime, quality, runs }) => {
    const bitmap = await createImageBitmap(await (await fetch(`data:image/png;base64,${b64}`)).blob());
    const canvas = document.createElement('canvas');
    canvas.width = bitmap.width;
    canvas.height = bitmap.height;
    const g = canvas.getContext('2d');
    if (mime === 'image/jpeg') {
        g.fillStyle = '#ffffff';
        g.fillRect(0, 0, canvas.width, canvas.height);
    }
    g.drawImage(bitmap, 0, 0);
    const times = [];
    let blob;
    for (let i = 0; i < runs; i++) {
        const t0 = performance.now();
        blob = await new Promise((resolve) => canvas.toBlob(resolve, mime, quality));
        times.push(performance.now() - t0);
    }
    times.sort((a, b) => a - b);
    return { bytes: blob.size, type: blob.type, ms: times[(times.length - 1) / 2] };
}, { b64: png.toString('base64'), mime, quality, runs: RUNS });

const names = readdirSync(dir).filter((f) => f.endsWith('.png')).map((f) => f.slice(0, -4)).sort();
if (names.length === 0) throw new Error(`No PNG test images in ${dir}. See the top of this file.`);
const rows = [];
let chromeAvifType = null;
for (const name of names) {
    const png = readFileSync(join(dir, `${name}.png`));
    const meta = await sharp(png).metadata();
    const row = { image: name, category: name.replace(/-\d+$/, ''), megapixels: round((meta.width * meta.height) / 1e6, 2) };
    for (const [fmt, encode] of Object.entries(encoders)) {
        const out = await encode(png);
        row[`sharp_${fmt}_bytes`] = out.length;
        row[`sharp_${fmt}_encode_ms`] = round(await timeEncode(encode, png));
        row[`chrome_${fmt}_decode_ms`] = round(await decode(out, `image/${fmt === 'jpg' ? 'jpeg' : fmt}`), 2);
    }
    for (const [fmt, mime] of [['jpg', 'image/jpeg'], ['webp', 'image/webp']]) {
        const r = await canvasEncode(png, mime, 0.8);
        row[`chrome_${fmt}_bytes`] = r.bytes;
        row[`chrome_${fmt}_encode_ms`] = round(r.ms);
    }
    chromeAvifType = (await canvasEncode(png, 'image/avif', 0.5)).type;
    rows.push(row);
    console.log(name, JSON.stringify(row));
}
const version = browser.version();
await browser.close();

const header = Object.keys(rows[0]);
writeFileSync(outCsv, [header.join(','), ...rows.map((r) => header.map((k) => r[k]).join(','))].join('\n') + '\n');

console.log('\nMedians per image set');
for (const cat of [...new Set(rows.map((r) => r.category))]) {
    const set = rows.filter((r) => r.category === cat);
    const med = (k, d = 1) => round(median(set.map((r) => r[k])), d);
    console.log(`${cat} (${set.length} images, ${med('megapixels', 2)} MP)`);
    console.log(`   sharp encode ms: jpg ${med('sharp_jpg_encode_ms')}, webp ${med('sharp_webp_encode_ms')}, avif ${med('sharp_avif_encode_ms')}`);
    console.log(`   avif / jpg encode time, per image: median ${round(median(set.map((r) => r.sharp_avif_encode_ms / r.sharp_jpg_encode_ms)))}x; webp / jpg ${round(median(set.map((r) => r.sharp_webp_encode_ms / r.sharp_jpg_encode_ms)))}x`);
    console.log(`   chrome decode ms: jpg ${med('chrome_jpg_decode_ms', 2)}, webp ${med('chrome_webp_decode_ms', 2)}, avif ${med('chrome_avif_decode_ms', 2)}`);
    console.log(`   chrome canvas q0.8 KB: jpg ${round(med('chrome_jpg_bytes', 0) / 1024)}, webp ${round(med('chrome_webp_bytes', 0) / 1024)}; sharp q80 KB: jpg ${round(med('sharp_jpg_bytes', 0) / 1024)}, webp ${round(med('sharp_webp_bytes', 0) / 1024)}`);
    console.log(`   chrome jpg vs sharp(mozjpeg) jpg, per image: median ${round(median(set.map((r) => (r.chrome_jpg_bytes / r.sharp_jpg_bytes - 1) * 100)))}% larger; chrome webp vs sharp webp: ${round(median(set.map((r) => (r.chrome_webp_bytes / r.sharp_webp_bytes - 1) * 100)))}%`);
    console.log(`   chrome canvas encode ms: jpg ${med('chrome_jpg_encode_ms')}, webp ${med('chrome_webp_encode_ms')}`);
}
console.log(`\ncanvas.toBlob('image/avif') in Chrome ${version} returned: ${chromeAvifType}`);
console.log(`${os.cpus()[0].model.trim()}, ${os.cpus().length} threads, ${Math.round(os.totalmem() / 1024 ** 3)} GB, ${os.type()} ${os.release()}, Node ${process.version}`);
console.log(`sharp ${sharp.versions.sharp}, libvips ${sharp.versions.vips}, mozjpeg ${sharp.versions.mozjpeg}, libwebp ${sharp.versions.webp}, libaom ${sharp.versions.aom}; Chrome ${version}`);
console.log(`Wrote ${outCsv}`);
