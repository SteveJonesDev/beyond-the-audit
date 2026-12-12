// Generates slides.public.md from slides.md with all speaker `Note:` blocks
// removed, so the published GitHub Pages build never exposes them (reveal-md's
// static export embeds the raw markdown verbatim in the page).
const fs = require('fs');
const path = require('path');

const srcPath = path.join(__dirname, '..', 'slides.md');
const outPath = path.join(__dirname, '..', 'slides.public.md');

const src = fs.readFileSync(srcPath, 'utf8');

// Preserve YAML frontmatter untouched.
const fmMatch = src.match(/^---\r?\n[\s\S]*?\r?\n---\r?\n/);
if (!fmMatch) {
  throw new Error('Could not find YAML frontmatter in slides.md');
}
const frontmatter = fmMatch[0];
const body = src.slice(frontmatter.length);

const slides = body.split(/\n---\n/);

const cleaned = slides.map((slide) => slide.replace(/\n?Note:\n[\s\S]*$/, ''));

const out = frontmatter + cleaned.join('\n---\n');

fs.writeFileSync(outPath, out);
console.log(`Wrote ${outPath} (${slides.length} slides, notes stripped)`);
