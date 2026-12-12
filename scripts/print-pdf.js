// Renders each slide individually (the same technique used by the overflow
// audit) and merges them into one PDF with pdf-lib. reveal-md's built-in
// --print / the ?print-pdf stacked-page layout has a bug in this reveal.js
// version that truncates large decks to ~8 pages, so we sidestep it entirely.
//
// Spins up its own reveal-md server on a dedicated port so this works
// standalone, independent of any `npm run dev` instance that may or may not
// already be running.
const path = require('path');
const http = require('http');
const { spawn } = require('child_process');
const puppeteer = require(path.join(__dirname, '..', 'node_modules', 'puppeteer'));
const { PDFDocument } = require(path.join(__dirname, '..', 'node_modules', 'pdf-lib'));

const WIDTH = 960;
const HEIGHT = 700;
const PORT = 1949;
const ROOT = path.join(__dirname, '..');

function waitForServer(url, timeoutMs = 30000) {
  const deadline = Date.now() + timeoutMs;
  return new Promise((resolve, reject) => {
    const attempt = () => {
      http
        .get(url, (res) => {
          res.resume();
          resolve();
        })
        .on('error', () => {
          if (Date.now() > deadline) reject(new Error(`Server at ${url} never came up`));
          else setTimeout(attempt, 300);
        });
    };
    attempt();
  });
}

(async () => {
  console.log(`Starting a temporary reveal-md server on port ${PORT}...`);
  const server = spawn(
    path.join(ROOT, 'node_modules', '.bin', 'reveal-md'),
    ['slides.md', '--port', String(PORT), '--disable-auto-open'],
    { cwd: ROOT, stdio: 'ignore' }
  );

  let browser;
  try {
    await waitForServer(`http://localhost:${PORT}/`);

    browser = await puppeteer.launch();
    const page = await browser.newPage();
    await page.setViewport({ width: WIDTH, height: HEIGHT, deviceScaleFactor: 2 });
    await page.emulateMediaType('screen');

    await page.goto(`http://localhost:${PORT}/slides.md`, { waitUntil: 'networkidle0' });
    await page.waitForFunction(() => window.Reveal && Reveal.isReady());

    const total = await page.evaluate(() => Reveal.getTotalSlides());
    console.log(`Rendering ${total} slides...`);

    const merged = await PDFDocument.create();

    for (let i = 0; i < total; i++) {
      await page.evaluate((idx) => {
        Reveal.slide(idx);
      }, i);

      // wait for every image on the current slide to actually finish loading
      // (the closing slide's logo is a remote SVG, not a local asset)
      await page.evaluate(() => {
        const imgs = Array.from(document.querySelectorAll('.reveal .slides section.present img'));
        return Promise.all(
          imgs.map((img) =>
            img.complete
              ? Promise.resolve()
              : new Promise((resolve) => {
                  img.addEventListener('load', resolve, { once: true });
                  img.addEventListener('error', resolve, { once: true });
                })
          )
        );
      });
      // let the fade transition finish
      await new Promise((resolve) => setTimeout(resolve, 300));

      const buffer = await page.pdf({
        width: WIDTH,
        height: HEIGHT,
        printBackground: true,
        pageRanges: '1',
        margin: { top: 0, bottom: 0, left: 0, right: 0 },
      });

      const src = await PDFDocument.load(buffer);
      const [copiedPage] = await merged.copyPages(src, [0]);
      merged.addPage(copiedPage);
      process.stdout.write(`  slide ${i + 1}/${total}\r`);
    }
    console.log('');

    const outPath = path.join(ROOT, 'slides.pdf');
    const mergedBytes = await merged.save();
    require('fs').writeFileSync(outPath, mergedBytes);
    console.log(`Wrote ${outPath} (${total} pages)`);
  } finally {
    if (browser) await browser.close();
    server.kill();
  }
})();
