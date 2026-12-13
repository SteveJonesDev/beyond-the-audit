---
title: "Beyond the Audit: Accessibility Remediation in WordPress"
theme: white
highlightTheme: vs
css: custom.css
scripts:
  - step-rail.js
revealOptions:
  transition: 'fade'
  slideNumber: true
  hash: true
  controls: true
  progress: true
---

## Beyond the Audit:<br>Accessibility Remediation in WordPress
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" -->

<p>Steve Jones<br><small>Owner &amp; CTO</small></p>

<img style="margin-bottom:0px;" src="img/Equalize-Digital-color-logo.svg" width="400" alt="Equalize Digital">

<p style="margin-top:0px;"><small><a href="https://equalizedigital.com">EqualizeDigital.com</a> | <a href="https://x.com/SteveJonesDev" aria-label="Steve Jones on X">@SteveJonesDev</a></small></p>

WordPress Accessibility Meetup

Note:
- Thank organizers and captioner
- Repo link in chat
- Describe the screen aloud

---

## <span class="r-fit-text">862 scanner issues. 425 pages.</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

This is our demo site, Harbor Public Library, as it stands today.

Plus **2 more** that only a person can find.

By the end of the talk: **zero of both**.

Note:
- Real scan of the demo site, as it is now
- The 2 by hand: keyboard focus, menu button
- We fix it live, one item at a time
- Check the count at the end

---

## What we'll cover
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. Where WordPress accessibility issues actually come from
2. A repeatable framework for taking any audit item to a verified fix
3. That framework applied to each finding, with a browser extension, a plugin, by hand, and AI

Note:
- Skip the why: they know
- Issues lead, tools follow

---

## Our audit report
<!-- .slide: class="audit-table" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<p><small>Target: <strong>WCAG 2.2 AA</strong></small></p>

| WCAG | Where | Finding | Found by |
| --- | --- | --- | --- |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/non-text-content.html" aria-label="WCAG 1.1.1 Non-text Content, on w3.org, opens in a new window">1.1.1</a> | About | Alt text is a file name | Scan |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html" aria-label="WCAG 1.4.3 Contrast (Minimum), on w3.org, opens in a new window">1.4.3</a> | 425 pages | Text contrast below 4.5:1 | Scan |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/link-purpose-in-context.html" aria-label="WCAG 2.4.4 Link Purpose (In Context), on w3.org, opens in a new window">2.4.4</a> | Newsletter | Link has no text | Scan |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/labels-or-instructions.html" aria-label="WCAG 3.3.2 Labels or Instructions, on w3.org, opens in a new window">3.3.2</a> | Newsletter | Email field has no label | Scan |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/focus-visible.html" aria-label="WCAG 2.4.7 Focus Visible, on w3.org, opens in a new window">2.4.7</a> | All pages | No visible keyboard focus | Manual |
| <a target="_blank" rel="noopener" href="https://www.w3.org/WAI/WCAG22/Understanding/keyboard.html" aria-label="WCAG 2.1.1 Keyboard, on w3.org, opens in a new window">2.1.1</a> | All pages | Menu button: no keyboard access | Manual |

Every row says **what** is wrong. None says **why**, or **where to fix it**.

Note:
- We'll work through all six
- Target 2.2 AA: A and AA both count
- Walk through the table row by row
- Chat: "Most common issue in your last audit?"

---

## One issue, many causes
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- One audit item can have **many causes**
- One cause can produce **hundreds of audit items**
- Fixing the symptom page by page can take forever and still miss the cause

Note:
- Tease: one theme color, hundreds of failures
- Hold it for the Contrast section

---

## The five sources of issues
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. **Content:** what editors type and upload
2. **Theme:** templates, `theme.json`, CSS, JS
3. **Plugins:** forms, sliders, popups, page builders
4. **Third-party embeds:** video, maps, booking widgets
5. **Core and the block editor**

Note:
- A map, not a model to memorize
- The source decides the fix

---

## The framework
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

### <span class="r-fit-text">Understand → Trace → Fix → Verify</span>

- **Understand:** what the barrier is and who it affects
- **Trace:** which source it comes from
- **Fix:** the fix closest to the source that survives updates
- **Verify:** prove the barrier is gone, not just that the scan went green

