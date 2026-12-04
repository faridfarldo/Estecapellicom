#!/usr/bin/env node
/**
 * Homepage hero photos → responsive WebP.
 *
 *   node tools/optimize-hero-images.js
 *
 * For every assets/images/hero-results/{id}/ folder it writes, next to the
 * original JPEGs (which are kept as the fallback):
 *
 *   after-480.webp, after-920.webp   the big "after" photo. Its box is a 3/4
 *                                    portrait (max 460px wide → 2x = 920x1227)
 *                                    filled with object-fit:cover, so each file
 *                                    is sized to COVER that box: a landscape shot
 *                                    keeps its full height, not just 920px width.
 *   b1.webp, b2.webp                 the two "before" thumbnails (box ≤124px → 248px)
 *
 * It also writes {name}-thumb.webp next to the other hero slides' images (see
 * NAV_THUMBS): the carousel's prev/next arrows preview the neighbouring slide
 * in a ~80x100 box, and using the full slide image there downloaded 280 KB on
 * load for a thumbnail.
 *
 * template-parts/hero-home.php picks the WebP files up automatically when they
 * exist, so re-run this after adding or replacing a patient photo. Safe to
 * re-run: it overwrites its own output and never touches the JPEGs.
 *
 * Uses `sharp`, already in node_modules (pulled in by the Tailwind CLI).
 */
'use strict';

const fs = require('fs');
const path = require('path');
const sharp = require('sharp');

const ROOT = path.join(__dirname, '..', 'assets', 'images', 'hero-results');

const JOBS = [
	{ src: 'after.jpeg', out: 'after-480.webp', width: 480, height: 640, quality: 72 },
	{ src: 'after.jpeg', out: 'after-920.webp', width: 920, height: 1227, quality: 72 },
	// Thumbnails are 1/1 boxes, up to 124px → 248px.
	{ src: 'b1.jpeg', out: 'b1.webp', width: 248, height: 248, quality: 70 },
	{ src: 'b2.jpeg', out: 'b2.webp', width: 248, height: 248, quality: 70 },
];

// Neighbour-slide previews for the hero arrows (box ~80x100 → 2x).
const NAV_THUMBS = [
	'assets/images/hero/dental-hero.webp',
	'assets/images/techniques/exosome-cover.webp',
	'assets/images/techniques/vita-cover.webp',
];

const kb = (n) => (n / 1024).toFixed(1) + ' KB';

async function main() {
	const dirs = fs.readdirSync(ROOT, { withFileTypes: true })
		.filter((d) => d.isDirectory())
		.map((d) => d.name)
		.sort((a, b) => Number(a) - Number(b));

	let before = 0;
	let after = 0;

	for (const dir of dirs) {
		for (const job of JOBS) {
			const src = path.join(ROOT, dir, job.src);
			if (!fs.existsSync(src)) continue;
			const out = path.join(ROOT, dir, job.out);
			// fit 'outside': scale (keeping the aspect) until the image covers the
			// whole box, same as the browser's object-fit:cover. No crop here, so
			// the per-patient object-position framing still works.
			// withoutEnlargement: a small original is re-encoded, never upscaled.
			await sharp(src)
				.rotate() // honour EXIF orientation before the metadata is dropped
				.resize({ width: job.width, height: job.height, fit: 'outside', withoutEnlargement: true })
				.webp({ quality: job.quality, effort: 6 })
				.toFile(out);
			const s = fs.statSync(src).size;
			const o = fs.statSync(out).size;
			// Only the 920 variant replaces the JPEG on desktop; count that one.
			if (job.out !== 'after-480.webp') { before += s; after += o; }
			console.log(`${dir}/${job.out.padEnd(15)} ${kb(s).padStart(9)} → ${kb(o).padStart(8)}`);
		}
	}
	console.log(`\nTotal (desktop set): ${kb(before)} → ${kb(after)}\n`);

	for (const rel of NAV_THUMBS) {
		const src = path.join(__dirname, '..', rel);
		if (!fs.existsSync(src)) continue;
		const out = src.replace(/\.(webp|jpe?g|png)$/i, '-thumb.webp');
		await sharp(src)
			.resize({ width: 160, height: 200, fit: 'outside', withoutEnlargement: true })
			.webp({ quality: 70, effort: 6 })
			.toFile(out);
		console.log(`${path.basename(out).padEnd(26)} ${kb(fs.statSync(src).size).padStart(9)} → ${kb(fs.statSync(out).size).padStart(8)}`);
	}
}

main().catch((e) => { console.error(e); process.exit(1); });
