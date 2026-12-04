#!/usr/bin/env node
/**
 * Critical CSS generator.
 *
 *   node tools/critical-css.js            all templates in PAGES below
 *   node tools/critical-css.js home       just one
 *
 * Re-run after every `npm run build:css` (or use `npm run build:critical`).
 *
 * What it does
 * ------------
 * For each template it opens a sample live URL in headless Chrome, once at a
 * phone viewport and once at a desktop one, and keeps every rule of main.css
 * that styles something in the first screen. That subset is written to
 * assets/css/critical/{key}.css; functions.php inlines it in <head> and loads
 * the full main.css without blocking first paint.
 *
 * The live page supplies only the markup: the request for main.css is answered
 * with THIS repo's assets/css/main.css, so the subset always matches the CSS
 * being committed. The file records main.css's md5, and the theme only uses a
 * critical file whose md5 still matches, so a stale one is skipped (page
 * just renders the old, blocking way) rather than shown half-styled.
 *
 * Needs Google Chrome (or set CHROME_PATH). No npm packages beyond the
 * lightningcss already in node_modules, used to minify the result.
 */
'use strict';

const fs = require('fs');
const os = require('os');
const path = require('path');
const crypto = require('crypto');
const { spawn } = require('child_process');

const THEME = path.join(__dirname, '..');
const MAIN_CSS = path.join(THEME, 'assets', 'css', 'main.css');
const OUT_DIR = path.join(THEME, 'assets', 'css', 'critical');

// key → sample URL. The key must match estecapelli_critical_css_key() in
// functions.php, which decides which file a request uses.
//
// Homepage only: on live, WP Rocket's "Remove Unused CSS" already replaces
// main.css with a trimmed inline copy on inner pages (<style id="wpr-usedcss">),
// but it does not run on the homepages, where the full 260 KB main.css still
// blocks first paint. Adding a template here is only worth it for pages WP
// Rocket leaves alone (the run fails with "main.css not found" otherwise).
const PAGES = {
	home: 'https://estecapelli.com/en/',
};

// Moto G Power (what PageSpeed mobile emulates) and a common laptop.
const VIEWPORTS = [
	{ width: 412, height: 823, deviceScaleFactor: 1.75, mobile: true },
	{ width: 1366, height: 768, deviceScaleFactor: 1, mobile: false },
];

const CHROME_CANDIDATES = [
	process.env.CHROME_PATH,
	'C:/Program Files/Google/Chrome/Application/chrome.exe',
	'C:/Program Files (x86)/Google/Chrome/Application/chrome.exe',
	'C:/Program Files (x86)/Microsoft/Edge/Application/msedge.exe',
	'/Applications/Google Chrome.app/Contents/MacOS/Google Chrome',
	'/usr/bin/google-chrome',
	'/usr/bin/chromium',
].filter(Boolean);

const sleep = (ms) => new Promise((r) => setTimeout(r, ms));

/* ------------------------------------------------------------------ */
/* In-page code. Runs inside the browser; must be self-contained.      */
/* ------------------------------------------------------------------ */