Note:
- Understand: **who** (keyboard user)
- Trace: **where** (plugin)
- Fix: **source** (filter)
- Verify: **prove** (Tab key)
- "The tools change. The framework doesn't." Repeat at the close

---

## <span class="r-fit-text">1. Alt text</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

WCAG 1.1.1 · found with a browser extension: WAVE

Note:
- One page, one tool
- Free and vendor-neutral
- Zoom the browser to 150 to 200%

---

## The tools
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- **WAVE**
- axe DevTools
- Accessibility Insights
- ANDI

All free, all in the browser, all scoped to **the page you're looking at**.

Note:
- Demo WAVE; mention the rest

---

## Example: two images, same flag
<!-- .slide: data-step="understand" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/01-wave-about.png" alt="The About page with WAVE icons. Under the bookshelf photo and under the divider, a yellow question-mark alert icon sits beside the alt text, which is a file name: IMG_4021-final-v2.png and divider-wave-2.png. Below, an icon-only link shows WAVE's empty-link error icons.">
    </div>
  </div>
  <div class="example-text">
    <p>One alt text is <code>IMG_4021-final-v2.png</code>. The other is <code>divider-wave-2.png</code>.</p>
    <p>WAVE flags both the same way: <strong>Suspicious alternative text</strong>. <strong>They need different fixes.</strong></p>
  </div>
</div>

Note:
- "I see this on most sites we audit"
- Screen reader reads the file name aloud
- Photo carries meaning, divider is decoration
- WAVE shows an alert, not an error: it asks you to judge

---

## Trace it: content or template?
<!-- .slide: data-step="trace" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- Inspect the image in DevTools
- `wp-block-image` → a core block, so it lives in **content**
- Theme slug in the path or a plugin prefix → look elsewhere
- **Ask:** is it on one page, or every page?

Note:
- Live: right-click the photo, Inspect
- `<figure class="wp-block-image">`: a block made it, so likely content
- Theme or plugin class instead: look there
- Inspect shows the source, not where the alt is set
- Editor: click the block, read its Alt field
- Media Library: open the item, compare alt
- Same in both: likely copied on insert
- One page or every page? Search the content for the image

---

## Fix it: what is each image for?
<!-- .slide: data-step="fix" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- **Photo that carries meaning:** describe what it shows
- **Decorative divider:** use **Mark as decorative**, not a missing alt
- Block alt text vs. Media Library alt text
- Fix the **process**, not just the page: who uploads, and what do they know?

Note:
- Fix the block (this page), then the Media Library (next insert)
- Photo alt: "Shelves of books at Harbor Public Library"
- Divider: Mark as decorative, then clear the Media Library alt

---

## Verify it
<!-- .slide: data-step="verify" data-issue="Alt text" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/01-wave-about-fixed.png" alt="The About page in WAVE after the fix. The photo now shows its alt text, Shelves of books at Harbor Public Library, with no alert icon. The divider shows an ARIA icon and role equals none, meaning it is marked decorative.">
    </div>
  </div>
  <div class="example-text">
    <ol>
      <li>Rerun WAVE: the alerts are gone</li>
      <li>Rescan: the divider is <strong>decorative</strong>, so no warning</li>
      <li>Listen with a screen reader: does the alt say what the image is for?</li>
    </ol>
  </div>
</div>

Note:
- WAVE: photo shows its alt, divider shows `role="none"`
- Decorative is a person's call, never a way to lower the count
- "image" passes the scan and is still useless
- Extension sees one page, not the other 424

---

## <span class="r-fit-text">2. Contrast</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

WCAG 1.4.3 · found with a plugin: Accessibility Checker

Note:
- Accessibility Checker Pro: Full Site Scan
- Other scanners work too, same framework
- Skip what it is: read the report

---

## Reading the sitewide report
<!-- .slide: data-step="understand" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/02-sitewide-report-marked.png" alt="The Accessibility Checker Issues Explorer grouped by check type. Insufficient Color Contrast is outlined in red: 855 instances on 425 pages. Empty Link has 2 instances, ARIA Hidden 2, Missing Form Label 1 and Empty Paragraph Tag 1.">
    </div>
  </div>
  <div class="example-text">
    <p><strong>855 instances. 425 pages.</strong></p>
    <p>Low-contrast text is hard to read for people with low vision.</p>
  </div>
