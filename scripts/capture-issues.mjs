// Captures one screenshot of each issue on the live demo page, for the five divider slides (img/issue-*.png).
// Run with the site in the demo-start state (npm run demo:start):
//   node scripts/capture-issues.mjs [http://localhost:8900]
import path from 'path';
import { fileURLToPath } from 'url';
import puppeteer from 'puppeteer-core';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const site = process.argv[2] || 'http://localhost:8900';
const chrome = process.env.CHROME || '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';

const browser = await puppeteer.launch({ executablePath: chrome });
const page = await browser.newPage();
await page.setViewport({ width: 900, height: 900, deviceScaleFactor: 2 });

const STYLE = `
  .mark { outline: 4px solid #d93025 !important; outline-offset: 2px; }
  .tag { display: inline-block; color: #d93025; font: 700 15px/1.3 ui-monospace, Menlo, monospace; margin: 8px 0 0; }
`;

async function open(url) {
  await page.goto(site + url, { waitUntil: 'networkidle0' });
  await page.addStyleTag({ content: STYLE });
}
async function mark(selector, text, { after = true } = {}) {
  await page.evaluate((selector, text) => {
    const el = document.querySelector(selector);
    if (!el) throw new Error('missing ' + selector);
    el.classList.add('mark');
    const t = document.createElement('span');
    t.className = 'tag';
    t.textContent = text;
    (el.closest('figure, p') || el).after(t);
  }, selector, text);
}
// Clip to the union of the given elements (CSS selectors, or element handles evaluated in the page).
async function clipUnion(selectors, out, pad = 14) {
  const boxes = [];
  for (const sel of selectors) {
    const el = typeof sel === 'string' ? await page.$(sel) : sel;
    if (!el) throw new Error('missing ' + sel);
    boxes.push(await el.boundingBox());
  }
  const x1 = Math.min(...boxes.map(b => b.x)) - pad;
  const y1 = Math.min(...boxes.map(b => b.y)) - pad;
  const x2 = Math.max(...boxes.map(b => b.x + b.width)) + pad;
  const y2 = Math.max(...boxes.map(b => b.y + b.height)) + pad;
  await page.screenshot({
    path: path.join(root, 'img', out),
    clip: { x: Math.max(x1, 0), y: Math.max(y1, 0), width: x2 - Math.max(x1, 0), height: y2 - Math.max(y1, 0) },
  });
  console.log('wrote img/' + out);
}

// 1. Alt text: the photo and the divider, side by side
await open('/about/');
await page.evaluate(() => {
  const figs = [...document.querySelectorAll('.entry-content figure')];
  const row = document.createElement('div');
  row.id = 'alt-row';
  row.style.cssText = 'display:flex;gap:28px;align-items:flex-start;padding:14px 14px 4px';
  figs[0].before(row);
  for (const [fig, alt] of [[figs[0], 'IMG_4021-final-v2.png'], [figs[1], 'divider-wave-2.png']]) {
    const box = document.createElement('div');
    box.style.cssText = 'width:300px';
    const img = fig.querySelector('img');
    img.style.cssText = 'width:300px;height:auto;display:block';
    img.classList.add('mark');
    fig.style.margin = '0';
    const tag = document.createElement('span');
    tag.className = 'tag';
    tag.textContent = 'alt = "' + alt + '"';
    box.append(fig, tag);
    row.append(box);
  }
});
await clipUnion(['#alt-row'], 'issue-alt-text.png', 0);

// 2. Contrast: the footer text
await page.setViewport({ width: 660, height: 900, deviceScaleFactor: 2 });
await open('/');
await page.evaluate(() => {
  const f = document.querySelector('.site-footer p') || document.querySelector('.site-footer');
  f.id = 'footer-text';
  f.classList.add('mark');
  f.style.cssText += 'display:inline-block;padding:6px 10px;';
  const t = document.createElement('span');
  t.className = 'tag';
  t.textContent = '↑ footer text: low contrast';
  t.style.textAlign = 'center';
  f.after(t);
});
await page.evaluate(() => { document.querySelector('.site-footer').style.textAlign = 'center'; });
await clipUnion(['#footer-text', '.site-footer .tag'], 'issue-contrast.png', 18);

// 3. Focus: a link has keyboard focus and nothing shows
await page.setViewport({ width: 780, height: 900, deviceScaleFactor: 2 });
await open('/');
await page.keyboard.press('Tab');
await page.keyboard.press('Tab');
await page.evaluate(() => {
  const a = document.activeElement;
  a.id = 'focused-link';
  const r = a.getBoundingClientRect();
  const t = document.createElement('span');
  t.id = 'focus-tag';
  t.className = 'tag';
  t.textContent = '↑ keyboard focus is here. Nothing shows.';
  t.style.cssText = 'position:absolute;white-space:nowrap;top:' + (document.querySelector('.site-header').getBoundingClientRect().bottom + window.scrollY + 6) + 'px;left:' + (r.left + window.scrollX) + 'px';
  document.body.append(t);
});
await clipUnion(['.site-header', '#focus-tag'], 'issue-focus.png', 0);

// 4. Missing label: the Newsletter email field and its form
await page.setViewport({ width: 900, height: 900, deviceScaleFactor: 2 });
await open('/newsletter/');
await mark('#tw-email', '↑ placeholder only: no <label>');
await clipUnion(['article h2', '#tw-email', 'form button, form input[type=submit]'], 'issue-label.png', 16);

// 5. Empty link: the icon-only links on About and Newsletter
await open('/about/');
await mark('a[href*="harbor-library"]', '↑ link with no text');
await page.evaluate(() => { document.querySelector('a[href*="harbor-library"]').closest('p').id = 'icon-p'; });
await clipUnion(['a[href*="harbor-library"]', '#icon-p + .tag'], 'issue-empty-link-about.png', 16);
await open('/newsletter/');
await page.evaluate(() => { const a = document.querySelector('a.tidewatch-rss'); a.style.display = 'block'; a.style.width = 'fit-content'; });
await mark('a.tidewatch-rss', '↑ link with no text');
await clipUnion(['a.tidewatch-rss', 'a.tidewatch-rss ~ .tag, .tidewatch-rss + .tag'], 'issue-empty-link-newsletter.png', 16);

await browser.close();