// Returns the index paths ("3.0.12") of main.css rules that style the first
// screen at the current viewport.
function pageCollect(foldFactor) {
	const sheet = Array.from(document.styleSheets).find((s) => s.href && s.href.indexOf('/assets/css/main.css') !== -1);
	if (!sheet) return { error: 'main.css not found among stylesheets' };

	const fold = window.innerHeight * foldFactor;
	const vw = window.innerWidth;

	function rendered(el) { return el.getClientRects().length > 0; }
	function inFirstScreen(el) {
		const r = el.getBoundingClientRect();
		// No lower bound: an element parked above or left of the screen (a skip
		// link at top:-999px) is hidden BY that rule, so the rule is critical.
		// Slides sit off to the right of the first screen; they count too.
		return r.top < fold && r.left < vw * 3;
	}
	// An element counts if it is visible in the first screen, OR it is hidden
	// but its parent is visible there. The second case is a closed menu/popup:
	// the rule hiding it must be critical or it flashes open before main.css.
	function counts(el) {
		if (el === document.documentElement || el === document.body) return true;
		if (rendered(el)) return inFirstScreen(el);
		const p = el.parentElement;
		return !!p && (p === document.body || (rendered(p) && inFirstScreen(p)));
	}

	// Split a selector list on top-level commas only (not inside :is(...) etc).
	function splitList(sel) {
		const out = []; let depth = 0; let cur = '';
		for (const ch of sel) {
			if (ch === '(' || ch === '[') depth++;
			else if (ch === ')' || ch === ']') depth--;
			if (ch === ',' && depth === 0) { out.push(cur); cur = ''; } else cur += ch;
		}
		out.push(cur);
		return out.map((s) => s.trim()).filter(Boolean);
	}
	const STATE = /:(hover|focus-visible|focus-within|focus|active|visited|target|placeholder-shown|autofill)\b/g;
	const PSEUDO_EL = /::?(before|after|placeholder|marker|selection|backdrop|file-selector-button|first-line|first-letter|-webkit-[\w-]+|-moz-[\w-]+)(\([^)]*\))?/g;

	function selectorHits(one) {
		let s = one.replace(PSEUDO_EL, '').replace(STATE, '').trim();
		if (!s || /[>+~]$/.test(s)) s = s.replace(/[>+~]\s*$/, '').trim() || '*';
		if (/^(\*|:root|html|body|:host)$/.test(s)) return true;
		let list;
		try { list = document.querySelectorAll(s); } catch (e) { return false; }
		const n = Math.min(list.length, 200);
		for (let i = 0; i < n; i++) { if (counts(list[i])) return true; }
		return false;
	}
	function ruleHits(selectorText) { return splitList(selectorText).some(selectorHits); }

	const kept = [];
	function walk(rules, prefix) {
		for (let i = 0; i < rules.length; i++) {
			const r = rules[i];
			const p = prefix.concat(i).join('.');
			if (r instanceof CSSStyleRule) {
				if (ruleHits(r.selectorText)) kept.push(p);
			} else if (r instanceof CSSFontFaceRule || r instanceof CSSLayerStatementRule
				|| (window.CSSPropertyRule && r instanceof CSSPropertyRule)) {
				kept.push(p);
			} else if (r instanceof CSSKeyframesRule) {
				kept.push(p); // dropped later unless something critical uses it
			} else if (r.cssRules) {
				// @media / @supports / @layer / @container: judge the children.
				// Media conditions are deliberately NOT checked — the phone and
				// desktop passes are merged, and tablet sizes need rules from both.
				walk(r.cssRules, prefix.concat(i));
			}
		}
	}
	walk(sheet.cssRules, []);
	return { kept, bodyClass: document.body.className };
}

// Serialises the chosen paths in original order, rebuilding each wrapper.
function pageSerialize(paths) {
	const sheet = Array.from(document.styleSheets).find((s) => s.href && s.href.indexOf('/assets/css/main.css') !== -1);
	const want = new Set(paths);
	const prefixes = new Set();
	paths.forEach((p) => { const a = p.split('.'); for (let k = 1; k < a.length; k++) prefixes.add(a.slice(0, k).join('.')); });

	function head(r) {
		if (r instanceof CSSMediaRule) return '@media ' + r.conditionText;
		if (r instanceof CSSSupportsRule) return '@supports ' + r.conditionText;
		if (window.CSSLayerBlockRule && r instanceof CSSLayerBlockRule) return '@layer' + (r.name ? ' ' + r.name : '');
		if (window.CSSContainerRule && r instanceof CSSContainerRule) return '@container ' + (r.containerName ? r.containerName + ' ' : '') + r.containerQuery;
		return null;
	}
	function emit(rules, prefix) {
		let out = '';
		for (let i = 0; i < rules.length; i++) {
			const p = prefix.concat(i).join('.');
			const r = rules[i];
			if (want.has(p)) { out += r.cssText + '\n'; continue; }
			if (prefixes.has(p) && r.cssRules) {
				const h = head(r);
				const inner = emit(r.cssRules, prefix.concat(i));
				if (h && inner) out += h + '{\n' + inner + '}\n';
			}
		}
		return out;
	}
	return emit(sheet.cssRules, []);
}