</div>

Note:
- Read the numbers aloud
- 855 vs 1 or 2 for everything else
- Ask: what does 425 pages tell you?

---

## Trace it: which source?
<!-- .slide: data-step="trace" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- Contrast fails on **425 of 425 pages**
- Not one page, so **not content**
- Pages with no form or special block fail too, so **not a plugin**
- The failing text is the same on every page: footer, post date
- **Source: the theme**

Note:
- Question: where does this contrast problem live?
- Every page, same text: theme
- Say the number: 855
- Source first, then the exact line

---

## Trace it to the exact line
<!-- .slide: data-step="trace" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```json
// Parent theme's theme.json
{ "slug": "muted", "color": "#9aa0a6" }
```

- DevTools: the footer text uses `--wp--preset--color--muted`
- On white: **2.6:1**. WCAG AA needs **4.5:1**
- Same color, every page → one cause

Note:
- Now the exact line
- Read the code aloud
- DevTools on footer, search theme for the slug
- Query Monitor if it's not this easy

---

## Fix it once, at the source
<!-- .slide: data-step="fix" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```json
// harbor-child/theme.json
"palette": [
  { "slug": "ink",    "color": "#1b1f23" },
  { "slug": "paper",  "color": "#ffffff" },
  { "slug": "accent", "color": "#0b5fcc" },
  { "slug": "muted",  "color": "#595f66" }  // was #9aa0a6
]
```

- Copy **all four** colors: the child palette replaces the parent's
- Change one: `muted` goes from 2.6:1 to **6.5:1**
- Child theme, **never** the parent: updates overwrite it

Note:
- Live: open the child theme.json
- Copy the palette, change only `muted`
- Reload: the footer text is darker
- `#595f66` clears 4.5:1 and stays close to the design
- Ladder rung 2: an override from our own code

---

## Verify it
<!-- .slide: data-step="verify" data-issue="Contrast" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

### <span class="r-fit-text">One change. 855 issues closed.</span>

1. Rescan the whole site
2. The plugin compares it with the previous scan
3. Then check by hand: a green scan isn't proof

Note:
- THE moment: pause after the rescan
- One scan, 425 pages, contrast to zero
- Next: what a scan can't see

---

## <span class="r-fit-text">3. Keyboard</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

WCAG 2.4.7 and 2.1.1 · found by hand

Note:
- No scanner reports these
- Resize the window narrow for the Menu button
- Two people-found items from the audit

---

## A green scan. A broken keyboard.
<!-- .slide: data-step="understand" data-issue="Keyboard" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- Press **Tab** through the page: no visible focus
- The **Menu** button never gets focus, so a keyboard user can't open the menu
- No scanner reports either one

Note:
- Do it live: Tab, nothing shows
- Narrow window: Tab skips Menu
- 2.4.7 focus visible, 2.1.1 keyboard
- Found by hand, not by the scan

---

## Trace it: two causes in the theme
<!-- .slide: data-step="trace" data-issue="Keyboard" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```css
/* Parent style.css */
:focus { outline: none; }
```

```html
<!-- Parent header.php -->
<div class="menu-toggle" id="menu-toggle">Menu</div>
```

- A reset removes the focus ring on **every** element
- A `<div>` has no keyboard access and no expanded state

Note:
- Source: the theme
- Inspect the Menu: it's a div
- Both fixes go in the child theme

---

## Fix it in the child theme
<!-- .slide: data-step="fix" data-issue="Keyboard" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```css
/* harbor-child/style.css */
:focus-visible {
  outline: 3px solid currentColor;
  outline-offset: 2px;
}
```

```html
<!-- harbor-child/header.php -->
<button type="button" class="menu-toggle"
  id="menu-toggle" aria-expanded="false"
  aria-controls="primary-menu">Menu</button>
```

- A real `<button>` gets Tab, Enter and Space for free
- A small script keeps `aria-expanded` current

Note:
- Child header.php replaces the parent's
- Never edit the parent
- Ladder rung 2: an override from our own code

---

## Verify it: use the keyboard
<!-- .slide: data-step="verify" data-issue="Keyboard" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. Tab through the page: every link and the Menu button shows a ring
2. On Menu: Enter or Space opens it, and a screen reader says "expanded"
3. Don't trust the scan here: use the keys

