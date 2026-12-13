// Draws a red outline around the Insufficient Color Contrast row on the Issues Explorer screenshot.
// Usage: node scripts/mark-sitewide-report.mjs
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import puppeteer from 'puppeteer-core';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const src = path.join(root, 'img', '02-sitewide-report.png');
const out = path.join(root, 'img', '02-sitewide-report-marked.png');
const chrome = process.env.CHROME || '/Applications/Google Chrome.app/Contents/MacOS/Google Chrome';

const data = fs.readFileSync(src).toString('base64');
const browser = await puppeteer.launch({ executablePath: chrome });
const page = await browser.newPage();
await page.setViewport({ width: 1564, height: 1136 });
await page.setContent(`<body style="margin:0;position:relative">
  <img src="data:image/png;base64,${data}" style="display:block;width:1564px;height:1136px">
  <div style="position:absolute;left:114px;top:700px;width:1410px;height:94px;box-sizing:border-box;border:6px solid #d93025;border-radius:6px"></div>
</body>`);
await page.screenshot({ path: out });
await browser.close();
console.log('wrote', out);