/* ------------------------------------------------------------------ */
/* Minimal Chrome DevTools Protocol client (Node 22+ global WebSocket) */
/* ------------------------------------------------------------------ */

function cdp(wsUrl) {
	const ws = new WebSocket(wsUrl);
	let id = 0;
	const pending = new Map();
	const listeners = [];
	ws.addEventListener('message', (ev) => {
		const msg = JSON.parse(typeof ev.data === 'string' ? ev.data : ev.data.toString());
		if (msg.id && pending.has(msg.id)) {
			const { resolve, reject } = pending.get(msg.id);
			pending.delete(msg.id);
			msg.error ? reject(new Error(msg.error.message)) : resolve(msg.result);
		} else if (msg.method) {
			listeners.forEach((l) => l(msg));
		}
	});
	return new Promise((resolve, reject) => {
		ws.addEventListener('error', reject);
		ws.addEventListener('open', () => resolve({
			send(method, params = {}, sessionId) {
				const msgId = ++id;
				ws.send(JSON.stringify({ id: msgId, method, params, sessionId }));
				return new Promise((res, rej) => pending.set(msgId, { resolve: res, reject: rej }));
			},
			on(fn) { listeners.push(fn); },
			off(fn) { const i = listeners.indexOf(fn); if (i >= 0) listeners.splice(i, 1); },
			close() { ws.close(); },
		}));
	});
}

async function launchChrome() {
	const exe = CHROME_CANDIDATES.find((p) => fs.existsSync(p));
	if (!exe) throw new Error('Chrome not found — set CHROME_PATH.');
	const profile = fs.mkdtempSync(path.join(os.tmpdir(), 'critical-css-'));
	const proc = spawn(exe, [
		'--headless=new', '--remote-debugging-port=0', '--no-first-run', '--no-default-browser-check',
		'--disable-extensions', '--hide-scrollbars', `--user-data-dir=${profile}`, 'about:blank',
	], { stdio: ['ignore', 'ignore', 'pipe'] });
	const wsUrl = await new Promise((resolve, reject) => {
		let buf = '';
		const t = setTimeout(() => reject(new Error('Chrome did not start')), 20000);
		proc.stderr.on('data', (d) => {
			buf += d.toString();
			const m = buf.match(/DevTools listening on (ws:\/\/\S+)/);
			if (m) { clearTimeout(t); resolve(m[1]); }
		});
	});
	return { proc, wsUrl, profile };
}