Note:
- Real key presses, not clicks
- Screen reader: "Menu, button, collapsed"
- The scan was green before and after

---

## <span class="r-fit-text">4. Plugin form</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

WCAG 3.3.2 and 2.4.4 · a plugin we can't edit

Note:
- Third-party code
- Never edit the plugin
- Use its own hooks

---

## Example: a plugin's form
<!-- .slide: data-step="understand" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row stacked">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/03-newsletter-form.png" alt="The Newsletter page. An email field outlined in red has only placeholder text and no label. An RSS icon link below the Subscribe button is outlined in red and has no text.">
    </div>
  </div>
  <div class="example-text">
    <p>The email field has <strong>only a placeholder</strong>. The RSS icon has <strong>no text</strong>.</p>
    <p>It's a plugin. We can't edit it, and an update would overwrite us.</p>
    <p><strong>→ Check for a setting, then a filter</strong></p>
  </div>
</div>

Note:
- Plugin we don't own
- Next: where the ladder says to look

---

## Same flag, different cause
<!-- .slide: data-step="trace" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<div class="example-row stacked">
  <div class="example-image">
    <div class="browser-frame">
      <div class="browser-frame-bar"><span></span><span></span><span></span></div>
      <img src="img/02-empty-link.png" alt="Placeholder mockup comparing two code snippets. On the About page an empty link was added in the page content. On the Newsletter page an empty link is printed by the signup plugin. Both have an icon and no text.">
    </div>
  </div>
  <div class="example-text">
    <p>"Empty link" on <strong>About</strong>: an editor added an icon-only link. <strong>Content.</strong></p>
    <p>"Empty link" on <strong>Newsletter</strong>: the signup form's RSS icon. <strong>Plugin.</strong></p>
    <p>Same rule. Two sources. Two different fixes.</p>
  </div>
</div>

Note:
- Why Trace comes before Fix
- Content: edit in editor. Plugin: the ladder, soon

---

## The escalation ladder
<!-- .slide: data-step="fix" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<ol class="ladder">
<li class="fragment rung skipped"><strong>Setting:</strong> is there an option?<span class="rung-note">Labels the field, but not the icon link</span></li>
<li class="fragment rung chosen"><strong>Filter or hook:</strong> change its output from your own code<span class="rung-note">It exposes <code>tidewatch_signup_fields</code> and <code>tidewatch_signup_rss_label</code></span></li>
<li class="fragment rung skipped"><strong>Replace it:</strong> if it can't be fixed<span class="rung-note">Not needed</span></li>
<li class="fragment rung chosen"><strong>Report upstream:</strong> always<span class="rung-note">Fixes it for every site using the plugin</span></li>
</ol>

Never edit parent theme or plugin files.

Note:
- Click per rung: check, say the result
- Rung 1 fixes the field (tested), not the link
- Rungs 2 and 4 stay lit: our path
- Real project: try the setting first

---

## Fix it from your own code
<!-- .slide: data-step="fix" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

```php
// Child theme: functions.php
add_filter( 'tidewatch_signup_fields',
  function ( $fields ) {
    $fields[0]['label'] = 'Email address';
    return $fields;
  } );
add_filter( 'tidewatch_signup_rss_label',
  fn() => 'RSS feed' );
```

- The plugin stays untouched, so updates are safe
- Then **report it upstream**

Note:
- Rescan, then screen reader: "Email address, edit text"
- Placeholder is not a label
- Upstream report lets you delete this code later

---

## Verify it
<!-- .slide: data-step="verify" data-issue="Plugin form" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. Rescan: **Missing form label** and **Empty link** clear
2. Screen reader: "Email address, edit text" and "RSS feed, link"
3. Report both issues upstream

Note:
- Placeholder vanishes when you type
- Upstream fixes it for every site

---

## <span class="r-fit-text">5. At scale</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

All of it again, with AI and the Skill

Note:
- Same framework, run by an agent
- Plugin scan data through MCP

---

## <span class="r-fit-text">Without the Skill: 858 → 0</span>
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

Same site, same prompt, no Skill. Errors after a full-site scan.

It traced contrast to the parent theme, fixed it in the child theme, and found the invisible focus ring and the `<div>` menu button on its own.

