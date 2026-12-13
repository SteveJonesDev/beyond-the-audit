// Re-captures the two annotated page screenshots used on the slides (img/01 and img/03)
// from the running demo site. Run with the site in the demo-start state:
//   node scripts/capture-mockups.mjs [http://localhost:8900]
import path from 'path';
import { fileURLToPath } from 'url';
import puppeteer from 'puppeteer-core';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const site = process.argv[2] || 'http://localhost:8900';
const chrome = process.env.CHROME || '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';

const browser = await puppeteer.launch({ executablePath: chrome });
const page = await browser.newPage();
await page.setViewport({ width: 720, height: 900, deviceScaleFactor: 2 });

// Red outline plus a red monospace label, as on the slides.
async function annotate(items) {
  await page.addStyleTag({ content: `
    article { padding: 24px 28px; box-sizing: border-box; }
    .entry-content figure { margin: 0; }
    .entry-content figure img { width: 380px; max-width: 100%; height: auto; display: block; }
    .mark { outline: 4px solid #d93025 !important; outline-offset: 0; }
    .tag { color: #d93025; font: 700 14px/1.3 ui-monospace, Menlo, monospace; margin: 6px 0 0; }
    .tag-inline { color: #d93025; font: 700 14px ui-monospace, Menlo, monospace; margin-left: 10px; }
  `});
  await page.evaluate((items) => {
    for (const it of items) {
      const el = document.querySelector(it.selector);
      if (!el) { throw new Error('missing ' + it.selector); }
      el.classList.add('mark');
      const t = document.createElement(it.inline ? 'span' : 'p');
      t.className = it.inline ? 'tag-inline' : 'tag';
      t.textContent = it.text;
      if (it.inline) { el.after(t); } else { el.closest('figure, p, div')?.after(t) || el.after(t); }
    }
  }, items);
}

async function shoot(url, items, out) {
  await page.goto(site + url, { waitUntil: 'networkidle0' });
  await annotate(items);
  const el = await page.$('article');
  await el.screenshot({ path: path.join(root, 'img', out) });
  console.log('wrote img/' + out);
}

await shoot('/about/', [
  { selector: 'figure:nth-of-type(1) img', text: 'alt="IMG_4021-final-v2.png"' },
  { selector: 'figure:nth-of-type(2) img', text: 'alt="divider-wave-2.png"' },
  { selector: '.entry-content a:has(svg)', text: 'link has no text', inline: true },
], '01-filename-alt.png');

await shoot('/newsletter/', [
  { selector: '#tw-email', text: '↑ placeholder only: no <label>' },
  { selector: '.tidewatch-rss', text: '← link has no text', inline: true },
], '03-newsletter-form.png');

await browser.close();