async function run(keys) {
	const css = fs.readFileSync(MAIN_CSS);
	const md5 = crypto.createHash('md5').update(css).digest('hex');
	fs.mkdirSync(OUT_DIR, { recursive: true });

	const { proc, wsUrl, profile } = await launchChrome();
	const client = await cdp(wsUrl);
	try {
		const { targetId } = await client.send('Target.createTarget', { url: 'about:blank' });
		const { sessionId } = await client.send('Target.attachToTarget', { targetId, flatten: true });
		const s = (m, p) => client.send(m, p, sessionId);
		await s('Page.enable');
		await s('Runtime.enable');
		await s('Network.enable');
		await s('Network.setCacheDisabled', { cacheDisabled: true });
		// Serve the local main.css in place of whatever the live site has.
		await s('Fetch.enable', { patterns: [{ urlPattern: '*assets/css/main.css*', requestStage: 'Request' }] });
		client.on((msg) => {
			if (msg.sessionId !== sessionId || msg.method !== 'Fetch.requestPaused') return;
			s('Fetch.fulfillRequest', {
				requestId: msg.params.requestId,
				responseCode: 200,
				responseHeaders: [{ name: 'Content-Type', value: 'text/css; charset=utf-8' }, { name: 'Access-Control-Allow-Origin', value: '*' }],
				body: css.toString('base64'),
			}).catch(() => {});
		});

		const evaluate = async (fn, arg) => {
			const r = await s('Runtime.evaluate', {
				expression: `(${fn.toString()})(${JSON.stringify(arg)})`,
				returnByValue: true, awaitPromise: true,
			});
			if (r.exceptionDetails) throw new Error(r.exceptionDetails.exception?.description || r.exceptionDetails.text);
			return r.result.value;
		};
		const navigate = async (url) => {
			const loaded = new Promise((resolve) => {
				const h = (msg) => { if (msg.sessionId === sessionId && msg.method === 'Page.loadEventFired') { client.off(h); resolve(); } };
				client.on(h);
			});
			await s('Page.navigate', { url });
			await Promise.race([loaded, sleep(45000)]);
			await sleep(1500); // let main.js lay the hero out
		};

		for (const key of keys) {
			const url = PAGES[key];
			const all = new Set();
			let bodyClass = '';
			for (const vp of VIEWPORTS) {
				await s('Emulation.setDeviceMetricsOverride', vp);
				await navigate(url);
				const res = await evaluate(pageCollect, 1.25);
				if (res.error) throw new Error(`${key}: ${res.error}`);
				res.kept.forEach((p) => all.add(p));
				bodyClass = res.bodyClass;
			}
			const order = (a, b) => {
				const x = a.split('.').map(Number); const y = b.split('.').map(Number);
				for (let i = 0; i < Math.max(x.length, y.length); i++) { if ((x[i] ?? -1) !== (y[i] ?? -1)) return (x[i] ?? -1) - (y[i] ?? -1); }
				return 0;
			};
			let text = await evaluate(pageSerialize, Array.from(all).sort(order));
			text = dropUnusedKeyframes(text);
			text = minify(text);
			const header = `/* critical:${key} main.css-md5:${md5} from:${url} — generated by tools/critical-css.js, do not edit */\n`;
			fs.writeFileSync(path.join(OUT_DIR, `${key}.css`), header + text + '\n');
			console.log(`${key.padEnd(6)} ${(Buffer.byteLength(text) / 1024).toFixed(1).padStart(6)} KB  (main.css ${(css.length / 1024).toFixed(0)} KB)  body: ${bodyClass.split(' ').filter((c) => /^(home|page-template|single|page$|page-id)/.test(c)).join(' ')}`);
		}
	} finally {
		client.close();
		proc.kill();
		await sleep(500);
		try { fs.rmSync(profile, { recursive: true, force: true }); } catch (e) { /* Chrome may still hold a lock */ }
	}
}

// Keep an @keyframes block only if a kept rule names it in an animation.
function dropUnusedKeyframes(text) {
	const re = /@(?:-webkit-)?keyframes\s+([\w-]+)\s*\{(?:[^{}]*\{[^{}]*\})*[^{}]*\}\s*/g;
	const body = text.replace(re, '');
	return text.replace(re, (block, name) => (new RegExp(`(^|[\\s,:])${name}([\\s,;}]|$)`).test(body) ? block : ''));
}

function minify(text) {
	try {
		const { transform } = require('lightningcss');
		return transform({ filename: 'critical.css', code: Buffer.from(text), minify: true }).code.toString();
	} catch (e) {
		console.warn('lightningcss minify failed, writing unminified:', e.message);
		return text;
	}
}

const wanted = process.argv.slice(2);
const keys = wanted.length ? wanted : Object.keys(PAGES);
const unknown = keys.filter((k) => !PAGES[k]);
if (unknown.length) { console.error('Unknown key(s): ' + unknown.join(', ') + '. Known: ' + Object.keys(PAGES).join(', ')); process.exit(1); }
run(keys).catch((e) => { console.error(e); process.exit(1); });