Note:
- Capable agent did most of it unaided
- Both: 0 errors, nothing dismissed, parent untouched
- One run each: don't oversell

---

## With the Skill
<!-- .slide: data-step="all" data-issue="Contrast, with AI" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

**Same result. A different handoff.**

| | No Skill | With Skill |
| --- | --- | --- |
| Errors after scan | 0 | 0 |
| Commits | 0 | 4 |
| Settings checked first | No | Yes |
| Upstream reports | None | 3 drafted |
| Keyboard test | Simulated | Real keys |

<small>One run each, same prompt, same starting site.</small>

Note:
- Skill makes work reviewable, not possible
- With: 4 commits. Without: uncommitted
- Say it: one run each, same prompt

---

## Verify: rescan through MCP
<!-- .slide: data-step="verify" data-issue="Contrast, with AI" data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- The agent triggers a rescan through the Accessibility Checker MCP
- The count drops again: contrast from 855 to 0
- Then a person checks with a keyboard and screen reader

Note:
- Role in the loop, not exact commands
- Green scan is necessary, not sufficient

---

## How to judge any AI remediation tool
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

Does it **follow the framework**, or just **patch symptoms**?

- Does it understand the barrier?
- Does it trace it to the source?
- Does it choose a fix that survives updates?
- Does it verify, and leave room for a person to?

Note:
- Useful with or without my Skill

---

## Choosing the tool
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

| Tool | Best for | Watch out for |
| --- | --- | --- |
| Browser extension | One page, quick diagnosis | Can't see patterns |
| WordPress plugin | Sitewide patterns, monitoring | Auto-fixes can hide the cause |
| By hand | Root-cause and template fixes | Slow; needs dev skill |
| AI + Skill | Scale, repetitive fixes | Needs human review |

Note:
- Read the table row by row

---

## Keeping it fixed
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

- Re-test with keyboard, screen reader and 200%/400% zoom
- Checks in the editor for content authors
- Automated tests in CI
- Rescan after theme and plugin updates

Note:
- Done is not when the ticket closes

---

## Key takeaways
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

1. The source of an issue decides how you fix it
2. **Understand → Trace → Fix → Verify** works with any tool
3. Fix at the source: one change can close hundreds of issues
4. Verify with people, not just scanners

### <span class="r-fit-text">The framework is the expertise. The tools just apply it.</span>

Note:
- Pick one audit item this week, trace it to its root

---

## Take it with you
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" data-background-opacity="0.5" -->

<p><a href="https://github.com/SteveJonesDev/beyond-the-audit">github.com/SteveJonesDev/beyond-the-audit</a></p>

- The demo site's theme, plugin and content, to run in any WordPress install
- Every fix as its own commit, with how it was verified
- The remediation Skill for your AI agent
- Contrast and AI use Accessibility Checker Pro. Any scanner works

Note:
- Link in chat again
- TODO: short URL

---

## Steve Jones
<!-- .slide: data-background-image="img/bg-hero.jpg" data-background-size="100% auto" data-background-position="bottom" -->

<p style="margin:4px 0;"><small>Owner &amp; CTO &middot; <a href="https://x.com/SteveJonesDev" aria-label="Steve Jones on X">@SteveJonesDev</a></small></p>

<p style="margin:4px 0; font-size:0.85em;">Meetup: <a href="https://equalizedigital.com/events" aria-label="WordPress Accessibility Meetup">EqualizeDigital.com/events</a><br>
Facebook Group: <a href="https://www.facebook.com/groups/wordpress.accessibility" aria-label="WordPress Accessibility Facebook Group">facebook.com/groups/wordpress.accessibility</a><br>
Podcast: <a href="https://accessibilitycraft.com" aria-label="Accessibility Craft Podcast">AccessibilityCraft.com</a></p>

<img style="margin:10px 0 4px;" src="img/Equalize-Digital-color-logo.svg" width="260" alt="Equalize Digital">

<p style="margin:4px 0;"><small><a href="https://equalizedigital.com">EqualizeDigital.com</a> | <a href="https://x.com/SteveJonesDev" aria-label="Steve Jones on X">@SteveJonesDev</a></small></p>

Note:
- Thank you
- Hand off to Q&A
