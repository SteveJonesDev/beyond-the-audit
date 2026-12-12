# Handoff: Beyond the Audit (talk repo)

Context for continuing this project in Claude Code. Planning happened in a Claude chat; this file carries the decisions so nothing has to be re-derived.

## The talk

- **Title:** Beyond the Audit: Accessibility Remediation in WordPress
- **Speaker:** Steve Jones (Owner & CTO, Equalize Digital)
- **Venue:** WordPress Accessibility Meetup: virtual, recorded, with screen reader users in the audience
- **Length:** 40–45 min including Q&A (~40 min talk)
- **Repo:** github.com/SteveJonesDev/beyond-the-audit (currently private or empty; must be public before the talk)
- **Published description promises:** understand an issue, trace it to its source, choose an appropriate fix, verify the barrier is resolved. Stay inside that promise.

## Core ideas (keep exactly these three)

1. **The framework:** Understand → Trace → Fix → Verify. Used in every act. Matches the description's wording on purpose.
2. **The modes:** one page (browser extension) → whole site (WordPress plugin) → the root (by hand) → at scale (AI + Skill). Tools are secondary; issues lead.
3. **The escalation ladder:** plugin setting → filter or hook → replace the plugin → report upstream (always). Never edit parent theme or plugin files.

The five layers (content, theme, plugins, embeds, core) are a reference map, not a fourth model.

**Closing line:** "The framework is the expertise. The tools, including AI, just apply it."

## Run of show

| Time | Segment | Key moment |
| --- | --- | --- |
| 0:00–5:00 | Hook, layers, framework | Chat prompt: most common issue from your last audit |
| 5:00–12:30 | Act 1: one page, browser extension | Filename alt text; "an extension can't see the other 400 pages" |
| 12:30–20:30 | Act 2: whole site, Accessibility Checker | Plant the number: 400+ instances of one issue |
| 20:30–30:00 | Act 3: the root, by hand | One theme fix, rescan, 400+ closed. Mobile menu toggle (cut first if long). Escalation ladder |
| 30:00–36:00 | Act 4: AI + remediation Skill | Same agent with vs. without the Skill; rescan via Accessibility Checker MCP |
| 36:00–41:00 | Choosing the mode, keeping it fixed, close | Comparison table, closing line, repo link |
| 41:00–45:00 | Q&A | Co-host brings questions from chat |

## Repo structure (mirror SteveJonesDev/page-zoom-accessibility)

The last talk's repo is the template: reveal-md slides, HTML examples, Puppeteer screenshot capture, GitHub Pages from `docs/`.

```
slides.md              # draft exists (34 slides), reveal-md format with Note: blocks
custom.css             # copy from page-zoom-accessibility
package.json           # copy, rename, fix build script (see Gotchas)
scripts/strip-notes.js # copy
scripts/print-pdf.js   # copy
examples/              # demo pages or captures of the demo site, broken + fixed
examples/capture.js    # adapt shot list to this talk's images
img/                   # captured screenshots referenced by slides.md
blueprint.json         # NEW: WordPress Playground blueprint for the broken demo site
wp-a11y-remediation/   # NEW: the remediation Skill (SKILL.md + any references)
docs/                  # built static slides for GitHub Pages
```

## Work in this order

1. **Demo site first.** Slides depend on it (issue count, screenshots, code). Build a WordPress site with planted issues, each based on a real audit pattern:
   - Act 1 (content): image with filename alt text on one page
   - Act 2/3 (theme): ONE theme-level cause producing 400+ scanner issues, e.g. `:focus { outline: none; }` in the theme reset, or a low-contrast palette color in `theme.json`
   - Act 3 (theme JS): mobile menu toggle that is a `<div>`, no `aria-expanded`, broken focus
   - Ladder example: form plugin with placeholder-only labels (talked about, not necessarily demoed)
   - Ship it as a Playground blueprint so attendees open it with one link
2. **Commit each fix separately**, message explaining where the issue came from and how the fix was verified. The commit history replays the talk.
3. **Remediation Skill** (`wp-a11y-remediation/SKILL.md`): encodes the framework, the five layers for tracing (DevTools class names, one page vs. every page, Health Check troubleshooting mode, default theme swap, Query Monitor), the escalation ladder, and a verification checklist that always ends with a keyboard + screen reader check. Uses the Accessibility Checker MCP when connected; falls back to axe or another scanner otherwise. The fallback is the main path for attendees.
4. **Capture screenshots** with `examples/capture.js`, then replace the `TODO` image paths and alt text in `slides.md`.
5. **Fill TODOs in slides.md:** real 400+ number, real CSS rule from the demo theme, current list of Accessibility Checker one-click fixes, short URL.
6. **Record Act 4:** run without the Skill (expect a symptom patch like a page-level `aria-label`), run with the Skill (traces to theme, fixes at source), MCP rescan. Also record fallback clips for other demos.
7. **README:** what the repo is, link to the talk recording, how to launch the Playground site, how to use the Skill.

## Gotchas

- **Speaker notes leak in the last repo.** page-zoom-accessibility's `docs/index.html` contains all 37 `Note:` blocks: the `build` script never runs `scripts/strip-notes.js` and builds from `slides.md`. Here, build should run strip-notes first and build from `slides.public.md`. Fix and rebuild the old repo too.
- **The Accessibility Checker MCP is unreleased** (open PR on Accessibility Checker Pro). Present it as a preview; show its role in the loop (a rescan that verifies), not exact commands or UI. Update if it ships before the talk.
- **The recording will outlive the UI.** Keep version-specific details in the repo, not in slide text.

## Slide conventions

- Same format as the last deck: frontmatter, title and closing slides, `Note:` speaker notes, `example-row` / `browser-frame` image slides, `r-fit-text` for big statements.
- Code on slides: 10 lines or fewer; full diff lives in the commit.
- Every image gets real alt text. Notes should remind the speaker to describe what's on screen out loud.
- Virtual delivery: browser zoom 150–200% during demos, clean browser profile, two chat prompts (hook and Act 4).

## Open questions

- Talk date vs. expected MCP release
- Can the meetup description be edited to mention the tool modes and AI? Suggested addition: "We'll compare manual fixes, browser extensions, WordPress plugins, and AI-assisted workflows, and look at where human judgment still matters."
- How long does a sitewide rescan take through the MCP? Record it if more than a few seconds.
